<?php
/**
 * HTML на динамичните блокове (обучения, членове, публикации).
 *
 * @package bapo-core
 */

defined( 'ABSPATH' ) || exit;

/**
 * Иконa (ползва иконите на темата, ако има такива).
 *
 * @param string $name Име.
 * @return string
 */
function bapo_core_icon( $name ) {
	return function_exists( 'bapo_icon' ) ? bapo_icon( $name ) : '';
}

/**
 * Атрибути на обвивката — безопасно и извън рендер на блок (напр. от шорткод).
 *
 * @param array $extra Допълнителни атрибути.
 * @return string
 */
function bapo_core_wrapper_attrs( $extra = array() ) {
	if ( class_exists( 'WP_Block_Supports' ) && ! empty( WP_Block_Supports::$block_to_render ) ) {
		return get_block_wrapper_attributes( $extra );
	}
	$out = array();
	foreach ( $extra as $k => $v ) {
		$out[] = esc_attr( $k ) . '="' . esc_attr( $v ) . '"';
	}
	return implode( ' ', $out );
}

/* =========================================================================
 * Обучения
 * ====================================================================== */

/**
 * Карта на обучение.
 *
 * @param WP_Post $post    Обучение.
 * @param string  $variant full|compact.
 * @return string
 */
function bapo_core_render_training_card( $post, $variant = 'full' ) {
	$id       = $post->ID;
	$state    = bapo_core_training_state( $id );
	$is_past  = in_array( $state, array( 'running', 'past' ), true );
	$open     = ( 'open' === $state );
	$link     = get_permalink( $id );
	$program  = (string) get_post_meta( $id, 'bapo_program_url', true );
	$register = (string) get_post_meta( $id, 'bapo_register_url', true );
	$excerpt  = has_excerpt( $id ) ? get_the_excerpt( $id ) : wp_trim_words( wp_strip_all_tags( strip_shortcodes( $post->post_content ) ), 40, '…' );

	$badges = array(
		'open'     => array( 'Записването е отворено', 'bapo-badge--open' ),
		'upcoming' => array( 'Предстои', '' ),
		'running'  => array( 'Тече в момента', '' ),
		'past'     => array( 'Проведено', 'bapo-badge--past' ),
	);

	$rows   = array();
	$rows[] = array( $is_past ? 'Период' : 'Начало', bapo_core_training_dates_label( $id ), '' );

	$duration = (string) get_post_meta( $id, 'bapo_duration', true );
	$schedule = array_filter( array_map( 'trim', explode( "\n", (string) get_post_meta( $id, 'bapo_schedule', true ) ) ) );
	if ( $duration || $schedule ) {
		$val = esc_html( $duration );
		if ( $schedule && 'full' === $variant ) {
			$val .= '<ul class="bapo-meta-sublist">';
			foreach ( $schedule as $line ) {
				$val .= '<li>' . esc_html( $line ) . '</li>';
			}
			$val .= '</ul>';
		}
		$rows[] = array( 'Продължителност', $val, 'html' );
	}
	foreach ( array( 'bapo_format' => 'Формат', 'bapo_audience' => 'Целева група' ) as $key => $label ) {
		$v = (string) get_post_meta( $id, $key, true );
		if ( $v && ( 'full' === $variant || 'bapo_format' === $key ) ) {
			$rows[] = array( $label, $v, '' );
		}
	}
	if ( ! $is_past ) {
		$fee = (string) get_post_meta( $id, 'bapo_fee', true );
		if ( $fee && 'full' === $variant ) {
			$rows[] = array( 'Такса', $fee, '' );
		}
		$deadline = (string) get_post_meta( $id, 'bapo_deadline', true );
		if ( $deadline ) {
			$rows[] = array( 'Краен срок за записване', bapo_core_human_date( $deadline ), 'accent' );
		}
	}

	ob_start();
	?>
	<article class="bapo-training<?php echo $is_past ? ' bapo-training--past' : ''; ?><?php echo 'compact' === $variant ? ' bapo-training--compact' : ''; ?>">
		<div class="bapo-training__main">
			<div class="bapo-training__head">
				<span class="bapo-badge <?php echo esc_attr( $badges[ $state ][1] ); ?>"><?php echo esc_html( $badges[ $state ][0] ); ?></span>
			</div>
			<h3 class="bapo-training__title"><a href="<?php echo esc_url( $program ? $program : $link ); ?>"><?php echo esc_html( get_the_title( $id ) ); ?></a></h3>
			<?php if ( $excerpt && 'full' === $variant ) : ?>
				<p class="bapo-training__excerpt"><?php echo esc_html( $excerpt ); ?></p>
			<?php endif; ?>
			<div class="bapo-training__actions">
				<?php if ( $open && $register ) : ?>
					<a class="wp-element-button bapo-btn" href="<?php echo esc_url( $register ); ?>"><?php esc_html_e( 'Запиши се', 'bapo-core' ); ?></a>
				<?php endif; ?>
				<a class="wp-element-button bapo-btn<?php echo ( $open && $register ) ? ' is-style-outline' : ( $is_past ? ' is-style-outline' : '' ); ?>" href="<?php echo esc_url( $program ? $program : $link ); ?>"><?php echo esc_html( $is_past ? 'За обучението' : 'Виж програмата' ); ?></a>
			</div>
		</div>
		<dl class="bapo-meta-list">
			<?php foreach ( $rows as $row ) : ?>
				<div<?php echo 'accent' === $row[2] ? ' class="is-accent"' : ''; ?>>
					<dt><?php echo esc_html( $row[0] ); ?></dt>
					<dd><?php echo 'html' === $row[2] ? wp_kses_post( $row[1] ) : nl2br( esc_html( $row[1] ) ); ?></dd>
				</div>
			<?php endforeach; ?>
		</dl>
	</article>
	<?php
	return (string) ob_get_clean();
}

