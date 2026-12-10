<?php
/**
 * Plugin Name:       БАПО Core
 * Plugin URI:        https://bapo.bg/
 * Description:       Съдържателната логика на сайта на БАПО, независима от темата: „Обучения“ (автоматично предстоящи/минали), блокове за членове, публикации и обучения, съвместимост със старите шорткодове и инструмент за миграция от Elementor.
 * Version:           1.0.0
 * Requires at least: 6.5
 * Requires PHP:      7.4
 * Author:            WebVision
 * Author URI:        https://www.webvision-bg.com/
 * License:           GPL-2.0-or-later
 * Text Domain:       bapo-core
 *
 * @package bapo-core
 */

defined( 'ABSPATH' ) || exit;

define( 'BAPO_CORE_VERSION', '1.0.0' );
define( 'BAPO_CORE_FILE', __FILE__ );
define( 'BAPO_CORE_DIR', plugin_dir_path( __FILE__ ) );
define( 'BAPO_CORE_URL', plugin_dir_url( __FILE__ ) );

require BAPO_CORE_DIR . 'inc/helpers.php';
require BAPO_CORE_DIR . 'inc/cpt-training.php';
require BAPO_CORE_DIR . 'inc/render.php';
require BAPO_CORE_DIR . 'inc/blocks.php';
require BAPO_CORE_DIR . 'inc/compat.php';

if ( is_admin() || ( defined( 'WP_CLI' ) && WP_CLI ) ) {
	require BAPO_CORE_DIR . 'inc/migration.php';
}

register_activation_hook(
	__FILE__,
	function () {
		bapo_core_register_training_cpt();
		flush_rewrite_rules();
	}
);
register_deactivation_hook( __FILE__, 'flush_rewrite_rules' );
