<?php
/**
 * Хедър.
 *
 * @package bapo
 */

defined( 'ABSPATH' ) || exit;
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="theme-color" content="#4A2C68">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="bapo-skip" href="#bapo-main"><?php esc_html_e( 'Към съдържанието', 'bapo' ); ?></a>

<header class="bapo-header" data-bapo-header>
	<div class="bapo-header__inner bapo-container">
		<a class="bapo-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home" aria-label="<?php echo esc_attr( get_bloginfo( 'name' ) . ' — ' . __( 'начало', 'bapo' ) ); ?>">
			<?php
			$logo_id = (int) get_theme_mod( 'custom_logo' );
			if ( $logo_id ) {
				echo wp_get_attachment_image(
					$logo_id,
					'medium',
					false,
					array(
						'class'         => 'bapo-brand__logo',
						'alt'           => get_bloginfo( 'name' ),
						'loading'       => 'eager',
						'fetchpriority' => 'high',
					)
				);
			} else {
				echo '<span class="bapo-brand__text"><span class="bapo-brand__mark">БАПО</span><span class="bapo-brand__name">' . esc_html__( 'Българска асоциация по психоонкология', 'bapo' ) . '</span></span>';
			}
			?>
		</a>

		<nav class="bapo-nav" id="bapo-nav" aria-label="<?php esc_attr_e( 'Основна навигация', 'bapo' ); ?>" data-bapo-nav>
			<div class="bapo-nav__panel">
				<?php
				if ( has_nav_menu( 'primary' ) ) {
					wp_nav_menu(
						array(
							'theme_location' => 'primary',
							'container'      => false,
							'menu_class'     => 'bapo-nav__list',
							'items_wrap'     => '<ul class="%2$s" role="list">%3$s</ul>',
							'depth'          => 2,
							'walker'         => new Bapo_Nav_Walker(),
						)
					);
				} else {
					bapo_primary_menu_fallback();
				}
				?>
				<div class="bapo-nav__extra">
					<a class="wp-element-button bapo-btn" href="<?php echo esc_url( home_url( bapo_opt( 'bapo_header_cta_url' ) ) ); ?>"><?php echo esc_html( bapo_opt( 'bapo_header_cta' ) ); ?></a>
				</div>
			</div>
		</nav>

		<div class="bapo-header__actions">
			<?php if ( class_exists( 'WooCommerce' ) || get_page_by_path( 'my-account' ) ) : ?>
				<a class="bapo-iconbtn" href="<?php echo esc_url( home_url( '/my-account/' ) ); ?>">
					<?php echo bapo_icon( 'user' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<span class="screen-reader-text"><?php echo is_user_logged_in() ? esc_html__( 'Моят профил', 'bapo' ) : esc_html__( 'Вход', 'bapo' ); ?></span>
				</a>
			<?php endif; ?>
			<a class="wp-element-button bapo-btn bapo-header__cta" href="<?php echo esc_url( home_url( bapo_opt( 'bapo_header_cta_url' ) ) ); ?>"><?php echo esc_html( bapo_opt( 'bapo_header_cta' ) ); ?></a>
			<button class="bapo-iconbtn bapo-menu-toggle" type="button" aria-expanded="false" aria-controls="bapo-nav" data-bapo-menu-toggle>
				<span class="bapo-menu-toggle__open"><?php echo bapo_icon( 'menu' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
				<span class="bapo-menu-toggle__close"><?php echo bapo_icon( 'x' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
				<span class="screen-reader-text"><?php esc_html_e( 'Меню', 'bapo' ); ?></span>
			</button>
		</div>
	</div>
</header>

<main id="bapo-main" class="bapo-main" tabindex="-1">
