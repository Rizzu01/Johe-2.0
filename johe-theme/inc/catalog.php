<?php
defined( 'ABSPATH' ) || exit;

function johe_categories() {
	return array(
		'rings' => array( 'Rings', array( 'rings-men', 'rings-women' ) ),
		'earrings' => array( 'Earrings', array( 'earrings-women' ) ),
		'bracelets' => array( 'Bracelets & Kadas', array( 'bracelets-men', 'bracelets-kadas-women' ) ),
		'pendants' => array( 'Pendants & Sets', array( 'pendants-pendants-sets-women' ) ),
		'chains' => array( 'Chains', array( 'chain-men', 'chains-women' ) ),
		'brooches' => array( 'Brooches', array( 'brooches-men' ) ),
	);
}

function johe_gifts() {
	return array(
		'under-2000' => array( 'Under ₹2,000', 'Little luxuries', 850, 2000 ),
		'under-4000' => array( 'Under ₹4,000', 'Meaningful gifts', 850, 4000 ),
		'luxury'     => array( 'Luxe Edit', 'Extraordinary pieces', 4000, INF ),
	);
}

function johe_category_cards() {
	$images = array( 'ring', 'edit-earrings', 'bracelet', 'edit-pendant', 'chain', 'edit-brooch' );
	$picks  = array( 'rings' => 'lustre-band', 'bracelets' => 'bloom-trio-bracelet' );
	foreach ( johe_categories() as $key => [ $label, $slugs ] ) {
		$photo = array_shift( $images );
		$post  = isset( $picks[ $key ] ) ? get_page_by_path( $picks[ $key ], OBJECT, 'product' ) : null;
		if ( 'chains' === $key && function_exists( 'wc_get_products' ) ) {
			$post = wc_get_products( array( 'category' => array( 'chain-men' ), 'status' => 'publish', 'visibility' => 'catalog', 'limit' => 1, 'return' => 'ids' ) )[0] ?? null;
		}
		?>
		<a class="category-card" href="<?php echo esc_url( add_query_arg( 'category', $key, johe_link( 'shop' ) ) ); ?>">
			<div class="photo"><?php if ( $post && 'publish' === get_post_status( $post ) && has_post_thumbnail( $post ) ) {
				echo get_the_post_thumbnail( $post, 'woocommerce_thumbnail' );
			} else { ?>
				<img src="<?php echo esc_url( get_theme_file_uri( "assets/$photo.webp" ) ); ?>" alt="<?php echo esc_attr( $label ); ?>" width="400" height="460" loading="lazy">
			<?php } ?></div><span class="category-name"><?php echo esc_html( $label ); johe_icon( 'arrow' ); ?></span>
		</a>
		<?php
	}
}

function johe_favourites() {
	if ( ! function_exists( 'wc_get_products' ) ) {
		return;
	}
	$shown = array();
	foreach ( explode( ',', johe_setting( 'picks', 'lattice-tennis-bracelet,astera-pendant-set,bloom-trio-bracelet,onyx-line' ) ) as $slug ) {
		$post = get_page_by_path( sanitize_title( $slug ), OBJECT, 'product' );
		$item = $post ? wc_get_product( $post ) : false;
		if ( $item && 'publish' === $item->get_status() && $item->is_visible() && ! isset( $shown[ $item->get_id() ] ) ) {
			$shown[ $item->get_id() ] = true;
			johe_card( $item );
		}
		if ( 4 === count( $shown ) ) {
			return;
		}
	}
	foreach ( wc_get_products( array( 'status' => 'publish', 'visibility' => 'catalog', 'limit' => 4 - count( $shown ), 'exclude' => array_keys( $shown ) ) ) as $item ) {
		johe_card( $item );
	}
}

function johe_param( $key ) {
	return isset( $_GET[ $key ] ) && is_string( $_GET[ $key ] ) ? sanitize_text_field( wp_unslash( $_GET[ $key ] ) ) : '';
}

function johe_selected( $key ) {
	return array_filter( array_map( 'sanitize_title', explode( ',', johe_param( $key ) ) ) );
}

function johe_group( $name ) {
	foreach ( array( 'size' => '/size/i', 'colour' => '/colou?r/i', 'finish' => '/finish|polish/i' ) as $group => $pattern ) {
		if ( preg_match( $pattern, $name ) ) {
			return $group;
		}
	}
	return '';
}

// Keep a compact, versioned facet index for both custom and global attributes.
// One row per priced combination prevents cross-variation matches.
function johe_facets() {
	static $index;
	if ( isset( $index ) ) {
		return $index;
	}
	$key = 'johe_facets_' . md5( WC_Cache_Helper::get_transient_version( 'product' ) . get_locale() . get_woocommerce_currency() );
	$index = get_transient( $key );
	if ( is_array( $index ) ) {
		return $index;
	}
	$index = array( 'options' => array(), 'rows' => array(), 'max' => 0 );
	$ids = wc_get_products( array( 'limit' => -1, 'status' => 'publish', 'return' => 'ids' ) );
	foreach ( $ids as $id ) {
		$item = wc_get_product( $id );
		if ( ! $item || 'hidden' === $item->get_catalog_visibility() || get_post_field( 'post_password', $id ) ) {
			continue;
		}
		$base = $groups = array();
		foreach ( $item->get_attributes() as $name => $attr ) {
			$group = johe_group( wc_attribute_label( $name, $item ) );
			if ( ! $group ) {
				continue;
			}
			$groups[ $name ] = $group;
			foreach ( johe_options( $attr ) as $value => $label ) {
				$slug = sanitize_title( $value );
				$index['options'][ $group ][ $slug ] = $label;
				$base[ $group ][] = $slug;
			}
		}
		foreach ( $item->is_type( 'variable' ) ? $item->get_children() : array( $id ) as $child ) {
			$piece = wc_get_product( $child );
			if ( ! $piece || 'publish' !== $piece->get_status() || '' === $piece->get_price() ) {
				continue;
			}
			$row = $base;
			if ( $piece->is_type( 'variation' ) ) {
				foreach ( $piece->get_attributes() as $name => $value ) {
					if ( '' !== $value && isset( $groups[ $name ] ) ) {
						$row[ $groups[ $name ] ] = array( sanitize_title( $value ) );
					}
				}
			}
			$row['availability'] = array( $piece->is_in_stock() ? 'in-stock' : 'out-of-stock' );
			$row['price'] = (float) $piece->get_price();
			$index['max'] = max( $index['max'], $row['price'] );
			$index['rows'][ $id ][] = $row;
		}
	}
	set_transient( $key, $index, 10 * MINUTE_IN_SECONDS );
	return $index;
}

