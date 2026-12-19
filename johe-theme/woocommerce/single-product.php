<?php
defined( 'ABSPATH' ) || exit;
get_header();
while ( have_posts() ) :
	the_post();
	global $product;
	$product = wc_get_product( get_the_ID() );
	if ( ! $product ) { continue; }
	do_action( 'woocommerce_before_single_product' );
	if ( post_password_required() ) {
		echo get_the_password_form();
		continue;
	}
	woocommerce_breadcrumb( array( 'wrap_before' => '<nav class="breadcrumbs bound" aria-label="Breadcrumb">', 'wrap_after' => '</nav>', 'delimiter' => '<span aria-hidden="true">/</span>' ) );
	$photos = array_unique( array_filter( array_merge( array( $product->get_image_id() ), $product->get_gallery_image_ids() ) ) );
	$price  = wp_kses_post( $product->get_price_html() );
	?>
	<div class="bound product-layout johe-product-detail">
	<section class="gallery" aria-label="Product photographs"><div class="gallery-image-wrap">
	<button class="gallery-main" data-zoom aria-label="Zoom image" data-full="<?php echo esc_url( wp_get_attachment_image_url( $product->get_image_id(), 'full' ) ); ?>">
	<?php echo $product->get_image( 'woocommerce_single', array( 'id' => 'main-product-image', 'fetchpriority' => 'high', 'loading' => 'eager' ) ); ?>
	<span><?php johe_icon( 'zoom' ); ?></span></button>
	<?php johe_heart( $product, 'detail-wish' ); ?></div>
	<div class="gallery-thumbs"><?php foreach ( $photos as $i => $photo ) : ?>
	<button class="<?php echo $i ? '' : 'active'; ?>" data-gallery="<?php echo esc_url( wp_get_attachment_image_url( $photo, 'full' ) ); ?>" aria-label="View image <?php echo absint( $i + 1 ); ?>"><?php echo wp_get_attachment_image( $photo, 'woocommerce_gallery_thumbnail' ); ?></button>
	<?php endforeach; ?></div></section>
	<section class="product-summary"><p class="eyebrow">JOHE · <?php echo esc_html( johe_category_name( $product ) ); ?></p>
	<h1><?php the_title(); ?></h1>
	<p class="detail-price" id="detail-price"><?php echo $price; ?></p>
	<p class="tax-note"><?php echo esc_html( WC()->cart->display_prices_including_tax() ? 'Inclusive of all taxes. ' : '' ); ?>Prices in <?php echo esc_html( get_woocommerce_currency() ); ?>.</p>
	<div class="stock-line" id="stock-state"><span class="stock-dot" aria-hidden="true"></span><?php echo wp_kses_post( wc_get_stock_html( $product ) ?: ( $product->is_in_stock() ? 'In stock' : 'Out of stock' ) ); ?></div>
	<div class="description"><?php echo apply_filters( 'woocommerce_short_description', $product->get_short_description() ?: wp_trim_words( $product->get_description(), 30 ) ); ?></div>
	<?php if ( $product->is_type( array( 'simple', 'variable' ) ) ) {
		johe_purchase( $product );
	} else {
		woocommerce_template_single_add_to_cart();
	} ?>
	<div class="purchase-delivery"><p><?php johe_icon( 'truck' ); ?><?php echo esc_html( johe_setting( 'shipping', 'Free delivery across India' ) ); ?></p><p>Same-day delivery in Jaipur, where available.</p><form id="delivery-form"><label class="sr-only" for="delivery-pin">Delivery PIN code</label><input id="delivery-pin" name="pin" inputmode="numeric" pattern="[1-9][0-9]{5}" maxlength="6" placeholder="Enter delivery PIN code" required><button type="submit" class="text-link">Check delivery</button></form><p id="delivery-status" role="status" aria-live="polite"></p></div>
	<?php if ( 'Rings' === johe_category_name( $product ) ) : ?><div class="detail-actions"><button type="button" data-open="size"><?php johe_icon( 'ruler' ); ?>Size Guide</button></div><?php endif; ?>
	<div class="detail-accordions">
	<details open><summary>Product details</summary><?php the_content(); ?>
	<?php wc_display_product_attributes( $product ); ?>
	<p>SKU <span id="johe-sku"><?php echo esc_html( $product->get_sku() ); ?></span></p></details>
	<details><summary>Delivery &amp; returns</summary><p>Delivery within India. Timings depend on location.
	<a href="<?php echo esc_url( johe_link( 'shipping-policy' ) ); ?>">Delivery details</a></p>
	<p><a href="<?php echo esc_url( johe_link( 'refund-returns' ) ); ?>">Read the full return policy</a></p></details>
	<details><summary>Care for your silver</summary><p>Keep away from water, perfume and chemicals. Store each piece separately in a dry pouch. Natural tarnishing is a characteristic of silver. <a href="<?php echo esc_url( johe_link( 'jewellery-care' ) ); ?>">Explore the care guide</a></p></details>
	</div></section></div>
	<?php if ( comments_open() || get_comments_number() ) : ?><section class="bound section johe-reviews johe-product-reviews"><?php comments_template(); ?></section><?php endif; ?>
	<?php $related = wc_get_related_products( $product->get_id(), 4 ); if ( $related ) : ?>
	<section class="featured"><div class="section bound"><div class="section-head"><div><p class="eyebrow">A little more to love</p><h2>Better together.</h2></div>
	<a class="text-link" href="<?php echo esc_url( johe_link( 'shop' ) ); ?>">Explore all <?php johe_icon( 'arrow' ); ?></a></div>
	<div class="product-grid"><?php foreach ( $related as $id ) { johe_card( wc_get_product( $id ) ); } ?></div></div></section>
	<?php endif; ?>
	<?php if ( $product->is_type( array( 'simple', 'variable' ) ) ) : ?>
	<div class="mobile-purchase"><div><span id="mobile-price"><?php echo $price; ?></span><small id="mobile-selection"><?php echo $product->is_type( 'variable' ) ? 'Select your options' : '925 Sterling Silver'; ?></small></div>
	<button class="button" data-mobile-add <?php disabled( ! $product->is_purchasable() || ! $product->is_in_stock() ); ?>>Add to Bag <?php johe_icon( 'arrow' ); ?></button></div>
	<?php endif; do_action( 'woocommerce_after_single_product' );
endwhile;
get_footer(); ?>
