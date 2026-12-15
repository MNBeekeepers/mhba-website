<?php
/**
 * Share tags: the Open Graph tags that give a link preview, on Facebook or in a
 * chat, its title, a one-sentence description and an image.
 *
 * A new-look page prints og:title (its title), og:description (its excerpt, only
 * when written by hand) and og:image (its featured image). A tag with nothing to
 * say is left out. This file is loaded by functions.php when the theme is on,
 * and by the bridge plugin until then, never by both.
 *
 * @package mhba
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Loaded twice, the tags would print twice. (Not function_exists(): PHP defines
// this file's functions before it runs a line of it.)
if ( defined( 'MHBA_SHARE_TAGS' ) ) {
	return;
}
define( 'MHBA_SHARE_TAGS', true );

/**
 * Whether a post gets share tags. With the theme on: pages, not posts or
 * archives. The bridge plugin narrows this to the pages it gives the new look,
 * through the filter.
 *
 * @param WP_Post|null $post The post.
 */
function mhba_share_tags_apply( $post ) {
	$default = $post instanceof WP_Post && 'page' === $post->post_type;
	return $post instanceof WP_Post && (bool) apply_filters( 'mhba_share_tags_apply', $default, $post );
}

/**
 * The share tags for a post, as property => content, with nothing for what the
 * post doesn't have.
 *
 * The excerpt is only the one written by hand: WordPress would make one from the
 * content, which says nothing about the page. A password-protected page keeps
 * its excerpt to itself.
 *
 * @param WP_Post $post The post.
 * @return string[]
 */
function mhba_share_tags( $post ) {
	$tags = array( 'og:title' => wp_strip_all_tags( $post->post_title ) );

	$excerpt = trim( wp_strip_all_tags( $post->post_excerpt ) );
	if ( '' !== $excerpt && ! post_password_required( $post ) ) {
		$tags['og:description'] = $excerpt;
	}

	$image = get_the_post_thumbnail_url( $post, 'full' );
	if ( $image ) {
		$tags['og:image'] = $image;
	}

	return array_filter( $tags, 'strlen' );
}

add_action(
	'wp_head',
	static function () {
		$post = is_singular() ? get_queried_object() : null;
		if ( ! mhba_share_tags_apply( $post ) ) {
			return;
		}
		foreach ( mhba_share_tags( $post ) as $property => $content ) {
			printf(
				'<meta property="%s" content="%s" />' . "\n",
				esc_attr( $property ),
				'og:image' === $property ? esc_url( $content ) : esc_attr( $content )
			);
		}
	}
);
