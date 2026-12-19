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
 // Read the actual plugin-rendered product rows rather than guessing its storage API.
 $products = array();
 $complete = false;
 if ( class_exists( 'DOMDocument' ) && empty( $_GET['woosw_id'] ) && trim( $list ) ) {
  $dom = new DOMDocument();
  $previous = libxml_use_internal_errors( true );
  $dom->loadHTML( '<?xml encoding="UTF-8">' . $list, LIBXML_NONET );
  libxml_clear_errors();
  libxml_use_internal_errors( $previous );
  $xpath = new DOMXPath( $dom );
  $rows = $xpath->query( '//tr[.//img] | //div[contains(concat(" ",normalize-space(@class)," ")," woosw-item ") and .//img]' );
  $complete = $rows && $rows->length > 0;
  foreach ( $rows as $row ) {
   $id = 0;
   foreach ( $xpath->query( './/a[@href]', $row ) as $link ) {
    $candidate = url_to_postid( $link->getAttribute( 'href' ) );
    if ( $candidate && 'product' === get_post_type( $candidate ) ) { $id = $candidate; break; }
   }
   $item = $id ? wc_get_product( $id ) : false;
   if ( ! $item || ! $item->is_visible() ) { $complete = false; break; }
   $products[$id] = $item;
  }
 }
 if ( $complete && $products ) {
  echo '<div class="product-grid" data-johe-wishlist-grid>';
  foreach ( $products as $item ) { johe_card( $item ); }
  echo '</div>';
  ?>
  <script>
  document.addEventListener('DOMContentLoaded', function () {
   if (!window.jQuery) return;
   var pending = false;
   var grid = document.querySelector('[data-johe-wishlist-grid]');
   if (!grid) return;
   grid.addEventListener('click', function(e) {
    if (e.target.closest('.woosw-btn')) pending = true;
   }, true);
   jQuery(document.body).on('woosw_change_count woosw_load_count', function () {
    if (pending) { pending = false; window.location.reload(); }
   });
  });
  </script>
  <?php
 } else {
  echo $list;
 }
 if ( trim( wp_strip_all_tags( $list ) ) === '' && ! preg_match( '/<(?:img|input|button)\b/i', $list ) ) {
  echo '<p>Your wishlist could not be loaded. Please refresh the page.</p>';
 }
} else {
 echo '<p>Wishlist is currently unavailable.</p>';
}
?>
</section>
<?php get_footer(); ?>
