<?php
/**
 * Помощни функции: типове публикации в блога (JetEngine), данни за членове, дати.
 *
 * @package bapo-core
 */

defined( 'ABSPATH' ) || exit;

/**
 * Видове публикации в блога — ключовете на JetEngine полето „vid-blog-statiia“.
 *
 * @return array slug => [етикет, страница-списък]
 */
function bapo_core_blog_types() {
	return apply_filters(
		'bapo_core_blog_types',
		array(
			'news'          => array( 'Новини', '/novini/' ),
			'announcements' => array( 'Обявления', '/obyavleniya/' ),
			'publications'  => array( 'Публикации', '/publikaczii/' ),
			'articles'      => array( 'Статии', '/statii/' ),
			'events'        => array( 'Събития', '/sbitiya/' ),
		)
	);
}

/**
 * Видовете (slug-ове), отметнати за дадена публикация.
 * Поддържа и двата формата, в които JetEngine пази отметки:
 * ['news' => 'true', 'events' => 'false'] и ['news', 'events'].
 *
 * @param int $post_id ID.
 * @return string[]
 */
function bapo_core_blog_post_types_of( $post_id ) {
	$raw = get_post_meta( $post_id, 'vid-blog-statiia', true );
	if ( empty( $raw ) ) {
		return array();
	}
	if ( is_string( $raw ) ) {
		$raw = maybe_unserialize( $raw );
	}
	$out = array();
	if ( is_array( $raw ) ) {
		foreach ( $raw as $k => $v ) {
			if ( is_string( $k ) ) {
				if ( true === $v || 'true' === $v || '1' === (string) $v || 'on' === $v ) {
					$out[] = $k;
				}
			} elseif ( is_string( $v ) ) {
				$out[] = $v;
			}
		}
	} elseif ( is_string( $raw ) ) {
		$out[] = $raw;
	}
	return array_values( array_intersect( $out, array_keys( bapo_core_blog_types() ) ) );
}

/**
 * Етикет на първия вид на публикацията (за значката в картата).
 *
 * @param int $post_id ID.
 * @return string
 */
function bapo_core_blog_type_label( $post_id ) {
	if ( 'blog' !== get_post_type( $post_id ) ) {
		return '';
	}
	$types = bapo_core_blog_post_types_of( $post_id );
	$all   = bapo_core_blog_types();
	return $types ? $all[ $types[0] ][0] : '';
}

/**
 * Данни за член (JetEngine полета).
 *
 * @param int $post_id ID.
 * @return array
 */
function bapo_core_member_data( $post_id ) {
	$board = get_post_meta( $post_id, 'chlen-na-us', true );
	return array(
		'position'       => trim( (string) get_post_meta( $post_id, 'position', true ) ),
		'board_position' => trim( (string) get_post_meta( $post_id, 'board_position', true ) ),
		'is_board'       => ( 'da' === $board || 'yes' === $board || '1' === (string) $board ),
		'email'          => sanitize_email( (string) get_post_meta( $post_id, 'email', true ) ),
		'facebook'       => esc_url_raw( (string) get_post_meta( $post_id, 'facebook_link', true ) ),
		'linkedin'       => esc_url_raw( (string) get_post_meta( $post_id, 'linkedin_link', true ) ),
	);
}

/**
 * Инициали от име (без титли като „д-р“, „проф.“).
 *
 * @param string $name Име.
 * @return string
 */
function bapo_core_initials( $name ) {
	$name  = bapo_core_strip_titles( $name );
	$parts = preg_split( '/\s+/u', trim( $name ) );
	$ini   = '';
	foreach ( array_slice( array_filter( $parts ), 0, 2 ) as $p ) {
		$ini .= mb_strtoupper( mb_substr( $p, 0, 1 ) );
	}
	return $ini;
}

/**
 * Име без академични титли (за сортиране и инициали).
 *
 * @param string $name Име.
 * @return string
 */
function bapo_core_strip_titles( $name ) {
	$name = wp_strip_all_tags( html_entity_decode( (string) $name, ENT_QUOTES, 'UTF-8' ) );
	$name = preg_replace( '/^((проф|доц|д-р|д\.р|dr|prof)\.?\s*)+/iu', '', trim( $name ) );
	$name = preg_replace( '/\s+(д\.кл\.пс|д\.пс\.н|дпн|дмн)\.?$/iu', '', $name );
	return trim( $name );
}

/**
 * Днешна дата (Y-m-d) по часовата зона на сайта.
 *
 * @return string
 */
function bapo_core_today() {
	return wp_date( 'Y-m-d' );
}

/**
 * Дата Y-m-d → „27 февруари 2027 г.“
 *
 * @param string $ymd Дата.
 * @return string
 */
function bapo_core_human_date( $ymd ) {
	if ( ! $ymd || ! preg_match( '/^\d{4}-\d{2}-\d{2}$/', $ymd ) ) {
		return '';
	}
	$ts = strtotime( $ymd . ' 12:00:00' );
	return wp_date( 'j F Y', $ts ) . ' г.';
}
