<?php
/**
 * Enqueue scripts and styles
 *
 * @package indigohouse-blog
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Add Google Fonts preconnect to <head>
 */
function indigo_blog_preconnect_fonts() {
	echo '<link rel="preconnect" href="https://fonts.googleapis.com">' . "\n";
	echo '<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>' . "\n";
}
add_action( 'wp_head', 'indigo_blog_preconnect_fonts', 1 );

/**
 * Enqueue styles and scripts
 */
function indigo_blog_enqueue() {
	/* Google Fonts */
	wp_enqueue_style(
		'indigo-blog-fonts',
		'https://fonts.googleapis.com/css2?family=Jost:wght@400;500;600&family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400&display=swap',
		array(),
		null
	);

	/* Main stylesheet */
	$style_path = get_stylesheet_directory() . '/style.css';
	wp_enqueue_style(
		'indigo-blog-style',
		get_stylesheet_uri(),
		array( 'indigo-blog-fonts' ),
		file_exists( $style_path ) ? filemtime( $style_path ) : INDIGO_BLOG_VERSION
	);

	/* Main JS — deferred */
	$main_js_path = get_template_directory() . '/js/main.js';
	wp_enqueue_script(
		'indigo-blog-main',
		get_template_directory_uri() . '/js/main.js',
		array(),
		file_exists( $main_js_path ) ? filemtime( $main_js_path ) : INDIGO_BLOG_VERSION,
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);

	/* Pass data to JS */
	wp_localize_script( 'indigo-blog-main', 'indigoBlog', array(
		'ajaxUrl' => admin_url( 'admin-ajax.php' ),
		'i18n'    => array(
			'loadMore'    => esc_html__( 'Load more stories', 'indigohouse-blog' ),
			'loading'     => esc_html__( 'Loading…', 'indigohouse-blog' ),
			'endOfPosts'  => esc_html__( '— You\'ve reached the beginning —', 'indigohouse-blog' ),
			'newPosts'    => esc_html__( 'New stories loaded.', 'indigohouse-blog' ),
			'allStories'  => esc_html__( 'Showing all stories.', 'indigohouse-blog' ),
			/* translators: %s: category name */
			'filteredOne' => esc_html__( 'Showing 1 story in %s.', 'indigohouse-blog' ),
			/* translators: 1: number of stories, 2: category name */
			'filtered'    => esc_html__( 'Showing %1$s stories in %2$s.', 'indigohouse-blog' ),
			/* translators: %s: category name */
			'noneLoaded'  => esc_html__( 'No %s stories on this page yet.', 'indigohouse-blog' ),
			/* translators: %s: category name */
			'seeAll'      => esc_html__( 'See all %s stories', 'indigohouse-blog' ),
			'copied'      => esc_html__( 'Link copied', 'indigohouse-blog' ),
		),
	) );

	/* Comments reply script */
	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'indigo_blog_enqueue' );
