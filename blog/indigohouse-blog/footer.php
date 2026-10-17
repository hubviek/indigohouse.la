<?php
/**
 * Footer template
 *
 * @package indigohouse-blog
 */
?>

<footer class="site-footer" id="colophon" role="contentinfo">
	<div class="site-container">
		<div class="footer-grid">

			<!-- Brand + Social -->
			<div class="footer-brand">
				<a href="<?php echo esc_url( get_theme_mod( 'indigo_main_site_url', 'https://indigohouse.la' ) ); ?>" class="footer-logo">
					<?php if ( has_custom_logo() ) : ?>
						<?php the_custom_logo(); ?>
					<?php else : ?>
						<img src="<?php echo esc_url( get_template_directory_uri() . '/images/logo-white.png' ); ?>" alt="<?php esc_attr_e( 'Indigo House', 'indigohouse-blog' ); ?>" class="footer-logo-img">
					<?php endif; ?>
				</a>
				<p class="footer-tagline">
					<?php esc_html_e( 'A heritage hotel in the heart of Luang Prabang, where quiet luxury meets the soul of Laos.', 'indigohouse-blog' ); ?>
				</p>
				<div class="footer-social">
					<?php $fb = get_theme_mod( 'indigo_facebook', '' ); ?>
					<?php if ( $fb ) : ?>
					<a href="<?php echo esc_url( $fb ); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php esc_attr_e( 'Facebook', 'indigohouse-blog' ); ?>">f</a>
					<?php endif; ?>
					<?php $ig = get_theme_mod( 'indigo_instagram', '' ); ?>
					<?php if ( $ig ) : ?>
					<a href="<?php echo esc_url( $ig ); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php esc_attr_e( 'Instagram', 'indigohouse-blog' ); ?>">&#9632;</a>
					<?php endif; ?>
					<?php $yt = get_theme_mod( 'indigo_youtube', '' ); ?>
					<?php if ( $yt ) : ?>
					<a href="<?php echo esc_url( $yt ); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php esc_attr_e( 'YouTube', 'indigohouse-blog' ); ?>">&#9654;</a>
					<?php endif; ?>
				</div>
			</div>

			<!-- Navigate -->
			<div class="footer-nav">
				<h3 class="footer-col-title"><?php esc_html_e( 'Navigate', 'indigohouse-blog' ); ?></h3>
				<?php if ( has_nav_menu( 'footer' ) ) : ?>
					<?php wp_nav_menu( array(
						'theme_location' => 'footer',
						'container'      => false,
						'depth'          => 1,
						'fallback_cb'    => false,
					) ); ?>
				<?php else : ?>
				<ul>
					<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Journal', 'indigohouse-blog' ); ?></a></li>
					<li><a href="<?php echo esc_url( get_theme_mod( 'indigo_main_site_url', 'https://indigohouse.la' ) ); ?>"><?php esc_html_e( 'Main Site', 'indigohouse-blog' ); ?></a></li>
					<li><a href="<?php echo esc_url( get_post_type_archive_link( 'post' ) ); ?>"><?php esc_html_e( 'All Stories', 'indigohouse-blog' ); ?></a></li>
					<li><a href="<?php echo esc_url( get_theme_mod( 'indigo_booking_url', 'https://live.ipms247.com/booking/book-rooms-288738' ) ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Book Direct', 'indigohouse-blog' ); ?></a></li>
				</ul>
				<?php endif; ?>
			</div>

			<!-- Contact -->
			<div class="footer-contact">
				<h3 class="footer-col-title"><?php esc_html_e( 'Contact', 'indigohouse-blog' ); ?></h3>
				<?php $phone = get_theme_mod( 'indigo_phone', '' ); ?>
				<?php $wa    = get_theme_mod( 'indigo_whatsapp', '' ); ?>
				<p>
					<?php if ( $phone ) : ?>
					<a href="tel:<?php echo esc_attr( $phone ); ?>"><?php echo esc_html( $phone ); ?></a><br>
					<?php endif; ?>
					<?php if ( $wa ) : ?>
					<a href="https://wa.me/<?php echo esc_attr( $wa ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'WhatsApp', 'indigohouse-blog' ); ?></a><br>
					<?php endif; ?>
					<a href="<?php echo esc_url( get_theme_mod( 'indigo_main_site_url', 'https://indigohouse.la' ) ); ?>"><?php esc_html_e( 'indigohouse.la', 'indigohouse-blog' ); ?></a>
				</p>
			</div>

			<!-- Address -->
			<div class="footer-address">
				<h3 class="footer-col-title"><?php esc_html_e( 'Find Us', 'indigohouse-blog' ); ?></h3>
				<p>
					<?php esc_html_e( 'Indigo House', 'indigohouse-blog' ); ?><br>
					<?php esc_html_e( 'Luang Prabang', 'indigohouse-blog' ); ?><br>
					<?php esc_html_e( 'Laos PDR', 'indigohouse-blog' ); ?><br>
					<br>
					<a href="<?php echo esc_url( get_theme_mod( 'indigo_booking_url', 'https://live.ipms247.com/booking/book-rooms-288738' ) ); ?>"
					   target="_blank"
					   rel="noopener noreferrer"
					   style="color:var(--aged-gold);font-size:.7rem;letter-spacing:.12em;text-transform:uppercase;border-bottom:1px solid currentColor;padding-bottom:1px;">
						<?php esc_html_e( 'Book Your Stay ↗', 'indigohouse-blog' ); ?>
					</a>
				</p>
			</div>

		</div><!-- .footer-grid -->
	</div>

	<div class="footer-bar">
		<div class="site-container" style="display:flex;flex-wrap:wrap;gap:1rem;align-items:center;justify-content:space-between;width:100%;">
			<span>
				&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?>
				<?php esc_html_e( 'Indigo House, Luang Prabang. All rights reserved.', 'indigohouse-blog' ); ?>
			</span>
			<nav class="footer-legal" aria-label="<?php esc_attr_e( 'Legal navigation', 'indigohouse-blog' ); ?>">
				<a href="<?php echo esc_url( home_url( '/privacy-policy' ) ); ?>"><?php esc_html_e( 'Privacy', 'indigohouse-blog' ); ?></a>
				<a href="<?php echo esc_url( home_url( '/terms' ) ); ?>"><?php esc_html_e( 'Terms', 'indigohouse-blog' ); ?></a>
			</nav>
		</div>
	</div>

</footer><!-- .site-footer -->

<?php wp_footer(); ?>
</body>
</html>
