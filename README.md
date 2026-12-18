# JOHÉ for WooCommerce

This branch contains an installable classic WordPress theme in [johe-theme](johe-theme/). Version 2.0.0 is a staging candidate. Review [test results and release blockers](TEST-REPORT.md) before use. No theme activation routine creates catalog records, imports orders, changes gateways or modifies store options.

## Install on staging

1. Sign in to [the staging dashboard](https://johe.in/venture/wp-admin/). Confirm both site addresses belong to the staging instance under `/venture/`. Verify the backup, separate database, outgoing mail capture, disabled live fulfilment and sandbox-only gateways. Do not use live credentials for tests.
2. Check PHP 8.1 or newer, a WordPress version supported by the installed WooCommerce release, active WooCommerce, INR and the assigned Shop, Cart, Checkout and My Account pages. Keep the existing checkout block or shortcode and its Easebuzz plugin.
3. In **Appearance → Themes → Add New Theme → Upload Theme**, select **johe-theme-v2.zip**. Choose **Install Now**. For an update, confirm the destination is johe-theme and select **Replace current with uploaded**. Ensure JOHE 2.0.0 is active. Retain the prior theme. Upload only the built theme archive, never a GitHub source archive.
4. Check **Settings → Reading**. Use a static home and the intended Posts page for Journal. The homepage template supplies the approved layout and does not render a previous page builder homepage. Set the intended posts page or use an empty published Blog or Journal page for the built-in list.
5. In **Appearance → Customize → JOHÉ storefront**, review slides, hero text, shipping and returns copy, philosophy, favourite product slugs and optional packaging and newsletter media. Existing WordPress images override bundled defaults. Only the Footer – Information location accepts a WordPress menu. The Store dropdown uses WooCommerce category permalinks in the approved order. Confirm all destinations on this database.
6. Review the newsletter and wishlist settings below. Purge staging caches and follow [STAGING-TEST-CHECKLIST.md](STAGING-TEST-CHECKLIST.md).

## Version 2 staging checks

See [the changelog](CHANGELOG.md). The About Us template loads automatically on the about-us page, or select **JOHÉ About Us** on a page with a different slug. My Account follows the page assigned in WooCommerce. These two templates bypass legacy page-builder markup without modifying its stored content. The account tabs follow the store's registration and password settings.

Verify the guest URLs and redirect chains in a fresh browser session authorized to access WP Staging. On this staging installation, Account and About Us requests from a signed-out visitor returned HTTP 301 to the live root. Clear staging page, object and optimization caches, and confirm the site and home URLs, WP Staging access rules and subdirectory rewrites. A live-site response cannot be styled by the staging theme. Do not test credentials in a browser that has left the staging installation.

## Content and integrations

- Commerce requires WooCommerce. Product titles, SKUs, prices, stock, photos, variations, categories, related items, reviews and customer data come from WordPress and WooCommerce. No static preview catalog is installed. Keep real page content, including Fluent Forms shortcodes or Elementor sections, on the relevant pages. Assign the existing privacy and terms pages. The order tracking page supports the native `[woocommerce_order_tracking]` shortcode.
- Keep the installed Easebuzz extension. Payment, shipping, taxes, validation, order receipt, login, registration, reset and account endpoints use the store's own configuration. The theme supplies the bag page and drawer. The assigned checkout page still renders through WordPress. If the installed gateway only supports classic checkout, test the existing classic configuration on staging. The theme never switches checkout modes.
- WPC Smart Wishlist is required for hearts. Verify its assigned wishlist page and guest policy. Choose its remove-on-second-click setting if the desired interaction is a toggle. Without compatible WPC functions, the theme omits the controls. It creates no second list.
- The quick drawer and detail form use WooCommerce variation data and the approved radio swatches. The swatches plugin can remain active. Its own select replacement and extra product-form fields are not rendered in these forms. Test extensions requiring standard single-product form hooks. Elementor is optional. An Elementor Theme Builder rule replacing the shop or product template can override the approved layout.
- The cart and order hooks use the WooCommerce session and order CRUD, including HPOS. Packaging adds a non-taxable ₹99 fee in INR. Confirm tax treatment and any existing wrap-fee plugin with the store team. Edit gifts in the bag, including from the checkout header. A PIN checks the WooCommerce shipping zone. Only the full destination and shipping plugin at checkout determine final service and cost.
- Confirm support details, shipping promises and returns terms with the published policies. The approved Free Shipping and 48-Hour Returns labels are editable. Category group mappings are in `inc/catalog.php`. Match slugs to the existing taxonomy. Missing curated favourites fall back to current catalog items. A missing category destination falls back to Shop. The filter index caches WooCommerce prices and option combinations for up to ten minutes, keyed by product cache version. Profile cold-cache time on the actual catalog. Check tax display and personalised pricing against these catalog prices.
- Exclude cart, checkout, account, order receipt, WordPress AJAX, WooCommerce AJAX and Store API responses from shared page caching. Bypass cache for signed-in visitors and active WooCommerce or wishlist sessions. Expired cached nonces require a refreshed page. Keep staging private. WordPress and installed SEO plugins own canonical output.

## Newsletter setup

The popup is disabled by default. Check the existing offer under **Marketing → Coupons** before configuration. No coupon is generated or edited. The theme requires an active published percentage coupon for exactly 5%, one use per user, with remaining capacity and no expired date. Review exclusions, stacking, minimum spend and first-order policy. Set its code in the Customizer only after verification. The configured code is checked against previous customer orders at checkout, including guest billing email.

Configure the MailPoet list ID in the same panel or connect the existing provider in a site plugin with the `johe_newsletter_subscribe` filter. The filter takes the initial false value, sanitized email and numeric list ID. It must return boolean true only on a newly confirmed signup and handle duplicates at the provider. The form requires explicit consent, a nonce, an empty honeypot and passes at most five attempts per source IP per 15 minutes. A failed, pending or duplicate signup receives no code. For double opt-in, arrange delivery of the verified coupon in the provider's confirmation automation. Verify the existing provider's consent logging and suppression rules before enabling. No mailing service or coupon on the merchant site was inspected.

## Build and checks

Run from the repository root with Python 3, PHP, and Node. No build dependencies are needed by WordPress.

```sh
python scripts/theme-zip.py
node --check johe-theme/assets/store.js
npm ci
npm run check
npm test
```

The builder creates and verifies `johe-theme-v2.zip`. The original preview remains under `dist/` and has separate [historical notes](STATIC-PREVIEW.md). Its catalog, scripts, Vercel configuration, browser state and simulated transactions are outside the theme. See [the test report](TEST-REPORT.md) for local WordPress integration suites. See [production procedure](PRODUCTION-DEPLOYMENT.md) and [rollback](ROLLBACK.md) for future approved changes only.
