<?php
/**
* pmi-monterey-door functions and definitions
*
* @link https://developer.wordpress.org/themes/basics/theme-functions/
*
* @package pmi-monterey-door
*/

if ( ! defined( '_S_VERSION' ) ) {
	// Replace the version number of the theme on each release.
	define( '_S_VERSION', '1.0.0' );
}

/**
* Sets up theme defaults and registers support for various WordPress features.
*
* Note that this function is hooked into the after_setup_theme hook, which
* runs before the init hook. The init hook is too late for some features, such
* as indicating support for post thumbnails.
*/
function pmi_monterey_door_setup() {
	/*
		* Make theme available for translation.
		* Translations can be filed in the /languages/ directory.
		* If you're building a theme based on pmi-monterey-door, use a find and replace
		* to change 'pmi-monterey-door' to the name of your theme in all the template files.
		*/
	load_theme_textdomain( 'pmi-monterey-door', get_template_directory() . '/languages' );

	// Add default posts and comments RSS feed links to head.
	add_theme_support( 'automatic-feed-links' );

	/*
		* Let WordPress manage the document title.
		* By adding theme support, we declare that this theme does not use a
		* hard-coded <title> tag in the document head, and expect WordPress to
		* provide it for us.
		*/
	add_theme_support( 'title-tag' );

	/*
		* Enable support for Post Thumbnails on posts and pages.
		*
		* @link https://developer.wordpress.org/themes/functionality/featured-images-post-thumbnails/
		*/
	add_theme_support( 'post-thumbnails' );

	// This theme uses wp_nav_menu() in one location.
	register_nav_menus(
		array(
			'menu-primary' => esc_html__( 'Primary', 'pmi-monterey-door' ),
			'menu-footer-col-1' => esc_html__( 'Footer Column 1', 'pmi-monterey-door' ),
			'menu-footer-col-2' => esc_html__( 'Footer Column 2', 'pmi-monterey-door' ),
			'menu-footer-col-3' => esc_html__( 'Footer Column 3', 'pmi-monterey-door' ),
		)
	);

	/*
		* Switch default core markup for search form, comment form, and comments
		* to output valid HTML5.
		*/
	add_theme_support(
		'html5',
		array(
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
			'style',
			'script',
		)
	);

	// Set up the WordPress core custom background feature.
	add_theme_support(
		'custom-background',
		apply_filters(
			'pmi_monterey_door_custom_background_args',
			array(
				'default-color' => 'ffffff',
				'default-image' => '',
			)
		)
	);

	// Add theme support for selective refresh for widgets.
	add_theme_support( 'customize-selective-refresh-widgets' );

	/**
	* Add support for core custom logo.
	*
	* @link https://codex.wordpress.org/Theme_Logo
	*/
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 250,
			'width'       => 250,
			'flex-width'  => true,
			'flex-height' => true,
		)
	);
}
add_action( 'after_setup_theme', 'pmi_monterey_door_setup' );

/**
* Set the content width in pixels, based on the theme's design and stylesheet.
*
* Priority 0 to make it available to lower priority callbacks.
*
* @global int $content_width
*/
function pmi_monterey_door_content_width() {
	$GLOBALS['content_width'] = apply_filters( 'pmi_monterey_door_content_width', 640 );
}
add_action( 'after_setup_theme', 'pmi_monterey_door_content_width', 0 );

/**
* Register widget area.
*
* @link https://developer.wordpress.org/themes/functionality/sidebars/#registering-a-sidebar
*/
function pmi_monterey_door_widgets_init() {
	register_sidebar(
		array(
			'name'          => esc_html__( 'Sidebar', 'pmi-monterey-door' ),
			'id'            => 'sidebar-1',
			'description'   => esc_html__( 'Add widgets here.', 'pmi-monterey-door' ),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h2 class="widget-title">',
			'after_title'   => '</h2>',
		)
	);
}
add_action( 'widgets_init', 'pmi_monterey_door_widgets_init' );

