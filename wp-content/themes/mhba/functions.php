<?php
/**
 * MHBA theme setup.
 *
 * Everything visual lives in theme.json and patterns/. This file only keeps
 * the block inserter limited to the design system.
 *
 * @package mhba
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Offer editors only this theme's section patterns: drop core's bundled
 * patterns and the remote Pattern Directory.
 */
add_action(
	'after_setup_theme',
	static function () {
		remove_theme_support( 'core-block-patterns' );
	}
);
add_filter( 'should_load_remote_block_patterns', '__return_false' );

/**
 * The pattern category every section pattern in patterns/ uses.
 */
add_action(
	'init',
	static function () {
		register_block_pattern_category(
			'mhba',
			array( 'label' => __( 'MHBA', 'mhba' ) )
		);
	}
);
