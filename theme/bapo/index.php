<?php
/**
 * Резервен шаблон: списък с публикации.
 *
 * @package bapo
 */

defined( 'ABSPATH' ) || exit;

get_header();

$bapo_title = is_home() ? single_post_title( '', false ) : wp_strip_all_tags( get_the_archive_title() );
if ( is_search() ) {
	/* translators: %s: търсен текст. */
	$bapo_title = sprintf( __( 'Резултати за „%s“', 'bapo' ), get_search_query() );
}
get_template_part(
	'template-parts/page-header',
	null,
	array(
		'title' => $bapo_title ? $bapo_title : __( 'Публикации', 'bapo' ),
		'lead'  => is_archive() ? wp_strip_all_tags( get_the_archive_description() ) : '',
	)
);
?>
<section class="bapo-section">
	<div class="bapo-container">
		<?php if ( have_posts() ) : ?>
			<div class="bapo-grid bapo-grid--3">
				<?php
				while ( have_posts() ) :
					the_post();
					get_template_part( 'template-parts/card', 'post' );
				endwhile;
				?>
			</div>
			<?php
			the_posts_pagination(
				array(
					'class'     => 'bapo-pagination',
					'prev_text' => bapo_icon( 'arrow-left' ) . '<span class="screen-reader-text">' . __( 'Предишна', 'bapo' ) . '</span>',
					'next_text' => '<span class="screen-reader-text">' . __( 'Следваща', 'bapo' ) . '</span>' . bapo_icon( 'arrow-right' ),
				)
			);
			?>
		<?php else : ?>
			<div class="bapo-empty">
				<p><?php esc_html_e( 'Няма намерени резултати.', 'bapo' ); ?></p>
				<?php get_search_form(); ?>
			</div>
		<?php endif; ?>
	</div>
</section>
<?php
get_footer();