function johe_matches( $row, $filters, $low, $high ) {
	if ( $row['price'] < $low || $row['price'] > $high ) {
		return false;
	}
	foreach ( $filters as $name => $values ) {
		if ( $values && ! array_intersect( $values, $row[ $name ] ?? array() ) ) {
			return false;
		}
	}
	return true;
}

add_filter( 'woocommerce_default_catalog_orderby', function ( $default ) {
	return is_admin() ? $default : 'date';
} );
add_filter( 'loop_shop_per_page', fn() => 24 );

add_action( 'woocommerce_product_query', function ( $query ) {
	$tax = $query->get( 'tax_query' ) ?: array();
	foreach ( array( 'category', 'gender' ) as $key ) {
		$slugs = array();
		foreach ( johe_selected( $key ) as $value ) {
			if ( 'category' === $key && isset( johe_categories()[ $value ] ) ) {
				$slugs = array_merge( $slugs, johe_categories()[ $value ][1] );
			} elseif ( 'gender' === $key && in_array( $value, array( 'men', 'women', 'unisex' ), true ) ) {
				$slugs[] = $value;
				$slugs[] = 'brooches-men';
				foreach ( johe_categories() as [ , $children ] ) {
					foreach ( $children as $child ) {
						if ( str_ends_with( $child, '-' . $value ) ) {
							$slugs[] = $child;
						}
					}
				}
			}
		}
		if ( $slugs ) {
			$tax[] = array( 'taxonomy' => 'product_cat', 'field' => 'slug', 'terms' => array_unique( $slugs ) );
		}
	}
	$query->set( 'tax_query', $tax );
	$filters = array();
	foreach ( array( 'size', 'colour', 'finish', 'availability' ) as $name ) {
		$filters[ $name ] = johe_selected( 'j_' . $name );
	}
	$gift = johe_gifts()[ johe_param( 'gift' ) ] ?? null;
	$cap = johe_param( 'j_price' );
	if ( ! $gift && ! is_numeric( $cap ) && ! array_filter( $filters ) ) {
		return;
	}
	$low = $gift[2] ?? 0;
	$high = min( $gift[3] ?? INF, is_numeric( $cap ) ? (float) $cap : INF );
	$ids = array();
	foreach ( johe_facets()['rows'] as $id => $rows ) {
		foreach ( $rows as $row ) {
			if ( johe_matches( $row, $filters, $low, $high ) ) {
				$ids[] = $id;
				break;
			}
		}
	}
	$current = $query->get( 'post__in' );
	$ids = $current ? array_intersect( $current, $ids ) : $ids;
	$query->set( 'post__in', $ids ?: array( 0 ) );
} );

function johe_checkboxes( $title, $name, $options ) {
	if ( ! $options ) {
		return;
	}
	echo '<details open><summary>' . esc_html( $title ) . '</summary><div class="filter-options">';
	foreach ( $options as $value => $label ) {
		printf( '<label><input type="checkbox" name="%s" value="%s" %s>%s</label>', esc_attr( $name ), esc_attr( $value ), checked( in_array( (string) $value, johe_selected( $name ), true ), true, false ), esc_html( $label ) );
	}
	echo '</div></details>';
}

function johe_search( $term ) {
	$q = new WP_Query( array(
		'post_type' => 'product', 'post_status' => 'publish', 's' => $term, 'posts_per_page' => 6, 'has_password' => false,
		'tax_query' => WC()->query->get_tax_query( array( array( 'taxonomy' => 'product_visibility', 'field' => 'slug', 'terms' => 'exclude-from-search', 'operator' => 'NOT IN' ) ) ),
	) );
	echo '<p class="search-meta">' . ( $term ? absint( $q->found_posts ) . ' matching pieces' : 'A few favourites to begin with' ) . '</p><div class="search-list">';
	foreach ( $q->posts as $post ) {
		$item = wc_get_product( $post );
		if ( ! $item ) {
			continue;
		}
		?>
		<div><a class="search-item" href="<?php echo esc_url( $item->get_permalink() ); ?>">
		<?php echo $item->get_image(); ?><div><h3><?php echo esc_html( $item->get_name() ); ?></h3>
		<p><?php echo wp_kses_post( $item->get_price_html() ); ?></p></div><?php johe_icon( 'arrow' ); ?></a>
		<?php johe_quick_button( $item, 'button outline full search-quick' ); ?></div>
		<?php
	}
	echo '</div>';
	if ( $term && $q->found_posts ) {
		printf( '<a class="button outline full" href="%s">View all results</a>', esc_url( add_query_arg( array( 's' => rawurlencode( $term ), 'post_type' => 'product' ), home_url( '/' ) ) ) );
	}
}
