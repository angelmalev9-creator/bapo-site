<?php
/**
 * Тип съдържание „Обучение“.
 *
 * Всяко обучение има дати. Блокът „БАПО: Обучения“ показва в „Предстоящи“ тези,
 * които още не са приключили, а в „Минали“ — приключилите. Никакво ръчно местене.
 *
 * @package bapo-core
 */

defined( 'ABSPATH' ) || exit;

/**
 * Полета на обучението: ключ => [етикет, тип, помощен текст].
 *
 * @return array
 */
function bapo_core_training_fields() {
	return array(
		'bapo_start'        => array( 'Начална дата', 'date', 'Първият ден на обучението.' ),
		'bapo_end'          => array( 'Крайна дата', 'date', 'Последният ден. След нея обучението автоматично отива в „Минали“. Ако е празно, се ползва началната дата.' ),
		'bapo_dates_text'   => array( 'Дати (текст за показване)', 'text', 'По избор, напр. „27–28 февруари 2027“. Ако е празно, се показва началната дата.' ),
		'bapo_deadline'     => array( 'Краен срок за записване', 'date', 'След тази дата бутонът „Запиши се“ се скрива.' ),
		'bapo_format'       => array( 'Формат', 'text', 'Напр. „Присъствено, гр. София“.' ),
		'bapo_duration'     => array( 'Продължителност', 'text', 'Напр. „3 месеца — 1 уикенд месечно“.' ),
		'bapo_schedule'     => array( 'График (по един ред на модул)', 'textarea', 'Всеки ред става точка в списък.' ),
		'bapo_audience'     => array( 'Целева група', 'textarea', '' ),
		'bapo_fee'          => array( 'Такса', 'textarea', '' ),
		'bapo_program_url'  => array( 'Линк към програмата', 'url', 'Страница с подробната програма (по избор). Ако е празно, се ползва страницата на обучението.' ),
		'bapo_register_url' => array( 'Линк за записване', 'url', 'Формуляр или страница за записване.' ),
	);
}

/**
 * Регистрация на типа.
 */
function bapo_core_register_training_cpt() {
	register_post_type(
		'bapo_training',
		array(
			'labels'        => array(
				'name'               => 'Обучения',
				'singular_name'      => 'Обучение',
				'add_new'            => 'Добави обучение',
				'add_new_item'       => 'Ново обучение',
				'edit_item'          => 'Редактирай обучение',
				'new_item'           => 'Ново обучение',
				'view_item'          => 'Виж обучението',
				'search_items'       => 'Търси обучения',
				'not_found'          => 'Няма обучения',
				'not_found_in_trash' => 'Няма обучения в кошчето',
				'all_items'          => 'Всички обучения',
				'menu_name'          => 'Обучения',
			),
			'public'        => true,
			'show_in_rest'  => true,
			'menu_icon'     => 'dashicons-welcome-learn-more',
			'menu_position' => 21,
			'has_archive'   => false,
			'rewrite'       => array( 'slug' => 'obuchenie', 'with_front' => false ),
			'supports'      => array( 'title', 'editor', 'excerpt', 'thumbnail', 'revisions', 'custom-fields' ),
			'template'      => array(
				array( 'core/paragraph', array( 'placeholder' => 'Описание на обучението, програма, лектори…' ) ),
			),
		)
	);

	foreach ( bapo_core_training_fields() as $key => $field ) {
		register_post_meta(
			'bapo_training',
			$key,
			array(
				'type'              => 'string',
				'single'            => true,
				'show_in_rest'      => true,
				'sanitize_callback' => 'url' === $field[1] ? 'esc_url_raw' : ( 'textarea' === $field[1] ? 'sanitize_textarea_field' : 'sanitize_text_field' ),
				'auth_callback'     => function () {
					return current_user_can( 'edit_posts' );
				},
			)
		);
	}
}
add_action( 'init', 'bapo_core_register_training_cpt' );

/**
 * Метабокс с полетата.
 */
