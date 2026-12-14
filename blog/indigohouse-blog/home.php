<?php
/**
 * Journal home (blog posts index)
 *
 * Top to bottom: intro (H1) → featured story → this week's tip →
 * latest stories (filter + grid) → stay with us → newsletter → gallery.
 * Pages 2+ (/page/2/) show only the grid, plus the booking and signup boxes.
 *
 * @package indigohouse-blog
 */

get_header();

$paged       = is_paged();
$featured_id = $paged ? 0 : indigo_featured_post_id();
?>

<main id="main" class="site-content journal-home" tabindex="-1">

	<header class="journal-intro site-container">
		<h1 class="journal-intro__title"><?php bloginfo( 'name' ); ?></h1>
		<?php if ( get_bloginfo( 'description' ) ) : ?>
			<p class="journal-intro__tagline"><?php bloginfo( 'description' ); ?></p>
		<?php endif; ?>
	</header>

	<?php if ( $featured_id ) : ?>
		<?php
		$featured = new WP_Query(
			array(
				'p'                   => $featured_id,
				'posts_per_page'      => 1,
				'ignore_sticky_posts' => true,
				'no_found_rows'       => true,
			)
		);
		while ( $featured->have_posts() ) :
			$featured->the_post();
			$cats = get_the_category();
			?>
			<section class="journal-featured site-container" aria-labelledby="featured-heading">
				<article id="featured-post-<?php the_ID(); ?>" <?php post_class( 'featured-story' ); ?>>
					<a class="featured-story__media" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
						<?php if ( has_post_thumbnail() ) : ?>
							<?php
							the_post_thumbnail(
								'indigo-hero',
								array(
									'alt'           => indigo_thumbnail_alt(),
									'loading'       => 'eager',
									'fetchpriority' => 'high',
									'decoding'      => 'async',
									'sizes'         => '(min-width: 1024px) 640px, 100vw',
								)
							);
							?>
						<?php else : ?>
							<div class="post-card-no-image" aria-hidden="true"><span class="placeholder-mark"><?php esc_html_e( 'Indigo House Journal', 'indigohouse-blog' ); ?></span></div>
						<?php endif; ?>
					</a>

					<div class="featured-story__body">
						<p class="section-kicker">
							<?php esc_html_e( 'Featured story', 'indigohouse-blog' ); ?>
							<?php if ( $cats ) : ?>
								<span aria-hidden="true">&middot;</span>
								<a href="<?php echo esc_url( get_category_link( $cats[0] ) ); ?>"><?php echo esc_html( $cats[0]->name ); ?></a>
							<?php endif; ?>
						</p>
						<h2 id="featured-heading" class="featured-story__title">
							<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
						</h2>
						<p class="featured-story__excerpt"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 34, '&hellip;' ) ); ?></p>
						<p class="featured-story__meta">
							<span class="read-time"><?php echo esc_html( indigo_reading_time() ); ?></span>
							<span aria-hidden="true">&middot;</span>
							<time datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
						</p>
						<a class="btn btn--primary" href="<?php the_permalink(); ?>">
							<?php esc_html_e( 'Read the guide', 'indigohouse-blog' ); ?>
							<span class="screen-reader-text">: <?php the_title(); ?></span>
						</a>
					</div>
				</article>
			</section>
			<?php
		endwhile;
		wp_reset_postdata();
		?>
	<?php endif; ?>

	<?php if ( ! $paged ) : ?>
		<div class="site-container">
			<?php get_template_part( 'template-parts/weekly-tip' ); ?>
		</div>
	<?php endif; ?>

	<section class="journal-latest site-container" id="latest" aria-labelledby="latest-heading">
		<div class="section-head">
			<h2 id="latest-heading" class="section-head__title"><?php esc_html_e( 'Latest stories', 'indigohouse-blog' ); ?></h2>
			<p class="section-head__text"><?php esc_html_e( 'A new story every week, and seasonal guides before each festival.', 'indigohouse-blog' ); ?></p>
		</div>

		<?php if ( have_posts() ) : ?>
			<?php get_template_part( 'template-parts/category-filter' ); ?>
			<?php get_template_part( 'template-parts/posts-grid', null, array( 'has_heading' => true ) ); ?>
		<?php else : ?>
			<?php get_template_part( 'template-parts/content', 'none' ); ?>
		<?php endif; ?>
	</section>

	<div class="site-container">
		<?php get_template_part( 'template-parts/stay-with-us', null, array( 'variant' => 'full' ) ); ?>
	</div>

	<div class="site-container">
		<?php get_template_part( 'template-parts/newsletter' ); ?>
	</div>

	<?php if ( ! $paged ) : ?>
		<?php get_template_part( 'template-parts/gallery-strip' ); ?>
	<?php endif; ?>

</main><!-- #main -->

<?php get_footer(); ?>
