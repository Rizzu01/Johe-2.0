<?php
defined( 'ABSPATH' ) || exit;
get_header();
global $wp_query;
$gift  = johe_gifts()[ johe_param( 'gift' ) ] ?? null;
$group = johe_categories()[ johe_param( 'category' ) ] ?? null;
$title = is_search() ? 'Results for “' . get_search_query( false ) . '”' : ( $gift[0] ?? $group[0] ?? woocommerce_page_title( false ) );
$index = johe_facets();
$min   = $gift[2] ?? 0;
$max   = max( $min, min( $gift[3] ?? INF, ceil( $index['max'] ) ) );
$cap   = is_numeric( johe_param( 'j_price' ) ) ? max( $min, min( $max, (float) johe_param( 'j_price' ) ) ) : $max;
$total = $wp_query->found_posts;
woocommerce_breadcrumb( array( 'wrap_before' => '<nav class="breadcrumbs bound" aria-label="Breadcrumb">' ) );
?>
<section class="bound">
<div class="collection-heading"><h1><?php echo esc_html( $title ); ?></h1></div>
<?php woocommerce_output_all_notices(); ?>
<div class="catalog-toolbar">
	<div class="toolbar-left"><button class="filter-button" data-toggle-filters aria-expanded="false"><?php johe_icon( 'filter' ); ?>Filters</button>
	<p class="results-count" aria-live="polite"><?php echo absint( $total ); ?> pieces</p></div>
	<label><span class="sr-only">Sort products</span><select class="sort-select" id="sort-products">
	<?php foreach ( array( 'date' => 'Newest First', 'popularity' => 'Bestselling', 'price' => 'Price Low to High', 'price-desc' => 'Price High to Low' ) as $value => $label ) : ?>
		<option value="<?php echo esc_attr( $value ); ?>" <?php selected( johe_param( 'orderby' ), $value ); ?>><?php echo esc_html( $label ); ?></option>
	<?php endforeach; ?></select></label>
</div>
<div id="catalog-layout" class="catalog-layout no-sidebar" data-base="<?php echo esc_url( get_pagenum_link( 1 ) ); ?>">
<aside class="filters" aria-label="Product filters" hidden>
	<?php
	if ( ! $group && ! is_product_category() ) {
		johe_checkboxes( 'Category', 'category', array_map( fn( $entry ) => $entry[0], johe_categories() ) );
	}
	johe_checkboxes( 'Gender', 'gender', array( 'women' => 'Women', 'men' => 'Men', 'unisex' => 'Unisex' ) );
	?>
	<details open><summary>Price</summary><input type="range" aria-label="Maximum price" name="j_price" min="<?php echo esc_attr( $min ); ?>" max="<?php echo esc_attr( $max ); ?>" step="1" value="<?php echo esc_attr( $cap ); ?>">
	<div class="filter-range"><span><?php echo wp_kses_post( wc_price( $min ) ); ?></span><output><?php echo wp_kses_post( wc_price( $cap ) ); ?></output></div></details>
	<?php foreach ( array( 'size', 'colour', 'finish' ) as $key ) {
		$options = $index['options'][ $key ] ?? array();
		natcasesort( $options );
		johe_checkboxes( ucfirst( $key ), 'j_' . $key, $options );
	}
	johe_checkboxes( 'Availability', 'j_availability', array( 'in-stock' => 'In stock', 'out-of-stock' => 'Out of stock' ) );
	?>
	<button class="text-link" data-clear-filters>Clear all filters</button>
	<button class="button full filter-apply" data-apply-filters>Show pieces <?php johe_icon( 'arrow' ); ?></button>
</aside>
<div id="catalog-results">
<div class="product-grid">
<?php while ( have_posts() ) {
	the_post();
	johe_card( wc_get_product( get_the_ID() ) );
}
if ( ! $total ) : ?>
	<div class="empty-state"><h2>A different kind of sparkle?</h2><p>No pieces match your selection.</p>
	<button class="text-link" data-clear-filters>Clear filters</button></div>
<?php endif; ?>
</div>
<div class="load-more">
<?php if ( get_previous_posts_link() ) : ?><a class="text-link" href="<?php echo esc_url( get_previous_posts_page_link() ); ?>">Previous</a><?php endif; ?>
<span>Showing <?php echo absint( min( $total, max( 1, get_query_var( 'paged' ) ) * $wp_query->get( 'posts_per_page' ) ) ); ?> of <?php echo absint( $total ); ?> pieces</span>
<?php if ( get_next_posts_link() ) : ?><a class="button outline" data-load-more href="<?php echo esc_url( get_next_posts_page_link() ); ?>">Discover more pieces</a><?php endif; ?>
</div></div></div>
</section>
<?php get_footer(); ?>
