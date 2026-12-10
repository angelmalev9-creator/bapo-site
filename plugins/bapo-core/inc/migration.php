<?php
/**
 * Админ страница „Инструменти → БАПО миграция“.
 *
 * @package bapo-core
 */

defined( 'ABSPATH' ) || exit;

require_once BAPO_CORE_DIR . 'inc/class-migrator.php';

add_action(
	'admin_menu',
	function () {
		add_management_page( 'БАПО миграция', 'БАПО миграция', 'manage_options', 'bapo-migration', 'bapo_core_migration_page' );
	}
);

/**
 * Обработка на действията.
 */
add_action(
	'admin_post_bapo_migration',
	function () {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( 'Нямате права.' );
		}
		check_admin_referer( 'bapo_migration' );

		$action = isset( $_POST['bapo_action'] ) ? sanitize_key( wp_unslash( $_POST['bapo_action'] ) ) : '';
		$id     = isset( $_POST['page_id'] ) ? absint( $_POST['page_id'] ) : 0;
		$notes  = array();

		switch ( $action ) {
			case 'setup':
				$notes = Bapo_Core_Migrator::setup();
				if ( ! $notes ) {
					$notes[] = 'Настройката вече е направена.';
				}
				break;
			case 'migrate_all':
				foreach ( Bapo_Core_Migrator::migrate_all( false ) as $pid => $res ) {
					$notes[] = get_the_title( $pid ) . ': ' . ( is_wp_error( $res ) ? $res->get_error_message() : 'готово' );
				}
				if ( ! $notes ) {
					$notes[] = 'Няма страници за мигриране.';
				}
				break;
			case 'migrate':
			case 'remigrate':
				$res     = Bapo_Core_Migrator::migrate( $id, 'remigrate' === $action );
				$notes[] = get_the_title( $id ) . ': ' . ( is_wp_error( $res ) ? $res->get_error_message() : 'готово' );
				break;
			case 'restore':
				$res     = Bapo_Core_Migrator::restore( $id );
				$notes[] = get_the_title( $id ) . ': ' . ( is_wp_error( $res ) ? $res->get_error_message() : 'върнато старото съдържание' );
				break;
		}

		set_transient( 'bapo_migration_notes_' . get_current_user_id(), $notes, 120 );
		wp_safe_redirect( admin_url( 'tools.php?page=bapo-migration' ) );
		exit;
	}
);

/**
 * Бутон-форма.
 *
 * @param string $action  Действие.
 * @param string $label   Текст.
 * @param int    $page_id ID.
 * @param string $class   Клас.
 * @param string $confirm Потвърждение.
 */
function bapo_core_migration_button( $action, $label, $page_id = 0, $class = 'button', $confirm = '' ) {
	echo '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '" style="display:inline"' . ( $confirm ? ' onsubmit="return confirm(\'' . esc_js( $confirm ) . '\')"' : '' ) . '>';
	wp_nonce_field( 'bapo_migration' );
	echo '<input type="hidden" name="action" value="bapo_migration">';
	echo '<input type="hidden" name="bapo_action" value="' . esc_attr( $action ) . '">';
	if ( $page_id ) {
		echo '<input type="hidden" name="page_id" value="' . (int) $page_id . '">';
	}
	echo '<button type="submit" class="' . esc_attr( $class ) . '">' . esc_html( $label ) . '</button></form>';
}

/**
 * Страницата.
 */
