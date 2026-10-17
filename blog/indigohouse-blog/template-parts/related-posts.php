<?php
/**
 * Related posts — end of single post reading
 *
 * @package indigohouse-blog
 */

$related = indigo_related_posts( 3 );

if ( ! $related->have_posts() ) {
	return;
}
?>

<section class="related-posts reveal" aria-label="<?php esc_attr_e( 'Related stories', 'indigohouse-blog' ); ?>">
	<div class="section-label">
		<span class="eyebrow"><?php esc_html_e( 'Keep Reading', 'indigohouse-blog' ); ?></span>
	</div>

	<div class="posts-grid">
		<?php while ( $related->have_posts() ) : $related->the_post(); ?>
			<?php get_template_part( 'template-parts/content' ); ?>
		<?php endwhile; ?>
	</div>
</section>

<?php wp_reset_postdata(); ?>
