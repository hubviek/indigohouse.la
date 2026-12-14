<?php
/**
 * Template tags
 *
 * @package indigohouse-blog
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Reading time estimate.
 * Returns translated string like "4 min read".
 */
function indigo_reading_time( int $post_id = 0 ): string {
	$post_id  = $post_id ?: get_the_ID();
	$content  = get_post_field( 'post_content', $post_id );
	$words    = str_word_count( wp_strip_all_tags( $content ) );
	$minutes  = max( 1, (int) round( $words / 200 ) );

	return sprintf(
		/* translators: %d: number of minutes */
		_n( '%d min read', '%d min read', $minutes, 'indigohouse-blog' ),
		$minutes
	);
}

/**
 * Posted-on meta: date + author + reading time.
 */
function indigo_posted_on(): void {
	$time_string = sprintf(
		'<time class="entry-date published" datetime="%1$s">%2$s</time>',
		esc_attr( get_the_date( DATE_W3C ) ),
		esc_html( get_the_date() )
	);

	$author_display = sprintf(
		'<span class="author vcard"><a href="%1$s">%2$s</a></span>',
		esc_url( get_author_posts_url( get_the_author_meta( 'ID' ) ) ),
		esc_html( get_the_author() )
	);

	echo wp_kses_post(
		$author_display
		. '<span class="sep"> &middot; </span>'
		. $time_string
		. '<span class="sep"> &middot; </span>'
		. '<span class="reading-time">' . esc_html( indigo_reading_time() ) . '</span>'
	);
}

/**
 * Category eyebrow for a post.
 * Returns first category as a styled eyebrow link, or empty string.
 */
function indigo_category_eyebrow( int $post_id = 0 ): string {
	$post_id = $post_id ?: get_the_ID();
	$cats    = get_the_category( $post_id );
	if ( empty( $cats ) ) {
		return '';
	}
	$cat = $cats[0];
	return sprintf(
		'<a href="%1$s" class="eyebrow post-category">%2$s</a>',
		esc_url( get_category_link( $cat->term_id ) ),
		esc_html( $cat->name )
	);
}

/**
 * Output post thumbnail wrapped in aspect-ratio container.
 *
 * @param string $size       Image size.
 * @param string $wrap_class CSS class on the wrapper.
 * @param bool   $lazy       Whether to lazy load (false = fetchpriority high).
 */
function indigo_post_thumbnail( string $size = 'indigo-card', string $wrap_class = 'post-card-image', bool $lazy = true, string $sizes = '' ): void {
	if ( ! has_post_thumbnail() ) {
		// Branded placeholder until the post gets a featured image.
		echo '<div class="' . esc_attr( $wrap_class ) . ' post-card-no-image" aria-hidden="true"><span class="placeholder-mark">'
			. esc_html__( 'Indigo House Journal', 'indigohouse-blog' ) . '</span></div>';
		return;
	}

	$attr = array(
		'class'    => 'post-thumb-img',
		'alt'      => indigo_thumbnail_alt(),
		'decoding' => 'async',
	);
	if ( '' !== $sizes ) {
		$attr['sizes'] = $sizes;
	}

	if ( $lazy ) {
		$attr['loading'] = 'lazy';
	} else {
		$attr['fetchpriority'] = 'high';
		$attr['loading']       = 'eager';
	}

	echo '<div class="' . esc_attr( $wrap_class ) . '">';
	the_post_thumbnail( $size, $attr );
	echo '</div>';
}

/**
 * Render pagination for post lists.
 */
function indigo_posts_pagination(): void {
	global $wp_query;
	if ( $wp_query->max_num_pages <= 1 ) {
		return;
	}

	the_posts_pagination( array(
		'mid_size'           => 1,
		'prev_text'          => '&larr; ' . esc_html__( 'Newer', 'indigohouse-blog' ),
		'next_text'          => esc_html__( 'Older', 'indigohouse-blog' ) . ' &rarr;',
		'screen_reader_text' => esc_html__( 'Posts navigation', 'indigohouse-blog' ),
		'aria_label'         => esc_html__( 'Posts navigation', 'indigohouse-blog' ),
		'class'              => 'indigo-pagination',
	) );
}

/**
 * Related posts for the current single post.
 * Same-category posts first; recent posts only fill any gap so there are
 * always $limit cards while a category is still small.
 */
function indigo_related_posts( int $limit = 3 ): WP_Query {
	$post_id = get_the_ID();
	$cats    = get_the_category( $post_id );
	$cat_ids = $cats ? array( (int) $cats[0]->term_id ) : array();

	$args = array(
		'posts_per_page'      => $limit,
		'post__not_in'        => array( $post_id ),
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true,
		'orderby'             => 'date',
	);
	if ( $cat_ids ) {
		$args['category__in'] = $cat_ids;
	}

	$query = new WP_Query( $args );

	// Fall back to recent posts if the category had fewer than $limit others.
	if ( $cat_ids && $query->post_count < $limit ) {
		$fallback = new WP_Query( array(
			'posts_per_page'      => $limit - $query->post_count,
			'post__not_in'        => array_merge( array( $post_id ), wp_list_pluck( $query->posts, 'ID' ) ),
			'ignore_sticky_posts' => true,
			'no_found_rows'       => true,
			'orderby'             => 'date',
		) );
		$query->posts      = array_merge( $query->posts, $fallback->posts );
		$query->post_count = count( $query->posts );
	}

	return $query;
}
