<?php
defined( 'ABSPATH' ) || exit;

function johe_offer() {
	$code = get_theme_mod( 'johe_coupon' );
	if ( ! $code || ! function_exists( 'wc_coupons_enabled' ) || ! wc_coupons_enabled() ) {
		return false;
	}
	if ( ! has_filter( 'johe_newsletter_subscribe' ) && ( ! class_exists( 'MailPoet\\API\\API' ) || ! absint( get_theme_mod( 'johe_list' ) ) ) ) {
		return false;
	}
	$id = wc_get_coupon_id_by_code( $code );
	if ( ! $id || 'publish' !== get_post_status( $id ) ) {
		return false;
	}
	$coupon = new WC_Coupon( $id );
	if ( ! $coupon->is_type( 'percent' ) || 5.0 !== (float) $coupon->get_amount() || 1 !== (int) $coupon->get_usage_limit_per_user() ||
		( $coupon->get_date_expires() && time() > $coupon->get_date_expires()->getTimestamp() ) ||
		( $coupon->get_usage_limit() && $coupon->get_usage_count() >= $coupon->get_usage_limit() ) ) {
		return false;
	}
	return $coupon;
}

function johe_previous_customer( $email ) {
	$conditions = array( 'limit' => 1, 'return' => 'ids', 'status' => array_merge( wc_get_is_paid_statuses(), array( 'on-hold' ) ) );
	return ( is_user_logged_in() && wc_get_customer_order_count( get_current_user_id() ) > 0 ) ||
		( $email && wc_get_orders( $conditions + array( 'billing_email' => $email ) ) );
}

function johe_check_offer( $order ) {
	$code = get_theme_mod( 'johe_coupon' );
	if ( $code && in_array( wc_format_coupon_code( $code ), array_map( 'wc_format_coupon_code', $order->get_coupon_codes() ), true ) && johe_previous_customer( $order->get_billing_email() ) ) {
		throw new Exception( 'This newsletter offer is for first purchases only. Please remove the code.' );
	}
}
add_action( 'woocommerce_checkout_create_order', 'johe_check_offer' );
add_action( 'woocommerce_store_api_checkout_update_order_from_request', 'johe_check_offer' );

function johe_subscribe() {
	$offer = johe_offer();
	$email = johe_input( 'email' );
	if ( ! $offer || ! is_email( $email ) || '1' !== johe_input( 'consent' ) || johe_input( 'website' ) ) {
		throw new Exception( 'Please check your email, consent and offer availability.' );
	}
	$key = 'johe_limit_' . wp_hash( $_SERVER['REMOTE_ADDR'] ?? '' );
	$count = (int) get_transient( $key );
	if ( $count >= 5 ) {
		throw new Exception( 'Please try again later.' );
	}
	set_transient( $key, $count + 1, 15 * MINUTE_IN_SECONDS );
	$email = sanitize_email( $email );
	$list = absint( get_theme_mod( 'johe_list' ) );
	$success = false;
	$pending = false;
	try {
		if ( has_filter( 'johe_newsletter_subscribe' ) ) {
			$success = apply_filters( 'johe_newsletter_subscribe', false, $email, $list );
		} else {
			$api = MailPoet\API\API::MP( 'v1' );
			$subscriber = $api->addSubscriber( array( 'email' => $email ), array( $list ) );
			$success = 'subscribed' === ( $subscriber['status'] ?? '' );
			$pending = 'unconfirmed' === ( $subscriber['status'] ?? '' );
		}
	} catch ( Throwable $error ) {
		$success = false;
	}
	if ( $pending ) {
		throw new Exception( 'Please confirm your email using the link in your inbox.' );
	}
	if ( true !== $success ) {
		throw new Exception( 'No new subscription confirmed. Check your inbox for confirmation, or contact us if already subscribed.' );
	}
	if ( johe_previous_customer( $email ) ) {
		throw new Exception( 'Subscribed. The offer applies only to first purchases.' );
	}
	return $offer->get_code();
}
