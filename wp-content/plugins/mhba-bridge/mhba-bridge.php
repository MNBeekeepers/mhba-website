<?php
/**
 * Plugin Name: MHBA bridge
 * Description: Shows the banquet page in the mhba block theme's new look while Beaver Builder Theme is still active. Temporary: remove it at the cutover, when the mhba theme is switched on.
 * Version: 0.1.0
 * Requires at least: 6.9
 * Requires PHP: 7.4
 * Author: Minnesota Hobby Beekeepers Association
 * Text Domain: mhba-bridge
 *
 * REMOVE THIS PLUGIN AT THE CUTOVER. It exists only until the mhba theme is
 * switched on (ADR-0002), and does nothing once it is.
 *
 * @package mhba-bridge
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * The slug of the one page the bridge gives the new look: the banquet page, at
 * /banquet/. Every other page keeps the old look until the cutover.
 */
const MHBA_BRIDGE_PAGE = 'banquet';

/**
 * The installed mhba theme, or null when the bridge has nothing to do: the
 * theme is missing, or it is already the active theme.
 */
function mhba_bridge_theme() {
	$theme = wp_get_theme( 'mhba' );
	if ( ! $theme->exists() || 'mhba' === get_stylesheet() || 'mhba' === get_template() ) {
		return null;
	}
	return $theme;
}

/**
 * The mhba theme's theme.json, with its "file:./" font sources made into
 * URLs in the mhba theme. WordPress resolves "file:./" against the active
 * theme, which under the bridge is the wrong one.
 */
function mhba_bridge_theme_json() {
	static $data = null;
	if ( null !== $data ) {
		return $data;
	}
	$data  = array();
	$theme = mhba_bridge_theme();
	$json  = $theme ? wp_json_file_decode( $theme->get_stylesheet_directory() . '/theme.json', array( 'associative' => true ) ) : null;
	if ( ! is_array( $json ) ) {
		return $data;
	}
	$data = $json;

	$base = trailingslashit( $theme->get_stylesheet_directory_uri() );
	foreach ( $data['settings']['typography']['fontFamilies'] ?? array() as $family_key => $family ) {
		foreach ( $family['fontFace'] ?? array() as $face_key => $face ) {
			foreach ( (array) $face['src'] as $src_key => $src ) {
				if ( str_starts_with( $src, 'file:./' ) ) {
					$data['settings']['typography']['fontFamilies'][ $family_key ]['fontFace'][ $face_key ]['src'][ $src_key ] = $base . substr( $src, strlen( 'file:./' ) );
				}
			}
		}
	}
	return $data;
}

/**
 * The design tokens: theme.json's settings join the active theme's data, so the
 * page gets the preset CSS variables and classes and the font faces, and its
 * editor the editor lock. Left out are theme.json's styles and the two settings
 * that make WordPress print layout rules (block gaps, root padding), because
 * those would reach the header and footer too. The page's body gets them from
 * mhba_bridge_new_look_css().
 *
 * @param WP_Theme_JSON_Data $theme_json The active theme's data.
 */
function mhba_bridge_add_tokens( $theme_json ) {
	$data = mhba_bridge_theme_json();
	if ( empty( $data['settings'] ) ) {
		return $theme_json;
	}
	$settings = $data['settings'];
	unset( $settings['useRootPaddingAwareAlignments'], $settings['spacing']['blockGap'] );
	return $theme_json->update_with(
		array(
			'version'  => $data['version'],
			'settings' => $settings,
		)
	);
}

/**
 * The mhba theme's section patterns and their category, which WordPress only
 * registers for the active theme.
 */
function mhba_bridge_register_patterns() {
	$theme = mhba_bridge_theme();
	if ( ! $theme ) {
		return;
	}
	register_block_pattern_category( 'mhba', array( 'label' => __( 'MHBA', 'mhba-bridge' ) ) );
	$registry = WP_Block_Patterns_Registry::get_instance();
	foreach ( $theme->get_block_patterns() as $file => $pattern ) {
		$path = $theme->get_stylesheet_directory() . '/patterns/' . $file;
		if ( $registry->is_registered( $pattern['slug'] ) || ! file_exists( $path ) ) {
			continue;
		}
		$pattern['filePath'] = $path;
		register_block_pattern( $pattern['slug'], $pattern );
	}
}

