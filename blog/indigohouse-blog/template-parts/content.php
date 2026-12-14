<?php
/**
 * Story card — used in every grid (home, archives, search, related posts).
 * The title link stretches over the whole card, so the card is one link.
 *
 * @package indigohouse-blog
 */

$cats      = get_the_category();
$cat_slugs = $cats ? implode( ' ', wp_list_pluck( $cats, 'slug' ) ) : '';
?>

<article id="post-<?php the_ID(); ?>" <?php post_class( 'post-card' ); ?> data-cats="<?php echo esc_attr( $cat_slugs ); ?>">

	<?php indigo_post_thumbnail( 'indigo-card', 'post-card-image', true, '(min-width: 1024px) 360px, (min-width: 640px) 50vw, 100vw' ); ?>

	<div class="post-card-body">
		<?php if ( $cats ) : ?>
			<p class="post-card-category"><?php echo esc_html( $cats[0]->name ); ?></p>
		<?php endif; ?>

		<h3 class="post-card-title">
			<a class="post-card-link" href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
		</h3>

		<p class="post-card-excerpt">
			<?php echo esc_html( wp_trim_words( get_the_excerpt(), 22, '&hellip;' ) ); ?>
		</p>
	</div>

	<footer class="post-card-footer">
		<span class="read-time"><?php echo esc_html( indigo_reading_time() ); ?></span>
		<time datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
	</footer>

</article>
