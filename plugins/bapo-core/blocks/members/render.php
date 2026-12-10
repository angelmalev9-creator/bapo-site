<?php
/**
 * @package bapo-core
 * @var array $attributes
 */
defined( 'ABSPATH' ) || exit;
echo bapo_core_render_members_block( $attributes ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