/**
* Enqueue scripts and styles.
*/
function pmi_monterey_door_scripts() {
	// 1. Enqueue default style.css (standard WP practice)
	wp_enqueue_style( 'pmi-monterey-door-style', get_stylesheet_uri(), array(), _S_VERSION );
	wp_style_add_data( 'pmi-monterey-door-style', 'rtl', 'replace' );
	
	// 2. Locate and check for manifest
	$manifest_path = get_template_directory() . '/dist/manifest.json';
	
	// Only proceed if manifest exists to prevent PHP warnings
	if (!file_exists($manifest_path)) {
		return;
	}
	
	// 3. Securely decode manifest
	$manifest_content = file_get_contents($manifest_path);
	$manifest = json_decode($manifest_content, true); // decode as associative array
	
	if (!$manifest) {
		return;
	}
	
	// 4. Enqueue Compiled Assets
	// Pass 'null' for version because the filename itself is already versioned (e.g., bundle.min.1.0.0.css)
	if (isset($manifest['css'])) {
		wp_enqueue_style(
			'bundle-css', 
			get_template_directory_uri() . '/dist/css/' . $manifest['css'], 
			[], 
			null 
		);
	}
	
	if (isset($manifest['js'])) {
		wp_enqueue_script(
			'bundle-js', 
			get_template_directory_uri() . '/dist/js/' . $manifest['js'], 
			['jquery'], 
			null, 
			true // Load in footer
		);
	
		// OPTIONAL: Localize script if you need to pass data from PHP to JS
		wp_localize_script('bundle-js', 'trailheadData', [
			'ajax_url' => admin_url('admin-ajax.php'),
			'nonce'    => wp_create_nonce('trailhead_nonce'),
		]);
	}
	

	wp_enqueue_script( 'pmi-monterey-door-navigation', get_template_directory_uri() . '/js/navigation.js', array(), _S_VERSION, true );

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'pmi_monterey_door_scripts' );

add_action('customize_preview_init', function() {
	wp_enqueue_script('customize-preview');

	wp_enqueue_script(
		'trailhead-customizer',
		get_template_directory_uri() . '/js/customizer.js',
		['customize-preview'],
		'1.0.0',
		true
	);
});

/**
* Enqueue Google Fonts.
*/
wp_enqueue_style(
	'pmi-google-fonts',
	'https://fonts.googleapis.com/css2?family=Archivo:ital,wght@0,400;0,700;1,400;1,700&family=Encode+Sans+Expanded:wght@600&display=swap',
	array(),
	null
);
function trailhead_editor_styles() {

	add_theme_support('editor-styles');

	$manifest_path = get_template_directory() . '/dist/manifest.json';

	if (!file_exists($manifest_path)) return;

	$manifest = json_decode(
		file_get_contents($manifest_path),
		true
	);

	if (!empty($manifest['css'])) {
		add_editor_style('dist/css/' . $manifest['css']);
	}

}

add_action('after_setup_theme', 'trailhead_editor_styles');

function google_font_loader_tag_filter( $html, $handle ) {
	if ( $handle === 'pmi-google-fonts' ) {
		$rel_preconnect = "rel='stylesheet preconnect'";
		return str_replace(
			"rel='stylesheet'",
			$rel_preconnect,
			$html
		);
	}
	return $html;
}
add_filter( 'style_loader_tag', 'google_font_loader_tag_filter', 10, 2 );


/**
* Custom template tags for this theme.
*/
require get_template_directory() . '/inc/template-tags.php';

/**
* Functions which enhance the theme by hooking into WordPress.
*/
require get_template_directory() . '/inc/template-functions.php';

/**
* Customizer additions.
*/
require get_template_directory() . '/inc/customizer.php';

/**
* Load Jetpack compatibility file.
*/
if ( defined( 'JETPACK__VERSION' ) ) {
	// require get_template_directory() . '/inc/jetpack.php';
}

/**
* Load Jetpack compatibility file.
*/
require get_template_directory() . '/inc/wp-cleanup.php';

/**
* ACF Options
*/
require_once(get_template_directory().'/inc/acf-json.php');

/**
* ACF Blocks
*/
require_once(get_template_directory().'/inc/acf-blocks.php');