add_action(
	'add_meta_boxes_bapo_training',
	function () {
		add_meta_box( 'bapo_training_details', 'Данни за обучението', 'bapo_core_training_metabox', 'bapo_training', 'normal', 'high' );
	}
);

/**
 * HTML на метабокса.
 *
 * @param WP_Post $post Обучение.
 */
function bapo_core_training_metabox( $post ) {
	wp_nonce_field( 'bapo_training_save', 'bapo_training_nonce' );
	echo '<style>.bapo-mb{display:grid;gap:14px;grid-template-columns:repeat(auto-fill,minmax(260px,1fr))}.bapo-mb p{margin:0}.bapo-mb label{display:block;font-weight:600;margin-bottom:4px}.bapo-mb input,.bapo-mb textarea{width:100%}.bapo-mb .desc{color:#646970;font-size:12px;margin-top:3px}.bapo-mb .wide{grid-column:1/-1}</style>';
	echo '<div class="bapo-mb">';
	foreach ( bapo_core_training_fields() as $key => $field ) {
		$value = get_post_meta( $post->ID, $key, true );
		$wide  = in_array( $field[1], array( 'textarea', 'url' ), true ) ? ' class="wide"' : '';
		echo '<p' . $wide . '><label for="' . esc_attr( $key ) . '">' . esc_html( $field[0] ) . '</label>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		if ( 'textarea' === $field[1] ) {
			echo '<textarea id="' . esc_attr( $key ) . '" name="' . esc_attr( $key ) . '" rows="3">' . esc_textarea( $value ) . '</textarea>';
		} else {
			echo '<input type="' . esc_attr( $field[1] ) . '" id="' . esc_attr( $key ) . '" name="' . esc_attr( $key ) . '" value="' . esc_attr( $value ) . '">';
		}
		if ( $field[2] ) {
			echo '<span class="desc">' . esc_html( $field[2] ) . '</span>';
		}
		echo '</p>';
	}
	echo '</div>';
}

