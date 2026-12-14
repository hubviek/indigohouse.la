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

<?php
/*
 * Fallback menu when no menu is assigned to "Primary Navigation":
 * the 5 journal categories (those that exist), else the journal home.
 */
$indigo_fallback_items = array();
foreach ( indigo_journal_categories() as $indigo_slug => $indigo_name ) {
	$indigo_term = get_category_by_slug( $indigo_slug );
	if ( $indigo_term ) {
		$indigo_fallback_items[] = array(
			'url'     => get_category_link( $indigo_term ),
			'label'   => $indigo_term->name,
			'current' => is_category( $indigo_term->term_id ),
		);
	}
}
if ( ! $indigo_fallback_items ) {
	$indigo_fallback_items[] = array(
		'url'     => home_url( '/' ),
		'label'   => __( 'All stories', 'indigohouse-blog' ),
		'current' => is_home(),
	);
}
$indigo_wa_url = indigo_whatsapp_url( __( 'Hello Indigo House, I have a question about staying with you.', 'indigohouse-blog' ) );
?>

<header class="site-header" id="site-header">
	<div class="nav-inner">

		<!-- Logo -->
		<div class="site-logo">
			<?php if ( has_custom_logo() ) : ?>
				<?php the_custom_logo(); ?>
			<?php else : ?>
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
					<img src="<?php echo esc_url( get_template_directory_uri() . '/images/logo-white.png' ); ?>" alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>" width="150" height="48">
				</a>
			<?php endif; ?>
		</div>

		<!-- Category menu — desktop -->
		<nav class="nav-center-wrap" aria-label="<?php esc_attr_e( 'Story categories', 'indigohouse-blog' ); ?>">
			<?php if ( has_nav_menu( 'primary' ) ) : ?>
				<?php wp_nav_menu( array(
					'theme_location' => 'primary',
					'menu_class'     => 'nav-center',
					'container'      => false,
					'depth'          => 1,
					'fallback_cb'    => false,
				) ); ?>
			<?php else : ?>
				<ul class="nav-center">
					<?php foreach ( $indigo_fallback_items as $indigo_item ) : ?>
						<li<?php echo $indigo_item['current'] ? ' class="current-menu-item"' : ''; ?>><a href="<?php echo esc_url( $indigo_item['url'] ); ?>"<?php echo $indigo_item['current'] ? ' aria-current="page"' : ''; ?>><?php echo esc_html( $indigo_item['label'] ); ?></a></li>
					<?php endforeach; ?>
				</ul>
			<?php endif; ?>
		</nav>

		<!-- Right side -->
		<div class="nav-right">
			<div class="nav-book">
				<a class="btn-book"
				   href="<?php echo esc_url( indigo_booking_url() ); ?>"
				   target="_blank"
				   rel="noopener">
					<?php esc_html_e( 'Book direct', 'indigohouse-blog' ); ?>
					<span class="screen-reader-text"><?php esc_html_e( '(opens in a new tab)', 'indigohouse-blog' ); ?></span>
				</a>
			</div>
			<button class="nav-hamburger"
			        id="nav-hamburger"
			        aria-label="<?php esc_attr_e( 'Open menu', 'indigohouse-blog' ); ?>"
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
     aria-label="<?php esc_attr_e( 'Mobile menu', 'indigohouse-blog' ); ?>"
     aria-hidden="true"
     tabindex="-1">

	<div class="drawer-header">
		<span class="drawer-logo"><img src="<?php echo esc_url( get_template_directory_uri() . '/images/logo-white.png' ); ?>" alt="" width="120" height="38"></span>
		<button class="drawer-close"
		        id="drawer-close"
		        aria-label="<?php esc_attr_e( 'Close menu', 'indigohouse-blog' ); ?>">&#x2715;</button>
	</div>

	<div class="drawer-nav">
		<ul>
			<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>"<?php echo is_home() ? ' aria-current="page"' : ''; ?>><?php esc_html_e( 'All stories', 'indigohouse-blog' ); ?></a></li>
		</ul>
		<?php if ( has_nav_menu( 'primary' ) ) : ?>
			<?php wp_nav_menu( array(
				'theme_location' => 'primary',
				'container'      => false,
				'depth'          => 1,
				'fallback_cb'    => false,
			) ); ?>
		<?php else : ?>
			<ul>
				<?php foreach ( $indigo_fallback_items as $indigo_item ) : ?>
					<li><a href="<?php echo esc_url( $indigo_item['url'] ); ?>"<?php echo $indigo_item['current'] ? ' aria-current="page"' : ''; ?>><?php echo esc_html( $indigo_item['label'] ); ?></a></li>
				<?php endforeach; ?>
			</ul>
		<?php endif; ?>
		<ul>
			<li><a href="<?php echo esc_url( indigo_main_site_url() ); ?>"><?php esc_html_e( 'Hotel website', 'indigohouse-blog' ); ?></a></li>
		</ul>
	</div><!-- .drawer-nav -->

	<div class="drawer-footer">
		<a class="btn-book-drawer"
		   href="<?php echo esc_url( indigo_booking_url() ); ?>"
		   target="_blank"
		   rel="noopener">
			<?php esc_html_e( 'Book direct', 'indigohouse-blog' ); ?>
			<span class="screen-reader-text"><?php esc_html_e( '(opens in a new tab)', 'indigohouse-blog' ); ?></span>
		</a>

		<div class="drawer-contact">
			<?php $phone = get_theme_mod( 'indigo_phone', '' ); ?>
			<?php if ( $phone ) : ?>
			<a href="tel:<?php echo esc_attr( $phone ); ?>"><?php esc_html_e( 'Call', 'indigohouse-blog' ); ?></a>
			<?php endif; ?>
			<?php if ( $indigo_wa_url ) : ?>
			<a href="<?php echo esc_url( $indigo_wa_url ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Ask on WhatsApp', 'indigohouse-blog' ); ?></a>
			<?php endif; ?>
		</div>
	</div><!-- .drawer-footer -->

</nav><!-- .nav-drawer -->
