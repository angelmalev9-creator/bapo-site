<?php
/**
 * Профил на член.
 *
 * @package bapo
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();
	$m = function_exists( 'bapo_core_member_data' ) ? bapo_core_member_data( get_the_ID() ) : array();
	?>
	<article id="post-<?php the_ID(); ?>" <?php post_class( 'bapo-member' ); ?>>
		<header class="bapo-page-header">
			<div class="bapo-container">
				<?php bapo_breadcrumbs(); ?>
			</div>
		</header>
		<div class="bapo-section bapo-section--tight">
			<div class="bapo-container bapo-member__grid">
				<figure class="bapo-member__photo">
					<?php
					if ( has_post_thumbnail() ) {
						the_post_thumbnail( 'bapo-portrait', array( 'loading' => 'eager', 'alt' => get_the_title() ) );
					} else {
						echo '<span class="bapo-member__initials" aria-hidden="true">' . esc_html( function_exists( 'bapo_core_initials' ) ? bapo_core_initials( get_the_title() ) : '' ) . '</span>';
					}
					?>
				</figure>
				<div class="bapo-member__body">
					<?php if ( ! empty( $m['board_position'] ) ) : ?>
						<p class="bapo-eyebrow"><?php echo esc_html( $m['board_position'] ); ?></p>
					<?php endif; ?>
					<h1 class="bapo-member__name"><?php the_title(); ?></h1>
					<?php if ( ! empty( $m['position'] ) ) : ?>
						<p class="bapo-member__role"><?php echo esc_html( $m['position'] ); ?></p>
					<?php endif; ?>

					<?php if ( ! empty( $m['email'] ) || ! empty( $m['facebook'] ) || ! empty( $m['linkedin'] ) ) : ?>
						<ul class="bapo-member__links" role="list">
							<?php if ( ! empty( $m['email'] ) ) : ?>
								<li><a href="mailto:<?php echo esc_attr( antispambot( $m['email'] ) ); ?>"><?php echo bapo_icon( 'mail' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span><?php echo esc_html( antispambot( $m['email'] ) ); ?></span></a></li>
							<?php endif; ?>
							<?php if ( ! empty( $m['facebook'] ) ) : ?>
								<li><a href="<?php echo esc_url( $m['facebook'] ); ?>" target="_blank" rel="noopener"><?php echo bapo_icon( 'facebook' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span>Facebook</span></a></li>
							<?php endif; ?>
							<?php if ( ! empty( $m['linkedin'] ) ) : ?>
								<li><a href="<?php echo esc_url( $m['linkedin'] ); ?>" target="_blank" rel="noopener"><?php echo bapo_icon( 'linkedin' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span>LinkedIn</span></a></li>
							<?php endif; ?>
						</ul>
					<?php endif; ?>

					<div class="entry-content bapo-prose">
						<?php the_content(); ?>
					</div>

					<p><a class="bapo-textlink" href="<?php echo esc_url( home_url( '/chlenove/' ) ); ?>"><?php echo bapo_icon( 'arrow-left' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> <?php esc_html_e( 'Всички членове', 'bapo' ); ?></a></p>
				</div>
			</div>
		</div>
	</article>
	<?php
endwhile;

get_footer();
