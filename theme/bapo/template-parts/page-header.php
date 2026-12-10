<?php
/**
 * Стандартен хедър на страница (лавандулова лента със заглавие и път).
 *
 * @package bapo
 */

defined( 'ABSPATH' ) || exit;

$bapo_eyebrow = isset( $args['eyebrow'] ) ? $args['eyebrow'] : '';
$bapo_title   = isset( $args['title'] ) ? $args['title'] : get_the_title();
$bapo_lead    = isset( $args['lead'] ) ? $args['lead'] : ( is_page() && has_excerpt() ? get_the_excerpt() : '' );

if ( ! $bapo_eyebrow && is_singular() ) {
	$bapo_eyebrow = (string) get_post_meta( get_the_ID(), '_bapo_eyebrow', true );
}
if ( ! $bapo_eyebrow && is_page() ) {
	$parent = wp_get_post_parent_id( get_the_ID() );
	if ( $parent ) {
		$bapo_eyebrow = get_the_title( $parent );
	}
}
?>
<header class="bapo-page-header">
	<div class="bapo-container">
		<?php bapo_breadcrumbs(); ?>
		<?php if ( $bapo_eyebrow ) : ?>
			<p class="bapo-eyebrow"><?php echo esc_html( $bapo_eyebrow ); ?></p>
		<?php endif; ?>
		<h1 class="bapo-page-header__title"><?php echo wp_kses_post( $bapo_title ); ?></h1>
		<?php if ( $bapo_lead ) : ?>
			<p class="bapo-page-header__lead"><?php echo wp_kses_post( $bapo_lead ); ?></p>
		<?php endif; ?>
	</div>
</header>
