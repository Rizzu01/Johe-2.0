<?php
defined( 'ABSPATH' ) || exit;

function johe_gift() {
	return WC()->session ? WC()->session->get( 'johe_gift', array( 'wrap' => false, 'message' => '' ) ) : array( 'wrap' => false, 'message' => '' );
}

function johe_save_gift( $wrap, $message ) {
	$message = sanitize_textarea_field( $message );
	if ( preg_match_all( '/./us', $message ) > 100 ) {
		throw new Exception( 'Please limit your message to 100 characters.' );
	}
	if ( $wrap && 'INR' !== get_woocommerce_currency() ) {
		throw new Exception( 'Gift packaging is only available in INR.' );
	}
	WC()->session->set( 'johe_gift', array( 'wrap' => (bool) $wrap, 'message' => $message ) );
}

add_action( 'woocommerce_cart_calculate_fees', function ( $cart ) {
	if ( ! $cart->is_empty() && johe_gift()['wrap'] && 'INR' === get_woocommerce_currency() ) {
		$cart->add_fee( 'Gift packaging', 99, false );
	}
} );

function johe_order_gift( $order ) {
	$gift = johe_gift();
	foreach ( array( '_johe_packaging' => $gift['wrap'] && 'INR' === get_woocommerce_currency() ? 'yes' : '', '_johe_message' => $gift['message'] ) as $key => $value ) {
		if ( '' !== $value ) {
			$order->update_meta_data( $key, $value );
		} else {
			$order->delete_meta_data( $key );
		}
	}
}
add_action( 'woocommerce_checkout_create_order', 'johe_order_gift' );
add_action( 'woocommerce_store_api_checkout_update_order_meta', 'johe_order_gift' );
add_action( 'woocommerce_cart_emptied', function () {
	if ( WC()->session ) {
		WC()->session->__unset( 'johe_gift' );
	}
} );
add_action( 'woocommerce_admin_order_data_after_billing_address', function ( $order ) {
	if ( $order->get_meta( '_johe_packaging' ) ) {
		echo '<p><strong>Gift packaging requested</strong> (₹99)</p>';
	}
	if ( '' !== $order->get_meta( '_johe_message' ) ) {
		echo '<p><strong>Gift message</strong><br>' . nl2br( esc_html( $order->get_meta( '_johe_message' ) ) ) . '</p>';
	}
} );

function johe_bag() {
	$cart = WC()->cart;
	$gift = johe_gift();
	if ( $cart->is_empty() ) : ?>
		<div class="empty-state"><?php johe_icon( 'bag' ); ?><h2>Your bag is waiting.</h2>
		<p>Find a little silver that feels like you.</p><a class="button" href="<?php echo esc_url( johe_link( 'shop' ) ); ?>">Discover your silver</a></div>
		<?php return;
	endif; ?>
	<ul class="bag-list">
	<?php foreach ( $cart->get_cart() as $key => $line ) :
		$item = $line['data'];
		$url  = $item->get_permalink( $line );
		?>
		<li class="bag-line" data-key="<?php echo esc_attr( $key ); ?>">
		<a href="<?php echo esc_url( $url ); ?>"><?php echo $item->get_image(); ?></a>
		<div><a href="<?php echo esc_url( $url ); ?>"><h3><?php echo esc_html( $item->get_name() ); ?></h3></a>
		<div class="line-option"><?php echo wp_kses_post( wc_get_formatted_cart_item_data( $line, true ) ); ?></div>
		<div class="quantity"><button data-delta="-1" aria-label="Decrease quantity">−</button><output><?php echo absint( $line['quantity'] ); ?></output>
		<button data-delta="1" aria-label="Increase quantity" <?php disabled( $item->is_sold_individually() ); ?>>+</button></div>
		<button class="remove" data-remove>Remove</button></div>
		<p class="line-price"><?php echo wp_kses_post( $cart->get_product_subtotal( $item, $line['quantity'] ) ); ?></p></li>
	<?php endforeach; ?></ul>
	<aside class="order-summary"><h2>Your bag, considered.</h2>
	<div class="summary-row"><span>Subtotal</span><span><?php echo wp_kses_post( $cart->get_cart_subtotal() ); ?></span></div>
	<?php foreach ( $cart->get_coupons() as $code => $coupon ) : ?>
		<div class="summary-row"><span><?php echo esc_html( $code ); ?> <button data-unapply="<?php echo esc_attr( $code ); ?>" aria-label="Remove coupon">×</button></span>
		<span>− <?php echo wp_kses_post( wc_price( $cart->get_coupon_discount_amount( $code, ! $cart->display_prices_including_tax() ) ) ); ?></span></div>
	<?php endforeach; ?>
	<?php if ( $cart->needs_shipping() ) : ?>
	<div class="summary-row"><span>Shipping</span><span><?php echo $cart->get_shipping_total() > 0 ? wp_kses_post( $cart->get_cart_shipping_total() ) : 'Complimentary'; ?></span></div>
	<?php endif; ?>
	<?php foreach ( $cart->get_fees() as $fee ) : ?>
		<div class="summary-row"><span><?php echo esc_html( $fee->name ); ?></span><span><?php wc_cart_totals_fee_html( $fee ); ?></span></div>
	<?php endforeach; ?>
	<?php if ( wc_tax_enabled() ) : ?>
	<div class="summary-row"><span>Taxes</span><span><?php echo $cart->display_prices_including_tax() ? 'Included' : 'Calculated at checkout'; ?></span></div>
	<?php endif; ?>
	<div class="summary-row total"><span>Estimated total</span><span data-order-total><?php echo wp_kses_post( $cart->get_total() ); ?></span></div>
	<details class="gift-options" <?php echo $gift['wrap'] || $gift['message'] ? 'open' : ''; ?>><summary>Make it a gift</summary>
	<label class="field">Gift message <span class="field-hint">Optional · up to 100 characters</span>
	<textarea data-gift-message maxlength="100" placeholder="Up to 100 characters" rows="3"><?php echo esc_textarea( $gift['message'] ); ?></textarea></label>
	<label class="gift-packaging"><input type="checkbox" data-gift-packaging <?php checked( $gift['wrap'] ); ?>>Request gift packaging · ₹99</label>
	<p class="field-hint"><a class="text-link" href="https://wa.me/919251163122">Contact us for special packaging</a></p><small role="status" data-gift-status></small></details>
	<?php if ( wc_coupons_enabled() ) : ?>
	<form class="coupon-form" data-coupon-form><input name="coupon" aria-label="Discount code" placeholder="Enter discount code" required autocomplete="off"><button>Apply</button></form>
	<?php endif; ?>
	<a class="button full" data-checkout href="<?php echo esc_url( wc_get_checkout_url() ); ?>">Continue to checkout <?php johe_icon( 'arrow' ); ?></a>
	<a class="text-link" href="<?php echo esc_url( johe_link( 'shop' ) ); ?>">Continue shopping</a>
	</aside>
	<?php
}

