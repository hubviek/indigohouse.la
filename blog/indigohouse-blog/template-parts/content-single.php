<?php
/**
 * Full article content — used in single.php
 *
 * @package indigohouse-blog
 */
?>

<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>

	<?php if ( has_post_thumbnail() ) : ?>
	<div class="post-featured-image">
		<?php the_post_thumbnail( 'indigo-hero', array(
			'fetchpriority' => 'high',
			'loading'       => 'eager',
			'alt'           => indigo_thumbnail_alt(),
			'sizes'         => '(min-width: 760px) 720px, 100vw',
		) ); ?>
	</div>
	<?php endif; ?>

	<div class="entry-content">
		<?php
		the_content();

		wp_link_pages( array(
			'before'      => '<nav class="indigo-page-links" aria-label="' . esc_attr__( 'Page navigation', 'indigohouse-blog' ) . '"><span>' . esc_html__( 'Pages:', 'indigohouse-blog' ) . '</span>',
			'after'       => '</nav>',
			'link_before' => '',
			'link_after'  => '',
		) );
		?>
	</div>

	<footer class="entry-footer" style="margin-top:2rem;padding-top:1.25rem;border-top:1px solid var(--mist);">
		<?php
		/* Tags */
		$tags = get_the_tags();
		if ( $tags ) :
		?>
		<div class="entry-tags" style="display:flex;flex-wrap:wrap;gap:.4rem;align-items:center;">
			<span style="font-size:.6rem;letter-spacing:.16em;text-transform:uppercase;color:var(--smoke);margin-right:.25rem;"><?php esc_html_e( 'Tags:', 'indigohouse-blog' ); ?></span>
			<?php foreach ( $tags as $tag ) : ?>
			<a href="<?php echo esc_url( get_tag_link( $tag->term_id ) ); ?>"
			   style="font-size:.6rem;letter-spacing:.1em;text-transform:uppercase;color:var(--text-body);background:var(--parchment);border:1px solid var(--mist);padding:.28rem .65rem;border-radius:20px;">
				<?php echo esc_html( $tag->name ); ?>
			</a>
			<?php endforeach; ?>
		</div>
		<?php endif; ?>
	</footer>

</article>
