<?php
/**
 * Indigo House Journal — helpers, home query and newsletter signup.
 *
 * @package indigohouse-blog
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'INDIGO_DEFAULT_BOOKING_URL', 'https://live.ipms247.com/booking/book-rooms-288738' );
define( 'INDIGO_DEFAULT_WHATSAPP', '8562091222818' );
define( 'INDIGO_DEFAULT_NEWSLETTER_TO', 'sales@indigohouse.la' );
define( 'INDIGO_MAIN_SITE_IMAGES', 'https://indigohouse.la/assets/images/' );

/* -------------------------------------------------------------------------
   Basic settings
------------------------------------------------------------------------- */

/**
 * The 5 journal categories, slug => name, in menu order.
 */
function indigo_journal_categories(): array {
	return array(
		'things-to-do' => __( 'Things to do', 'indigohouse-blog' ),
		'food-coffee'  => __( 'Food & coffee', 'indigohouse-blog' ),
		'culture'      => __( 'Culture', 'indigohouse-blog' ),
		'travel-tips'  => __( 'Travel tips', 'indigohouse-blog' ),
		'hotel-news'   => __( 'Hotel news', 'indigohouse-blog' ),
	);
}

function indigo_booking_url(): string {
	return (string) get_theme_mod( 'indigo_booking_url', INDIGO_DEFAULT_BOOKING_URL );
}

function indigo_main_site_url(): string {
	return (string) get_theme_mod( 'indigo_main_site_url', 'https://indigohouse.la' );
}

/**
 * WhatsApp number as digits only (wa.me format).
 */
function indigo_whatsapp_number(): string {
	return preg_replace( '/\D+/', '', (string) get_theme_mod( 'indigo_whatsapp', INDIGO_DEFAULT_WHATSAPP ) );
}

/**
 * wa.me link to the hotel, optionally with a pre-filled message.
 */
function indigo_whatsapp_url( string $text = '' ): string {
	$number = indigo_whatsapp_number();
	if ( '' === $number ) {
		return '';
	}
	$url = 'https://wa.me/' . $number;
	if ( '' !== $text ) {
		$url .= '?text=' . rawurlencode( $text );
	}
	return $url;
}

/**
 * Privacy policy link: WordPress privacy page if set, else the main site page.
 */
function indigo_privacy_url(): string {
	$url = get_privacy_policy_url();
	return $url ? $url : trailingslashit( indigo_main_site_url() ) . 'privacy.html';
}

/* -------------------------------------------------------------------------
   Featured post and home grid
------------------------------------------------------------------------- */

/**
 * The featured post: newest sticky post if any, otherwise the newest post.
 */
function indigo_featured_post_id(): int {
	static $id = null;
	if ( null !== $id ) {
		return $id;
	}

	$id     = 0;
	$sticky = array_filter( array_map( 'intval', (array) get_option( 'sticky_posts' ) ) );
	$args   = array(
		'post_type'           => 'post',
		'post_status'         => 'publish',
		'posts_per_page'      => 1,
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true,
		'fields'              => 'ids',
	);

	if ( $sticky ) {
		$ids = get_posts( $args + array( 'post__in' => $sticky ) );
		$id  = $ids ? (int) $ids[0] : 0;
	}
	if ( ! $id ) {
		$ids = get_posts( $args );
		$id  = $ids ? (int) $ids[0] : 0;
	}
	return $id;
}

/**
 * Show the featured post in the "Latest stories" grid too while the
 * journal has fewer than 7 published posts, so the grid is never empty.
 */
function indigo_grid_includes_featured(): bool {
	$count = (int) wp_count_posts( 'post' )->publish;
	return (bool) apply_filters( 'indigo_grid_includes_featured', $count < 7, $count );
}

/**
 * Home main query: plain date order (the featured slot handles sticky
 * posts), and the featured post left out once there are 7+ posts.
 * Done here rather than in the loop so pagination stays even.
 */
function indigo_home_query( WP_Query $query ): void {
	if ( is_admin() || ! $query->is_main_query() || ! $query->is_home() ) {
		return;
	}
	$query->set( 'ignore_sticky_posts', true );

	if ( ! indigo_grid_includes_featured() ) {
		$featured = indigo_featured_post_id();
		if ( $featured ) {
			$query->set( 'post__not_in', array( $featured ) );
		}
	}
}
add_action( 'pre_get_posts', 'indigo_home_query' );

/* -------------------------------------------------------------------------
   Images
------------------------------------------------------------------------- */

/**
 * Alt text for a post's featured image: the image's own alt, else the title.
 */
function indigo_thumbnail_alt( int $post_id = 0 ): string {
	$post_id = $post_id ?: get_the_ID();
	$alt     = trim( (string) get_post_meta( get_post_thumbnail_id( $post_id ), '_wp_attachment_image_alt', true ) );
	return '' !== $alt ? $alt : wp_strip_all_tags( get_the_title( $post_id ) );
}

/**
 * Print an image chosen in the Customizer (stored as a URL).
 * Media Library images get srcset/sizes; external URLs print a plain <img>.
 */
