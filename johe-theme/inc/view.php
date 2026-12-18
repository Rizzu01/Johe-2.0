<?php
defined( 'ABSPATH' ) || exit;

function johe_icon( $key ) {
	static $paths = array(
		'search' => 'M21 21l-5-5M19 10.5a8.5 8.5 0 1 1-17 0 8.5 8.5 0 0 1 17 0Z',
		'person' => 'M20 21v-2a6 6 0 0 0-6-6h-4a6 6 0 0 0-6 6v2M16 5a4 4 0 1 1-8 0 4 4 0 0 1 8 0Z',
		'heart' => 'M20.8 4.6a5.5 5.5 0 0 0-7.8 0l-1 1-1-1a5.5 5.5 0 0 0-7.8 7.8l1 1L12 21l7.8-7.6 1-1a5.5 5.5 0 0 0 0-7.8Z',
		'bag' => 'M5 8h14l2 13H3L5 8Zm3 1V6a4 4 0 0 1 8 0v3',
		'arrow' => 'M3 12h17m-6-6 6 6-6 6',
		'down' => 'm7 10 5 5 5-5',
		'close' => 'm6 6 12 12M18 6 6 18',
		'menu' => 'M3 7h18M3 16h18',
		'sparkle' => 'M12 2c.5 6 4 9.5 10 10-6 .5-9.5 4-10 10-.5-6-4-9.5-10-10 6-.5 9.5-4 10-10Z',
		'truck' => 'M1 5h14v12H1V5Zm14 4h4l4 4v4h-8M5 20a2.5 2.5 0 1 0 0-5 2.5 2.5 0 0 0 0 5Zm14 0a2.5 2.5 0 1 0 0-5 2.5 2.5 0 0 0 0 5Z',
		'return' => 'M5 7h10a5 5 0 0 1 0 10H9M5 7l4-4M5 7l4 4',
		'filter' => 'M3 6h18M3 12h18M3 18h18M7 3v6M17 9v6M10 15v6',
		'check' => 'm5 12 4 4L19 6M22 12a10 10 0 1 1-5-8.7',
		'zoom' => 'M21 21l-5-5M18 10a8 8 0 1 1-16 0 8 8 0 0 1 16 0ZM10 6v8M6 10h8',
		'orders' => 'M4 3h16v18H4V3Zm4 5h8M8 12h8M8 16h5',
		'pin' => 'M19 9c0 5-7 12-7 12S5 14 5 9a7 7 0 1 1 14 0Zm-4 0a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z',
		'compare' => 'M4 3v18M20 3v18M1 7h6M17 17h6M8 12h8m-3-3 3 3-3 3',
		'ruler' => 'M3 7h18v10H3V7Zm4 0v4m5-4v6m5-6v4',
	);
	echo '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="' . esc_attr( $paths[ $key ] ) . '"/></svg>';
}

function johe_swatch( $name ) {
	static $palette = array(
		'pink' => '#e9a8bd',
		'white' => '#fff',
		'blue' => '#4679aa',
		'gold' => '#c7a45e',
		'silver' => '#c8c9cb',
		'rose gold' => '#c59583',
		'green' => '#46775a',
		'lavender' => '#b9a7ca',
		'black' => '#252525',
		'dark blue' => '#243c64',
		'sky blue' => '#91c7e0',
		'blush pink' => '#e9c5c5',
		'emerald green' => '#176c50',
		'emerald' => '#176c50',
		'orange' => '#d88d4c',
		'navy blue' => '#23365b',
		'mint green' => '#a0cdb6',
		'turquoise' => '#4da6ac',
		'baby pink' => '#efd0db',
		'magenta' => '#aa3f7c',
		'gold+silver' => 'linear-gradient(90deg,#c7a45e 50%,#c8c9cb 50%)',
		'rose gold + silver' => 'linear-gradient(90deg,#c59583 50%,#c8c9cb 50%)',
		'dual tone' => 'linear-gradient(90deg,#c7a45e 50%,#c8c9cb 50%)',
		'tri-tone' => 'linear-gradient(90deg,#c59583 33%,#c7a45e 33%,#c7a45e 66%,#c8c9cb 66%)',
		'multicolour' => 'conic-gradient(#d39fbe,#80afc3,#d8c57a,#d39fbe)',
		'white mint' => 'linear-gradient(90deg,#fff 50%,#a0cdb6 50%)',
		'pink blue' => 'linear-gradient(90deg,#e9a8bd 50%,#4679aa 50%)',
	);
	echo '<i class="colour-swatch" title="' . esc_attr( $name ) . '" style="--swatch:' . esc_attr( $palette[ strtolower( $name ) ] ?? '#b8b4ad' ) . '"></i>';
}

function johe_setting( $key, $fallback ) {
	return get_theme_mod( 'johe_' . $key ) ?: $fallback;
}

