<?php
/**
 * The only template of the stand-in classic theme: a header and footer of its
 * own (as Beaver Themer's are), and the page content between them. The content
 * has Beaver Builder Theme's markup (1.7.19): the title above it, in an <h1>,
 * except on a Beaver Builder page.
 *
 * @package old-look
 */

?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<header class="old-look-header"><h1>Old header</h1><a href="/">Home</a></header>
<div id="fl-main-content" class="fl-page-content" itemprop="mainContentOfPage" role="main">
<div class="fl-content-full container"><div class="row"><div class="fl-content col-md-12">
<?php
while ( have_posts() ) {
	the_post();
	?>
	<article <?php post_class( 'fl-post' ); ?> id="fl-post-<?php the_ID(); ?>" itemscope="itemscope" itemtype="https://schema.org/CreativeWork">
	<?php if ( ! get_post_meta( get_the_ID(), '_fl_builder_enabled', true ) ) : ?>
		<header class="fl-post-header">
			<h1 class="fl-post-title" itemprop="headline"><?php the_title(); ?></h1>
		</header><!-- .fl-post-header -->
	<?php endif; ?>
		<div class="fl-post-content clearfix" itemprop="text">
		<?php the_content(); ?>
		</div><!-- .fl-post-content -->
	</article>
	<?php
}
?>
</div></div></div>
</div><!-- .fl-page-content -->
<footer class="old-look-footer"><h2>Old footer</h2></footer>
<?php wp_footer(); ?>
</body>
</html>
