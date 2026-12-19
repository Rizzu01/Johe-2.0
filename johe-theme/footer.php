</main>
<footer id="footer" class="footer">
<div class="bound footer-grid">
<div class="footer-about">
<a href="<?php echo esc_url( johe_link( '' ) ); ?>" class="wordmark" aria-label="JOHE home">
<img src="<?php echo esc_url( 'https://johe.in/venture/wp-content/uploads/2026/12/JOHE_LOGO_F-06-removebg-preview.png.webp' ); ?>" alt="JOHE" width="500" height="250" style="background:transparent;border:0;box-shadow:none;width:120px;height:auto;object-fit:contain">
<span>925 STERLING SILVER</span>
</a>
</div>
<div class="footer-links">
<h2>Information</h2>
<?php if ( has_nav_menu( 'information' ) ) {
	wp_nav_menu( array( 'theme_location' => 'information', 'container' => false, 'depth' => 1, 'menu_class' => 'johe-links', 'fallback_cb' => false ) );
} else { ?>
<a href="<?php echo esc_url( johe_link( 'privacy-policy' ) ); ?>">Privacy Policy</a>
<a href="<?php echo esc_url( johe_link( 'refund-returns' ) ); ?>">Refund Policy</a>
<a href="<?php echo esc_url( johe_link( 'term-and-conditions' ) ); ?>">Terms & Conditions</a>
<a href="<?php echo esc_url( johe_link( 'shipping-policy' ) ); ?>">Shipping Policy</a>
<?php } ?>
</div>
<div class="footer-links">
<h2>About Us</h2>
<a href="<?php echo esc_url( johe_link( 'about-us' ) ); ?>">Our Story</a>
<a href="<?php echo esc_url( johe_link( 'jewellery-care' ) ); ?>">Jewellery Care</a>
<a href="<?php echo esc_url( johe_link( 'contact' ) ); ?>">Contact Us</a>
</div>
<div class="footer-links">
<h2>Your JOHE</h2>
<a href="<?php echo esc_url( johe_link( 'my-account' ) ); ?>">My Account</a>
<a href="<?php echo esc_url( johe_link( 'order-tracking' ) ); ?>">Track Your Order</a>
<?php if ( johe_wishlist() ) : ?>
<a href="<?php echo esc_url( johe_link( 'wishlist' ) ); ?>">Wishlist</a>
<?php endif; ?>
<a href="<?php echo esc_url( johe_link( 'faq' ) ); ?>">FAQs</a>
<a href="<?php echo esc_url( johe_link( 'blog' ) ); ?>">The JOHE Journal</a>
</div>
</div>
<div class="bound footer-bottom">
<span>© <?php echo esc_html( wp_date( 'Y' ) ); ?> JOHE. All rights reserved.</span>
<a href="<?php echo esc_url( johe_link( 'shop' ) ); ?>">Crafted in silver. Chosen by you.</a>
<span>INDIA / INR ₹</span>
</div>
</footer>
<template id="menu-template"><nav class="mobile-menu" aria-label="Mobile navigation">
<a href="<?php echo esc_url( johe_link( '' ) ); ?>">Home</a>
<a href="<?php echo esc_url( johe_link( 'product-category/new-arrivals' ) ); ?>">New Arrivals</a>
<details>
<summary>Women</summary>
<a href="<?php echo esc_url( johe_link( 'product-category/women' ) ); ?>">Shop all Women</a>
<?php johe_store_links( 'women', true ); ?>
</details>
<details>
<summary>Men</summary>
<a href="<?php echo esc_url( johe_link( 'product-category/men' ) ); ?>">Shop all Men</a>
<?php johe_store_links( 'men', true ); ?>
</details>
<a href="<?php echo esc_url( johe_link( 'shop' ) ); ?>">Shop All</a>
<a href="<?php echo esc_url( johe_link( 'about-us' ) ); ?>">About Us</a>
<a href="<?php echo esc_url( johe_link( 'contact' ) ); ?>">Contact</a>
</nav>
<div class="mobile-menu-footer">
<a href="<?php echo esc_url( johe_link( 'my-account' ) ); ?>">My Account</a>
<?php if ( johe_wishlist() ) : ?>
<a href="<?php echo esc_url( johe_link( 'wishlist' ) ); ?>">Wishlist (<span data-wish-count>
<?php echo absint( WPCleverWoosw::get_count() ); ?>
</span>)</a>
<?php endif; ?>
<a href="<?php echo esc_url( johe_link( 'order-tracking' ) ); ?>">Track an order</a>
</div>
<p class="eyebrow" style="text-align:center;color:var(--brand);margin-top:40px">✧ &nbsp; 925 Sterling Silver</p></template>
<template id="size-template"><div class="prose">
<p class="lead">Find your comfortable fit.</p>
<p>Product options use the original catalog’s size labels. Measure an existing ring that fits the intended finger, and compare its inner diameter with the merchant’s official chart.</p>
<h3>Before you choose</h3>
<ul>
<li>Measure at the end of the day, when your hands are at their usual temperature.</li>
<li>A ring should pass comfortably over the knuckle without slipping off.</li>
<li>Wider bands can feel tighter. Ask for advice if you are between sizes.</li>
</ul>
<p class="preview-note">Size labels follow the product catalog. For a conversion chart or a precise fit, please ask the store team.</p>
<a href="<?php echo esc_url( johe_link( 'contact' ) ); ?>" class="text-link">Ask about sizing <?php johe_icon( 'arrow' ); ?>
</a>
</div></template>
<template id="search-template">
<form class="search-form" id="search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
<input type="hidden" name="post_type" value="product">
<label class="sr-only" for="search-input">Search jewellery</label>
<input id="search-input" name="s" type="search" placeholder="Try rings, a colour, a feeling…" autocomplete="off">
<button aria-label="View all search results"><?php johe_icon( 'arrow' ); ?></button></form>
<div id="search-results" aria-live="polite"></div>
</template>
<?php if ( johe_offer() && ! is_checkout() && ! is_account_page() ) : ?>
<dialog id="newsletter" class="newsletter" aria-labelledby="newsletter-title">
      <button class="icon-button newsletter-close" type="button" aria-label="Close newsletter" autofocus>
        <svg viewBox="0 0 24 24" aria-hidden="true">
