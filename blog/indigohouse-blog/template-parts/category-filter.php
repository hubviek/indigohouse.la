<?php
/**
 * Category filter above the "Latest stories" grid.
 * Without JavaScript these are links to each category page; js/main.js
 * turns them into buttons that filter the grid in place.
 * Shown only when at least 2 categories have posts.
 *
 * @package indigohouse-blog
 */

$order = array_keys( indigo_journal_categories() );
$terms = get_categories(
	array(
		'hide_empty' => true,
		'exclude'    => array( (int) get_option( 'default_category' ) ),
	)
);

if ( count( $terms ) < 2 ) {
	return;
}

// Journal categories first, in menu order; any others after, by name.
usort(
	$terms,
	static function ( $a, $b ) use ( $order ) {
		$pa = array_search( $a->slug, $order, true );
		$pb = array_search( $b->slug, $order, true );
		$pa = false === $pa ? 99 : $pa;
		$pb = false === $pb ? 99 : $pb;
		return $pa === $pb ? strcasecmp( $a->name, $b->name ) : $pa - $pb;
	}
);
?>

<nav class="category-filter" aria-label="<?php esc_attr_e( 'Filter stories by category', 'indigohouse-blog' ); ?>" data-category-filter>
	<ul class="category-filter__list">
		<li><a class="filter-chip is-active" href="#latest" data-filter="all" aria-current="true"><?php esc_html_e( 'All stories', 'indigohouse-blog' ); ?></a></li>
		<?php foreach ( $terms as $term ) : ?>
			<li><a class="filter-chip" href="<?php echo esc_url( get_category_link( $term ) ); ?>" data-filter="<?php echo esc_attr( $term->slug ); ?>"><?php echo esc_html( $term->name ); ?></a></li>
		<?php endforeach; ?>
	</ul>
	<p class="category-filter__status" aria-live="polite"></p>
</nav>