function indigo_customizer_image( string $url, string $alt, string $size = 'large', array $attr = array() ): void {
	if ( '' === $url ) {
		return;
	}
	$attr = array_merge(
		array(
			'loading'  => 'lazy',
			'decoding' => 'async',
		),
		$attr,
		array( 'alt' => $alt )
	);

	$attachment_id = attachment_url_to_postid( $url );
	if ( $attachment_id ) {
		echo wp_get_attachment_image( $attachment_id, $size, false, $attr );
		return;
	}

	$html = '<img src="' . esc_url( $url ) . '"';
	foreach ( $attr as $name => $value ) {
		$html .= ' ' . esc_attr( $name ) . '="' . esc_attr( $value ) . '"';
	}
	echo $html . '>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- every part escaped above.
}

/* -------------------------------------------------------------------------
   Sharing
------------------------------------------------------------------------- */

/**
 * Share links for a post: Facebook and WhatsApp.
 */
function indigo_share_links( int $post_id = 0 ): array {
	$post_id = $post_id ?: get_the_ID();
	$url     = get_permalink( $post_id );
	$title   = wp_strip_all_tags( get_the_title( $post_id ) );

	return array(
		'facebook' => array(
			'label' => __( 'Facebook', 'indigohouse-blog' ),
			'url'   => 'https://www.facebook.com/sharer/sharer.php?u=' . rawurlencode( $url ),
		),
		'whatsapp' => array(
			'label' => __( 'WhatsApp', 'indigohouse-blog' ),
			'url'   => 'https://wa.me/?text=' . rawurlencode( $title . ' ' . $url ),
		),
	);
}

/* -------------------------------------------------------------------------
   Newsletter signup
   Signups are emailed to the hotel and also kept in the
   `indigo_newsletter_signups` option (Tools → Journal setup) so none are
   lost if mail fails. No nonce: the form sits on cached public pages, where
   a nonce would expire and block real signups. The honeypot and an
   IP rate limit stop bots instead.
------------------------------------------------------------------------- */

function indigo_newsletter_recipient(): string {
	$to = sanitize_email( (string) get_theme_mod( 'indigo_newsletter_to', INDIGO_DEFAULT_NEWSLETTER_TO ) );
	return $to ? $to : get_option( 'admin_email' );
}

function indigo_newsletter_handle(): void {
	$back = wp_get_referer();
	$back = $back ? remove_query_arg( 'newsletter', $back ) : home_url( '/' );
	$back = strtok( $back, '#' );

	$finish = static function ( string $status ) use ( $back ) {
		wp_safe_redirect( add_query_arg( 'newsletter', $status, $back ) . '#newsletter' );
		exit;
	};

	// Honeypot: real people never see or fill this field. Pretend success.
	if ( ! empty( $_POST['website'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Missing
		$finish( 'ok' );
	}

	$email = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Missing
	if ( ! is_email( $email ) ) {
		$finish( 'invalid' );
	}

	// At most 3 signups per IP address per hour.
	$ip       = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
	$rate_key = 'indigo_nl_' . md5( $ip );
	$attempts = (int) get_transient( $rate_key );
	if ( $attempts >= 3 ) {
		$finish( 'error' );
	}
	set_transient( $rate_key, $attempts + 1, HOUR_IN_SECONDS );

	$signups = get_option( 'indigo_newsletter_signups', array() );
	$signups = is_array( $signups ) ? $signups : array();
	foreach ( $signups as $row ) {
		if ( isset( $row['email'] ) && strtolower( $row['email'] ) === strtolower( $email ) ) {
			$finish( 'ok' ); // Already on the list.
		}
	}

	$source = $back;
	$sent   = wp_mail(
		indigo_newsletter_recipient(),
		/* translators: %s: subscriber email address */
		sprintf( __( 'New newsletter signup: %s', 'indigohouse-blog' ), $email ),
		sprintf(
			/* translators: 1: email, 2: page URL, 3: date */
			__( "Someone joined the monthly Luang Prabang letter.\n\nEmail: %1\$s\nSigned up on: %2\$s\nDate: %3\$s\n\nAll signups are also listed in WordPress under Tools > Journal setup.", 'indigohouse-blog' ),
			$email,
			$source,
			wp_date( 'j F Y, H:i' )
		),
		array( 'Reply-To: ' . $email )
	);

	$signups[] = array(
		'email'  => $email,
		'date'   => current_time( 'mysql' ),
		'source' => esc_url_raw( $source ),
		'mailed' => (bool) $sent,
	);

	if ( false === get_option( 'indigo_newsletter_signups', false ) ) {
		add_option( 'indigo_newsletter_signups', $signups, '', false );
	} else {
		update_option( 'indigo_newsletter_signups', $signups, false );
	}

	// The signup is saved even if the email failed, so the visitor is still on the list.
	$finish( 'ok' );
}
add_action( 'admin_post_nopriv_indigo_newsletter', 'indigo_newsletter_handle' );
add_action( 'admin_post_indigo_newsletter', 'indigo_newsletter_handle' );

/**
 * Status of the last newsletter submission, read from the redirect URL.
 */
function indigo_newsletter_status(): string {
	$status = isset( $_GET['newsletter'] ) ? sanitize_key( wp_unslash( $_GET['newsletter'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	return in_array( $status, array( 'ok', 'invalid', 'error' ), true ) ? $status : '';
}
