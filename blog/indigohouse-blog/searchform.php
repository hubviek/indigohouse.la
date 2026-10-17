<?php
/**
 * Search form
 *
 * @package indigohouse-blog
 */
?>

<form role="search" method="get" class="search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label>
		<span class="screen-reader-text"><?php esc_html_e( 'Search for:', 'indigohouse-blog' ); ?></span>
		<input type="search"
		       class="search-field"
		       placeholder="<?php esc_attr_e( 'Search stories…', 'indigohouse-blog' ); ?>"
		       value="<?php echo esc_attr( get_search_query() ); ?>"
		       name="s"
		       autocomplete="off">
	</label>
	<button type="submit" class="search-submit">
		<?php esc_html_e( 'Search', 'indigohouse-blog' ); ?>
	</button>
</form>
