<?php
/**
 * Plugin Name: БАПО — защита на staging
 * Description: Само на staging (WP_ENVIRONMENT_TYPE = staging): спира изходящите имейли, скрива сайта от търсачките и показва лента „STAGING“. На живия сайт не прави нищо.
 *
 * @package bapo
 */

defined( 'ABSPATH' ) || exit;

if ( 'staging' !== wp_get_environment_type() ) {
	return;
}

// 1) Никакви имейли от staging (форми, поръчки, известия).
add_filter(
	'pre_wp_mail',
	function () {
		return true; // „Изпратено“, без реално изпращане.
	},
	PHP_INT_MAX
);

// 2) Без индексиране.
add_filter( 'pre_option_blog_public', '__return_zero' );
add_action(
	'send_headers',
	function () {
		header( 'X-Robots-Tag: noindex, nofollow', true );
	}
);

// 3) Плащанията в WooCommerce — само тестов режим на Stripe; ако няма тестови ключове, плащането е изключено.
add_filter(
	'woocommerce_available_payment_gateways',
	function ( $gateways ) {
		foreach ( $gateways as $id => $gw ) {
			if ( 0 === strpos( $id, 'stripe' ) && isset( $gw->testmode ) && ! $gw->testmode ) {
				unset( $gateways[ $id ] );
			}
		}
		return $gateways;
	},
	PHP_INT_MAX
);

// 4) Видима лента, за да не се бърка със живия сайт.
$bapo_staging_bar = function () {
	echo '<div style="position:fixed;left:0;right:0;bottom:0;z-index:99999;background:#B5695C;color:#fff;font:600 13px/1 system-ui,sans-serif;text-align:center;padding:7px">STAGING — тестово копие на bapo.bg. Промените тук не са на живия сайт.</div>';
};
add_action( 'wp_footer', $bapo_staging_bar );
add_action( 'admin_footer', $bapo_staging_bar );