/**
 * Блок „БАПО: Обучения“.
 *
 * @param array $attrs Атрибути.
 * @return string
 */
function bapo_core_render_trainings_block( $attrs ) {
	$show    = isset( $attrs['show'] ) ? $attrs['show'] : 'upcoming';
	$count   = isset( $attrs['count'] ) ? (int) $attrs['count'] : -1;
	$variant = ! empty( $attrs['variant'] ) ? $attrs['variant'] : ( 'past' === $show ? 'compact' : 'full' );
	$empty   = isset( $attrs['emptyText'] ) && '' !== $attrs['emptyText'] ? $attrs['emptyText'] : ( 'past' === $show ? 'Все още няма проведени обучения.' : 'В момента няма обявени предстоящи обучения. Следете сайта или ни пишете на info@bapo.bg.' );

	$items = bapo_core_get_trainings( $show, $count );
	$wrap  = bapo_core_wrapper_attrs( array( 'class' => 'bapo-trainings' . ( 'compact' === $variant ? ' bapo-trainings--past-list' : '' ) ) );

	if ( ! $items ) {
		return '<div ' . $wrap . '><p class="bapo-empty">' . esc_html( $empty ) . '</p></div>';
	}
	$html = '';
	foreach ( $items as $p ) {
		$html .= bapo_core_render_training_card( $p, $variant );
	}
	return '<div ' . $wrap . '>' . $html . '</div>';
}

/* =========================================================================
 * Членове
 * ====================================================================== */

/**
 * Членове, сортирани: председател, зам.-председател, после по азбучен ред (без титлите).
 *
 * @param string $group all|board.
 * @param string $rank  Ключова дума в „position“ (напр. „Пълноправ“), по избор.
 * @return WP_Post[]
 */
function bapo_core_get_members( $group = 'all', $rank = '' ) {
	$posts = get_posts(
		array(
			'post_type'        => 'member',
			'post_status'      => 'publish',
			'posts_per_page'   => -1,
			'suppress_filters' => false,
		)
	);
	$posts = array_values(
		array_filter(
			$posts,
			function ( $p ) use ( $group, $rank ) {
				$d = bapo_core_member_data( $p->ID );
				if ( 'board' === $group && ! $d['is_board'] ) {
					return false;
				}
				if ( $rank && false === mb_stripos( $d['position'], $rank ) ) {
					return false;
				}
				return true;
			}
		)
	);

	$weight = function ( $p ) {
		$d    = bapo_core_member_data( $p->ID );
		$text = mb_strtolower( $d['board_position'] . ' ' . $d['position'] );
		if ( false !== mb_strpos( $text, 'зам' ) ) {
			return 1;
		}
		if ( false !== mb_strpos( $text, 'председател' ) ) {
			return 0;
		}
		return 2;
	};

	usort(
		$posts,
		function ( $a, $b ) use ( $weight ) {
			$wa = $weight( $a );
			$wb = $weight( $b );
			if ( $wa !== $wb ) {
				return $wa - $wb;
			}
			$coll = class_exists( 'Collator' ) ? new Collator( 'bg_BG' ) : null;
			$na   = bapo_core_strip_titles( $a->post_title );
			$nb   = bapo_core_strip_titles( $b->post_title );
			return $coll ? $coll->compare( $na, $nb ) : strcmp( $na, $nb );
		}
	);
	return $posts;
}

/**
 * Карта на член.
 *
 * @param WP_Post $p     Член.
 * @param bool    $board Показва длъжността в УС.
 * @return string
 */
