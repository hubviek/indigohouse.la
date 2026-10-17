<?php
/**
 * Search results template
 *
 * @package indigohouse-blog
 */

get_header();
?>

<header class="search-header">
	<div class="site-container" style="position:relative;z-index:1;">
		<h1>
			<?php
			printf(
				/* translators: %s: search term */
				esc_html__( 'Results for %s', 'indigohouse-blog' ),
				'<em>' . esc_html( get_search_query() ) . '</em>'
			);
			?>
		</h1>
		<?php if ( ! have_posts() ) : ?>
		<p class="archive-description"><?php esc_html_e( 'No stories matched your search. Try different keywords.', 'indigohouse-blog' ); ?></p>
		<?php endif; ?>
	</div>
</header>

<main id="main" class="site-content" tabindex="-1">
	<div class="site-container">
		<div class="content-sidebar-wrap posts-section">
			<div class="posts-main">

				<?php if ( have_posts() ) : ?>

				<?php get_template_part( 'template-parts/posts-grid' ); ?>

				<?php else : ?>
					<div style="margin:3rem 0;">
						<?php get_search_form(); ?>
					</div>
				<?php endif; ?>

			</div>
			<?php get_sidebar(); ?>
		</div>
	</div>
</main>

<?php get_footer(); ?>
