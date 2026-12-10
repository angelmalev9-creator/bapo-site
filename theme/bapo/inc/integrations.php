<?php
/**
 * Интеграции: WooCommerce, Gravity Forms, JetEngine, старите Elementor класове.
 *
 * @package bapo
 */

defined( 'ABSPATH' ) || exit;

/* -------------------------------------------------------------------------
 * WooCommerce — собствени обвивки около класическите шаблони (продукт, магазин).
 * ---------------------------------------------------------------------- */
remove_action( 'woocommerce_before_main_content', 'woocommerce_output_content_wrapper', 10 );
remove_action( 'woocommerce_after_main_content', 'woocommerce_output_content_wrapper_end', 10 );
remove_action( 'woocommerce_sidebar', 'woocommerce_get_sidebar', 10 );
// Обвивката е в woocommerce.php.

/* -------------------------------------------------------------------------
 * Gravity Forms — темата стилизира формите; оставяме структурата на GF.
 * ---------------------------------------------------------------------- */
add_filter( 'gform_disable_css', '__return_false' );
add_filter(
	'gform_default_styles',
	function ( $styles ) {
		// Orbital темата на GF наследява цветовете на бранда.
		if ( ! is_array( $styles ) ) {
			$styles = array();
		}
		return array_merge(
			$styles,
			array(
				'theme'                 => 'orbital',
				'inputBorderRadius'     => '12',
				'inputPrimaryColor'     => '#4A2C68',
				'buttonPrimaryBackgroundColor' => '#4A2C68',
				'buttonPrimaryColor'    => '#FFFFFF',
				'labelColor'            => '#231C2C',
				'descriptionColor'      => '#5F5769',
			)
		);
	}
);

/* -------------------------------------------------------------------------
 * Елементор: ако плъгинът остане активен, не му позволяваме да „поема“
 * страници, които вече са мигрирани към блоковия редактор.
 * ---------------------------------------------------------------------- */
add_filter(
	'body_class',
	function ( $classes ) {
		$classes[] = 'bapo-theme';
		if ( is_singular() && bapo_has_own_hero() ) {
			$classes[] = 'has-own-hero';
		}
		return $classes;
	}
);

/* -------------------------------------------------------------------------
 * По-кратки откъси в картите.
 * ---------------------------------------------------------------------- */
add_filter(
	'excerpt_length',
	function () {
		return 26;
	}
);
add_filter(
	'excerpt_more',
	function () {
		return '…';
	}
);
