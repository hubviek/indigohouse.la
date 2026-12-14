<?php
/**
 * 4-photo gallery strip above the footer (home page).
 * Photos are set in Appearance → Customize → Indigo House Settings → Gallery strip.
 *
 * @package indigohouse-blog
 */

$photos = array();
foreach ( indigo_gallery_defaults() as $i => $default ) {
	$url = (string) get_theme_mod( "indigo_gallery_{$i}", $default['url'] );
	if ( '' !== $url ) {
		$photos[] = array(
			'url' => $url,
			'alt' => (string) get_theme_mod( "indigo_gallery_{$i}_alt", $default['alt'] ),
		);
	}
}

if ( ! $photos ) {
	return;
}
?>

<section class="gallery-strip" aria-labelledby="gallery-strip-heading">
	<h2 id="gallery-strip-heading" class="screen-reader-text"><?php esc_html_e( 'Life at Indigo House', 'indigohouse-blog' ); ?></h2>
	<ul class="gallery-strip__list">
		<?php foreach ( $photos as $photo ) : ?>
			<li class="gallery-strip__item">
				<?php indigo_customizer_image( $photo['url'], $photo['alt'], 'indigo-card', array( 'sizes' => '(min-width: 640px) 25vw, 50vw' ) ); ?>
			</li>
		<?php endforeach; ?>
	</ul>
	<p class="gallery-strip__more">
		<a href="<?php echo esc_url( trailingslashit( indigo_main_site_url() ) . 'gallery.html' ); ?>"><?php esc_html_e( 'See more photos of Indigo House', 'indigohouse-blog' ); ?> <span aria-hidden="true">&rarr;</span></a>
	</p>
</section>
