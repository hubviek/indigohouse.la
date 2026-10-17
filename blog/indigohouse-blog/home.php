<?php
/**
 * Blog posts index
 *
 * @package indigohouse-blog
 */

get_header();
?>

<!-- Hero -->
<section class="blog-hero" aria-label="<?php esc_attr_e( 'Blog introduction', 'indigohouse-blog' ); ?>">
	<span class="eyebrow"><?php esc_html_e( 'Travel Inspiration', 'indigohouse-blog' ); ?></span>
	<h1>
		<?php esc_html_e( 'Stories from', 'indigohouse-blog' ); ?>
		<em><?php esc_html_e( 'Luang Prabang', 'indigohouse-blog' ); ?></em>
	</h1>
	<p><?php esc_html_e( 'Discoveries, guides, and moments from the heritage heart of Laos.', 'indigohouse-blog' ); ?></p>
</section>

<main id="main" class="site-content" tabindex="-1">
	<div class="site-container">

		<?php
		/* ------------------------------------------------------------------
		   Featured / sticky post
		------------------------------------------------------------------ */
		$sticky = get_option( 'sticky_posts' );
		$featured_post = null;

		if ( ! empty( $sticky ) ) {
			$featured_query = new WP_Query( array(
				'post__in'            => $sticky,
				'posts_per_page'      => 1,
				'ignore_sticky_posts' => true,
				'no_found_rows'       => true,
			) );
			if ( $featured_query->have_posts() ) {
				$featured_query->the_post();
				$featured_post = get_the_ID();
			}
			wp_reset_postdata();
		}

		if ( ! $featured_post && have_posts() ) {
			the_post();
			$featured_post = get_the_ID();
			rewind_posts();
		}

		if ( $featured_post ) :
		?>
		<section class="featured-post-section reveal" aria-label="<?php esc_attr_e( 'Featured story', 'indigohouse-blog' ); ?>">
			<?php
			$f = new WP_Query( array(
				'p'                   => $featured_post,
				'posts_per_page'      => 1,
				'ignore_sticky_posts' => true,
				'no_found_rows'       => true,
			) );
			if ( $f->have_posts() ) :
				$f->the_post();
			?>
			<article id="post-<?php the_ID(); ?>" <?php post_class( 'featured-post-card' ); ?>>
				<?php if ( has_post_thumbnail() ) : ?>
				<div class="featured-post-image">
					<a href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
						<?php the_post_thumbnail( 'indigo-hero', array(
							'fetchpriority' => 'high',
							'loading'       => 'eager',
							'alt'           => the_title_attribute( array( 'echo' => false ) ),
						) ); ?>
					</a>
				</div>
				<?php endif; ?>
				<div class="featured-post-body">
					<?php echo wp_kses_post( indigo_category_eyebrow() ); ?>
					<h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
					<div class="featured-post-excerpt"><?php the_excerpt(); ?></div>
					<div class="featured-post-footer">
						<span class="post-meta-inline">
							<?php indigo_posted_on(); ?>
						</span>
						<a class="link-read-more" href="<?php the_permalink(); ?>">
							<?php esc_html_e( 'Read Full Story →', 'indigohouse-blog' ); ?>
						</a>
					</div>
				</div>
			</article>
			<?php
			wp_reset_postdata();
			endif;
			?>
		</section>
		<?php endif; ?>

		<?php
		/* ------------------------------------------------------------------
		   Posts grid + sidebar
		------------------------------------------------------------------ */
		?>
		<div class="content-sidebar-wrap posts-section">
			<div class="posts-main">
				<div class="section-label">
					<span class="eyebrow"><?php esc_html_e( 'Latest Stories', 'indigohouse-blog' ); ?></span>
				</div>

				<?php if ( have_posts() ) : ?>

				<?php get_template_part( 'template-parts/posts-grid', null, array( 'exclude_id' => $featured_post ) ); ?>

				<?php else : ?>
					<?php get_template_part( 'template-parts/content', 'none' ); ?>
				<?php endif; ?>

			</div><!-- .posts-main -->

			<?php get_sidebar(); ?>

		</div><!-- .content-sidebar-wrap -->

	</div><!-- .site-container -->
</main><!-- #main -->

<?php get_footer(); ?>
