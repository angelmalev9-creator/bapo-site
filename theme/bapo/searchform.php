<?php
/**
 * Форма за търсене.
 *
 * @package bapo
 */

defined( 'ABSPATH' ) || exit;

$bapo_sid = wp_unique_id( 'bapo-search-' );
?>
<form role="search" method="get" class="bapo-search" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label class="screen-reader-text" for="<?php echo esc_attr( $bapo_sid ); ?>"><?php esc_html_e( 'Търсене в сайта', 'bapo' ); ?></label>
	<input type="search" id="<?php echo esc_attr( $bapo_sid ); ?>" class="bapo-search__input" placeholder="<?php esc_attr_e( 'Търсете в сайта…', 'bapo' ); ?>" value="<?php echo esc_attr( get_search_query() ); ?>" name="s">
	<button type="submit" class="wp-element-button bapo-btn bapo-search__btn"><?php echo bapo_icon( 'search' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span><?php esc_html_e( 'Търси', 'bapo' ); ?></span></button>
</form>
