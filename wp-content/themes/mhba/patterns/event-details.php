<?php
/**
 * Title: Event details
 * Slug: mhba/event-details
 * Categories: mhba
 * Description: When and where an event is, and what it costs: the date and time, the venue and address with a directions link, ticket prices and a note under them. It stacks into one column on phones.
 * Keywords: event, details, date, time, venue, location, address, directions, tickets, prices
 * Block Types: core/post-content
 * Viewport Width: 1280
 *
 * @package mhba
 */

?>
<!-- wp:group {"templateLock":"contentOnly","align":"full","backgroundColor":"subtle","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","right":"var:preset|spacing|40","bottom":"var:preset|spacing|60","left":"var:preset|spacing|40"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-subtle-background-color has-background" style="padding-top:var(--wp--preset--spacing--60);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--60);padding-left:var(--wp--preset--spacing--40)"><!-- wp:heading {"fontSize":"x-large"} -->
<h2 class="wp-block-heading has-x-large-font-size">Event details</h2>
<!-- /wp:heading -->

<!-- wp:columns -->
<div class="wp-block-columns"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:heading {"level":3,"fontSize":"large"} -->
<h3 class="wp-block-heading has-large-font-size">When</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Day of the week, month, day and year</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>Start time–end time</p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:heading {"level":3,"fontSize":"large"} -->
<h3 class="wp-block-heading has-large-font-size">Where</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Name of the venue</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>Street address, city, state and ZIP code</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><a>Get directions</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:heading {"level":3,"fontSize":"large"} -->
<h3 class="wp-block-heading has-large-font-size">Tickets</h3>
<!-- /wp:heading -->

<!-- wp:list -->
<ul class="wp-block-list"><!-- wp:list-item -->
<li>Who the first price is for: price</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>Who the second price is for: price</li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:paragraph {"textColor":"muted"} -->
<p class="has-muted-color has-text-color">A short note about the tickets.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
