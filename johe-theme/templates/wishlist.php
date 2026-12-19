<?php
defined( 'ABSPATH' ) || exit;
get_header();
johe_page_heading( 'Wishlist', 'The pieces you love.', 'Save a little silver for another day.', 'Your Wishlist' );
?>
<section class="bound page-section johe-wishlist">
<?php
// Let WPC render and update its own list using its native AJAX handlers.
if ( johe_wishlist() ) {
 $list = do_shortcode( '[woosw]' );
 if ( trim( wp_strip_all_tags( $list ) ) === '' && ! preg_match( '/<(?:img|input|button)\b/i', $list ) ) {
  // Some installations register the page-specific shortcode instead.
  if ( shortcode_exists( 'woosw_list' ) ) {
   $list = do_shortcode( '[woosw_list]' );
  }
 }
 echo $list;
 if ( trim( wp_strip_all_tags( $list ) ) === '' && ! preg_match( '/<(?:img|input|button)\b/i', $list ) ) {
  echo '<p>Your wishlist could not be loaded. Please refresh the page.</p>';
 }
} else {
 echo '<p>Wishlist is currently unavailable.</p>';
}
?>
</section>
<?php get_footer(); ?>
