<?php
/**
 * Категории за патърните. Самите патърни са в /patterns и WordPress ги регистрира автоматично.
 *
 * @package bapo
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'init',
	function () {
		register_block_pattern_category(
			'bapo-sections',
			array(
				'label'       => __( 'БАПО: секции', 'bapo' ),
				'description' => __( 'Готови секции в стила на сайта.', 'bapo' ),
			)
		);
		register_block_pattern_category(
			'bapo-pages',
			array(
				'label'       => __( 'БАПО: цели страници', 'bapo' ),
				'description' => __( 'Шаблони за нова страница.', 'bapo' ),
			)
		);
	}
);

/**
 * При нова страница редакторът предлага патърните от „БАПО: цели страници“.
 */
add_filter(
	'block_editor_settings_all',
	function ( $settings ) {
		$settings['__experimentalPreferPatternsOnRoot'] = true;
		return $settings;
	}
);
