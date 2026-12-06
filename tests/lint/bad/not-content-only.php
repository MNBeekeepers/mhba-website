<?php
/**
 * Title: Not content-only
 * Slug: mhba/not-content-only
 * Categories: mhba
 * Expect: outer block needs "templateLock":"contentOnly"
 */
?>
<!-- wp:group {"backgroundColor":"secondary"} -->
<div class="wp-block-group has-secondary-background-color has-background"><!-- wp:paragraph {"templateLock":"contentOnly"} -->
<p>Only an inner block is locked.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
