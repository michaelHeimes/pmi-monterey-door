<?php
/**
 * The header for our theme
 *
 * This is the template that displays all of the <head> section and everything up until <div id="content">
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package pmi-monterey-door
 */
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="profile" href="https://gmpg.org/xfn/11">

	<?php wp_head(); ?>
	
	<?php if( !empty( get_field('before_closing_head_tag', 'option') ) ) {
		echo get_field('before_closing_head_tag', 'option');
	}?>
	
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<div id="page" class="site">
	<header id="masthead" class="site-header">
		<a class="skip-link screen-reader-text" href="#primary"><?php esc_html_e( 'Skip to content', 'pmi-monterey-door' ); ?></a>
		<?php get_template_part('template-parts/part', 'top-bar');?>
	</header><!-- #masthead -->
	
	<?php get_template_part('template-parts/part', 'offcanvas');?>