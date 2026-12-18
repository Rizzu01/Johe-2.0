<?php
get_header();
while ( have_posts() ) :
	the_post();
	$cart = function_exists( 'is_cart' ) && is_cart();
	$native = function_exists( 'is_woocommerce' ) && ( is_checkout() || is_account_page() );
	?>
	<div class="bound">
	<div class="page-title"><p class="eyebrow">The JOHE edit</p><h1><?php echo $cart ? 'Your Bag' : esc_html( get_the_title() ); ?></h1>
	<?php if ( $cart ) : ?><p>A few things that feel like you.</p><?php endif; ?></div>
	<?php if ( $cart && ! post_password_required() ) : ?>
		<?php wc_print_notices(); ?>
		<div id="johe-cart" class="<?php echo WC()->cart->is_empty() ? 'page-section' : 'bag-layout'; ?>"><?php johe_bag(); ?></div>
	<?php else : ?>
		<div class="page-section <?php echo $native ? 'johe-native' : 'prose'; ?>">
		<?php if ( is_page( array( 'contact', 'contact-us' ) ) ) : ?>
			<p><a href="mailto:hello@johe.in">hello@johe.in</a> · <a href="https://wa.me/919251163122">+91 9251163122</a></p>
		<?php endif;
		if ( is_page( 'order-tracking' ) && ! get_the_content() && shortcode_exists( 'woocommerce_order_tracking' ) ) {
			echo do_shortcode( '[woocommerce_order_tracking]' );
		} elseif ( is_page( array( 'blog', 'journal' ) ) && ! get_the_content() ) {
			johe_archive();
		} else {
			the_content();
		}
		wp_link_pages(); ?></div>
	<?php endif; ?></div>
<?php endwhile; get_footer(); ?>
