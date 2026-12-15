<?php
/**
 * MHBA theme setup.
 *
 * Everything visual lives in theme.json and patterns/. This file keeps the
 * block inserter limited to the design system, prints the footer's copyright
 * line and loads the share tags.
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
 *
 * Core runs a bound paragraph's content through wp_kses_post(), so the value
 * is returned unescaped: escaping it here as well would double-escape it.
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
						__( '© %s Minnesota Hobby Beekeepers Association', 'mhba' ),
						wp_date( 'Y' )
					);
					$privacy = get_the_privacy_policy_link();
					if ( '' === $privacy ) {
						return $line;
					}
					return sprintf(
						/* translators: 1: the copyright line, 2: the link to the privacy policy. */
						__( '%1$s · %2$s', 'mhba' ),
						$line,
						$privacy
					);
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

/**
 * The share tags for link previews. Until the cutover the bridge plugin loads
 * this file instead, so it lives in a file of its own.
 */
require_once get_theme_file_path( 'inc/share-tags.php' );
