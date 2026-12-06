<?php
/**
 * Title: Inner lock on the same line
 * Slug: mhba/inner-lock-on-same-line
 * Categories: mhba
 * Expect: outer block needs "templateLock":"contentOnly": wp:cover
 */
?>
<!-- wp:cover {"overlayColor":"secondary"} --><div class="wp-block-cover"><!-- wp:heading {"templateLock":"contentOnly"} -->
<h2 class="wp-block-heading">The inner block's lock shares the outer block's line.</h2>
<!-- /wp:heading --></div>
<!-- /wp:cover -->
