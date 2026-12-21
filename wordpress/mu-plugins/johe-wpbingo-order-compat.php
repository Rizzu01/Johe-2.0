<?php
/**
 * Plugin Name: JOHÉ – WPBingo order compatibility
 * Description: Keep the Lamora page editor out of WooCommerce order saves on the JOHÉ storefront.
 * Version: 1.0.0
 */

defined( 'ABSPATH' ) || exit;

// WordPress dispatches save_post_shop_order before the generic save_post.
// WPBingo builds the Lamora header choices even before checking its page nonce.
function johe_guard_wpbingo_order_save() {
	if ( function_exists( 'Lamora_Header_Builder' ) || 'johe-theme' !== get_stylesheet() ) {
		return;
	}

	$priority = has_action( 'save_post', 'bwp_page_save_meta' );
	if ( false !== $priority && remove_action( 'save_post', 'bwp_page_save_meta', $priority ) ) {
		// Preserve the editor for other posts, including nested saves in this request.
		add_action( 'save_post', 'johe_wpbingo_non_order_page_meta', $priority, 2 );
	}
}

function johe_wpbingo_non_order_page_meta( $post_id, $post ) {
	if ( 'shop_order' !== $post->post_type ) {
		bwp_page_save_meta( $post_id );
	}
}

add_action( 'save_post_shop_order', 'johe_guard_wpbingo_order_save', PHP_INT_MAX, 0 );
