<?php
/**
 * Миграция от Elementor към блоковия редактор.
 *
 * - За страниците с ръчно подготвено съдържание (migration/pages/<slug>.html) се ползва то.
 * - За останалите Elementor страници съдържанието се преобразува автоматично.
 * - Старото съдържание се пази (мета + ревизия), така че всяка страница може да се върне.
 *
 * @package bapo-core
 */

defined( 'ABSPATH' ) || exit;

require_once BAPO_CORE_DIR . 'inc/class-converter.php';

/**
 * Мигратор.
 */
class Bapo_Core_Migrator {

	const BACKUP_CONTENT = '_bapo_backup_content';
	const BACKUP_MODE    = '_bapo_backup_elementor_mode';
	const MIGRATED       = '_bapo_migrated';

	/**
	 * Страници, които не пипаме (собствен HTML / WooCommerce / плъгини).
	 *
	 * @return string[]
	 */
	public static function skip_slugs() {
		return apply_filters(
			'bapo_core_migration_skip',
			array( 'magazin', 'biblioteka', 'moite-materiali', 'my-account', 'cart', 'checkout', 'shop', 'nadgrazhdashto-obuchenie-po-psihoonkologiya-2027' )
		);
	}

	/**
	 * Път до ръчно подготвеното съдържание.
	 *
	 * @param string $slug Slug.
	 * @return string
	 */
	public static function seed_file( $slug ) {
		$file = BAPO_CORE_DIR . 'migration/pages/' . sanitize_file_name( $slug ) . '.html';
		return file_exists( $file ) ? $file : '';
	}

	/**
	 * Дали страницата е правена с Elementor.
	 *
	 * @param int $id ID.
	 * @return bool
	 */
	public static function is_elementor( $id ) {
		return 'builder' === get_post_meta( $id, '_elementor_edit_mode', true );
	}

	/**
	 * Списък за таблицата в админа.
	 *
	 * @return array
	 */
	public static function inventory() {
		$pages = get_posts(
			array(
				'post_type'      => 'page',
				'post_status'    => array( 'publish', 'draft', 'private' ),
				'posts_per_page' => -1,
				'orderby'        => 'menu_order title',
				'order'          => 'ASC',
			)
		);
		$rows  = array();
		foreach ( $pages as $p ) {
			$skip   = in_array( $p->post_name, self::skip_slugs(), true );
			$rows[] = array(
				'id'        => $p->ID,
				'title'     => $p->post_title,
				'slug'      => $p->post_name,
				'elementor' => self::is_elementor( $p->ID ),
				'seed'      => (bool) self::seed_file( $p->post_name ),
				'migrated'  => (string) get_post_meta( $p->ID, self::MIGRATED, true ),
				'backup'    => '' !== (string) get_post_meta( $p->ID, self::BACKUP_CONTENT, true ) || metadata_exists( 'post', $p->ID, self::BACKUP_CONTENT ),
				'skip'      => $skip,
			);
		}
		return $rows;
	}