/**
 * Loads the design tokens and the section patterns for this request, if it is
 * for the page in the new look. No other page must get them. The tokens replace
 * WordPress's own text sizes, colors and content width, which the block-built
 * newsletters use, and lock the editor. The patterns would be offered as
 * starting points for every new page, where they'd show in the old look.
 *
 * WordPress has already read the active theme's data by the time the page is
 * known, so it has to read it again. Patterns registered after `init` reach the
 * editor in its page's own settings, not through the list every editor asks for.
 *
 * @param WP_Post|null $post The page being shown or edited.
 */
function mhba_bridge_load_design_system( $post ) {
	if ( ! mhba_bridge_is_new_look( $post ) ) {
		return;
	}
	add_filter( 'wp_theme_json_data_theme', 'mhba_bridge_add_tokens' );
	wp_clean_theme_json_cache();
	mhba_bridge_register_patterns();
}
add_action(
	'wp',
	static function () {
		mhba_bridge_load_design_system( is_singular() ? get_queried_object() : null );
	}
);
add_action(
	'load-post.php',
	static function () {
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- only says which page is being edited.
		mhba_bridge_load_design_system( isset( $_GET['post'] ) ? get_post( absint( $_GET['post'] ) ) : null );
	}
);

/**
 * Makes the mhba theme's "Page with hero" template one the banquet page may have.
 * Beaver Builder Theme doesn't have it, and WordPress resets a template the
 * active theme doesn't know when a page is saved. The page looks the same with
 * it until the cutover; from then on it keeps the page to one main heading.
 */
add_filter(
	'theme_page_templates',
	static function ( $templates, $theme, $post ) {
		if ( mhba_bridge_is_new_look( $post ) ) {
			$templates['page-with-hero'] = __( 'Page with hero', 'mhba-bridge' );
		}
		return $templates;
	},
	10,
	3
);

/**
 * Load the mhba theme's share tags (inc/share-tags.php), which the theme loads
 * itself once it is on, so never when it is. Does nothing if the installed theme
 * is older and lacks the file. Gives only the banquet page the tags.
 *
 * @param WP_Theme|null $theme The mhba theme, from mhba_bridge_theme().
 * @return bool Whether the share tags are loaded.
 */
function mhba_bridge_load_share_tags( $theme ) {
	if ( ! $theme ) {
		return false;
	}
	$path = $theme->get_stylesheet_directory() . '/inc/share-tags.php';
	if ( ! file_exists( $path ) ) {
		return false;
	}
	require_once $path;
	add_filter(
		'mhba_share_tags_apply',
		static function ( $apply, $post ) {
			return mhba_bridge_is_new_look( $post );
		},
		10,
		2
	);
	return true;
}
add_action(
	'init',
	static function () {
		mhba_bridge_load_share_tags( mhba_bridge_theme() );
	}
);

/**
 * Whether a post is in the new look: only the banquet page is, the top-level page
 * with the slug MHBA_BRIDGE_PAGE, unless it is a Beaver Builder layout. A draft
 * counts once it has that slug.
 *
 * @param WP_Post|null $post The post.
 */
function mhba_bridge_is_new_look( $post ) {
	return $post instanceof WP_Post
		&& 'page' === $post->post_type
		&& MHBA_BRIDGE_PAGE === $post->post_name
		&& ! $post->post_parent
		&& ! get_post_meta( $post->ID, '_fl_builder_enabled', true )
		&& null !== mhba_bridge_theme();
}

/**
 * Whether a post is a page in the new look whose first block is a hero section
 * pattern: mhba/hero or a variant of it, mhba/hero-*. The hero carries the
 * page's main heading.
 *
 * A pattern inserted in the editor is a copy that names the pattern in its
 * metadata; a core/pattern block names it in its slug.
 *
 * @param WP_Post|null $post The post.
 */
function mhba_bridge_opens_with_hero( $post ) {
	if ( ! mhba_bridge_is_new_look( $post ) ) {
		return false;
	}
	foreach ( parse_blocks( $post->post_content ) as $block ) {
		if ( null === $block['blockName'] && '' === trim( $block['innerHTML'] ) ) {
			continue; // Whitespace between blocks.
		}
		$name = 'core/pattern' === $block['blockName']
			? ( $block['attrs']['slug'] ?? '' )
			: ( $block['attrs']['metadata']['patternName'] ?? '' );
		return 1 === preg_match( '#^mhba/hero(-|$)#', $name );
	}
	return false;
}

