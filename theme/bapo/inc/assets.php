<?php
/**
 * Стилове и скриптове.
 *
 * @package bapo
 */

defined( 'ABSPATH' ) || exit;

/**
 * Версия на файл според времето на промяна (cache-busting след всеки деплой).
 *
 * @param string $rel Относителен път в темата.
 * @return string
 */
function bapo_asset_ver( $rel ) {
	$path = BAPO_THEME_DIR . '/' . ltrim( $rel, '/' );
	return file_exists( $path ) ? (string) filemtime( $path ) : BAPO_THEME_VERSION;
}

add_action(
	'wp_enqueue_scripts',
	function () {
		wp_enqueue_style( 'bapo-main', BAPO_THEME_URI . '/assets/css/main.css', array(), bapo_asset_ver( 'assets/css/main.css' ) );

		if ( class_exists( 'WooCommerce' ) ) {
			wp_enqueue_style( 'bapo-woo', BAPO_THEME_URI . '/assets/css/woocommerce.css', array( 'bapo-main' ), bapo_asset_ver( 'assets/css/woocommerce.css' ) );
		}

		wp_enqueue_script( 'bapo-main', BAPO_THEME_URI . '/assets/js/main.js', array(), bapo_asset_ver( 'assets/js/main.js' ), array( 'strategy' => 'defer', 'in_footer' => true ) );
	}
);

/**
 * Preload на шрифтовете (по-бързо първо изобразяване на заглавията).
 */
add_action(
	'wp_head',
	function () {
		foreach ( array( 'InterVariable.woff2', 'Lora-Variable.woff2' ) as $font ) {
			printf(
				'<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n",
				esc_url( BAPO_THEME_URI . '/assets/fonts/' . $font )
			);
		}
	},
	1
);

/**
 * Махаме излишното от <head>.
 */
remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
remove_action( 'wp_print_styles', 'print_emoji_styles' );
remove_action( 'wp_head', 'wp_generator' );
remove_action( 'wp_head', 'wlwmanifest_link' );
remove_action( 'wp_head', 'rsd_link' );
