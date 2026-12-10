<?php
/**
 * Футър.
 *
 * @package bapo
 */

defined( 'ABSPATH' ) || exit;
?>
</main>

<footer class="bapo-footer">
	<div class="bapo-footer__top">
		<div class="bapo-container bapo-footer__grid">
			<div class="bapo-footer__brand">
				<a class="bapo-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>">
					<?php
					$logo_id = (int) get_theme_mod( 'custom_logo' );
					if ( $logo_id ) {
						echo wp_get_attachment_image( $logo_id, 'medium', false, array( 'class' => 'bapo-brand__logo', 'alt' => '', 'loading' => 'lazy' ) );
					} else {
						echo '<span class="bapo-brand__text"><span class="bapo-brand__mark">БАПО</span></span>';
					}
					?>
				</a>
				<p class="bapo-footer__about"><?php echo esc_html( bapo_opt( 'bapo_footer_about' ) ); ?></p>
				<?php if ( bapo_opt( 'bapo_footer_member' ) ) : ?>
					<p class="bapo-footer__member"><?php echo esc_html( bapo_opt( 'bapo_footer_member' ) ); ?></p>
				<?php endif; ?>
			</div>

			<div class="bapo-footer__col">
				<h2 class="bapo-footer__title"><?php esc_html_e( 'Асоциацията', 'bapo' ); ?></h2>
				<?php
				bapo_footer_menu(
					'footer_assoc',
					array(
						'/za-bapo/'          => 'За БАПО',
						'/ustav/'            => 'Устав',
						'/etichen-kodeks/'   => 'Етичен кодекс',
						'/upravitelen-svet/' => 'Управителен съвет',
						'/chlenove/'         => 'Членове',
						'/chlenstvo-v-bapo/' => 'Членство в БАПО',
					)
				);
				?>
			</div>

			<div class="bapo-footer__col">
				<h2 class="bapo-footer__title"><?php esc_html_e( 'Дейност', 'bapo' ); ?></h2>
				<?php
				bapo_footer_menu(
					'footer_work',
					array(
						'/psihoonkologiya/'       => 'Психоонкология',
						'/obucheniya-bapo/'       => 'Обучения',
						'/za-paczienti-i-blizki/' => 'За пациенти и близки',
						'/za-lekari/'             => 'За лекари',
						'/konsultirane/'          => 'Консултиране',
						'/biblioteka/'            => 'Библиотека',
						'/novini/'                => 'Блог и новини',
					)
				);
				?>
			</div>

			<div class="bapo-footer__col bapo-footer__contact">
				<h2 class="bapo-footer__title"><?php esc_html_e( 'Контакт', 'bapo' ); ?></h2>
				<ul class="bapo-footer__links bapo-footer__links--icons" role="list">
					<?php if ( bapo_opt( 'bapo_address' ) ) : ?>
						<li>
							<?php echo bapo_icon( 'map-pin' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							<?php if ( bapo_opt( 'bapo_address_url' ) ) : ?>
								<a href="<?php echo esc_url( bapo_opt( 'bapo_address_url' ) ); ?>" target="_blank" rel="noopener"><?php echo esc_html( bapo_opt( 'bapo_address' ) ); ?></a>
							<?php else : ?>
								<span><?php echo esc_html( bapo_opt( 'bapo_address' ) ); ?></span>
							<?php endif; ?>
						</li>
					<?php endif; ?>
					<?php if ( bapo_opt( 'bapo_email' ) ) : ?>
						<li><?php echo bapo_icon( 'mail' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><a href="mailto:<?php echo esc_attr( antispambot( bapo_opt( 'bapo_email' ) ) ); ?>"><?php echo esc_html( antispambot( bapo_opt( 'bapo_email' ) ) ); ?></a></li>
					<?php endif; ?>
					<?php if ( bapo_opt( 'bapo_phone' ) ) : ?>
						<li><?php echo bapo_icon( 'phone' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', bapo_opt( 'bapo_phone' ) ) ); ?>"><?php echo esc_html( bapo_opt( 'bapo_phone' ) ); ?></a></li>
					<?php endif; ?>
					<?php if ( bapo_opt( 'bapo_hours' ) ) : ?>
						<li><?php echo bapo_icon( 'clock' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span><?php echo esc_html( bapo_opt( 'bapo_hours' ) ); ?></span></li>
					<?php endif; ?>
				</ul>
				<a class="wp-element-button bapo-btn" href="<?php echo esc_url( home_url( '/kontakt/' ) ); ?>"><?php esc_html_e( 'Свържете се с нас', 'bapo' ); ?></a>
			</div>
		</div>
	</div>

	<div class="bapo-footer__bottom">
		<div class="bapo-container bapo-footer__bar">
			<div class="bapo-footer__legal">
				<?php
				bapo_footer_menu(
					'footer_legal',
					array(
						'/politika-za-poveritelnost/' => 'Политика за поверителност',
						'/usloviya-za-polzvane/'      => 'Условия за ползване',
					)
				);
				?>
				<p class="bapo-footer__copy">&copy; <?php echo esc_html( wp_date( 'Y' ) ); ?> <?php esc_html_e( 'Българска асоциация по психоонкология. Всички права запазени.', 'bapo' ); ?></p>
			</div>
			<a class="bapo-credit" href="https://www.webvision-bg.com/" target="_blank" rel="noopener" aria-label="<?php esc_attr_e( 'Сайтът е изработен от WebVision (webvision-bg.com)', 'bapo' ); ?>">
				<span class="bapo-credit__label"><?php esc_html_e( 'Изработка на сайта:', 'bapo' ); ?></span>
				<img class="bapo-credit__logo" src="<?php echo esc_url( BAPO_THEME_URI . '/assets/img/webvision-logo-animated-on-dark.svg' ); ?>" alt="WebVision" width="125" height="40" loading="lazy" decoding="async">
			</a>
		</div>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
