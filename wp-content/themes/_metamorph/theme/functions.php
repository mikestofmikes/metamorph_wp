<?php
/**
 * _metamorph functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package _metamorph
 */


if ( ! defined( '_METAMORPH_VERSION' ) ) {
	/*
	 * Set the theme’s version number.
	 *
	 * This is used primarily for cache busting. If you use `npm run bundle`
	 * to create your production build, the value below will be replaced in the
	 * generated zip file with a timestamp, converted to base 36.
	 */
	define( '_METAMORPH_VERSION', '0.1.0' );
}

if ( ! defined( '_METAMORPH_TYPOGRAPHY_CLASSES' ) ) {
	/*
	 * Set Tailwind Typography classes for the front end, block editor and
	 * classic editor using the constant below.
	 *
	 * For the front end, these classes are added by the `_metamorph_content_class`
	 * function. You will see that function used everywhere an `entry-content`
	 * or `page-content` class has been added to a wrapper element.
	 *
	 * For the block editor, these classes are converted to a JavaScript array
	 * and then used by the `./javascript/block-editor.js` file, which adds
	 * them to the appropriate elements in the block editor (and adds them
	 * again when they’re removed.)
	 *
	 * For the classic editor (and anything using TinyMCE, like Advanced Custom
	 * Fields), these classes are added to TinyMCE’s body class when it
	 * initializes.
	 */
	define(
		'_METAMORPH_TYPOGRAPHY_CLASSES',
		'prose prose-neutral max-w-none prose-a:text-primary'
	);
}

if ( ! function_exists( '_metamorph_setup' ) ) :
	/**
	 * Sets up theme defaults and registers support for various WordPress features.
	 *
	 * Note that this function is hooked into the after_setup_theme hook, which
	 * runs before the init hook. The init hook is too late for some features, such
	 * as indicating support for post thumbnails.
	 */
	function _metamorph_setup() {
		// define( 'WP_POST_REVISIONS', false );
		/*
		 * Make theme available for translation.
		 * Translations can be filed in the /languages/ directory.
		 * If you're building a theme based on _metamorph, use a find and replace
		 * to change '_metamorph' to the name of your theme in all the template files.
		 */
		load_theme_textdomain( '_metamorph', get_template_directory() . '/languages' );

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

		// This theme uses wp_nav_menu() in two locations.
		register_nav_menus(
			array(
				'menu-1' => __( 'Primary', '_metamorph' ),
				'menu-2' => __( 'Footer Menu', '_metamorph' ),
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

		// Add theme support for selective refresh for widgets.
		add_theme_support( 'customize-selective-refresh-widgets' );

		// Add support for editor styles.
		add_theme_support( 'editor-styles' );

		// Enqueue editor styles.
		add_editor_style( 'style-editor.css' );

		// Add support for responsive embedded content.
		add_theme_support( 'responsive-embeds' );

		// Remove support for block templates.
		remove_theme_support( 'block-templates' );
	}
endif;
add_action( 'after_setup_theme', '_metamorph_setup' );

/**
 * Register widget area.
 *
 * @link https://developer.wordpress.org/themes/functionality/sidebars/#registering-a-sidebar
 */
function _metamorph_widgets_init() {
	register_sidebar(
		array(
			'name'          => __( 'Footer', '_metamorph' ),
			'id'            => 'sidebar-1',
			'description'   => __( 'Add widgets here to appear in your footer.', '_metamorph' ),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h2 class="widget-title">',
			'after_title'   => '</h2>',
		)
	);
}
add_action( 'widgets_init', '_metamorph_widgets_init' );


function my_theme_register_blocks() {
    register_block_type( __DIR__ . '/blocks/whitecard' );
    register_block_type( __DIR__ . '/blocks/thumbnail' );
    register_block_type( __DIR__ . '/blocks/grid' );
    register_block_type( __DIR__ . '/blocks/portfolio' );
    register_block_type( __DIR__ . '/blocks/about' );
}
add_action( 'init', 'my_theme_register_blocks' );

add_action( 'init', function() {
    // Block inline styles to remove
    $inline_styles = [
        'wp-block-columns',
        'wp-block-column',
        'wp-block-archives',
        'wp-block-categories',
        'wp-block-heading',
        'wp-block-latest-comments',
        'wp-block-latest-posts',
        'wp-block-search',
        'wp-block-group',
        'global-styles',
        'core-block-supports',      // often missed — block gap / typography etc
    ];

    foreach ( $inline_styles as $handle ) {
        wp_dequeue_style( $handle );
        wp_deregister_style( $handle );
    }

}, 100 ); 
add_action( 'wp_enqueue_scripts', function() {
    wp_dequeue_style( 'global-styles' );
    wp_deregister_style( 'global-styles' );
}, PHP_INT_MAX );

remove_action( 'wp_enqueue_scripts', 'wp_enqueue_global_styles' );
remove_action( 'wp_footer', 'wp_enqueue_global_styles', 1 );

/**
 * Enqueue scripts and styles.
 */
function _metamorph_scripts() {
	wp_enqueue_style( '_metamorph-style', get_stylesheet_uri(), array(), _METAMORPH_VERSION );
	wp_enqueue_script( '_metamorph-script', get_template_directory_uri() . '/js/script.min.js', array(), _METAMORPH_VERSION, true );

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', '_metamorph_scripts' );

/**
 * Enqueue the block editor script.
 */
function _metamorph_enqueue_block_editor_script() {
	$current_screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;

	if (
		$current_screen &&
		$current_screen->is_block_editor() &&
		'widgets' !== $current_screen->id
	) {
		wp_enqueue_script(
			'_metamorph-editor',
			get_template_directory_uri() . '/js/block-editor.min.js',
			array(
				'wp-blocks',
				'wp-edit-post',
			),
			_METAMORPH_VERSION,
			true
		);
		wp_add_inline_script( '_metamorph-editor', "tailwindTypographyClasses = '" . esc_attr( _METAMORPH_TYPOGRAPHY_CLASSES ) . "'.split(' ');", 'before' );
	}
}
add_action( 'enqueue_block_assets', '_metamorph_enqueue_block_editor_script' );

/**
 * Add the Tailwind Typography classes to TinyMCE.
 *
 * @param array $settings TinyMCE settings.
 * @return array
 */
function _metamorph_tinymce_add_class( $settings ) {
	$settings['body_class'] = _METAMORPH_TYPOGRAPHY_CLASSES;
	return $settings;
}
add_filter( 'tiny_mce_before_init', '_metamorph_tinymce_add_class' );

/**
 * Limit the block editor to heading levels supported by Tailwind Typography.
 *
 * @param array  $args Array of arguments for registering a block type.
 * @param string $block_type Block type name including namespace.
 * @return array
 */
function _metamorph_modify_heading_levels( $args, $block_type ) {
	if ( 'core/heading' !== $block_type ) {
		return $args;
	}

	// Remove <h1>, <h5> and <h6>.
	$args['attributes']['levelOptions']['default'] = array( 2, 3, 4 );

	return $args;
}
add_filter( 'register_block_type_args', '_metamorph_modify_heading_levels', 10, 2 );

/**
 * Custom template tags for this theme.
 */
require get_template_directory() . '/inc/template-tags.php';

/**
 * Functions which enhance the theme by hooking into WordPress.
 */
require get_template_directory() . '/inc/template-functions.php';