function johe_add( $item, $qty, $variation ) {
	if ( ! $item->is_type( array( 'simple', 'variable' ) ) || $qty < 1 || $qty > 9999 ) {
		throw new Exception( 'Invalid product or quantity.' );
	}
	$attrs = array();
	$id = $item->get_id();
	if ( $item->is_type( 'variable' ) ) {
		foreach ( $item->get_attributes() as $attr ) {
			if ( ! $attr->get_variation() ) {
				continue;
			}
			$key = wc_variation_attribute_name( $attr->get_name() );
			$value = johe_input( $key );
			if ( '' === $value || ! isset( johe_options( $attr )[ $value ] ) ) {
				throw new Exception( 'Select a valid option for each attribute.' );
			}
			$attrs[ $key ] = $value;
		}
		$match = WC_Data_Store::load( 'product' )->find_matching_product_variation( $item, $attrs );
		$child = $match ? wc_get_product( $match ) : false;
		if ( ! $child || (int) $match !== $variation || $child->get_parent_id() !== $id || ! $child->variation_is_active() || ! $child->is_purchasable() || ! $child->is_in_stock() || 'publish' !== $child->get_status() ) {
			throw new Exception( 'That combination is unavailable.' );
		}
	} elseif ( $variation ) {
		throw new Exception( 'Invalid option.' );
	}
	if ( ! apply_filters( 'woocommerce_add_to_cart_validation', true, $id, $qty, $variation, $attrs ) || ! WC()->cart->add_to_cart( $id, $qty, $variation, $attrs ) ) {
		throw new Exception( 'This item could not be added.' );
	}
}

function johe_quantity( $key, $delta ) {
	$cart = WC()->cart;
	$line = $cart->get_cart_item( $key );
	if ( ! $line || ! in_array( $delta, array( '-1', '1', 'remove' ), true ) ) {
		throw new Exception( 'Refresh your bag and try again.' );
	}
	$qty = 'remove' === $delta ? 0 : $line['quantity'] + (int) $delta;
	$item = $line['data'];
	$total = ( $cart->get_cart_item_quantities()[ $item->get_stock_managed_by_id() ] ?? 0 ) + 1;
	if ( '1' === $delta && ( ! $item->is_purchasable() || ! $item->is_in_stock() || $item->is_sold_individually() || ! $item->has_enough_stock( $total ) ) ) {
		throw new Exception( 'No more stock available.' );
	}
	if ( ! apply_filters( 'woocommerce_update_cart_validation', true, $key, $line, $qty ) || ! $cart->set_quantity( $key, $qty ) ) {
		throw new Exception( 'Could not update this quantity.' );
	}
}

add_action( 'woocommerce_cart_item_removed', function ( $key, $cart ) {
	if ( $cart->is_empty() && WC()->session ) {
		WC()->session->__unset( 'johe_gift' );
	}
}, 10, 2 );

/* JOHÉ complimentary shipping display — checkout labels only. */
add_filter( 'woocommerce_cart_shipping_method_full_label', function ( $label, $method ) {
	$checkout_refresh = defined( 'WC_DOING_AJAX' ) && WC_DOING_AJAX
		&& isset( $_GET['wc-ajax'] ) && is_string( $_GET['wc-ajax'] )
		&& 'update_order_review' === sanitize_key( wp_unslash( $_GET['wc-ajax'] ) );
	if ( ( is_checkout() || $checkout_refresh ) && 'free_shipping' === $method->get_method_id() && 0.0 === (float) $method->get_cost() ) {
		return 'Complimentary';
	}
	return $label;
}, 20, 2 );
