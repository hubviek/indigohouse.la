<?php
/**
 * Stay with us — Deluxe Double photo, direct-rate line, Book direct + WhatsApp.
 *
 * @param array $args {
 *     @type string $variant 'full' (home page) or 'compact' (end of a post).
 * }
 *
 * @package indigohouse-blog
 */

$variant = ( isset( $args['variant'] ) && 'compact' === $args['variant'] ) ? 'compact' : 'full';
$image   = (string) get_theme_mod( 'indigo_stay_image', INDIGO_MAIN_SITE_IMAGES . 'room-dlb-1.webp' );
$alt     = (string) get_theme_mod( 'indigo_stay_image_alt', __( 'Deluxe Double Room with balcony, Indigo House Luang Prabang', 'indigohouse-blog' ) );

// Pre-filled WhatsApp message; on a post it names the story the reader came from.
$wa_text = is_singular( 'post' )
	/* translators: %s: post title */
	? sprintf( __( 'Hello Indigo House, I just read "%s" on your journal and have a question about staying with you.', 'indigohouse-blog' ), wp_strip_all_tags( get_the_title() ) )
	: __( 'Hello Indigo House, I have a question about staying with you.', 'indigohouse-blog' );
$wa_url  = indigo_whatsapp_url( $wa_text );
$heading_id = 'stay-heading-' . $variant;
?>

<section class="stay-with-us stay-with-us--<?php echo esc_attr( $variant ); ?>" aria-labelledby="<?php echo esc_attr( $heading_id ); ?>">
	<?php if ( $image ) : ?>
		<div class="stay-with-us__media">
			<?php indigo_customizer_image( $image, $alt, 'large', array( 'sizes' => '(min-width: 900px) 50vw, 100vw' ) ); ?>
		</div>
	<?php endif; ?>

	<div class="stay-with-us__body">
		<p class="section-kicker"><?php esc_html_e( 'Stay with us', 'indigohouse-blog' ); ?></p>
		<h2 id="<?php echo esc_attr( $heading_id ); ?>" class="stay-with-us__title">
			<?php esc_html_e( 'A balcony over the Night Market', 'indigohouse-blog' ); ?>
		</h2>
		<p class="stay-with-us__text">
			<?php
			if ( 'compact' === $variant ) {
				esc_html_e( 'Our Deluxe Double Room has a private balcony over the Night Market, minutes on foot from the temples and the morning alms.', 'indigohouse-blog' );
			} else {
				esc_html_e( 'Indigo House is a 12-room heritage hotel inside the UNESCO World Heritage zone. Our Deluxe Double Room has a private balcony over the Night Market, and every room is step-free with our new elevator.', 'indigohouse-blog' );
			}
			?>
		</p>
		<p class="stay-with-us__rate"><?php esc_html_e( "Book with us directly: our direct rate is never higher than a third party's.", 'indigohouse-blog' ); ?></p>

		<div class="stay-with-us__actions">
			<a class="btn btn--primary"
			   href="<?php echo esc_url( indigo_booking_url() ); ?>"
			   target="_blank"
			   rel="noopener">
				<?php esc_html_e( 'Book direct', 'indigohouse-blog' ); ?>
				<span class="screen-reader-text"><?php esc_html_e( '(opens in a new tab)', 'indigohouse-blog' ); ?></span>
			</a>
			<?php if ( $wa_url ) : ?>
				<a class="btn btn--secondary"
				   href="<?php echo esc_url( $wa_url ); ?>"
				   target="_blank"
				   rel="noopener">
					<?php esc_html_e( 'Ask on WhatsApp', 'indigohouse-blog' ); ?>
					<span class="screen-reader-text"><?php esc_html_e( '(opens in a new tab)', 'indigohouse-blog' ); ?></span>
				</a>
			<?php endif; ?>
		</div>
	</div>
</section>
