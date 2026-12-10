<?php
/**
 * Регистрация на динамичните блокове.
 *
 * @package bapo-core
 */

defined( 'ABSPATH' ) || exit;

add_filter(
	'block_categories_all',
	function ( $categories ) {
		array_unshift(
			$categories,
			array(
				'slug'  => 'bapo',
				'title' => 'БАПО',
				'icon'  => null,
			)
		);
		return $categories;
	}
);

add_action(
	'init',
	function () {
		wp_register_script(
			'bapo-core-blocks',
			BAPO_CORE_URL . 'assets/blocks-editor.js',
			array( 'wp-blocks', 'wp-element', 'wp-components', 'wp-block-editor', 'wp-server-side-render', 'wp-i18n' ),
			(string) filemtime( BAPO_CORE_DIR . 'assets/blocks-editor.js' ),
			true
		);

		foreach ( array( 'trainings', 'members', 'posts' ) as $block ) {
			register_block_type( BAPO_CORE_DIR . 'blocks/' . $block );
		}

		// Видовете публикации — за падащото меню в редактора.
		$types = array( array( 'label' => 'Всички', 'value' => '' ) );
		foreach ( bapo_core_blog_types() as $slug => $t ) {
			$types[] = array( 'label' => $t[0], 'value' => $slug );
		}
		wp_add_inline_script( 'bapo-core-blocks', 'window.bapoCoreBlogTypes = ' . wp_json_encode( $types ) . ';', 'before' );
	}
);
