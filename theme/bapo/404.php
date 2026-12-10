<?php
/**
 * 404.
 *
 * @package bapo
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<section class="bapo-section bapo-404">
	<div class="bapo-container bapo-container--text">
		<p class="bapo-eyebrow"><?php esc_html_e( 'Грешка 404', 'bapo' ); ?></p>
		<h1><?php esc_html_e( 'Страницата не е намерена', 'bapo' ); ?></h1>
		<p class="bapo-lead"><?php esc_html_e( 'Възможно е адресът да е променен. Опитайте търсене или се върнете в началото.', 'bapo' ); ?></p>
		<?php get_search_form(); ?>
		<p class="bapo-404__actions">
			<a class="wp-element-button bapo-btn" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Към началото', 'bapo' ); ?></a>
			<a class="wp-element-button bapo-btn is-style-outline" href="<?php echo esc_url( home_url( '/kontakt/' ) ); ?>"><?php esc_html_e( 'Контакт', 'bapo' ); ?></a>
		</p>
	</div>
</section>
<?php
get_footer();
