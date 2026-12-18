<?php
defined( 'ABSPATH' ) || exit;
$items = wc_get_account_menu_items();
?>
<h2>Hello, <?php echo esc_html( $current_user->display_name ); ?>.</h2>
<p>Your personal corner of JOHE. Explore your orders, edit your addresses, or find your next favourite.</p>
<div class="dashboard-cards">
	<?php if ( isset( $items['orders'] ) ) : ?>
		<a href="<?php echo esc_url( wc_get_account_endpoint_url( 'orders' ) ); ?>"><?php johe_icon( 'orders' ); ?>Your orders <?php johe_icon( 'arrow' ); ?></a>
	<?php endif; ?>
	<?php if ( isset( $items['edit-address'] ) ) : ?>
		<a href="<?php echo esc_url( wc_get_account_endpoint_url( 'edit-address' ) ); ?>"><?php johe_icon( 'pin' ); ?>Your addresses <?php johe_icon( 'arrow' ); ?></a>
	<?php endif; ?>
	<?php if ( johe_wishlist() ) : ?>
		<a href="<?php echo esc_url( johe_link( 'wishlist' ) ); ?>"><?php johe_icon( 'heart' ); ?>Your wishlist <?php johe_icon( 'arrow' ); ?></a>
	<?php endif; ?>
</div>
<?php
do_action( 'woocommerce_account_dashboard' );
do_action( 'woocommerce_before_my_account' );
do_action( 'woocommerce_after_my_account' );
