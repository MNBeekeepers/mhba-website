<?php
/**
 * The only template of the stand-in classic theme: a header and footer of its
 * own (as Beaver Themer's are), and the page content between them.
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
<main>
<?php
while ( have_posts() ) {
	the_post();
	the_content();
}
?>
</main>
<footer class="old-look-footer"><h2>Old footer</h2></footer>
<?php wp_footer(); ?>
</body>
</html>