function johe_link( $slug ) {
	if ( ! $slug ) {
		return home_url( '/' );
	}
	if ( function_exists( 'WC' ) && in_array( $slug, array( 'shop', 'my-account', 'cart', 'checkout' ), true ) ) {
		return wc_get_page_permalink( str_replace( '-', '', $slug ) );
	}
	if ( 'wishlist' === $slug && is_callable( array( 'WPCleverWoosw', 'get_url' ) ) ) {
		return WPCleverWoosw::get_url();
	}
	if ( 'blog' === $slug && get_option( 'page_for_posts' ) ) {
		return get_permalink( get_option( 'page_for_posts' ) );
	}
	if ( 'privacy-policy' === $slug && get_privacy_policy_url() ) {
		return get_privacy_policy_url();
	}
	if ( 'term-and-conditions' === $slug && function_exists( 'wc_terms_and_conditions_page_id' ) && wc_terms_and_conditions_page_id() > 0 ) {
		return get_permalink( wc_terms_and_conditions_page_id() );
	}
	if ( str_starts_with( $slug, 'product-category/' ) ) {
		$url = get_term_link( basename( $slug ), 'product_cat' );
		return is_wp_error( $url ) ? johe_link( 'shop' ) : $url;
	}
	$alternates = array(
		'contact' => array( 'contact-us' ), 'refund-returns' => array( 'refund_returns', 'refund-policy', 'refund-and-returns-policy' ),
		'term-and-conditions' => array( 'terms-and-conditions' ), 'shipping-policy' => array( 'shipping', 'shipping-delivery' ),
		'blog' => array( 'journal' ), 'faq' => array( 'faqs' ),
	);
	foreach ( array_merge( array( $slug ), $alternates[ $slug ] ?? array() ) as $path ) {
		$page = get_page_by_path( $path );
		if ( $page && 'publish' === $page->post_status ) {
			return get_permalink( $page );
		}
	}
	return home_url( '/' . $slug . '/' );
}

// Always render product terms. WordPress can migrate an old primary menu to
// a new theme location, so Store deliberately has no wp_nav_menu fallback.
function johe_store_links( $group, $mobile = false ) {
	$men = array(
		'brooches' => 'brooches-men',
		'chains' => 'chain-men',
		'rings' => 'rings-men',
		'bracelets' => 'bracelets-men',
	);
	$women = array(
		'pendants' => 'pendants-pendants-sets-women',
		'rings' => 'rings-women',
		'earrings' => 'earrings-women',
		'bracelets' => 'bracelets-kadas-women',
		'chains' => 'chains-women',
		'brooches' => 'brooches-men',
	);
	$links = 'men' === $group ? $men : $women;
	$keys  = $mobile && 'women' === $group
		? array( 'pendants', 'bracelets', 'earrings', 'rings', 'chains', 'brooches' )
		: array_keys( $links );
	foreach ( $keys as $key ) {
		$label = johe_categories()[ $key ][0];
		$url   = johe_link( 'product-category/' . $links[ $key ] );
		printf( '<a href="%s">%s</a>', esc_url( $url ), esc_html( $label ) );
	}
}

function johe_journal( $posts, $homepage = false ) {
	$photos = array( 'pendant', 'earrings', 'ring' );
	echo $homepage ? '<div class="journal-grid johe-journal">' : '<div class="journal-grid">';
	foreach ( array_values( $posts ) as $i => $story ) {
		$url = get_permalink( $story );
		?>
		<article class="journal-card">
			<a href="<?php echo esc_url( $url ); ?>">
			<?php if ( has_post_thumbnail( $story ) ) {
				echo get_the_post_thumbnail( $story, 'large' );
			} else { ?>
				<img loading="lazy" src="<?php echo esc_url( get_theme_file_uri( 'assets/edit-' . $photos[ $i % 3 ] . '.webp' ) ); ?>" alt="<?php echo esc_attr( get_the_title( $story ) ); ?>">
			<?php } ?></a>
			<div class="journal-copy"><p class="eyebrow"><?php echo esc_html( get_the_date( '', $story ) ); ?></p>
			<h3><a href="<?php echo esc_url( $url ); ?>"><?php echo esc_html( get_the_title( $story ) ); ?></a></h3>
			<?php if ( $homepage && has_excerpt( $story ) && ! post_password_required( $story ) ) : ?>
				<p class="journal-description"><?php echo esc_html( wp_trim_words( get_the_excerpt( $story ), 22 ) ); ?></p>
			<?php endif; ?>
			<a class="text-link" href="<?php echo esc_url( $url ); ?>">Read the story <?php johe_icon( 'arrow' ); ?></a></div>
		</article>
		<?php
	}
	echo '</div>';
}

function johe_archive() {
	global $wp_query;
	$query = is_page() ? new WP_Query( array( 'post_type' => 'post', 'paged' => max( 1, get_query_var( 'paged' ), get_query_var( 'page' ) ) ) ) : $wp_query;
	if ( $query->posts ) {
		johe_journal( $query->posts );
		echo '<div class="load-more">' . wp_kses_post( paginate_links( array( 'total' => $query->max_num_pages ) ) ) . '</div>';
	} else {
		echo '<p>No articles found.</p>';
		get_search_form();
	}
}
