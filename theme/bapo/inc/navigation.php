<?php
/**
 * Навигация: достъпно падащо меню (бутон за подменю с aria-expanded) и резервни менюта.
 *
 * @package bapo
 */

defined( 'ABSPATH' ) || exit;

/**
 * Walker за основното меню.
 * - Пунктите с подменю получават отделен бутон за отваряне (работи с клавиатура и тъч).
 * - Пункт с линк "#" се показва като бутон (напр. „Блог“), не като мъртъв линк.
 */
class Bapo_Nav_Walker extends Walker_Nav_Menu {

	/**
	 * Начало на подменю.
	 *
	 * @param string   $output Изход.
	 * @param int      $depth  Дълбочина.
	 * @param stdClass $args   Аргументи.
	 */
	public function start_lvl( &$output, $depth = 0, $args = null ) {
		$output .= '<ul class="bapo-nav__sub" role="list">';
	}

	/**
	 * Край на подменю.
	 *
	 * @param string   $output Изход.
	 * @param int      $depth  Дълбочина.
	 * @param stdClass $args   Аргументи.
	 */
	public function end_lvl( &$output, $depth = 0, $args = null ) {
		$output .= '</ul>';
	}

	/**
	 * Начало на елемент.
	 *
	 * @param string   $output            Изход.
	 * @param WP_Post  $data_object       Елемент.
	 * @param int      $depth             Дълбочина.
	 * @param stdClass $args              Аргументи.
	 * @param int      $current_object_id ID.
	 */
	public function start_el( &$output, $data_object, $depth = 0, $args = null, $current_object_id = 0 ) {
		$item         = $data_object;
		$classes      = empty( $item->classes ) ? array() : (array) $item->classes;
		$has_children = in_array( 'menu-item-has-children', $classes, true );
		$is_current   = (bool) array_intersect( $classes, array( 'current-menu-item', 'current-menu-ancestor', 'current-menu-parent', 'current_page_item', 'current_page_ancestor' ) );

		$li_classes = array( 'bapo-nav__item' );
		if ( $has_children ) {
			$li_classes[] = 'has-sub';
		}
		if ( $is_current ) {
			$li_classes[] = 'is-current';
		}

		$output .= '<li class="' . esc_attr( implode( ' ', $li_classes ) ) . '">';

		$title    = apply_filters( 'the_title', $item->title, $item->ID );
		$url      = trim( (string) $item->url );
		$is_dummy = ( '' === $url || '#' === $url );
		$sub_id   = 'bapo-sub-' . $item->ID;

		if ( $is_dummy && $has_children ) {
			// Родител без страница → целият ред е бутон.
			$output .= '<button type="button" class="bapo-nav__link bapo-nav__toggle-only" aria-expanded="false" aria-controls="' . esc_attr( $sub_id ) . '">';
			$output .= '<span>' . esc_html( $title ) . '</span>' . bapo_icon( 'chevron-down', 'bapo-nav__chev' );
			$output .= '</button>';
		} else {
			$aria   = in_array( 'current-menu-item', $classes, true ) ? ' aria-current="page"' : '';
			$target = ! empty( $item->target ) ? ' target="' . esc_attr( $item->target ) . '" rel="noopener"' : '';
			$output .= '<a class="bapo-nav__link" href="' . esc_url( $url ) . '"' . $aria . $target . '>' . esc_html( $title ) . '</a>';
			if ( $has_children ) {
				/* translators: %s: име на меню. */
				$label   = sprintf( __( 'Отвори подменю „%s“', 'bapo' ), $title );
				$output .= '<button type="button" class="bapo-nav__toggle" aria-expanded="false" aria-controls="' . esc_attr( $sub_id ) . '" aria-label="' . esc_attr( $label ) . '">' . bapo_icon( 'chevron-down', 'bapo-nav__chev' ) . '</button>';
			}
		}

		if ( $has_children ) {
			// Подменюто идва веднага след това — подаваме id чрез временен маркер.
			$output .= '<!--bapo-sub-id:' . esc_attr( $sub_id ) . '-->';
		}
	}

	/**
	 * Край на елемент.
	 *
	 * @param string   $output      Изход.
	 * @param WP_Post  $data_object Елемент.
	 * @param int      $depth       Дълбочина.
	 * @param stdClass $args        Аргументи.
	 */
	public function end_el( &$output, $data_object, $depth = 0, $args = null ) {
		$output .= '</li>';
	}
}

/**
 * Поставя id-тата на подменютата (за aria-controls).
 */
add_filter(
	'wp_nav_menu_items',
	function ( $items, $args ) {
		if ( empty( $args->walker ) || ! ( $args->walker instanceof Bapo_Nav_Walker ) ) {
			return $items;
		}
		return preg_replace( '/<!--bapo-sub-id:([a-z0-9\-]+)--><ul class="bapo-nav__sub"/', '<ul id="$1" class="bapo-nav__sub"', $items );
	},
	10,
	2
);

/**
 * Резервно основно меню, ако в админа не е избрано меню за „Основно меню“.
 */
function bapo_primary_menu_fallback() {
	$links = array(
		'/'                       => 'Начало',
		'/za-bapo/'               => 'За БАПО',
		'/psihoonkologiya/'       => 'Психоонкология',
		'/obucheniya-bapo/'       => 'Обучения',
		'/za-paczienti-i-blizki/' => 'За пациенти и близки',
		'/novini/'                => 'Блог',
		'/kontakt/'               => 'Контакт',
	);
	echo '<ul class="bapo-nav__list" role="list">';
	foreach ( $links as $href => $label ) {
		echo '<li class="bapo-nav__item"><a class="bapo-nav__link" href="' . esc_url( home_url( $href ) ) . '">' . esc_html( $label ) . '</a></li>';
	}
	echo '</ul>';
}

/**
 * Меню във футъра с резервни линкове.
 *
 * @param string $location Локация.
 * @param array  $fallback href => label.
 */
function bapo_footer_menu( $location, array $fallback ) {
	if ( has_nav_menu( $location ) ) {
		wp_nav_menu(
			array(
				'theme_location' => $location,
				'container'      => false,
				'menu_class'     => 'bapo-footer__links',
				'depth'          => 1,
				'items_wrap'     => '<ul class="%2$s" role="list">%3$s</ul>',
			)
		);
		return;
	}
	echo '<ul class="bapo-footer__links" role="list">';
	foreach ( $fallback as $href => $label ) {
		echo '<li><a href="' . esc_url( home_url( $href ) ) . '">' . esc_html( $label ) . '</a></li>';
	}
	echo '</ul>';
}
