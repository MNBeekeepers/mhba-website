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
 * The footer's copyright line: "© {current year} Minnesota Hobby Beekeepers
 * Association", followed by a link to the privacy page set in Settings →
 * Privacy when there is one. The footer paragraph is bound to this source, so
 * nobody edits the year.
 */
add_action(
	'init',
	static function () {
		register_block_bindings_source(
			'mhba/copyright',
			array(
				'label'              => __( 'Copyright line', 'mhba' ),
				'get_value_callback' => static function () {
					$line = sprintf(
						/* translators: %s: the current year. */
						esc_html__( '© %s Minnesota Hobby Beekeepers Association', 'mhba' ),
						esc_html( wp_date( 'Y' ) )
					);
					$privacy = get_the_privacy_policy_link();
					return '' === $privacy ? $line : $line . ' · ' . $privacy;
				},
			)
		);
	}
);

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
