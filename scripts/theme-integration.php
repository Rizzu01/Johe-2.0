<?php
// Run with wp eval-file in an isolated local test installation only.
if ( ! defined( 'WP_CLI' ) || '127.0.0.1' !== wp_parse_url( home_url(), PHP_URL_HOST ) ) {
	exit( 1 );
}
function johe_expect( $ok, $label ) {
	if ( ! $ok ) {
		throw new RuntimeException( $label );
	}
	echo 'PASS ' . $label . PHP_EOL;
}

foreach ( johe_gifts() as $key => [ , , $low, $high ] ) {
	johe_expect( johe_matches( array( 'price' => $low ), array(), $low, $high ), $key . ' lower bound' );
	johe_expect( ! johe_matches( array( 'price' => $low - 0.01 ), array(), $low, $high ), $key . ' below minimum' );
	if ( is_finite( $high ) ) {
		johe_expect( johe_matches( array( 'price' => $high ), array(), $low, $high ), $key . ' upper bound' );
		johe_expect( ! johe_matches( array( 'price' => $high + 0.01 ), array(), $low, $high ), $key . ' above maximum' );
	}
}
johe_expect( ! johe_offer(), 'No newsletter reward without a provider' );
add_filter( 'johe_newsletter_subscribe', '__return_false' );
johe_expect( johe_offer() instanceof WC_Coupon, 'Local 5% single-use coupon verified' );
foreach ( array(
	array( 'email' => 'invalid', 'consent' => '1' ),
	array( 'email' => 'local@example.invalid' ),
	array( 'email' => 'local@example.invalid', 'consent' => '1', 'website' => 'bot' ),
	array( 'email' => 'local@example.invalid', 'consent' => '1' ),
) as $payload ) {
	$_POST = $payload;
	$rejected = false;
	try {
		johe_subscribe();
	} catch ( Exception $exception ) {
		$rejected = true;
	}
	johe_expect( $rejected, 'Newsletter invalid, unconsented, spam or unconfirmed request rejected' );
}
johe_expect( ! empty( WC()->session ), 'WooCommerce session exists' );
johe_save_gift( true, str_repeat( 'é', 100 ) );
$order = new WC_Order();
johe_order_gift( $order );
johe_expect( 'yes' === $order->get_meta( '_johe_packaging' ) && str_repeat( 'é', 100 ) === $order->get_meta( '_johe_message' ), '100-character gift and order metadata' );
johe_save_gift( false, '' );
johe_order_gift( $order );
johe_expect( ! $order->get_meta( '_johe_packaging' ) && ! $order->get_meta( '_johe_message' ), 'Clearing gift from draft order' );

// Exercise URL handling without a second HTTP request or a database update.
$old_query = $GLOBALS['wp_query'];
foreach ( array( 'my-account' => 'account', 'about-us' => 'about-us', 'contact' => '' ) as $slug => $expected ) {
	$page = get_page_by_path( $slug );
	$GLOBALS['wp_query'] = new WP_Query( array( 'page_id' => $page->ID ) );
	johe_expect( $expected === johe_store_page(), 'Template selection for ' . $slug );
	$requested = home_url( '/' . $slug . '/' );
	$escaped   = str_replace( '/venture/', '/', $requested );
	$actual    = apply_filters( 'redirect_canonical', $escaped, $requested );
	johe_expect( $actual === ( $expected ? false : $escaped ), 'Subdirectory redirect scope for ' . $slug );
	$other = home_url( '/shop/' );
	johe_expect( $other === apply_filters( 'redirect_canonical', $other, $requested ), 'Other redirects preserved for ' . $slug );
}
$GLOBALS['wp_query'] = $old_query;

$_GET['mode'] = 'register';
add_filter( 'pre_option_woocommerce_enable_myaccount_registration', function () { return 'no'; } );
johe_expect( ! johe_register_mode(), 'Disabled registration cannot be enabled by query string' );
