<?php
/**
 * Header template — fixed nav + mobile drawer
 *
 * @package indigohouse-blog
 */
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="profile" href="https://gmpg.org/xfn/11">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="skip-link screen-reader-text" href="#main">
	<?php esc_html_e( 'Skip to content', 'indigohouse-blog' ); ?>
</a>

<div aria-live="polite" aria-atomic="true" class="sr-live" id="posts-live-region"></div>

<header class="site-header" id="site-header" role="banner">
	<div class="nav-inner">

		<!-- Logo -->
		<div class="site-logo">
			<?php if ( has_custom_logo() ) : ?>
				<?php the_custom_logo(); ?>
			<?php else : ?>
				<a href="<?php echo esc_url( get_theme_mod( 'indigo_main_site_url', 'https://indigohouse.la' ) ); ?>">
					<img src="<?php echo esc_url( get_template_directory_uri() . '/images/logo-white.png' ); ?>" alt="<?php esc_attr_e( 'Indigo House', 'indigohouse-blog' ); ?>">
				</a>
			<?php endif; ?>
		</div>

		<!-- Center nav — desktop only -->
		<?php if ( has_nav_menu( 'primary' ) ) : ?>
		<nav class="nav-center-wrap" aria-label="<?php esc_attr_e( 'Primary navigation', 'indigohouse-blog' ); ?>">
			<?php wp_nav_menu( array(
				'theme_location' => 'primary',
				'menu_class'     => 'nav-center',
				'container'      => false,
				'depth'          => 1,
				'fallback_cb'    => false,
			) ); ?>
		</nav>
		<?php else : ?>
		<nav class="nav-center-wrap" aria-label="<?php esc_attr_e( 'Primary navigation', 'indigohouse-blog' ); ?>">
			<ul class="nav-center">
				<li><a href="<?php echo esc_url( get_theme_mod( 'indigo_main_site_url', 'https://indigohouse.la' ) ); ?>"><?php esc_html_e( 'Home', 'indigohouse-blog' ); ?></a></li>
				<li><a href="<?php echo esc_url( trailingslashit( get_theme_mod( 'indigo_main_site_url', 'https://indigohouse.la' ) ) . '#rooms' ); ?>"><?php esc_html_e( 'Rooms', 'indigohouse-blog' ); ?></a></li>
				<li><a href="<?php echo esc_url( trailingslashit( get_theme_mod( 'indigo_main_site_url', 'https://indigohouse.la' ) ) . '#dining' ); ?>"><?php esc_html_e( 'Dining', 'indigohouse-blog' ); ?></a></li>
				<li><a href="<?php echo esc_url( trailingslashit( get_theme_mod( 'indigo_main_site_url', 'https://indigohouse.la' ) ) . '#packages' ); ?>"><?php esc_html_e( 'Packages', 'indigohouse-blog' ); ?></a></li>
				<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>" <?php if ( is_home() || is_front_page() ) { echo 'aria-current="page"'; } ?>><?php esc_html_e( 'Journal', 'indigohouse-blog' ); ?></a></li>
				<li><a href="<?php echo esc_url( trailingslashit( get_theme_mod( 'indigo_main_site_url', 'https://indigohouse.la' ) ) . '#reviews' ); ?>"><?php esc_html_e( 'Reviews', 'indigohouse-blog' ); ?></a></li>
				<li><a href="<?php echo esc_url( trailingslashit( get_theme_mod( 'indigo_main_site_url', 'https://indigohouse.la' ) ) . '#location' ); ?>"><?php esc_html_e( 'Location', 'indigohouse-blog' ); ?></a></li>
			</ul>
		</nav>
		<?php endif; ?>

		<!-- Right side -->
		<div class="nav-right" style="display:flex;align-items:center;gap:.75rem;">
			<div class="nav-book">
				<a class="btn-book"
				   href="<?php echo esc_url( get_theme_mod( 'indigo_booking_url', 'https://live.ipms247.com/booking/book-rooms-288738' ) ); ?>"
				   target="_blank"
				   rel="noopener noreferrer">
					<?php esc_html_e( 'Book Direct', 'indigohouse-blog' ); ?>
				</a>
			</div>
			<button class="nav-hamburger"
			        id="nav-hamburger"
			        aria-label="<?php esc_attr_e( 'Open navigation menu', 'indigohouse-blog' ); ?>"
			        aria-expanded="false"
			        aria-controls="nav-drawer">
				<span class="hamburger-bar"></span>
				<span class="hamburger-bar"></span>
				<span class="hamburger-bar"></span>
			</button>
		</div>

	</div><!-- .nav-inner -->
