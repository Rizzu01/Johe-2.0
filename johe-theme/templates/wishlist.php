<?php
defined( 'ABSPATH' ) || exit;
get_header();
johe_page_heading( 'Wishlist', 'The pieces you love.', 'Save a little silver for another day.', 'Your Wishlist' );
?>
<section class="bound page-section johe-wishlist">
<?php
// Let WPC render and update its own list using its native AJAX handlers.
if ( johe_wishlist() ) {
 echo do_shortcode( '[woosw]' );
} else {
 echo '<p>Wishlist is currently unavailable.</p>';
}
?>
</section>
<?php get_footer(); ?>
