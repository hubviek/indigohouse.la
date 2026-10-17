<?php
/**
 * Post card — used in all loop views
 *
 * @package indigohouse-blog
 */
?>

<article id="post-<?php the_ID(); ?>" <?php post_class( 'post-card' ); ?>>

	<a href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
		<?php indigo_post_thumbnail( 'indigo-card', 'post-card-image', true ); ?>
	</a>

	<div class="post-card-body">
		<?php echo wp_kses_post( indigo_category_eyebrow() ); ?>

		<h2 class="post-card-title">
			<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
		</h2>

		<p class="post-card-excerpt">
			<?php echo esc_html( wp_trim_words( get_the_excerpt(), 20, '&hellip;' ) ); ?>
		</p>
	</div>

	<footer class="post-card-footer">
		<time datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>">
			<?php echo esc_html( get_the_date() ); ?>
		</time>
		<a class="link-read" href="<?php the_permalink(); ?>" aria-label="<?php echo esc_attr( sprintf( __( 'Read: %s', 'indigohouse-blog' ), get_the_title() ) ); ?>">
			<?php esc_html_e( 'Read →', 'indigohouse-blog' ); ?>
		</a>
	</footer>

</article>
