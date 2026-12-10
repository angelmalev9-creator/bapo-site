<?php
/**
 * Стилове на блокове (избират се от панела „Стилове“ в редактора).
 *
 * @package bapo
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'init',
	function () {
		$styles = array(
			'core/button'    => array(
				'outline' => __( 'Контурен', 'bapo' ),
				'light'   => __( 'Светъл (за тъмен фон)', 'bapo' ),
				'link'    => __( 'Линк със стрелка', 'bapo' ),
			),
			'core/group'     => array(
				'card'    => __( 'Карта', 'bapo' ),
				'soft'    => __( 'Лавандулов панел', 'bapo' ),
			),
			'core/list'      => array(
				'checks'  => __( 'С отметки', 'bapo' ),
				'plain'   => __( 'Без точки', 'bapo' ),
			),
			'core/image'     => array(
				'framed'  => __( 'С рамка и сянка', 'bapo' ),
			),
			'core/paragraph' => array(
				'lead'    => __( 'Въвеждащ текст', 'bapo' ),
				'eyebrow' => __( 'Етикет над заглавие', 'bapo' ),
			),
			'core/heading'   => array(
				'eyebrow' => __( 'Етикет над заглавие', 'bapo' ),
			),
			'core/details'   => array(
				'accordion' => __( 'Акордеон', 'bapo' ),
			),
		);

		foreach ( $styles as $block => $variants ) {
			foreach ( $variants as $name => $label ) {
				register_block_style(
					$block,
					array(
						'name'  => $name,
						'label' => $label,
					)
				);
			}
		}
	}
);
