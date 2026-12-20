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
		<style>
		.johe-preview{display:grid;grid-template-columns:1fr 1fr;max-width:1100px;background:#faf7f1;color:#35271e;margin:24px 0;gap:40px;align-items:center}.johe-preview img{width:100%;display:block;aspect-ratio:4/5;object-fit:cover}.johe-preview-panel{padding:32px}.johe-preview h2{font:42px Georgia,serif;color:#35271e}.johe-preview nav{display:flex;gap:24px}.johe-preview label{display:block;margin:16px 0}.johe-preview input:not([type=checkbox]){display:block;width:100%;padding:12px;background:white;border:1px solid #cfc3b7}.johe-preview button{display:block;width:100%;padding:14px;margin:12px 0;border:1px solid #76523c;background:transparent;color:#35271e}.johe-preview button.primary{background:#76523c;color:white}@media(max-width:800px){.johe-preview{grid-template-columns:1fr}.johe-preview img{aspect-ratio:16/9}}
		</style>
		<div class="johe-preview"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/edit-earrings.webp' ) ); ?>" alt=""><div class="johe-preview-panel">
		<nav><a href="<?php echo esc_url( $base ); ?>">Sign in</a><a href="<?php echo esc_url( add_query_arg( 'mode', 'register', $base ) ); ?>">Create account</a></nav>
		<h2><?php echo $signup ? 'Make yourself at home.' : 'Welcome back.'; ?></h2>
		<?php if ( $signup ) : ?><label>Full name<input disabled placeholder="Your name"></label><?php endif; ?>
		<label>Email address<input disabled type="email" placeholder="you@example.com"></label>
		<?php if ( $signup ) : ?><label>Mobile number<input disabled type="tel"></label><?php endif; ?>
		<label>Password<input disabled type="password" placeholder="Password"></label>
		<?php if ( $signup ) : ?><label><input disabled type="checkbox"> I agree to the terms and privacy policy.</label><?php else : ?><p>Forgot password?</p><?php endif; ?>
		<button disabled class="primary"><?php echo $signup ? 'Create account' : 'Sign in'; ?></button>
		<button disabled>Continue with Email OTP</button><button disabled>Continue with Google</button><p>Continue as Guest</p>
		</div></div></div>
		<?php
	} );
} );