/**
 * theme.json's styles and tokens, with the layout rules its settings call for,
 * moved inside $scope so they reach only what $scope wraps.
 *
 * WordPress writes them for a block theme, where the page's root is :root,
 * body or .wp-site-blocks. Each of those becomes $scope, and every other
 * selector gets $scope in front of it.
 *
 * Sizes are in px, at the 16px to the rem the tokens are written for. Beaver
 * Builder Theme makes a rem 10px, and changing that back would resize the header
 * and footer. The tokens' variables are set again here for the same reason: the
 * ones WordPress prints for the whole page are in rem.
 *
 * @param string $scope The selector of the element holding the new look.
 */
function mhba_bridge_new_look_css( $scope ) {
	$data = mhba_bridge_theme_json();
	if ( empty( $data['styles'] ) ) {
		return '';
	}
	// What theme.json leaves to the browser and to WordPress, and Beaver Builder
	// Theme changes: the underline on links, and WordPress's defaults for buttons.
	$defaults = array(
		'link'   => array( 'typography' => array( 'textDecoration' => 'underline' ) ),
		'button' => WP_Theme_JSON_Resolver::get_core_data()->get_raw_data()['styles']['elements']['button'] ?? array(),
	);

	$data['styles'] = array_replace_recursive( array( 'elements' => $defaults ), $data['styles'] );
	// Core drops block styles from theme.json output while it loads block CSS
	// on demand; these must be complete.
	$filtered = remove_filter( 'wp_theme_json_get_style_nodes', 'wp_filter_out_block_nodes' );
	$css      = ( new WP_Theme_JSON( $data, 'theme' ) )->get_stylesheet( array( 'variables', 'styles' ), array( 'theme' ) );
	if ( $filtered ) {
		add_filter( 'wp_theme_json_get_style_nodes', 'wp_filter_out_block_nodes' );
	}
	$css = preg_replace_callback(
		'/(\d*\.?\d+)rem\b/',
		static function ( $size ) {
			return 16 * (float) $size[1] . 'px';
		},
		$css
	);
	return mhba_bridge_scope_css( $css, $scope );
}

/**
 * Moves every rule of $css inside $scope, including rules nested in at-rules
 * such as @media.
 *
 * Every rule gains one class's worth of specificity, so they rank among
 * themselves as before. :root has that much of its own, so it becomes $scope
 * twice over. Without that, the rules for links and buttons pointed at would
 * lose to the plain ones, and to Beaver Builder Theme's a:hover.
 *
 * @param string $css   The CSS.
 * @param string $scope The selector to move it inside: one class.
 */
function mhba_bridge_scope_css( $css, $scope ) {
	$out = '';
	$len = strlen( $css );
	$at  = 0;
	while ( false !== ( $open = strpos( $css, '{', $at ) ) ) {
		$prelude = trim( substr( $css, $at, $open - $at ) );
		$depth   = 1;
		for ( $close = $open + 1; $close < $len && $depth; $close++ ) {
			$depth += ( '{' === $css[ $close ] ) - ( '}' === $css[ $close ] );
		}
		$body = substr( $css, $open + 1, $close - $open - 2 );
		if ( str_starts_with( $prelude, '@' ) ) {
			$out .= $prelude . '{' . mhba_bridge_scope_css( $body, $scope ) . '}';
		} else {
			$selectors = array_map(
				static function ( $selector ) use ( $scope ) {
					$selector = preg_replace( '/:root(?![\w-])/', $scope . $scope, $selector, -1, $roots );
					$scoped   = preg_replace( '/(?<![\w.#-])body(?![\w-])|\.wp-site-blocks(?![\w-])/', $scope, $selector, -1, $count );
					return $roots || $count ? $scoped : $scope . ' ' . $selector;
				},
				mhba_bridge_split_selectors( $prelude )
			);
			$out .= implode( ', ', $selectors ) . '{' . $body . '}';
		}
		$at = $close;
	}
	return $out;
}

