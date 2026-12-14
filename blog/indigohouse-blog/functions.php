<?php
/**
 * Theme functions
 *
 * @package indigohouse-blog
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'INDIGO_BLOG_VERSION', '2.0.0' );

/* Load inc files */
require get_template_directory() . '/inc/enqueue.php';
require get_template_directory() . '/inc/customizer.php';
require get_template_directory() . '/inc/template-tags.php';
require get_template_directory() . '/inc/journal.php';
if ( is_admin() ) {
	require get_template_directory() . '/inc/admin-tools.php';
}

/**
 * Theme setup
 */
function indigo_blog_setup() {
	load_theme_textdomain( 'indigohouse-blog', get_template_directory() . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'editor-styles' );

	add_theme_support( 'html5', array(
		'search-form',
		'comment-form',
		'comment-list',
		'gallery',
		'caption',
		'style',
		'script',
	) );

	add_theme_support( 'custom-logo', array(
		'height'      => 72,
		'width'       => 220,
		'flex-height' => true,
		'flex-width'  => true,
	) );

	add_image_size( 'indigo-card', 700, 438, true );
	add_image_size( 'indigo-hero', 1200, 675, true );

	register_nav_menus( array(
		'primary' => esc_html__( 'Primary Navigation', 'indigohouse-blog' ),
		'footer'  => esc_html__( 'Footer Navigation', 'indigohouse-blog' ),
	) );
}
add_action( 'after_setup_theme', 'indigo_blog_setup' );

/**
 * Register sidebar
 */
function indigo_blog_register_sidebars() {
	register_sidebar( array(
		'name'          => esc_html__( 'Main Sidebar', 'indigohouse-blog' ),
		'id'            => 'sidebar-1',
		'description'   => esc_html__( 'Widgets in the blog sidebar.', 'indigohouse-blog' ),
		'before_widget' => '<div id="%1$s" class="widget %2$s">',
		'after_widget'  => '</div>',
		'before_title'  => '<h3 class="widget-title">',
		'after_title'   => '</h3>',
	) );
}
add_action( 'widgets_init', 'indigo_blog_register_sidebars' );

/**
 * Custom excerpt length
 */
function indigo_blog_excerpt_length( $length ) {
	return 24;
}
add_filter( 'excerpt_length', 'indigo_blog_excerpt_length' );

/**
 * Custom excerpt more
 */
function indigo_blog_excerpt_more( $more ) {
	return '&hellip;';
}
add_filter( 'excerpt_more', 'indigo_blog_excerpt_more' );

/**
 * Content width
 */
function indigo_blog_content_width() {
	$GLOBALS['content_width'] = 720;
}
add_action( 'after_setup_theme', 'indigo_blog_content_width', 0 );
