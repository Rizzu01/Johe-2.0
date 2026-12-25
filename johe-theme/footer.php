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
<a class="johe-return-policy-link" href="<?php echo esc_url( johe_link( 'refund-returns' ) ); ?>">Return &amp; Exchange Policy</a>
<?php if ( has_nav_menu( 'information' ) ) {
	$johe_footer_filter = static function ( $items, $args ) {
		if ( 'information' !== $args->theme_location ) return $items;
		return array_filter( $items, static function ( $item ) {
			return ! in_array( strtolower( trim( wp_strip_all_tags( $item->title ) ) ), array( 'home', 'store' ), true );
		} );
	};
	add_filter( 'wp_nav_menu_objects', $johe_footer_filter, 10, 2 );
	wp_nav_menu( array( 'theme_location' => 'information', 'container' => false, 'depth' => 1, 'menu_class' => 'johe-links', 'fallback_cb' => false ) );
	remove_filter( 'wp_nav_menu_objects', $johe_footer_filter, 10 );
} else { ?>
<a href="<?php echo esc_url( johe_link( 'privacy-policy' ) ); ?>">Privacy Policy</a>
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
<button class="button" type="submit" disabled>Subscribe Newsletter</button>
      </form>
<style>
#newsletter-form button[type="submit"]:disabled { opacity: .5; cursor: not-allowed; }
</style>
<script id="johe-newsletter-consent-gate">
(function () {
  const form = document.getElementById('newsletter-form');
  if (!form) return;
  const consent = form.querySelector('input[name="consent"]');
  const button = form.querySelector('button[type="submit"]');
  if (!consent || !button) return;
  let pending = false;
  function sync() {
    if (!pending) button.disabled = !consent.checked;
  }
  consent.addEventListener('change', sync);
  form.addEventListener('reset', () => queueMicrotask(sync));
  window.addEventListener('pageshow', sync);
  form.addEventListener('submit', function (event) {
    if (!consent.checked) {
      event.preventDefault();
      event.stopImmediatePropagation();
      sync();
      return;
    }
    if (button.disabled) return;
    pending = true;
    queueMicrotask(() => {
      if (!button.disabled) {
        pending = false;
        sync();
      }
    });
  }, true);
  new MutationObserver(() => {
    if (!button.disabled) {
      pending = false;
      sync();
    }
  }).observe(button, { attributes: true, attributeFilter: ['disabled'] });
  sync();
})();
</script>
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

<script>
document.addEventListener('DOMContentLoaded',function(){
 const form=document.querySelector('#product-form'), panel=document.querySelector('#drawer-body');
 if(!form||!panel)return;
 const group=Array.from(form.querySelectorAll('.variant-group')).find(g=>g.querySelector('[data-open="size"]'));
 if(!form.querySelector('[data-open="size"]'))return;
 const options=Array.from(group?group.querySelectorAll('input[type=radio]'):[]).map(input=>({input,n:Number(input.closest('label').textContent.trim().replace(/^(?:ind(?:ian)?\s*(?:ring\s*)?size\s*:?\s*|size\s*)/i,''))})).filter(o=>Number.isInteger(o.n)&&o.n>=1&&o.n<=35);
 const template=document.querySelector('#size-template');
 template.innerHTML=`<section class="johe-ring-finder"><p class="eyebrow">THE PERFECT FIT</p><h3>Measure your ring</h3><p>Place a ring that fits you on the screen. Adjust the slider until the circle matches its inner edge.</p><div class="johe-ring-grid"><div data-circle><span data-ring-number></span></div></div><label>Inner diameter <input data-diameter type="range" min="13" max="24" step="0.05" value="16.55"></label><div class="johe-measurements" data-measure aria-live="polite"></div><p data-fit aria-live="polite"></p><button type="button" class="button full" data-select-ring disabled>Select size</button><small>Screen measurements are approximate and vary by device and zoom. Confirm your size with the JOHÉ team before ordering.</small></section>`;
 const style=document.createElement('style');style.textContent='.johe-measurements{display:grid;grid-template-columns:1fr 1fr;border-block:1px solid #ddd6cc;padding:14px 0;gap:12px}.johe-measurements div{display:grid;gap:5px;text-align:center}.johe-measurements div+div{border-left:1px solid #ddd6cc}.johe-measurements strong{font-size:19px;font-weight:500}.johe-ring-finder summary{cursor:pointer;font-size:13px}.johe-ring-finder h4{margin:0;font-weight:500}.johe-ring-finder{display:grid;grid-template-columns:minmax(0,1fr);min-width:0;gap:16px;color:var(--ink);overflow-wrap:anywhere}.johe-ring-finder h3,.johe-ring-finder p{margin:0}.johe-ring-finder details{padding:16px;border:1px solid #d9d0c5;border-radius:8px;overflow:auto}.johe-ring-finder input[type=range]{width:100%;accent-color:#796451}.johe-ring-grid{min-height:220px;display:grid;place-items:center;overflow:auto;background-color:#f4f0ea;background-image:linear-gradient(#ddd6cc 1px,transparent 1px),linear-gradient(90deg,#ddd6cc 1px,transparent 1px);background-size:20px 20px;border-radius:8px}.johe-ring-grid [data-circle]{box-sizing:content-box;border:3px solid #999;box-shadow:0 0 0 1px #777,inset 0 0 0 1px white;display:grid;place-items:center;border-radius:50%;background:#ffffff66;flex:none}.johe-ring-finder small{font-size:12px;opacity:.8}';document.head.append(style);
 new MutationObserver(()=>{const root=panel.querySelector('.johe-ring-finder');if(!root||root.dataset.ready)return;root.dataset.ready='1';const q=s=>root.querySelector(s),diam=q('[data-diameter]'),btn=q('[data-select-ring]');let match;
 function render(){const scale=96/25.4,d=Number(diam.value),c=d*Math.PI,n=Math.round(c-40);q('[data-circle]').style.width=q('[data-circle]').style.height=d*scale+'px';q('[data-ring-number]').textContent=n;q('[data-measure]').innerHTML='<div><small>INNER DIAMETER</small><strong>'+d.toFixed(2)+' mm</strong></div><div><small>CIRCUMFERENCE</small><strong>'+c.toFixed(2)+' mm</strong></div>';match=options.find(o=>o.n===n&&!o.input.disabled);q('[data-fit]').textContent=match?'Estimated Indian size '+n+' — confirm with store chart.':'Estimated Indian size '+n+' — not available in this product.';btn.disabled=!match;btn.textContent=match?'Select size '+n:'Size unavailable';}
 diam.addEventListener('input',render);btn.addEventListener('click',()=>{if(!match||match.input.disabled)return;match.input.click();document.querySelector('#drawer').close()});render();
 }).observe(panel,{childList:true,subtree:true});
});
</script>

<?php wp_footer(); ?>
</body></html>
