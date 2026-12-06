<?php
/**
 * Title: Hero
 * Slug: mhba/hero
 * Categories: mhba
 * Description: The large opening section of a page: a heading, a short line of text and one button, on a token color. Editors may add a photo from the Media Library.
 * Keywords: hero, banner, intro, header
 * Block Types: core/post-content
 * Viewport Width: 1280
 *
 * @package mhba
 */

?>
<!-- wp:cover {"overlayColor":"secondary","isUserOverlayColor":true,"templateLock":"contentOnly","align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-cover alignfull" style="padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)"><span aria-hidden="true" class="wp-block-cover__background has-secondary-background-color has-background-dim-100 has-background-dim"></span><div class="wp-block-cover__inner-container"><!-- wp:heading {"textAlign":"center","level":1,"textColor":"accent","fontSize":"xx-large"} -->
<h1 class="wp-block-heading has-text-align-center has-accent-color has-text-color has-xx-large-font-size">Save the date</h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"align":"center","textColor":"base","fontSize":"large"} -->
<p class="has-text-align-center has-base-color has-text-color has-large-font-size">One or two short lines that say what this page is about.</p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button">Register</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div></div>
<!-- /wp:cover -->
