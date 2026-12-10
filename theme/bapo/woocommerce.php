<?php
/**
 * Обвивка за класическите WooCommerce шаблони (магазин, продукт).
 * Количката, плащането и „Моят профил“ са обикновени страници и минават през page.php.
 *
 * @package bapo
 */

defined( 'ABSPATH' ) || exit;

get_header();

if ( is_shop() || is_product_taxonomy() ) {
	get_template_part( 'template-parts/page-header', null, array( 'title' => woocommerce_page_title( false ) ) );
}

echo '<div class="bapo-container bapo-section bapo-woo">';
woocommerce_content();
echo '</div>';

get_footer();
