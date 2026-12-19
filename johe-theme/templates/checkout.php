<?php
defined( 'ABSPATH' ) || exit;
get_header();
while ( have_posts() ) :
 the_post();
 johe_page_heading( 'Checkout', 'Almost yours.', 'Complete your details to place your order.', 'Checkout' );
 ?>
 <section class="bound johe-native johe-checkout">
 <?php
 if ( post_password_required() ) {
  echo get_the_password_form();
 } else {
  // Native classic checkout retains WooCommerce validation, gateway hooks and endpoints.
  echo do_shortcode( '[woocommerce_checkout]' );
 }
 ?>
 </section>
 <?php
endwhile;
get_footer();