/**
 * Splits a selector list at its top-level commas, leaving the commas inside
 * :where(), :is() and :not() alone.
 *
 * @param string $list The selector list.
 */
function mhba_bridge_split_selectors( $list ) {
	$selectors = array();
	$depth     = 0;
	$current   = '';
	foreach ( str_split( $list ) as $char ) {
		$depth += ( '(' === $char ) - ( ')' === $char );
		if ( ',' === $char && 0 === $depth ) {
			$selectors[] = trim( $current );
			$current     = '';
			continue;
		}
		$current .= $char;
	}
	$selectors[] = trim( $current );
	return array_values( array_filter( $selectors, 'strlen' ) );
}

/**
 * On a page in the new look, the stylesheet for its body. It comes after Beaver
 * Builder Theme's stylesheets, so it wins where a rule of theirs ranks the same.
 */
add_action(
	'wp_enqueue_scripts',
	static function () {
		if ( ! is_singular() || ! mhba_bridge_is_new_look( get_queried_object() ) ) {
			return;
		}
		wp_register_style( 'mhba-bridge-new-look', false, array(), null );
		wp_add_inline_style( 'mhba-bridge-new-look', mhba_bridge_new_look_css( '.mhba-new-look' ) );
		wp_enqueue_style( 'mhba-bridge-new-look' );
	},
	PHP_INT_MAX
);

/**
 * On a page that opens with a hero, fits what Beaver Builder Theme puts around
 * the content to it:
 *
 * - Hides the page title printed above the content, so the hero's heading is the
 *   page's only <h1>. display: none hides it from screen readers too.
 * - Lets every wrapper around the new look be as wide as the window, with no
 *   margin above the hero, as the theme itself does for a Beaver Builder page.
 *   Full-width sections then need no 100vw, which counts the scrollbar and makes
 *   the page scroll sideways. The header and footer are outside #fl-main-content.
 */
add_action(
	'wp_enqueue_scripts',
	static function () {
		if ( ! is_singular() || ! mhba_bridge_opens_with_hero( get_queried_object() ) ) {
			return;
		}
		wp_register_style( 'mhba-bridge-hero-page', false, array(), null );
		wp_add_inline_style(
			'mhba-bridge-hero-page',
			sprintf( '#fl-post-%d > .fl-post-header { display: none; }', get_queried_object_id() )
			. ' #fl-main-content :has(.mhba-new-look) { float: none; width: auto; max-width: none; margin: 0; padding: 0; }'
		);
		wp_enqueue_style( 'mhba-bridge-hero-page' );
	}
);

/**
 * On a page in the new look, its body inside the element the new look is
 * scoped to. The header and footer are outside it.
 */
add_filter(
	'the_content',
	static function ( $content ) {
		if ( ! is_singular() || ! in_the_loop() || ! is_main_query()
			|| get_the_ID() !== get_queried_object_id() || ! mhba_bridge_is_new_look( get_post() ) ) {
			return $content;
		}
		return '<div class="mhba-new-look">' . $content . '</div>';
	},
	20
);

/**
 * On a page in the new look, turns off Beaver Builder Theme's own block styles,
 * which set widths, margins and list indents of their own. All of them hang on
 * the body class has-blocks, and all are for the page's content, so the header
 * and footer don't change. Taking the class off works however the theme words
 * those rules: it writes them again whenever its settings are saved.
 */
add_filter(
	'body_class',
	static function ( $classes ) {
		if ( ! is_singular() || ! mhba_bridge_is_new_look( get_queried_object() ) ) {
			return $classes;
		}
		return array_values( array_diff( $classes, array( 'has-blocks' ) ) );
	},
	PHP_INT_MAX
);

/**
 * In the block editor, a page in the new look shows it too: the canvas gets
 * the same stylesheet as the page's body, scoped to the canvas.
 */
add_filter(
	'block_editor_settings_all',
	static function ( $settings, $context ) {
		if ( ! mhba_bridge_is_new_look( $context->post ?? null ) ) {
			return $settings;
		}
		$settings['styles'][] = array(
			'css'            => mhba_bridge_new_look_css( '.editor-styles-wrapper' ),
			'__unstableType' => 'theme',
		);
		return $settings;
	},
	10,
	2
);
