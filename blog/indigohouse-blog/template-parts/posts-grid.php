<?php
/**
 * Posts grid + pagination — shared by home.php, archive.php, search.php
 *
 * @param array $args {
 *     @type int $exclude_id Post ID already shown elsewhere on the page (e.g. the
 *                           featured post on home.php) to skip in this loop.
 * }
 *
 * @package indigohouse-blog
 */

global $wp_query;

$exclude_id = $args['exclude_id'] ?? null;
?>

<div class="posts-grid" id="posts-grid" data-current-page="<?php echo esc_attr( get_query_var( 'paged', 1 ) ); ?>" data-max-pages="<?php echo esc_attr( $wp_query->max_num_pages ); ?>">
	<?php while ( have_posts() ) : the_post(); ?>
		<?php if ( $exclude_id && get_the_ID() === $exclude_id ) : continue; endif; ?>
		<div class="reveal">
			<?php get_template_part( 'template-parts/content' ); ?>
		</div>
	<?php endwhile; ?>
</div><!-- .posts-grid -->

<?php indigo_posts_pagination(); ?>
