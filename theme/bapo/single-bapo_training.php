<?php
/**
 * Единично обучение.
 *
 * @package bapo
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();
	$bapo_has_core = function_exists( 'bapo_core_render_training_card' );
	?>
	<article id="post-<?php the_ID(); ?>" <?php post_class( 'bapo-training-single' ); ?>>
		<?php
		get_template_part(
			'template-parts/page-header',
			null,
			array(
				'eyebrow' => __( 'Обучения БАПО', 'bapo' ),
				'title'   => get_the_title(),
				'lead'    => has_excerpt() ? get_the_excerpt() : '',
			)
		);
		?>
		<section class="bapo-section bapo-section--tight">
			<div class="bapo-container">
				<?php
				if ( $bapo_has_core ) {
					echo bapo_core_render_training_card( get_post(), 'full' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
				}
				?>
			</div>
		</section>
		<?php if ( trim( get_the_content() ) ) : ?>
			<div class="entry-content bapo-content bapo-prose is-layout-constrained has-global-padding">
				<?php the_content(); ?>
			</div>
		<?php endif; ?>
	</article>
	<?php
endwhile;

get_footer();
