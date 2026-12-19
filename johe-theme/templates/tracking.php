<?php
defined('ABSPATH') || exit;
get_header();
johe_page_heading('Order Tracking','Follow your silver.','Enter your order number and billing email to check its status.','Order Tracking');
?>
<section class="bound page-section"><div class="auth-wrap johe-native johe-tracking">
<?php echo do_shortcode('[woocommerce_order_tracking]'); ?>
</div></section>
<?php get_footer(); ?>
