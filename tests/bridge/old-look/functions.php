<?php
/**
 * What Beaver Builder Theme sets up that the bridge plugin has to live with.
 *
 * @package old-look
 */

// WordPress's own "opinionated" block styles, which the live site loads.
add_action(
	'after_setup_theme',
	static function () {
		add_theme_support( 'wp-block-styles' );
	}
);

// The live site's layout setting, and the class its block styles hang on.
add_filter(
	'body_class',
	static function ( $classes ) {
		$classes[] = 'fl-framework-base';
		$classes[] = 'fl-full-width';
		if ( is_singular() && has_blocks() ) {
			$classes[] = 'has-blocks';
		}
		return $classes;
	}
);

add_action(
	'wp_enqueue_scripts',
	static function () {
		wp_enqueue_style( 'old-look', get_stylesheet_uri(), array(), null );
	}
);
