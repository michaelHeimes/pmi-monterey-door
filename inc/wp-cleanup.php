<?php

/** This is a core file.  Edits should be avoided. **/

if (! defined('ABSPATH')) {
	exit; // Exit if accessed directly.
}

// NO P TAGS AROUND IMG
function theme_filter_ptags_on_images($content) {
	return preg_replace('/<p>\s*(<a .*>)?\s*(<img .* \/>)\s*(<\/a>)?\s*<\/p>/iU', '<figure> \1\2\3 </figure>', $content);
}
add_filter('the_content', 'theme_filter_ptags_on_images');

// remove wordpress emojis
function theme_disable_emojis() {
	remove_action('wp_head', 'print_emoji_detection_script', 7);
	remove_action('admin_print_scripts', 'print_emoji_detection_script');
	remove_action('wp_print_styles', 'print_emoji_styles');
	remove_action('admin_print_styles', 'print_emoji_styles');
	remove_filter('the_content_feed', 'wp_staticize_emoji');
	remove_filter('comment_text_rss', 'wp_staticize_emoji');
	remove_filter('wp_mail', 'wp_staticize_emoji_for_email');
	add_filter('tiny_mce_plugins', 'theme_disable_emojis_tinymce');
}
add_action('init', 'theme_disable_emojis');

function theme_disable_emojis_tinymce($plugins) {
	if (is_array($plugins)) {
		return array_diff($plugins, array('wpemoji'));
	} else {
		return array();
	}
}

// Clean up WP excess

// Remove Actions
remove_action('wp_head', 'feed_links_extra', 3); // Display the links to the extra feeds such as category feeds
remove_action('wp_head', 'feed_links', 2); // Display the links to the general feeds: Post and Comment Feed
remove_action('wp_head', 'wp_generator'); // Display the XHTML generator that is generated on the wp_head hook, WP version
remove_action('wp_head', 'rel_canonical'); // Remove canonical link from head
remove_action('wp_head', 'wp_shortlink_wp_head'); // Remove shortlink from head
remove_action('wp_head', 'wp_oembed_add_discovery_links'); // Remove oEmbed discovery links from head
remove_action('wp_head', 'wp_oembed_add_host_js'); // Remove oEmbed JS file from head
remove_action('wp_head', 'rest_output_link_wp_head'); // Remove REST API link tag from head
remove_action('wp_head', 'rsd_link'); // Remove Really Simple Discovery link
remove_action('wp_head', 'wlwmanifest_link'); // Remove Windows Live Writer manifest link
remove_action('wp_head', 'adjacent_posts_rel_link_wp_head'); // Remove relational links for the posts adjacent to the current post

// Filters
add_filter('the_excerpt', 'shortcode_unautop'); // Remove <p> tags from Excerpt
add_filter('the_excerpt', 'do_shortcode'); // Allows shortcodes to be executed in Excerpt

// convert the_content filter items to HTTPS
function theme_filter_wp_content_for_ssl($content) {
	if (isset($_SERVER['HTTPS']) && $_SERVER["HTTPS"] == "on") {
		$wpurl = parse_url(get_bloginfo('wpurl'));
		$nonssl = 'http://' . $wpurl['host'];
		$ssl = 'https://' . $wpurl['host'];
		$content = str_replace($nonssl, $ssl, $content);
	}
	return $content;
}
add_filter('the_content', 'theme_filter_wp_content_for_ssl', 100);

// remove wp large image sizes
// appropriate image sizes are set in functions.php
function theme_remove_wp_larger_image_sizes() {
	remove_image_size('1536x1536');
	remove_image_size('2048x2048');
}
add_action('init', 'theme_remove_wp_larger_image_sizes');
