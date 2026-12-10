<?php
/**
 * Съвместимост със старите шорткодове.
 *
 * Шорткодовете [bapo_members_board_grid] и [bapo_members_rank_keyword keyword="…"]
 * са ползвани в страниците „Управителен съвет“ и „Членове“. Ако кодът, който ги дефинира,
 * изчезне при смяната на темата, тук има заместители със същия резултат и новия дизайн.
 * Регистрираме ги късно и само ако никой друг не ги е регистрирал.
 *
 * @package bapo-core
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'init',
	function () {
		if ( ! shortcode_exists( 'bapo_members_board_grid' ) ) {
			add_shortcode(
				'bapo_members_board_grid',
				function () {
					return bapo_core_render_members_block( array( 'group' => 'board', 'columns' => 4 ) );
				}
			);
		}
		if ( ! shortcode_exists( 'bapo_members_rank_keyword' ) ) {
			add_shortcode(
				'bapo_members_rank_keyword',
				function ( $atts ) {
					$atts = shortcode_atts( array( 'keyword' => '' ), $atts, 'bapo_members_rank_keyword' );
					return bapo_core_render_members_block( array( 'group' => 'all', 'rank' => $atts['keyword'], 'columns' => 4 ) );
				}
			);
		}
	},
	99
);
