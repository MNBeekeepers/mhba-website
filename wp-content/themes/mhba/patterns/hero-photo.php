<?php
/**
 * Title: Hero with photo
 * Slug: mhba/hero-photo
 * Categories: mhba
 * Description: The large opening section of a page, with a photo beside a heading, a short line of text and one button. Editors add the photo from the Media Library; until they do, a token color fills its place.
 * Keywords: hero, banner, intro, header, photo, image
 * Block Types: core/post-content
 * Viewport Width: 1280
 *
 * @package mhba
 */

?>
<!-- wp:group {"templateLock":"contentOnly","align":"full","backgroundColor":"secondary","style":{"spacing":{"padding":{"top":"0","right":"0","bottom":"0","left":"0"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-secondary-background-color has-background" style="padding-top:0;padding-right:0;padding-bottom:0;padding-left:0"><!-- wp:columns {"align":"wide"} -->
<div class="wp-block-columns alignwide"><!-- wp:column {"backgroundColor":"accent"} -->
<div class="wp-block-column has-accent-background-color has-background"><!-- wp:image {"aspectRatio":"4/3","scale":"cover","align":"wide"} -->
<figure class="wp-block-image alignwide"><img alt="" style="aspect-ratio:4/3;object-fit:cover"/></figure>
<!-- /wp:image --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","right":"var:preset|spacing|40","bottom":"var:preset|spacing|60","left":"var:preset|spacing|40"}}}} -->
<div class="wp-block-column is-vertically-aligned-center" style="padding-top:var(--wp--preset--spacing--60);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--60);padding-left:var(--wp--preset--spacing--40)"><!-- wp:heading {"level":1,"textColor":"accent","fontSize":"xx-large"} -->
<h1 class="wp-block-heading has-accent-color has-text-color has-xx-large-font-size">Save the date</h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"textColor":"base","fontSize":"large"} -->
<p class="has-base-color has-text-color has-large-font-size">One or two short lines that say what this page is about.</p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button">Register</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
