<?php
/**
 * Title: bundled-asset
 * Slug: mhba/bundled-asset
 * Categories: mhba
 * Expect: bundled theme asset (editors add images from the Media Library): get_theme_file_uri
 * Expect: bundled theme asset (editors add images from the Media Library): 'assets/
 */
?>
<!-- wp:image -->
<figure class="wp-block-image"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/x.png' ) ); ?>" alt=""/></figure>
<!-- /wp:image -->
