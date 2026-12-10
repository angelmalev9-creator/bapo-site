<?php
/**
 * Основни настройки на темата: supports, менюта, размери на снимки, Customizer.
 *
 * @package bapo
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'after_setup_theme',
	function () {
		load_theme_textdomain( 'bapo', BAPO_THEME_DIR . '/languages' );

		add_theme_support( 'title-tag' );
		add_theme_support( 'post-thumbnails' );
		add_theme_support( 'automatic-feed-links' );
		add_theme_support( 'responsive-embeds' );
		add_theme_support( 'wp-block-styles' );
		add_theme_support( 'align-wide' );
		add_theme_support( 'editor-styles' );
		add_theme_support(
			'html5',
			array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' )
		);
		add_theme_support(
			'custom-logo',
			array(
				'height'      => 120,
				'width'       => 360,
				'flex-height' => true,
				'flex-width'  => true,
			)
		);

		// WooCommerce.
		add_theme_support( 'woocommerce' );
		add_theme_support( 'wc-product-gallery-lightbox' );
		add_theme_support( 'wc-product-gallery-slider' );

		// Патърните на темата са единственият източник — без отдалечени.
		remove_theme_support( 'core-block-patterns' );

		register_nav_menus(
			array(
				'primary'       => __( 'Основно меню (хедър)', 'bapo' ),
				'footer_assoc'  => __( 'Футър — Асоциацията', 'bapo' ),
				'footer_work'   => __( 'Футър — Дейност', 'bapo' ),
				'footer_legal'  => __( 'Футър — Правна информация', 'bapo' ),
			)
		);

		add_image_size( 'bapo-card', 720, 480, true );
		add_image_size( 'bapo-portrait', 600, 720, true );
		add_image_size( 'bapo-wide', 1600, 900, true );

		add_editor_style( array( 'assets/css/main.css', 'assets/css/editor.css' ) );
	}
);

/**
 * Без коментари на страници/членове/обучения — асоциацията не ги използва.
 */
add_action(
	'init',
	function () {
		foreach ( array( 'page', 'member', 'bapo_training' ) as $type ) {
			if ( post_type_exists( $type ) ) {
				remove_post_type_support( $type, 'comments' );
				remove_post_type_support( $type, 'trackbacks' );
			}
		}
	},
	100
);

/**
 * Customizer: контакти и текстове във футъра (редактират се от „Външен вид → Персонализиране“).
 */
add_action(
	'customize_register',
	function ( WP_Customize_Manager $wp_customize ) {
		$wp_customize->add_section(
			'bapo_contacts',
			array(
				'title'    => __( 'БАПО: контакти и футър', 'bapo' ),
				'priority' => 30,
			)
		);

		$fields = array(
			'bapo_address'       => array( __( 'Адрес', 'bapo' ), 'гр. София, ул. Фритьоф Нансен 23' ),
			'bapo_address_url'   => array( __( 'Линк към картата', 'bapo' ), 'https://maps.app.goo.gl/q7gbkUNY852Fe3mH6' ),
			'bapo_email'         => array( __( 'Имейл', 'bapo' ), 'info@bapo.bg' ),
			'bapo_phone'         => array( __( 'Телефон', 'bapo' ), '' ),
			'bapo_hours'         => array( __( 'Работно време', 'bapo' ), 'Понеделник – Петък, 08:00–18:00' ),
			'bapo_facebook'      => array( __( 'Facebook (URL)', 'bapo' ), '' ),
			'bapo_footer_about'  => array( __( 'Текст под логото във футъра', 'bapo' ), 'Обединяваме професионалисти, които подкрепят хората, засегнати от онкологични заболявания, техните семейства и лекуващите медицински екипи.' ),
			'bapo_footer_member' => array( __( 'Ред за членства', 'bapo' ), 'Член на IPOS и на Българската асоциация по психотерапия' ),
			'bapo_header_cta'    => array( __( 'Бутон в хедъра — текст', 'bapo' ), 'Потърсете подкрепа' ),
			'bapo_header_cta_url' => array( __( 'Бутон в хедъра — линк', 'bapo' ), '/konsultirane/' ),
		);

		foreach ( $fields as $id => $field ) {
			$is_url = ( false !== strpos( $id, 'url' ) || 'bapo_facebook' === $id );
			$wp_customize->add_setting(
				$id,
				array(
					'default'           => $field[1],
					'sanitize_callback' => $is_url ? 'esc_url_raw' : ( 'bapo_footer_about' === $id ? 'sanitize_textarea_field' : 'sanitize_text_field' ),
					'transport'         => 'refresh',
				)
			);
			$wp_customize->add_control(
				$id,
				array(
					'label'   => $field[0],
					'section' => 'bapo_contacts',
					'type'    => 'bapo_footer_about' === $id ? 'textarea' : ( $is_url ? 'url' : 'text' ),
				)
			);
		}
	}
);

/**
 * Стойност от Customizer с дефолт.
 *
 * @param string $key Ключ.
 * @return string
 */
function bapo_opt( $key ) {
	$defaults = array(
		'bapo_address'        => 'гр. София, ул. Фритьоф Нансен 23',
		'bapo_address_url'    => 'https://maps.app.goo.gl/q7gbkUNY852Fe3mH6',
		'bapo_email'          => 'info@bapo.bg',
		'bapo_phone'          => '',
		'bapo_hours'          => 'Понеделник – Петък, 08:00–18:00',
		'bapo_facebook'       => '',
		'bapo_footer_about'   => 'Обединяваме професионалисти, които подкрепят хората, засегнати от онкологични заболявания, техните семейства и лекуващите медицински екипи.',
		'bapo_footer_member'  => 'Член на IPOS и на Българската асоциация по психотерапия',
		'bapo_header_cta'     => 'Потърсете подкрепа',
		'bapo_header_cta_url' => '/konsultirane/',
	);
	return (string) get_theme_mod( $key, isset( $defaults[ $key ] ) ? $defaults[ $key ] : '' );
}

/**
 * При активиране на темата: менюта на новите места, лого, начални обучения (чрез BAPO Core).
 * Съдържанието на страниците НЕ се пипа — то се мигрира ръчно от „Инструменти → БАПО миграция“.
 */
add_action(
	'after_switch_theme',
	function () {
		if ( ! class_exists( 'Bapo_Core_Migrator' ) && defined( 'BAPO_CORE_DIR' ) ) {
			require_once BAPO_CORE_DIR . 'inc/class-migrator.php';
		}
		if ( class_exists( 'Bapo_Core_Migrator' ) ) {
			Bapo_Core_Migrator::setup();
		}
	}
);

/**
 * Напомняне в админа, ако BAPO Core не е активен.
 */
add_action(
	'admin_notices',
	function () {
		if ( defined( 'BAPO_CORE_VERSION' ) || ! current_user_can( 'activate_plugins' ) ) {
			return;
		}
		echo '<div class="notice notice-warning"><p><strong>БАПО тема:</strong> активирайте плъгина „БАПО Core“ — без него блоковете за обучения, членове и публикации не работят.</p></div>';
	}
);