	/**
	 * Ново съдържание за страница.
	 *
	 * @param WP_Post $post Страница.
	 * @return string|WP_Error
	 */
	public static function build_content( $post ) {
		$seed = self::seed_file( $post->post_name );
		if ( $seed ) {
			return (string) file_get_contents( $seed ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents
		}

		$converter = new Bapo_Core_Converter();
		$data      = get_post_meta( $post->ID, '_elementor_data', true );
		if ( is_string( $data ) && '' !== $data ) {
			$decoded = json_decode( $data, true );
			if ( is_array( $decoded ) ) {
				$blocks = $converter->from_elementor( $decoded );
				if ( '' !== trim( $blocks ) ) {
					return $blocks;
				}
			}
		}

		// Резервно: HTML копието, което Elementor пази в post_content.
		$blocks = $converter->from_html( $post->post_content );
		return '' !== trim( $blocks ) ? $blocks : new WP_Error( 'bapo_empty', 'Няма съдържание за преобразуване.' );
	}

	/**
	 * Мигрира една страница.
	 *
	 * @param int  $id    ID.
	 * @param bool $force Дори ако вече е мигрирана (презаписва с нов резултат).
	 * @return true|WP_Error
	 */
	public static function migrate( $id, $force = false ) {
		$post = get_post( $id );
		if ( ! $post || 'page' !== $post->post_type ) {
			return new WP_Error( 'bapo_nopage', 'Страницата не е намерена.' );
		}
		if ( in_array( $post->post_name, self::skip_slugs(), true ) ) {
			return new WP_Error( 'bapo_skip', 'Тази страница не се мигрира (собствен HTML или WooCommerce).' );
		}
		if ( ! $force && get_post_meta( $id, self::MIGRATED, true ) ) {
			return new WP_Error( 'bapo_done', 'Вече е мигрирана.' );
		}
		if ( ! self::is_elementor( $id ) && ! self::seed_file( $post->post_name ) && ! get_post_meta( $id, self::MIGRATED, true ) ) {
			return new WP_Error( 'bapo_not_elementor', 'Страницата не е правена с Elementor — оставена е без промяна.' );
		}

		// Ако е мигрирана и сега се презаписва, вземаме съдържанието от архива, не текущото.
		if ( $force && get_post_meta( $id, self::MIGRATED, true ) && metadata_exists( 'post', $id, self::BACKUP_CONTENT ) ) {
			$post->post_content = (string) get_post_meta( $id, self::BACKUP_CONTENT, true );
		}

		$content = self::build_content( $post );
		if ( is_wp_error( $content ) ) {
			return $content;
		}
		if ( ! self::seed_file( $post->post_name ) ) {
			$content = self::lift_title( $id, $content );
		}

		// Архив (само първия път).
		if ( ! metadata_exists( 'post', $id, self::BACKUP_CONTENT ) ) {
			add_post_meta( $id, self::BACKUP_CONTENT, wp_slash( get_post_field( 'post_content', $id, 'raw' ) ), true );
			add_post_meta( $id, self::BACKUP_MODE, (string) get_post_meta( $id, '_elementor_edit_mode', true ), true );
		}

		kses_remove_filters();
		$result = wp_update_post(
			array(
				'ID'           => $id,
				'post_content' => wp_slash( $content ),
			),
			true
		);
		kses_init_filters();
		if ( is_wp_error( $result ) ) {
			return $result;
		}

		delete_post_meta( $id, '_elementor_edit_mode' );
		update_post_meta( $id, '_wp_page_template', 'default' );
		update_post_meta( $id, self::MIGRATED, current_time( 'mysql' ) );
		clean_post_cache( $id );
		return true;
	}

	/**
	 * Автоматично преобразуваните страници често започват с етикет + H1 (дублират заглавието,
	 * което темата показва). Махаме ги от съдържанието; етикета пазим за хедъра на страницата.
	 *
	 * @param int    $id      ID.
	 * @param string $content Блоков код.
	 * @return string
	 */
	private static function lift_title( $id, $content ) {
		$blocks = array_values(
			array_filter(
				parse_blocks( $content ),
				function ( $b ) {
					return ! empty( $b['blockName'] );
				}
			)
		);
		foreach ( array_slice( $blocks, 0, 3, true ) as $i => $b ) {
			if ( 'core/heading' === $b['blockName'] && isset( $b['attrs']['level'] ) && 1 === (int) $b['attrs']['level'] ) {
				$remove = array( $i );
				if ( $i > 0 ) {
					$prev = $blocks[ $i - 1 ];
					if ( 'core/paragraph' === $prev['blockName'] && false !== strpos( (string) ( $prev['attrs']['className'] ?? '' ), 'is-style-eyebrow' ) ) {
						update_post_meta( $id, '_bapo_eyebrow', sanitize_text_field( wp_strip_all_tags( $prev['innerHTML'] ) ) );
						$remove[] = $i - 1;
					}
				}
				foreach ( $remove as $r ) {
					unset( $blocks[ $r ] );
				}
				return implode( "\n\n", array_map( "serialize_block", array_values( $blocks ) ) );
			}
		}
		return $content;
	}

	/**
	 * Връщане на старото съдържание.
	 *
	 * @param int $id ID.
	 * @return true|WP_Error
	 */
	public static function restore( $id ) {
		if ( ! metadata_exists( 'post', $id, self::BACKUP_CONTENT ) ) {
			return new WP_Error( 'bapo_nobackup', 'Няма архив за тази страница.' );
		}
		kses_remove_filters();
		$result = wp_update_post(
			array(
				'ID'           => $id,
				'post_content' => wp_slash( (string) get_post_meta( $id, self::BACKUP_CONTENT, true ) ),
			),
			true
		);
		kses_init_filters();
		if ( is_wp_error( $result ) ) {
			return $result;
		}
		$mode = (string) get_post_meta( $id, self::BACKUP_MODE, true );
		if ( $mode ) {
			update_post_meta( $id, '_elementor_edit_mode', $mode );
		}
		delete_post_meta( $id, self::MIGRATED );
		clean_post_cache( $id );
		return true;
	}

	/**
	 * Мигрира всички подходящи страници.
	 *
	 * @param bool $force Презапис.
	 * @return array id => true|WP_Error
	 */
	public static function migrate_all( $force = false ) {
		$out = array();
		foreach ( self::inventory() as $row ) {
			if ( $row['skip'] || ( ! $row['elementor'] && ! $row['seed'] && ! $row['migrated'] ) ) {
				continue;
			}
			if ( $row['migrated'] && ! $force ) {
				continue;
			}
			$out[ $row['id'] ] = self::migrate( $row['id'], $force );
		}
		return $out;
	}

	/* ------------------------------------------------------------------ */
	/* Настройка: менюта, лого, обучения.                                  */
	/* ------------------------------------------------------------------ */

	/**
	 * Еднократна настройка (безопасно е да се пуска многократно).
	 *
	 * @return string[] Лог.
	 */
	public static function setup() {
		$log   = array();
		$log[] = self::setup_menus();
		$log[] = self::setup_logo();
		$log[] = self::seed_trainings();
		return array_filter( $log );
	}

	/**
	 * Менюта в локациите на темата.
	 *
	 * @return string
	 */
	public static function setup_menus() {
		$locations = get_theme_mod( 'nav_menu_locations', array() );
		$msg       = array();

		if ( empty( $locations['primary'] ) ) {
			$menus = wp_get_nav_menus();
			$main  = null;
			foreach ( $menus as $m ) {
				if ( false !== mb_stripos( $m->name, 'основно' ) || 'osnovno-menyu-bg' === $m->slug ) {
					$main = $m;
					break;
				}
			}
			if ( ! $main && $menus ) {
				$main = $menus[0];
			}
			if ( $main ) {
				$locations['primary'] = $main->term_id;
				$msg[]                = 'Основното меню е „' . $main->name . '“.';
			}
		}

		$footer = array(
			'footer_assoc' => array(
				'Футър — Асоциацията',
				array( 'za-bapo', 'ustav', 'etichen-kodeks', 'upravitelen-svet', 'chlenove', 'chlenstvo-v-bapo' ),
			),
			'footer_work'  => array(
				'Футър — Дейност',
				array( 'psihoonkologiya', 'obucheniya-bapo', 'za-paczienti-i-blizki', 'za-lekari', 'konsultirane', 'biblioteka', 'novini' ),
			),
			'footer_legal' => array(
				'Футър — Правна информация',
				array( 'politika-za-poveritelnost', 'usloviya-za-polzvane' ),
			),
		);
		$labels = array( 'novini' => 'Блог и новини', 'obucheniya-bapo' => 'Обучения', 'biblioteka' => 'Библиотека' );

		foreach ( $footer as $loc => $def ) {
			if ( ! empty( $locations[ $loc ] ) ) {
				continue;
			}
			$menu = wp_get_nav_menu_object( $def[0] );
			$mid  = $menu ? $menu->term_id : wp_create_nav_menu( $def[0] );
			if ( is_wp_error( $mid ) ) {
				continue;
			}
			if ( ! $menu ) {
				foreach ( $def[1] as $slug ) {
					$page = get_page_by_path( $slug );
					if ( ! $page ) {
						continue;
					}
					wp_update_nav_menu_item(
						$mid,
						0,
						array(
							'menu-item-title'     => isset( $labels[ $slug ] ) ? $labels[ $slug ] : $page->post_title,
							'menu-item-object'    => 'page',
							'menu-item-object-id' => $page->ID,
							'menu-item-type'      => 'post_type',
							'menu-item-status'    => 'publish',
						)
					);
				}
			}
			$locations[ $loc ] = $mid;
			$msg[]             = 'Създадено меню „' . $def[0] . '“.';
		}

		set_theme_mod( 'nav_menu_locations', $locations );
		return implode( ' ', $msg );
	}

	/**
	 * Логото от медийната библиотека.
	 *
	 * @return string
	 */
	public static function setup_logo() {
		if ( get_theme_mod( 'custom_logo' ) ) {
			return '';
		}
		global $wpdb;
		$id = (int) $wpdb->get_var( $wpdb->prepare( "SELECT ID FROM {$wpdb->posts} WHERE post_type='attachment' AND guid LIKE %s ORDER BY ID DESC LIMIT 1", '%logo23-1%' ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
		if ( ! $id ) {
			$id = (int) $wpdb->get_var( "SELECT ID FROM {$wpdb->posts} WHERE post_type='attachment' AND post_mime_type LIKE 'image/%' AND (post_title LIKE '%logo%' OR guid LIKE '%logo%') ORDER BY ID DESC LIMIT 1" ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
		}
		if ( $id ) {
			set_theme_mod( 'custom_logo', $id );
			return 'Логото е зададено (ID ' . $id . ').';
		}
		return 'Логото не е намерено — задайте го от „Персонализиране → Идентичност на сайта“.';
	}

	/**
	 * Начални обучения от migration/trainings.json (само ако няма никакви).
	 *
	 * @return string
	 */
	public static function seed_trainings() {
		$existing = get_posts( array( 'post_type' => 'bapo_training', 'post_status' => 'any', 'posts_per_page' => 1, 'fields' => 'ids' ) );
		if ( $existing ) {
			return '';
		}
		$file = BAPO_CORE_DIR . 'migration/trainings.json';
		if ( ! file_exists( $file ) ) {
			return '';
		}
		$items = json_decode( (string) file_get_contents( $file ), true ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents
		$n     = 0;
		foreach ( (array) $items as $it ) {
			$pid = wp_insert_post(
				array(
					'post_type'    => 'bapo_training',
					'post_status'  => 'publish',
					'post_title'   => $it['title'],
					'post_name'    => $it['slug'],
					'post_excerpt' => isset( $it['excerpt'] ) ? $it['excerpt'] : '',
					'post_content' => isset( $it['content'] ) ? $it['content'] : '',
				),
				true
			);
			if ( is_wp_error( $pid ) ) {
				continue;
			}
			foreach ( (array) $it['meta'] as $k => $v ) {
				if ( 0 === strpos( $k, 'bapo_' ) && '' !== $v ) {
					$v = preg_replace( '#^/#', home_url( '/' ), $v );
					update_post_meta( $pid, $k, $v );
				}
			}
			$n++;
		}
		return $n ? 'Добавени обучения: ' . $n . '.' : '';
	}
}
