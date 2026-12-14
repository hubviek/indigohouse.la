<?php
/**
 * Posts grid + pagination — shared by home.php, archive.php, search.php
 *
 * On the home page the featured post is already left out of (or kept in)
 * the main query by indigo_home_query(), so nothing is skipped here.
 *
 * @param array $args {
 *     @type bool $has_heading True when the page already prints an H2 above
 *                             the grid; otherwise a hidden H2 keeps the
 *                             heading order H1 → H2 → H3 (card titles).
 * }
 *
 * @package indigohouse-blog
 */

global $wp_query;

$has_heading = ! empty( $args['has_heading'] );
?>

<?php if ( ! $has_heading ) : ?>
	<h2 class="screen-reader-text"><?php esc_html_e( 'Stories', 'indigohouse-blog' ); ?></h2>
<?php endif; ?>

<div class="posts-grid" id="posts-grid" data-current-page="<?php echo esc_attr( max( 1, (int) get_query_var( 'paged', 1 ) ) ); ?>" data-max-pages="<?php echo esc_attr( $wp_query->max_num_pages ); ?>">
	<?php while ( have_posts() ) : the_post(); ?>
		<div class="reveal">
			<?php get_template_part( 'template-parts/content' ); ?>
		</div>
	<?php endwhile; ?>
</div><!-- .posts-grid -->

<?php indigo_posts_pagination(); ?>
