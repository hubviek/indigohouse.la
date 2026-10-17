<?php
/**
 * Main index — WordPress fallback template
 *
 * @package indigohouse-blog
 */

get_header();
?>

<main id="main" class="site-content" tabindex="-1">
	<div class="site-container">
		<div class="content-sidebar-wrap posts-section">
			<div class="posts-main">

				<?php if ( have_posts() ) : ?>
				<div class="posts-grid" id="posts-grid">
					<?php while ( have_posts() ) : the_post(); ?>
					<div class="reveal">
						<?php get_template_part( 'template-parts/content' ); ?>
					</div>
					<?php endwhile; ?>
				</div>
				<?php indigo_posts_pagination(); ?>
				<?php else : ?>
					<?php get_template_part( 'template-parts/content', 'none' ); ?>
				<?php endif; ?>

			</div>
			<?php get_sidebar(); ?>
		</div>
	</div>
</main>

<?php get_footer(); ?>
