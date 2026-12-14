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
		<p><?php esc_html_e( "Twelve rooms inside the UNESCO heritage zone. Our direct rate is never higher than a third party's.", 'indigohouse-blog' ); ?></p>
		<a class="btn-sidebar-book"
		   href="<?php echo esc_url( indigo_booking_url() ); ?>"
		   target="_blank"
		   rel="noopener noreferrer">
			<?php esc_html_e( 'Book direct', 'indigohouse-blog' ); ?>
		</a>
	</div>

</aside><!-- .sidebar -->