add_action(
	'save_post_bapo_training',
	function ( $post_id ) {
		if ( ! isset( $_POST['bapo_training_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['bapo_training_nonce'] ) ), 'bapo_training_save' ) ) {
			return;
		}
		if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}
		foreach ( bapo_core_training_fields() as $key => $field ) {
			if ( ! isset( $_POST[ $key ] ) ) {
				continue;
			}
			$raw = wp_unslash( $_POST[ $key ] ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
			if ( 'url' === $field[1] ) {
				$val = esc_url_raw( $raw );
			} elseif ( 'textarea' === $field[1] ) {
				$val = sanitize_textarea_field( $raw );
			} elseif ( 'date' === $field[1] ) {
				$val = preg_match( '/^\d{4}-\d{2}-\d{2}$/', $raw ) ? $raw : '';
			} else {
				$val = sanitize_text_field( $raw );
			}
			if ( '' === $val ) {
				delete_post_meta( $post_id, $key );
			} else {
				update_post_meta( $post_id, $key, $val );
			}
		}
	}
);

/**
 * Колони в списъка с обучения.
 */
add_filter(
	'manage_bapo_training_posts_columns',
	function ( $cols ) {
		$new = array();
		foreach ( $cols as $k => $v ) {
			$new[ $k ] = $v;
			if ( 'title' === $k ) {
				$new['bapo_when']   = 'Дати';
				$new['bapo_status'] = 'Статус';
			}
		}
		unset( $new['date'] );
		return $new;
	}
);
add_action(
	'manage_bapo_training_posts_custom_column',
	function ( $col, $post_id ) {
		if ( 'bapo_when' === $col ) {
			echo esc_html( bapo_core_training_dates_label( $post_id ) );
		}
		if ( 'bapo_status' === $col ) {
			$state = bapo_core_training_state( $post_id );
			$map   = array(
				'open'     => 'Предстои — записването е отворено',
				'upcoming' => 'Предстои — записването е приключило',
				'running'  => 'Тече в момента',
				'past'     => 'Минало',
			);
			echo esc_html( isset( $map[ $state ] ) ? $map[ $state ] : '' );
		}
	},
	10,
	2
);

/**
 * Състояние на обучението спрямо днешната дата.
 *
 * @param int $post_id ID.
 * @return string open|upcoming|running|past
 */
function bapo_core_training_state( $post_id ) {
	$today    = bapo_core_today();
	$start    = (string) get_post_meta( $post_id, 'bapo_start', true );
	$end      = (string) get_post_meta( $post_id, 'bapo_end', true );
	$deadline = (string) get_post_meta( $post_id, 'bapo_deadline', true );
	$end      = $end ? $end : $start;

	if ( $end && $end < $today ) {
		return 'past';
	}
	if ( $start && $start <= $today ) {
		return 'running';
	}
	if ( ! $deadline || $deadline >= $today ) {
		return 'open';
	}
	return 'upcoming';
}

/**
 * Дали записването е отворено.
 *
 * @param int $post_id ID.
 * @return bool
 */
function bapo_core_training_registration_open( $post_id ) {
	return 'open' === bapo_core_training_state( $post_id );
}

/**
 * Текст за датите.
 *
 * @param int $post_id ID.
 * @return string
 */
function bapo_core_training_dates_label( $post_id ) {
	$text = (string) get_post_meta( $post_id, 'bapo_dates_text', true );
	if ( $text ) {
		return $text;
	}
	$start = (string) get_post_meta( $post_id, 'bapo_start', true );
	$end   = (string) get_post_meta( $post_id, 'bapo_end', true );
	if ( $start && $end && $end !== $start ) {
		return bapo_core_human_date( $start ) . ' – ' . bapo_core_human_date( $end );
	}
	return bapo_core_human_date( $start );
}

/**
 * Обучения по състояние.
 *
 * @param string $show  upcoming|past|all.
 * @param int    $count Брой (-1 = всички).
 * @return WP_Post[]
 */
function bapo_core_get_trainings( $show = 'upcoming', $count = -1 ) {
	$posts = get_posts(
		array(
			'post_type'        => 'bapo_training',
			'post_status'      => 'publish',
			'posts_per_page'   => -1,
			'suppress_filters' => false,
		)
	);

	$posts = array_values(
		array_filter(
			$posts,
			function ( $p ) use ( $show ) {
				// „Предстоящи“ = още незапочнали. Започналите (вкл. текущите) са в „Минали/проведени“.
				$past = in_array( bapo_core_training_state( $p->ID ), array( 'running', 'past' ), true );
				if ( 'upcoming' === $show ) {
					return ! $past;
				}
				if ( 'past' === $show ) {
					return $past;
				}
				return true;
			}
		)
	);

	usort(
		$posts,
		function ( $a, $b ) use ( $show ) {
			$sa = (string) get_post_meta( $a->ID, 'bapo_start', true );
			$sb = (string) get_post_meta( $b->ID, 'bapo_start', true );
			// Предстоящите — най-близкото първо; миналите — най-новото първо.
			return 'past' === $show ? strcmp( $sb, $sa ) : strcmp( $sa, $sb );
		}
	);

	return $count > 0 ? array_slice( $posts, 0, $count ) : $posts;
}

/**
 * Breadcrumb на темата: „Обучения“ води към страницата „Обучения БАПО“.
 */
add_filter(
	'bapo_breadcrumb_archive',
	function ( $url, $type ) {
		$map = array(
			'bapo_training'  => '/obucheniya-bapo/',
			'member'         => '/chlenove/',
			'blog'           => '/novini/',
			'bapo_resource'  => '/biblioteka/',
		);
		return isset( $map[ $type ] ) ? home_url( $map[ $type ] ) : $url;
	},
	10,
	2
);
add_filter(
	'bapo_breadcrumb_archive_label',
	function ( $label, $type ) {
		$map = array(
			'bapo_training' => 'Обучения',
			'member'        => 'Членове',
			'blog'          => 'Блог и новини',
			'bapo_resource' => 'Библиотека',
		);
		return isset( $map[ $type ] ) ? $map[ $type ] : $label;
	},
	10,
	2
);
