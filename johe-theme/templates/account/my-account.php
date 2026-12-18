<?php
defined( 'ABSPATH' ) || exit;
$headings = array( 'orders' => 'Your orders', 'edit-address' => 'Your addresses', 'edit-account' => 'Account details' );
$endpoint = WC()->query->get_current_endpoint();
?>
<div class="account-layout">
	<div>
	<?php do_action( 'woocommerce_before_account_navigation' ); ?>
	<nav class="account-nav woocommerce-MyAccount-navigation" aria-label="Account navigation">
	<?php foreach ( wc_get_account_menu_items() as $key => $label ) :
		$active = 'dashboard' === $key ? ! $endpoint : wc_is_current_account_menu_item( $key );
		?>
		<a class="<?php echo esc_attr( wc_get_account_menu_item_classes( $key ) . ( $active ? ' active' : '' ) ); ?>" href="<?php echo esc_url( wc_get_account_endpoint_url( $key ) ); ?>" <?php if ( $active ) { echo 'aria-current="page"'; } ?>><?php echo esc_html( 'dashboard' === $key ? 'My account' : $label ); ?></a>
	<?php endforeach; ?>
	</nav>
	<?php do_action( 'woocommerce_after_account_navigation' ); ?>
	</div>
	<div class="account-main woocommerce-MyAccount-content">
	<?php if ( isset( $headings[ $endpoint ] ) ) : ?><h2><?php echo esc_html( $headings[ $endpoint ] ); ?></h2><?php endif; ?>
	<?php do_action( 'woocommerce_account_content' ); ?>
	</div>
</div>
