<?php
defined( 'ABSPATH' ) || exit;

/** The assigned account ID also covers translated slugs and nested endpoints. */
function johe_store_page() {
	if ( is_home() && ! is_front_page() ) { return 'journal'; }
	if ( ! is_page() ) {
		return '';
	}
	if ( function_exists( 'wc_get_page_id' ) && get_queried_object_id() === wc_get_page_id( 'myaccount' ) ) {
		return 'account';
	}
	if ( function_exists( 'wc_get_page_id' ) && get_queried_object_id() === wc_get_page_id( 'checkout' ) ) {
		return 'checkout';
	}
	if ( ! is_front_page() && is_page( array( 'wishlist', 'wishlist-2' ) ) ) {
		return 'wishlist';
	}
	if ( ! is_front_page() && is_page( array( 'blog', 'journal' ) ) ) { return 'journal'; }
	if ( is_page( array( 'faq', 'faqs' ) ) ) { return 'faq'; }
	if ( is_page( array( 'order-tracking', 'track-your-order', 'track-order' ) ) ) { return 'tracking'; }
	if ( is_page( array( 'contact', 'contact-us' ) ) ) {
		return 'contact';
	}
	return ( is_page( 'about-us' ) || is_page_template( 'templates/about-us.php' ) ) ? 'about-us' : '';
}

function johe_owns_page() {
	if ( ! johe_store_page() || is_feed() || is_embed() ) {
		return false;
	}
	// Keep the original builder document accessible in the editor.
	return ! ( isset( $_GET['elementor-preview'] ) && current_user_can( 'edit_post', get_queried_object_id() ) );
}

add_filter( 'template_include', function ( $template ) {
	if ( is_singular( 'product' ) && ! is_feed() && ! is_embed() && ! ( isset( $_GET['elementor-preview'] ) && current_user_can( 'edit_post', get_queried_object_id() ) ) ) {
		return get_theme_file_path( 'woocommerce/single-product.php' );
	}
	if ( johe_owns_page() ) {
		return get_theme_file_path( 'templates/' . johe_store_page() . '.php' );
	}
	return $template;
}, PHP_INT_MAX );

// Do not let a stale root permalink send a subdirectory page to its live twin.
// Leave HTTPS upgrades, different destinations and authentication redirects intact.
add_filter( 'redirect_canonical', function ( $redirect, $requested ) {
	if ( ! $redirect || ! johe_owns_page() ) {
		return $redirect;
	}
	$home = wp_parse_url( home_url( '/' ) );
	$from = wp_parse_url( $requested );
	$to   = wp_parse_url( $redirect );
	$base = rtrim( $home['path'] ?? '', '/' );
	if ( ! $base || ! isset( $from['path'], $to['path'], $to['host'], $from['host'] ) ||
		$from['host'] !== $home['host'] || $to['host'] !== $home['host'] ||
		! str_starts_with( $from['path'], $base . '/' ) ) {
		return $redirect;
	}
	return untrailingslashit( $from['path'] ) === $base . untrailingslashit( $to['path'] ) ? false : $redirect;
}, 20, 2 );

// Suppress only legacy presentation on the two theme-owned pages. Leave
// WooCommerce scripts, plugin fields and Elementor on other pages untouched.
add_filter( 'body_class', function ( $classes ) {
	if ( johe_owns_page() || is_singular( 'product' ) ) {
		$classes = preg_grep( '/^elementor-(?:kit-\d+|page(?:-\d+)?|default)$/', $classes, PREG_GREP_INVERT );
		$classes[] = 'johe-store-page';
	}
	return $classes;
}, 100 );

add_action( 'wp_enqueue_scripts', function () {
	if ( is_singular( 'post' ) ) {
		wp_enqueue_style( 'johe-pages', get_theme_file_uri( 'assets/pages.css' ), array( 'johe-integration' ), (string) filemtime( get_theme_file_path( 'assets/pages.css' ) ) );
		return;
	}
	if ( ! johe_owns_page() && ! is_singular( 'product' ) ) {
		return;
	}
	$styles = wp_styles();
	foreach ( $styles->queue as $handle ) {
		$src = $styles->registered[ $handle ]->src ?? '';
		if ( preg_match( '/^elementor-(?:post-\d+|global|frontend|pro|theme-builder)(?:-css)?$/', $handle ) ||
			preg_match( '~/(?:themes/lamora(?:-child)?/|plugins/wpbingo/assets/css/)~i', $src ) ) {
			wp_dequeue_style( $handle );
		}
	}
	wp_enqueue_style( 'johe-pages', get_theme_file_uri( 'assets/pages.css' ), array( 'johe-integration' ), (string) filemtime( get_theme_file_path( 'assets/pages.css' ) ) );
}, PHP_INT_MAX );

function johe_page_heading( $label, $title, $subtitle, $eyebrow, $reset = false ) {
	?>
	<nav class="breadcrumbs bound" aria-label="Breadcrumb">
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a><span aria-hidden="true">/</span>
		<?php if ( $reset ) : ?><a href="<?php echo esc_url( johe_link( 'my-account' ) ); ?>">My Account</a><span aria-hidden="true">/</span><?php endif; ?>
		<span aria-current="page"><?php echo esc_html( $label ); ?></span>
	</nav>
	<div class="page-title bound">
		<p class="eyebrow"><?php echo esc_html( $eyebrow ); ?></p>
		<h1><?php echo esc_html( $title ); ?></h1>
		<?php if ( $subtitle ) : ?><p><?php echo esc_html( $subtitle ); ?></p><?php endif; ?>
	</div>
	<?php
}

function johe_register_mode() {
	return 'yes' === get_option( 'woocommerce_enable_myaccount_registration' ) && 'register' === johe_param( 'mode' );
}

// Only replace presentation while rendering the My Account shortcode. In
// particular checkout login, password reset and email templates stay native.
function johe_account_template( $file, $name ) {
	if ( in_array( $name, array( 'myaccount/form-login.php', 'myaccount/my-account.php', 'myaccount/dashboard.php' ), true ) ) {
		return get_theme_file_path( 'templates/account/' . basename( $name ) );
	}
	return $file;
}

add_filter( 'woocommerce_new_customer_data', function ( $customer ) {
	$nonce = johe_input( 'woocommerce-register-nonce' );
	$name  = johe_input( 'johe_name' );
	if ( $name && $nonce && wp_verify_nonce( $nonce, 'woocommerce-register' ) && isset( $_POST['register'] ) ) {
		$customer['display_name'] = wp_html_excerpt( $name, 60 );
	}
	return $customer;
} );
