<?php
defined( 'ABSPATH' ) || exit;

foreach ( array( 'view', 'pages', 'catalog', 'product', 'cart', 'newsletter', 'ajax' ) as $johe_module ) {
	require_once __DIR__ . '/inc/' . $johe_module . '.php';
}

add_action( 'after_setup_theme', function () {
	foreach ( array( 'title-tag', 'post-thumbnails', 'automatic-feed-links', 'responsive-embeds', 'woocommerce', 'custom-logo' ) as $feature ) {
		add_theme_support( $feature );
	}
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'style', 'script', 'gallery', 'caption' ) );
	register_nav_menu( 'information', 'Footer – Information' );
} );

add_action( 'wp_enqueue_scripts', function () {
	$version = wp_get_theme()->get( 'Version' );
	wp_enqueue_style( 'johe', get_theme_file_uri( 'assets/store.css' ), array(), (string) filemtime( get_theme_file_path( 'assets/store.css' ) ) );
	wp_enqueue_style( 'johe-integration', get_stylesheet_uri(), array( 'johe' ), (string) filemtime( get_stylesheet_directory() . '/style.css' ) );
	wp_enqueue_script( 'johe', get_theme_file_uri( 'assets/store.js' ), array(), $version, array( 'strategy' => 'defer', 'in_footer' => true ) );
	wp_localize_script( 'johe', 'joheShop', array(
		'url'   => admin_url( 'admin-ajax.php' ),
		'nonce' => wp_create_nonce( 'johe_shop' ),
	) );
}, 99 );

add_action( 'wp_head', function () {
	foreach ( array( 'editorial', 'shop' ) as $font ) {
		printf( '<link rel="preload" href="%s" as="font" type="font/woff" crossorigin>', esc_url( get_theme_file_uri( "assets/$font.woff" ) ) );
	}
}, 1 );

add_action( 'customize_register', function ( $manager ) {
	$manager->add_section( 'johe', array( 'title' => 'JOHÉ storefront' ) );
	foreach ( array(
		'headline' => 'Hero first line', 'emphasis' => 'Hero second line', 'philosophy' => 'Philosophy paragraph',
		'shipping' => 'Shipping promise', 'returns' => 'Returns promise', 'picks' => 'Favourite product slugs, comma separated',
		'coupon' => 'Verified first-order 5% coupon code', 'list' => 'MailPoet list ID',
	) as $key => $label ) {
		$manager->add_setting( "johe_$key", array( 'sanitize_callback' => 'sanitize_text_field' ) );
		$manager->add_control( "johe_$key", array( 'section' => 'johe', 'label' => $label ) );
	}
	foreach ( array( 'hero1', 'hero2', 'hero3', 'packaging', 'newsletter' ) as $key ) {
		$id = "johe_$key";
		$manager->add_setting( $id, array( 'sanitize_callback' => 'absint' ) );
		$manager->add_control( new WP_Customize_Media_Control( $manager, $id, array(
			'section' => 'johe', 'label' => ucfirst( $key ) . ' image', 'mime_type' => 'image',
		) ) );
	}
} );

// Keep SKU in WooCommerce storage and admin; hide customer-facing SKU display.
add_filter( 'wc_product_sku_enabled', function ( $enabled ) { return is_admin() ? $enabled : false; } );
add_filter( 'woocommerce_display_product_attributes', function ( $attributes ) {
 foreach ( $attributes as $key => $attribute ) { if ( preg_match( '/(?:^|[_-])sku$/i', $key ) || ( isset( $attribute['label'] ) && 'sku' === strtolower( trim( wp_strip_all_tags( $attribute['label'] ) ) ) ) ) unset( $attributes[$key] ); }
 return $attributes;
} );

 
// Read-only authentication mockup, restricted to the staging installation.
add_action( 'admin_menu', function () {
	if ( '/venture' !== untrailingslashit( dirname( wp_parse_url( admin_url( 'admin.php' ), PHP_URL_PATH ), 2 ) ) && 'venture' !== basename( untrailingslashit( ABSPATH ) ) ) return;
	add_theme_page( 'Authentication Preview', 'Authentication Preview', 'manage_options', 'johe-auth-preview', function () {
		if ( ! current_user_can( 'manage_options' ) ) return;
		$signup = isset( $_GET['mode'] ) && 'register' === $_GET['mode'];
		$base = admin_url( 'themes.php?page=johe-auth-preview' );
		?>
		<div class="wrap"><h1>JOHE Authentication Preview</h1><p>Design preview only. No credentials are submitted.</p>
		<link rel="stylesheet" href="<?php echo esc_url( get_theme_file_uri( 'assets/store.css' ) ); ?>">
		<link rel="stylesheet" href="<?php echo esc_url( get_stylesheet_uri() ); ?>">
		<link rel="stylesheet" href="<?php echo esc_url( get_theme_file_uri( 'assets/pages.css' ) ); ?>">
		<style>#johe-preview-frame{padding:32px 0;background:var(--paper,#faf7f1);color:var(--ink);font-family:var(--sans,inherit)} #johe-preview-frame .auth-wrap{max-width:520px;margin:auto} #johe-preview-frame .auth-form{display:block} #johe-preview-frame .auth-form .button{margin-top:12px}</style>
		<div id="johe-preview-frame"><div id="main"><section class="bound johe-account"><div class="auth-wrap">
		<nav class="auth-tabs"><a class="<?php echo $signup ? '' : 'active'; ?>" href="<?php echo esc_url( $base ); ?>">Sign in</a><a class="<?php echo $signup ? 'active' : ''; ?>" href="<?php echo esc_url( add_query_arg( 'mode', 'register', $base ) ); ?>">Create account</a></nav><form class="auth-form" inert>
		<h2><?php echo $signup ? 'Make yourself at home.' : 'Welcome back.'; ?></h2>
		<?php if ( $signup ) : ?><label class="field">Full name<input disabled placeholder="Your name"></label><?php endif; ?>
		<label class="field">Email address<input disabled type="email" placeholder="you@example.com"></label>
		<?php if ( $signup ) : ?><label class="field">Mobile number<input disabled type="tel"></label><?php endif; ?>
		<label class="field">Password<input disabled type="password" placeholder="Password"></label>
		<?php if ( $signup ) : ?><label class="field"><input disabled type="checkbox"> I agree to the terms and privacy policy.</label><?php else : ?><p>Forgot password?</p><?php endif; ?>
		<button disabled class="button full"><?php echo $signup ? 'Create account' : 'Sign in'; ?></button>
		<button class="button full" disabled>Continue with Email OTP</button><button class="button full" disabled>Continue with Google</button><p class="auth-foot">Continue as Guest</p></form>
		</div></section></div></div></div>
		<?php
	} );
} );