function bapo_core_render_member_card( $p, $board = false ) {
	$d     = bapo_core_member_data( $p->ID );
	$photo = has_post_thumbnail( $p->ID )
		? get_the_post_thumbnail( $p->ID, 'bapo-portrait', array( 'loading' => 'lazy', 'alt' => '' ) )
		: '<span class="bapo-member-card__initials" aria-hidden="true">' . esc_html( bapo_core_initials( $p->post_title ) ) . '</span>';
	$role = $board ? ( $d['board_position'] ? $d['board_position'] : $d['position'] ) : $d['position'];

	return '<article class="bapo-member-card">'
		. '<div class="bapo-member-card__photo">' . $photo . '</div>'
		. '<h3 class="bapo-member-card__name"><a href="' . esc_url( get_permalink( $p ) ) . '">' . esc_html( get_the_title( $p ) ) . '</a></h3>'
		. ( $role ? '<p class="bapo-member-card__role">' . esc_html( $role ) . '</p>' : '' )
		. '</article>';
}

/**
 * Блок „БАПО: Членове“.
 *
 * @param array $attrs Атрибути.
 * @return string
 */
function bapo_core_render_members_block( $attrs ) {
	$group   = isset( $attrs['group'] ) ? $attrs['group'] : 'all';
	$rank    = isset( $attrs['rank'] ) ? trim( (string) $attrs['rank'] ) : '';
	$columns = isset( $attrs['columns'] ) ? max( 2, min( 5, (int) $attrs['columns'] ) ) : 4;

	$items = bapo_core_get_members( $group, $rank );
	$wrap  = bapo_core_wrapper_attrs( array( 'class' => 'bapo-grid bapo-grid--' . ( $columns >= 4 ? '4' : $columns ) ) );
	if ( ! $items ) {
		return '<div ' . bapo_core_wrapper_attrs() . '><p class="bapo-empty">Няма добавени членове.</p></div>';
	}
	$html = '';
	foreach ( $items as $p ) {
		$html .= bapo_core_render_member_card( $p, 'board' === $group );
	}
	return '<div ' . $wrap . '>' . $html . '</div>';
}

/* =========================================================================
 * Публикации (CPT „blog“ на JetEngine)
 * ====================================================================== */

/**
 * Блок „БАПО: Публикации“.
 *
 * @param array $attrs Атрибути.
 * @return string
 */
function bapo_core_render_posts_block( $attrs ) {
	$type       = isset( $attrs['type'] ) ? sanitize_key( $attrs['type'] ) : '';
	$count      = isset( $attrs['count'] ) ? max( 1, (int) $attrs['count'] ) : 3;
	$pagination = ! empty( $attrs['pagination'] );
	$post_type  = post_type_exists( 'blog' ) ? 'blog' : 'post';

	$ids = get_posts(
		array(
			'post_type'        => $post_type,
			'post_status'      => 'publish',
			'posts_per_page'   => -1,
			'fields'           => 'ids',
			'orderby'          => 'date',
			'order'            => 'DESC',
			'suppress_filters' => false,
		)
	);
	if ( $type && 'blog' === $post_type ) {
		$ids = array_values(
			array_filter(
				$ids,
				function ( $id ) use ( $type ) {
					return in_array( $type, bapo_core_blog_post_types_of( $id ), true );
				}
			)
		);
	}

	$page  = $pagination ? max( 1, isset( $_GET['str'] ) ? (int) $_GET['str'] : 1 ) : 1; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	$total = (int) ceil( count( $ids ) / $count );
	$slice = array_slice( $ids, ( $page - 1 ) * $count, $count );

	$wrap = bapo_core_wrapper_attrs( array( 'class' => 'bapo-posts' ) );
	if ( ! $slice ) {
		return '<div ' . $wrap . '><p class="bapo-empty">Все още няма публикации в този раздел.</p></div>';
	}

	global $post;
	$saved = $post;
	ob_start();
	echo '<div class="bapo-grid bapo-grid--3">';
	foreach ( $slice as $id ) {
		$post = get_post( $id ); // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited
		setup_postdata( $post );
		if ( locate_template( 'template-parts/card-post.php' ) ) {
			get_template_part( 'template-parts/card', 'post' );
		} else {
			echo '<article><h3><a href="' . esc_url( get_permalink() ) . '">' . esc_html( get_the_title() ) . '</a></h3></article>';
		}
	}
	echo '</div>';
	$post = $saved; // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited
	if ( $post ) {
		setup_postdata( $post );
	} else {
		wp_reset_postdata();
	}

	if ( $pagination && $total > 1 ) {
		echo '<nav class="navigation pagination" aria-label="Страници"><div class="nav-links">';
		for ( $i = 1; $i <= $total; $i++ ) {
			$url = $i > 1 ? add_query_arg( 'str', $i ) : remove_query_arg( 'str' );
			if ( $i === $page ) {
				echo '<span aria-current="page" class="page-numbers current">' . (int) $i . '</span>';
			} else {
				echo '<a class="page-numbers" href="' . esc_url( $url ) . '">' . (int) $i . '</a>';
			}
		}
		echo '</div></nav>';
	}

	return '<div ' . $wrap . '>' . ob_get_clean() . '</div>';
}