function bapo_core_migration_page() {
	$notes = get_transient( 'bapo_migration_notes_' . get_current_user_id() );
	delete_transient( 'bapo_migration_notes_' . get_current_user_id() );
	$rows = Bapo_Core_Migrator::inventory();
	?>
	<div class="wrap">
		<h1>БАПО миграция</h1>
		<p style="max-width:760px">Тук страниците, направени с Elementor, се прехвърлят към стандартния блоков редактор. Старото съдържание се пази — всяка страница може да се върне с бутона „Върни“. Препоръка: първо на staging, после на живия сайт.</p>

		<?php if ( $notes ) : ?>
			<div class="notice notice-info"><ul style="margin:.6em 0;list-style:disc;padding-left:1.4em"><?php foreach ( (array) $notes as $n ) : ?><li><?php echo esc_html( $n ); ?></li><?php endforeach; ?></ul></div>
		<?php endif; ?>

		<h2>1. Настройка</h2>
		<p>Менюта на новите места в хедъра и футъра, лого, начални записи в „Обучения“. Безопасно е да се пусне повече от веднъж.</p>
		<p><?php bapo_core_migration_button( 'setup', 'Направи настройката', 0, 'button button-secondary' ); ?></p>

		<h2>2. Страници</h2>
		<p><?php bapo_core_migration_button( 'migrate_all', 'Мигрирай всички', 0, 'button button-primary', 'Да мигрирам ли всички страници, направени с Elementor? Старото съдържание остава в архив.' ); ?></p>
		<table class="widefat striped" style="max-width:1100px">
			<thead><tr><th>Страница</th><th>Източник</th><th>Състояние</th><th style="width:300px">Действия</th></tr></thead>
			<tbody>
			<?php foreach ( $rows as $r ) : ?>
				<tr>
					<td><strong><a href="<?php echo esc_url( get_permalink( $r['id'] ) ); ?>" target="_blank" rel="noopener"><?php echo esc_html( $r['title'] ); ?></a></strong><br><code><?php echo esc_html( $r['slug'] ); ?></code></td>
					<td>
						<?php
						if ( $r['skip'] ) {
							echo 'Собствен HTML / WooCommerce — не се пипа';
						} elseif ( $r['seed'] ) {
							echo 'Ново съдържание от темата (ръчно подготвено)';
						} elseif ( $r['elementor'] ) {
							echo 'Автоматично преобразуване от Elementor';
						} else {
							echo 'Блоков редактор';
						}
						?>
					</td>
					<td><?php echo $r['migrated'] ? '<span style="color:#1e7b45">Мигрирана ' . esc_html( mysql2date( 'd.m.Y H:i', $r['migrated'] ) ) . '</span>' : ( $r['elementor'] ? 'Elementor' : '—' ); ?></td>
					<td>
						<?php
						if ( ! $r['skip'] ) {
							if ( ! $r['migrated'] && ( $r['elementor'] || $r['seed'] ) ) {
								bapo_core_migration_button( 'migrate', 'Мигрирай', $r['id'], 'button button-small button-primary' );
							}
							if ( $r['migrated'] ) {
								bapo_core_migration_button( 'remigrate', 'Мигрирай наново', $r['id'], 'button button-small', 'Текущото съдържание ще бъде заменено с ново от архива. Продължаваме?' );
								echo ' ';
							}
							if ( $r['backup'] ) {
								bapo_core_migration_button( 'restore', 'Върни', $r['id'], 'button button-small', 'Да върна ли старото (Elementor) съдържание на тази страница?' );
							}
						}
						?>
					</td>
				</tr>
			<?php endforeach; ?>
			</tbody>
		</table>
	</div>
	<?php
}

/**
 * WP-CLI: wp bapo setup | wp bapo migrate [--all] [--id=<id>] [--force] | wp bapo restore --id=<id>
 */
if ( defined( 'WP_CLI' ) && WP_CLI ) {
	WP_CLI::add_command(
		'bapo',
		new class() {
			/**
			 * Менюта, лого и начални обучения.
			 */
			public function setup() {
				foreach ( Bapo_Core_Migrator::setup() as $line ) {
					WP_CLI::log( $line );
				}
				WP_CLI::success( 'Настройката е готова.' );
			}

			/**
			 * Миграция на страници.
			 *
			 * ## OPTIONS
			 * [--id=<id>]
			 * [--all]
			 * [--force]
			 *
			 * @param array $args  Аргументи.
			 * @param array $assoc Опции.
			 */
			public function migrate( $args, $assoc ) {
				$force = ! empty( $assoc['force'] );
				$res   = ! empty( $assoc['id'] ) ? array( (int) $assoc['id'] => Bapo_Core_Migrator::migrate( (int) $assoc['id'], $force ) ) : Bapo_Core_Migrator::migrate_all( $force );
				foreach ( $res as $id => $r ) {
					WP_CLI::log( get_the_title( $id ) . ': ' . ( is_wp_error( $r ) ? $r->get_error_message() : 'OK' ) );
				}
				WP_CLI::success( 'Готово.' );
			}

			/**
			 * Връщане на старото съдържание.
			 *
			 * ## OPTIONS
			 * [--id=<id>]
			 * [--all]
			 *
			 * @param array $args  Аргументи.
			 * @param array $assoc Опции.
			 */
			public function restore( $args, $assoc ) {
				if ( ! empty( $assoc['all'] ) ) {
					foreach ( Bapo_Core_Migrator::inventory() as $row ) {
						if ( $row['migrated'] ) {
							$r = Bapo_Core_Migrator::restore( $row['id'] );
							WP_CLI::log( $row['title'] . ': ' . ( is_wp_error( $r ) ? $r->get_error_message() : 'върнато' ) );
						}
					}
					WP_CLI::success( 'Готово.' );
					return;
				}
				if ( empty( $assoc['id'] ) ) {
					WP_CLI::error( 'Посочете --id=<id> или --all.' );
				}
				$r = Bapo_Core_Migrator::restore( (int) $assoc['id'] );
				is_wp_error( $r ) ? WP_CLI::error( $r->get_error_message() ) : WP_CLI::success( 'Върнато.' );
			}
		}
	);
}
