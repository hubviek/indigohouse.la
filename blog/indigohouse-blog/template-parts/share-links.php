<?php
/**
 * Share this story — Facebook, WhatsApp and copy link.
 * The copy button stays hidden until js/main.js confirms the clipboard works.
 *
 * @package indigohouse-blog
 */

$links = indigo_share_links();
?>

<div class="share-links">
	<p class="share-links__label" id="share-label-<?php the_ID(); ?>"><?php esc_html_e( 'Share this story', 'indigohouse-blog' ); ?></p>
	<ul class="share-links__list" aria-labelledby="share-label-<?php the_ID(); ?>">
		<?php foreach ( $links as $key => $link ) : ?>
			<li>
				<a class="share-links__btn share-links__btn--<?php echo esc_attr( $key ); ?>"
				   href="<?php echo esc_url( $link['url'] ); ?>"
				   target="_blank"
				   rel="noopener">
					<?php echo esc_html( $link['label'] ); ?>
					<span class="screen-reader-text"><?php esc_html_e( '(opens in a new tab)', 'indigohouse-blog' ); ?></span>
				</a>
			</li>
		<?php endforeach; ?>
		<li>
			<button type="button" class="share-links__btn share-links__copy" data-copy-url="<?php echo esc_url( get_permalink() ); ?>" hidden>
				<?php esc_html_e( 'Copy link', 'indigohouse-blog' ); ?>
			</button>
		</li>
	</ul>
</div>
