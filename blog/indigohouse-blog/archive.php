<?php
/**
 * Archive template — category, tag, date, author archives
 *
 * @package indigohouse-blog
 */

get_header();
?>

<header class="archive-header">
	<div class="site-container" style="position:relative;z-index:1;">
		<?php
		the_archive_title( '<h1>', '</h1>' );
		the_archive_description( '<p class="archive-description">', '</p>' );
		?>
	</div>
</header>

<main id="main" class="site-content" tabindex="-1">
	<div class="site-container">
		<div class="content-sidebar-wrap posts-section">
			<div class="posts-main">

				<?php if ( have_posts() ) : ?>

				<?php get_template_part( 'template-parts/posts-grid' ); ?>

				<?php else : ?>
					<?php get_template_part( 'template-parts/content', 'none' ); ?>
				<?php endif; ?>

			</div><!-- .posts-main -->
			<?php get_sidebar(); ?>
		</div>
	</div>
</main>

<?php get_footer(); ?>
