<?php
/**
 * Sidebar template
 *
 * @package indigohouse-blog
 */
?>

<aside class="sidebar" id="secondary" role="complementary" aria-label="<?php esc_attr_e( 'Blog sidebar', 'indigohouse-blog' ); ?>">

	<?php if ( is_active_sidebar( 'sidebar-1' ) ) : ?>
		<?php dynamic_sidebar( 'sidebar-1' ); ?>
	<?php endif; ?>

	<!-- Hard-coded booking mini card -->
	<div class="widget sidebar-booking">
		<h3 class="widget-title"><?php esc_html_e( 'Ready to Visit?', 'indigohouse-blog' ); ?></h3>
		<p><?php esc_html_e( 'Twelve rooms, heritage courtyards, and the heart of Luang Prabang at your door.', 'indigohouse-blog' ); ?></p>
		<a class="btn-sidebar-book"
		   href="<?php echo esc_url( get_theme_mod( 'indigo_booking_url', 'https://live.ipms247.com/booking/book-rooms-288738' ) ); ?>"
		   target="_blank"
		   rel="noopener noreferrer">
			<?php esc_html_e( 'Book Direct — Best Rate ↗', 'indigohouse-blog' ); ?>
		</a>
	</div>

</aside><!-- .sidebar -->
