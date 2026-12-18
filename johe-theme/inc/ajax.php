<?php
defined( 'ABSPATH' ) || exit;

function johe_input( $name, $default = '' ) {
	return isset( $_POST[ $name ] ) && is_string( $_POST[ $name ] ) ? sanitize_text_field( wp_unslash( $_POST[ $name ] ) ) : $default;
}

function johe_ajax() {
	if ( 'POST' !== $_SERVER['REQUEST_METHOD'] || '1' !== ( $_SERVER['HTTP_X_JOHE'] ?? '' ) || ! check_ajax_referer( 'johe_shop', 'nonce', false ) ) {
		wp_send_json_error( 'Please refresh this page and try again.', 403 );
	}
	if ( ! function_exists( 'WC' ) || ! WC()->cart ) {
		wp_send_json_error( 'Shopping is currently unavailable.', 503 );
	}
	$op = johe_input( 'op' );
	$cart = WC()->cart;
	try {
		if ( in_array( $op, array( 'add', 'options' ), true ) ) {
			$item = wc_get_product( absint( johe_input( 'id' ) ) );
			if ( ! $item || 'publish' !== $item->get_status() || post_password_required( $item->get_id() ) ) {
				throw new Exception( 'This product is unavailable.' );
			}
		}
		switch ( $op ) {
			case 'options':
				if ( ! $item->is_type( 'variable' ) ) {
					throw new Exception( 'This product has no variations.' );
				}
				ob_start();
				johe_purchase( $item, true );
				wp_send_json_success( ob_get_clean() );
			case 'search':
				ob_start();
				johe_search( substr( johe_input( 'term' ), 0, 100 ) );
				wp_send_json_success( ob_get_clean() );
			case 'subscribe':
				wp_send_json_success( johe_subscribe() );
			case 'delivery':
				$pin = johe_input( 'pin' );
				if ( ! preg_match( '/^[1-9][0-9]{5}$/D', $pin ) ) {
					throw new Exception( 'Enter a valid PIN code.' );
				}
				$zone = WC_Shipping_Zones::get_zone_matching_package( array( 'destination' => array( 'country' => 'IN', 'state' => '', 'postcode' => $pin ) ) );
				wp_send_json_success( $zone->get_shipping_methods( true ) ? 'Shipping zone found. Confirm rates and availability with your full address at checkout.' : 'Enter your full address at checkout to verify service or contact us.' );
			case 'add':
				johe_add( $item, (int) johe_input( 'qty', '1' ), absint( johe_input( 'variation' ) ) );
				break;
			case 'quantity':
				johe_quantity( johe_input( 'key' ), johe_input( 'delta' ) );
				break;
			case 'gift':
				if ( $cart->is_empty() ) {
					throw new Exception( 'Your bag is empty.' );
				}
				johe_save_gift( '1' === johe_input( 'wrap' ), isset( $_POST['message'] ) && is_string( $_POST['message'] ) ? wp_unslash( $_POST['message'] ) : '' );
				break;
			case 'coupon':
				if ( ! wc_coupons_enabled() || ! $cart->apply_coupon( wc_format_coupon_code( johe_input( 'coupon' ) ) ) ) {
					throw new Exception( 'Unable to apply this coupon.' );
				}
				wc_clear_notices();
				break;
			case 'unapply':
				$cart->remove_coupon( wc_format_coupon_code( johe_input( 'coupon' ) ) );
				break;
			case 'bag':
				break;
			default:
				wp_send_json_error( 'Invalid request.', 400 );
		}
		$cart->calculate_totals();
		ob_start();
		johe_bag();
		wp_send_json_success( array( 'html' => ob_get_clean(), 'count' => $cart->get_cart_contents_count() ) );
	} catch ( Exception $error ) {
		$message = wc_get_notices( 'error' )[0]['notice'] ?? $error->getMessage();
		wc_clear_notices();
		wp_send_json_error( wp_strip_all_tags( $message ), 422 );
	}
}
add_action( 'wp_ajax_johe_shop', 'johe_ajax' );
add_action( 'wp_ajax_nopriv_johe_shop', 'johe_ajax' );
