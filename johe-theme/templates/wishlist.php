<?php
defined( 'ABSPATH' ) || exit;
get_header();
johe_page_heading( 'Wishlist', 'The pieces you love.', 'Save a little silver for another day.', 'Your Wishlist' );
?>
<section class="bound page-section johe-wishlist">
<?php
$ids = null;
// Use the plugin's current list, never a separate browser-only wishlist.
if ( johe_wishlist() && empty( $_GET['woosw_id'] ) && is_callable( array( 'WPCleverWoosw', 'get_ids' ) ) ) {
 try {
  $method = new ReflectionMethod( 'WPCleverWoosw', 'get_ids' );
  if ( $method->isStatic() && ! $method->getNumberOfRequiredParameters() ) {
   $raw = WPCleverWoosw::get_ids();
   if ( is_array( $raw ) && count( array_filter( $raw, 'is_numeric' ) ) === count( $raw ) ) {
    $ids = array_unique( array_filter( array_map( 'absint', $raw ) ) );
   }
  }
 } catch ( Throwable $e ) {}
}
if ( null === $ids && johe_wishlist() ) {
 echo do_shortcode( '[woosw]' );
} else {
 $products = array();
 foreach ( $ids ?? array() as $id ) {
  $item = wc_get_product( $id );
  if ( $item && $item->is_visible() && ! post_password_required( $id ) ) { $products[] = $item; }
 }
 ?>
 <div class="product-grid">
 <?php foreach ( $products as $item ) { johe_card( $item ); } ?>
 </div>
 <div class="johe-wishlist-empty" <?php echo $products ? 'hidden' : ''; ?>>
 <?php johe_icon( 'heart' ); ?>
 <h2>A space for your favourites.</h2>
 <p>Tap the heart on a piece you love. We’ll keep it here for you.</p>
 <a class="button" href="<?php echo esc_url( johe_link( 'shop' ) ); ?>">Explore the collection</a>
 </div>
 <?php
}
?>
</section>
<?php get_footer(); ?>