</header><!-- .site-header -->

<!-- Overlay -->
<div class="nav-overlay" id="nav-overlay" aria-hidden="true"></div>

<!-- Mobile Drawer -->
<nav class="nav-drawer"
     id="nav-drawer"
     aria-label="<?php esc_attr_e( 'Mobile navigation', 'indigohouse-blog' ); ?>"
     aria-hidden="true"
     role="navigation">

	<div class="drawer-header">
		<span class="drawer-logo"><img src="<?php echo esc_url( get_template_directory_uri() . '/images/logo-white.png' ); ?>" alt="<?php esc_attr_e( 'Indigo House', 'indigohouse-blog' ); ?>"></span>
		<button class="drawer-close"
		        id="drawer-close"
		        aria-label="<?php esc_attr_e( 'Close navigation menu', 'indigohouse-blog' ); ?>">&#x2715;</button>
	</div>

	<div class="drawer-nav">
		<?php if ( has_nav_menu( 'primary' ) ) : ?>
			<?php wp_nav_menu( array(
				'theme_location' => 'primary',
				'container'      => false,
				'depth'          => 1,
				'fallback_cb'    => false,
			) ); ?>
		<?php else : ?>
		<ul>
			<li><a href="<?php echo esc_url( get_theme_mod( 'indigo_main_site_url', 'https://indigohouse.la' ) ); ?>"><span class="nav-icon">🏠</span> <?php esc_html_e( 'Home', 'indigohouse-blog' ); ?></a></li>
			<li><a href="<?php echo esc_url( trailingslashit( get_theme_mod( 'indigo_main_site_url', 'https://indigohouse.la' ) ) . '#rooms' ); ?>"><span class="nav-icon">🛏</span> <?php esc_html_e( 'Rooms', 'indigohouse-blog' ); ?></a></li>
			<li><a href="<?php echo esc_url( trailingslashit( get_theme_mod( 'indigo_main_site_url', 'https://indigohouse.la' ) ) . '#dining' ); ?>"><span class="nav-icon">🍽</span> <?php esc_html_e( 'Dining', 'indigohouse-blog' ); ?></a></li>
			<li><a href="<?php echo esc_url( trailingslashit( get_theme_mod( 'indigo_main_site_url', 'https://indigohouse.la' ) ) . '#packages' ); ?>"><span class="nav-icon">✦</span> <?php esc_html_e( 'Packages', 'indigohouse-blog' ); ?></a></li>
			<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><span class="nav-icon">📖</span> <?php esc_html_e( 'Journal', 'indigohouse-blog' ); ?></a></li>
			<li><a href="<?php echo esc_url( trailingslashit( get_theme_mod( 'indigo_main_site_url', 'https://indigohouse.la' ) ) . '#reviews' ); ?>"><span class="nav-icon">★</span> <?php esc_html_e( 'Reviews', 'indigohouse-blog' ); ?></a></li>
			<li><a href="<?php echo esc_url( trailingslashit( get_theme_mod( 'indigo_main_site_url', 'https://indigohouse.la' ) ) . '#location' ); ?>"><span class="nav-icon">📍</span> <?php esc_html_e( 'Location', 'indigohouse-blog' ); ?></a></li>
		</ul>
		<?php endif; ?>
	</div><!-- .drawer-nav -->

	<div class="drawer-footer">
		<a class="btn-book-drawer"
		   href="<?php echo esc_url( get_theme_mod( 'indigo_booking_url', 'https://live.ipms247.com/booking/book-rooms-288738' ) ); ?>"
		   target="_blank"
		   rel="noopener noreferrer">
			<?php esc_html_e( 'Book Direct — Best Rate ↗', 'indigohouse-blog' ); ?>
		</a>

		<div class="drawer-contact">
			<?php $phone = get_theme_mod( 'indigo_phone', '' ); ?>
			<?php if ( $phone ) : ?>
			<a href="tel:<?php echo esc_attr( $phone ); ?>">
				<?php esc_html_e( '📞 Call', 'indigohouse-blog' ); ?>
			</a>
			<?php endif; ?>
			<?php $wa = get_theme_mod( 'indigo_whatsapp', '' ); ?>
			<?php if ( $wa ) : ?>
			<a href="https://wa.me/<?php echo esc_attr( $wa ); ?>" target="_blank" rel="noopener noreferrer">
				<?php esc_html_e( '💬 WhatsApp', 'indigohouse-blog' ); ?>
			</a>
			<?php endif; ?>
		</div>
	</div><!-- .drawer-footer -->

</nav><!-- .nav-drawer -->
