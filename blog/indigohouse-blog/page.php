<?php
/**
 * Static page template
 *
 * @package indigohouse-blog
 */

get_header();

while ( have_posts() ) :
	the_post();
?>

<header class="post-hero">
	<div class="site-container" style="position:relative;z-index:1;">
		<h1><?php the_title(); ?></h1>
	</div>
</header>

<main id="main" class="site-content single-post-wrap" tabindex="-1">
	<div class="entry-content-wrap">
		<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
			<div class="entry-content">
				<?php the_content(); ?>
				<?php
				wp_link_pages( array(
					'before' => '<nav class="indigo-page-links"><span>' . esc_html__( 'Pages:', 'indigohouse-blog' ) . '</span>',
					'after'  => '</nav>',
				) );
				?>
			</div>
		</article>

		<?php if ( comments_open() || get_comments_number() ) : ?>
			<?php comments_template(); ?>
		<?php endif; ?>
	</div>
</main>

<?php
endwhile;

get_footer();
?>
