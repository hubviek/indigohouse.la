<?php
/**
 * Related posts — end of single post reading
 *
 * @package indigohouse-blog
 */

$related   = indigo_related_posts( 3 );
$main_cats = get_the_category();

if ( ! $related->have_posts() ) {
	return;
}
?>

<section class="related-posts" aria-labelledby="related-heading">
	<div class="section-head">
		<h2 id="related-heading" class="section-head__title">
			<?php
			if ( $main_cats ) {
				/* translators: %s: category name */
				printf( esc_html__( 'More from %s', 'indigohouse-blog' ), esc_html( $main_cats[0]->name ) );
			} else {
				esc_html_e( 'Keep reading', 'indigohouse-blog' );
			}
			?>
		</h2>
	</div>

	<div class="posts-grid">
		<?php while ( $related->have_posts() ) : $related->the_post(); ?>
			<div class="reveal"><?php get_template_part( 'template-parts/content' ); ?></div>
		<?php endwhile; ?>
	</div>
</section>

<?php wp_reset_postdata(); ?>