<path d="m6 6 12 12M18 6 6 18" />
</svg>
      </button>
      <img class="newsletter-logo" src="<?php echo esc_url( get_theme_file_uri( 'assets/johe-logo.webp' ) ); ?>" alt="JOHE" width="426" height="396" />
      <?php echo wp_get_attachment_image( get_theme_mod( 'johe_newsletter' ), 'medium' ); ?>
<h2 id="newsletter-title" tabindex="-1">Step Into Johe</h2>
      <p id="newsletter-offer">Subscribe Our Newsletter for additional 5% off on first purchase</p>
      <form id="newsletter-form" method="post">
<input name="website" type="text" hidden tabindex="-1" autocomplete="off">
        <label class="sr-only" for="newsletter-email">Email address</label>
        <input id="newsletter-email" type="email" name="email" autocomplete="email" maxlength="254" placeholder="Email address" required />
        <label>
<input name="consent" type="checkbox" value="1" required> I agree to receive JOHÉ marketing emails. <a href="<?php echo esc_url( johe_link( 'privacy-policy' ) ); ?>">Privacy Policy</a>
</label>
<button class="button" type="submit">Subscribe Newsletter</button>
      </form>
      <p class="newsletter-note" id="newsletter-note" role="status">
</p>
      <div id="newsletter-reward" hidden>
        <code id="newsletter-code">
</code>
        <p>Use this code in your bag for 5% off your first order.</p>
        <button class="button" type="button" data-newsletter-finish>Continue Shopping</button>
      </div>
    </dialog>
    <?php endif; ?>
<dialog id="drawer" class="drawer" aria-labelledby="drawer-title">
      <div class="drawer-head">
        <h2 id="drawer-title">
</h2>
        <button class="icon-button" data-close aria-label="Close panel">
          <svg viewBox="0 0 24 24">
<path d="m6 6 12 12M18 6 6 18" />
</svg>
        </button>
      </div>
      <div id="drawer-body">
</div>
    </dialog>
    <dialog id="lightbox" class="lightbox" aria-label="Product image zoom">
      <button class="icon-button" data-close-zoom aria-label="Close image zoom">
        ✕</button
      >
<img id="zoom-image" alt="" />
      <p>Scroll to explore the detail.</p>
    </dialog>
    <div id="toast" class="toast" role="status" hidden>
</div>

<?php wp_footer(); ?>
</body></html>
