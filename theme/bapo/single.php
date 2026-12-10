<?php
/**
 * Единична публикация (блог, новини, общи типове).
 *
 * @package bapo
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();
	$bapo_badge = function_exists( 'bapo_core_blog_type_label' ) ? bapo_core_blog_type_label( get_the_ID() ) : '';
	?>
	<article id="post-<?php the_ID(); ?>" <?php post_class( 'bapo-article' ); ?>>
		<header class="bapo-page-header bapo-article__header">
			<div class="bapo-container bapo-container--text">
				<?php bapo_breadcrumbs(); ?>
				<p class="bapo-article__meta">
					<?php if ( $bapo_badge ) : ?>
						<span class="bapo-badge"><?php echo esc_html( $bapo_badge ); ?></span>
					<?php endif; ?>
					<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo bapo_icon( 'calendar' ) . bapo_date(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></time>
				</p>
				<h1 class="bapo-page-header__title"><?php the_title(); ?></h1>
			</div>
		</header>

		<?php if ( has_post_thumbnail() ) : ?>
			<figure class="bapo-article__cover bapo-container bapo-container--wide">
				<?php the_post_thumbnail( 'bapo-wide', array( 'loading' => 'eager', 'fetchpriority' => 'high' ) ); ?>
			</figure>
		<?php endif; ?>

		<div class="entry-content bapo-content bapo-prose is-layout-constrained has-global-padding">
			<?php the_content(); ?>
		</div>

		<nav class="bapo-container bapo-container--text bapo-postnav" aria-label="<?php esc_attr_e( 'Други публикации', 'bapo' ); ?>">
			<?php
			$prev = get_previous_post();
			$next = get_next_post();
			if ( $prev ) {
				echo '<a class="bapo-postnav__link bapo-postnav__link--prev" href="' . esc_url( get_permalink( $prev ) ) . '">' . bapo_icon( 'arrow-left' ) . '<span><small>' . esc_html__( 'Предишна', 'bapo' ) . '</small>' . esc_html( get_the_title( $prev ) ) . '</span></a>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			}
			if ( $next ) {
				echo '<a class="bapo-postnav__link bapo-postnav__link--next" href="' . esc_url( get_permalink( $next ) ) . '"><span><small>' . esc_html__( 'Следваща', 'bapo' ) . '</small>' . esc_html( get_the_title( $next ) ) . '</span>' . bapo_icon( 'arrow-right' ) . '</a>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			}
			?>
		</nav>
	</article>

	<?php
	$related = new WP_Query(
		array(
			'post_type'           => get_post_type(),
			'posts_per_page'      => 3,
			'post__not_in'        => array( get_the_ID() ),
			'ignore_sticky_posts' => true,
			'no_found_rows'       => true,
		)
	);
	if ( $related->have_posts() ) :
		?>
		<section class="bapo-section bapo-section--lav" aria-labelledby="bapo-related-title">
			<div class="bapo-container">
				<h2 id="bapo-related-title" class="bapo-section__title"><?php esc_html_e( 'Още публикации', 'bapo' ); ?></h2>
				<div class="bapo-grid bapo-grid--3">
					<?php
					while ( $related->have_posts() ) :
						$related->the_post();
						get_template_part( 'template-parts/card', 'post' );
					endwhile;
					wp_reset_postdata();
					?>
				</div>
			</div>
		</section>
		<?php
	endif;
endwhile;

get_footer();
