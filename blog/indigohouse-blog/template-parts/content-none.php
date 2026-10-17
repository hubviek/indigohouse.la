<?php
/**
 * No content found partial
 *
 * @package indigohouse-blog
 */
?>

<section class="no-content-found" style="text-align:center;padding:4rem 1.25rem;">
	<span class="eyebrow"><?php esc_html_e( 'Nothing Here', 'indigohouse-blog' ); ?></span>
	<h2 style="margin:.75rem 0 1rem;"><?php esc_html_e( 'No Stories Found', 'indigohouse-blog' ); ?></h2>
	<p style="color:var(--smoke);margin-bottom:2rem;max-width:440px;margin-left:auto;margin-right:auto;">
		<?php esc_html_e( 'It seems we haven\'t published anything here yet — or your search returned no results. Try exploring with a search.', 'indigohouse-blog' ); ?>
	</p>
	<?php get_search_form(); ?>
</section>
