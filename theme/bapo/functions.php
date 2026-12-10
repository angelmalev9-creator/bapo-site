<?php
/**
 * БАПО тема — входна точка.
 *
 * @package bapo
 */

defined( 'ABSPATH' ) || exit;

define( 'BAPO_THEME_VERSION', '1.0.0' );
define( 'BAPO_THEME_DIR', get_template_directory() );
define( 'BAPO_THEME_URI', get_template_directory_uri() );

require BAPO_THEME_DIR . '/inc/setup.php';
require BAPO_THEME_DIR . '/inc/assets.php';
require BAPO_THEME_DIR . '/inc/template-tags.php';
require BAPO_THEME_DIR . '/inc/navigation.php';
require BAPO_THEME_DIR . '/inc/patterns.php';
require BAPO_THEME_DIR . '/inc/block-styles.php';
require BAPO_THEME_DIR . '/inc/integrations.php';
