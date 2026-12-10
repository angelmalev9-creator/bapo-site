<?php
/**
 * Страница. Ако съдържанието започва със собствен хиро патърн, стандартното заглавие не се показва.
 *
 * @package bapo
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();
	$own_hero = bapo_has_own_hero();
	// Страници без BAPO секции (устав, политики…) — четим като статия.
	$is_doc   = ! $own_hero && false === strpos( (string) get_post_field( 'post_content' ), 'bapo-section-block' );
	?>
	<article id="post-<?php the_ID(); ?>" <?php post_class( 'bapo-page' ); ?>>
		<?php if ( ! $own_hero && ! is_front_page() ) : ?>
			<?php get_template_part( 'template-parts/page-header' ); ?>
		<?php endif; ?>

		<div class="entry-content bapo-content<?php echo $is_doc ? ' bapo-prose' : ''; ?> is-layout-constrained has-global-padding">
			<?php the_content(); ?>
		</div>

		<?php
		wp_link_pages(
			array(
				'before' => '<nav class="bapo-container bapo-pagelinks">',
				'after'  => '</nav>',
			)
		);
		?>
	</article>
	<?php
endwhile;

get_footer();
