<?php
/**
 * Карта за публикация (блог, новини, общи типове).
 *
 * @package bapo
 */

defined( 'ABSPATH' ) || exit;

$bapo_badge = function_exists( 'bapo_core_blog_type_label' ) ? bapo_core_blog_type_label( get_the_ID() ) : '';
?>
<article <?php post_class( 'bapo-postcard' ); ?>>
	<a class="bapo-postcard__media" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
		<?php
		if ( has_post_thumbnail() ) {
			the_post_thumbnail( 'bapo-card', array( 'loading' => 'lazy', 'alt' => '' ) );
		} else {
			echo '<span class="bapo-postcard__placeholder">' . bapo_icon( 'book' ) . '</span>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		}
		?>
	</a>
	<div class="bapo-postcard__body">
		<p class="bapo-postcard__meta">
			<?php if ( $bapo_badge ) : ?>
				<span class="bapo-badge"><?php echo esc_html( $bapo_badge ); ?></span>
			<?php endif; ?>
			<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo bapo_date(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></time>
		</p>
		<h3 class="bapo-postcard__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
		<p class="bapo-postcard__excerpt"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 22, '…' ) ); ?></p>
		<span class="bapo-postcard__more" aria-hidden="true"><?php esc_html_e( 'Прочетете', 'bapo' ); ?> <?php echo bapo_icon( 'arrow-right' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
	</div>
</article>
