<?php
/**
 * Single post template
 *
 * @package indigohouse-blog
 */

get_header();

while ( have_posts() ) :
	the_post();
?>

<!-- Post hero -->
<section class="post-hero" aria-label="<?php esc_attr_e( 'Post header', 'indigohouse-blog' ); ?>">
	<?php echo wp_kses_post( indigo_category_eyebrow() ); ?>
	<h1><?php the_title(); ?></h1>
	<div class="post-meta-row">
		<span class="meta-author">
			<?php echo get_avatar( get_the_author_meta( 'ID' ), 28 ); ?>
			<a href="<?php echo esc_url( get_author_posts_url( get_the_author_meta( 'ID' ) ) ); ?>">
				<?php echo esc_html( get_the_author() ); ?>
			</a>
		</span>
		<span class="sep">&middot;</span>
		<time datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>">
			<?php echo esc_html( get_the_date() ); ?>
		</time>
		<span class="sep">&middot;</span>
		<span class="reading-time"><?php echo esc_html( indigo_reading_time() ); ?></span>
	</div>
</section>

<main id="main" class="site-content single-post-wrap" tabindex="-1">
	<div class="entry-content-wrap">

		<?php get_template_part( 'template-parts/content', 'single' ); ?>

		<?php get_template_part( 'template-parts/share-links' ); ?>

		<?php get_template_part( 'template-parts/stay-with-us', null, array( 'variant' => 'compact' ) ); ?>

		<!-- Author box -->
		<div class="author-box reveal">
			<?php echo get_avatar( get_the_author_meta( 'ID' ), 64, '', '', array( 'class' => 'author-box-avatar' ) ); ?>
			<div class="author-box-body">
				<span class="author-box-name"><?php esc_html_e( 'About the Author', 'indigohouse-blog' ); ?></span>
				<p class="author-box-title"><?php echo esc_html( get_the_author() ); ?></p>
				<?php $bio = get_the_author_meta( 'description' ); ?>
				<?php if ( $bio ) : ?>
				<p class="author-box-bio"><?php echo esc_html( $bio ); ?></p>
				<?php endif; ?>
			</div>
		</div>

		<!-- Previous / Next navigation -->
		<nav class="post-navigation reveal" aria-label="<?php esc_attr_e( 'Post navigation', 'indigohouse-blog' ); ?>">
			<?php $prev = get_previous_post(); ?>
			<?php $next = get_next_post(); ?>

			<?php if ( $prev ) : ?>
			<a href="<?php echo esc_url( get_permalink( $prev ) ); ?>" class="post-nav-card nav-prev">
				<span class="post-nav-label">← <?php esc_html_e( 'Previous Story', 'indigohouse-blog' ); ?></span>
				<span class="post-nav-title"><?php echo esc_html( get_the_title( $prev ) ); ?></span>
			</a>
			<?php else : ?>
			<div></div>
			<?php endif; ?>

			<?php if ( $next ) : ?>
			<a href="<?php echo esc_url( get_permalink( $next ) ); ?>" class="post-nav-card nav-next">
				<span class="post-nav-label"><?php esc_html_e( 'Next Story', 'indigohouse-blog' ); ?> →</span>
				<span class="post-nav-title"><?php echo esc_html( get_the_title( $next ) ); ?></span>
			</a>
			<?php else : ?>
			<div></div>
			<?php endif; ?>
		</nav>

		<?php
		/* Comments — readers' questions and stories (Hook model: investment) */
		if ( comments_open() || get_comments_number() ) :
			comments_template();
		endif;
		?>

	</div><!-- .entry-content-wrap -->

	<div class="site-container">
		<?php get_template_part( 'template-parts/related-posts' ); ?>
	</div>
</main>

<?php
endwhile;

get_footer();
?>
