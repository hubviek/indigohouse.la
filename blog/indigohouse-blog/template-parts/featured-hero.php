<?php
/**
 * Featured / sticky post hero — standalone part
 * Usage: get_template_part( 'template-parts/featured-hero' );
 * Expects post data to already be set in the loop.
 *
 * @package indigohouse-blog
 */
?>

<div class="featured-hero-card" style="position:relative;overflow:hidden;border-radius:var(--radius-sm);margin-bottom:3rem;">
	<?php if ( has_post_thumbnail() ) : ?>
	<div style="aspect-ratio:16/9;overflow:hidden;">
		<?php the_post_thumbnail( 'indigo-hero', array(
			'fetchpriority' => 'high',
			'loading'       => 'eager',
			'style'         => 'width:100%;height:100%;object-fit:cover;',
			'alt'           => the_title_attribute( array( 'echo' => false ) ),
		) ); ?>
	</div>
	<?php endif; ?>

	<div style="padding:2rem 1.5rem;">
		<?php echo wp_kses_post( indigo_category_eyebrow() ); ?>
		<h2 style="margin:.5rem 0 .85rem;">
			<a href="<?php the_permalink(); ?>" style="color:var(--ink);"><?php the_title(); ?></a>
		</h2>
		<div style="color:var(--smoke);font-size:.9rem;margin-bottom:1.25rem;"><?php the_excerpt(); ?></div>
		<a class="link-read-more" href="<?php the_permalink(); ?>">
			<?php esc_html_e( 'Read Full Story →', 'indigohouse-blog' ); ?>
		</a>
	</div>
</div>
