<?php
/**
 * 404 error page
 *
 * @package indigohouse-blog
 */

get_header();
?>

<main id="main" class="site-content" tabindex="-1">
	<section class="error-404-section">
		<div class="error-404-inner">
			<span class="eyebrow"><?php esc_html_e( '404 — Page Not Found', 'indigohouse-blog' ); ?></span>
			<h1><?php esc_html_e( 'Lost in Luang Prabang?', 'indigohouse-blog' ); ?></h1>
			<p><?php esc_html_e( "The story you're looking for has wandered off. Perhaps it's exploring the Mekong. Try searching, or head back to the journal.", 'indigohouse-blog' ); ?></p>

			<?php get_search_form(); ?>

			<p style="margin-top:2rem;">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>"
				   style="font-size:.68rem;letter-spacing:.16em;text-transform:uppercase;color:var(--aged-gold);border-bottom:1px solid currentColor;padding-bottom:2px;">
					← <?php esc_html_e( 'Return to Journal', 'indigohouse-blog' ); ?>
				</a>
			</p>
		</div>
	</section>
</main>

<?php get_footer(); ?>
