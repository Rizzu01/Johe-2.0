# JOHÉ staging acceptance

Record the build hash, staging URL, date, tester, theme, WordPress, PHP and plugin versions. Keep evidence free of customer information. Stop if a test can reach live payment, outbound email, shipment or notification services.

## Installation and environment

- [ ] Confirm JOHE 2.0.0 is active. In an authorized staging session, follow the Account and About links. Verify the final address still includes `/venture/` before using a test login. Capture any redirect chain without credentials or cookies.
- [ ] If the browser leaves staging, check the staging home and site addresses, WP Staging access rules, rewrite routing and cache layers. Do not change the live pages.
- [ ] Verify the staging domain and path, database isolation, current backup and previous theme. Enable mail capture and sandbox integrations. Keep indexing disabled on staging.
- [ ] Follow [installation steps](README.md). Confirm active JOHE, correct page assignments and INR. No imports or plugin deactivations are required.
- [ ] Check PHP logs, browser console, mixed content, 404s, broken attachment links, REST requests and cookie paths. Verify internal links remain under the staging directory. Repeat permalink, asset and cookie checks on an isolated root-path copy if available.

## Visual and content review

- [ ] Confirm Store shows The silver edit, Men and Women, with no inherited primary links. Check each WooCommerce term destination and mobile ordering. The information footer remains independently configurable.
- [ ] Verify the About page uses the pendant image and approved copy. Check that My Account has the new sign-in tabs where registration is allowed. Existing Elementor content on other pages must still render.
- [ ] Test the Journal with different image proportions, long and short titles and optional excerpts. Confirm the row links align and the archive action remains centered below them.
- [ ] Compare the approved branch at 390, 760, 820, 1050 and 1440 px. Check centered logo, compact scroll, animated Store menu, keyboard focus, drawer Escape, mobile menus, hero and category motion, hover shine and reduced motion.
- [ ] Check merchandising, original photos, gifts, packaging, newsletter media, Journal cards and centered View all articles below them. Verify responsive images, missing images, large titles and zero-result layouts.
- [ ] Check real About, contact form in capture mode, WhatsApp, FAQ, care, privacy, refund, shipping, terms, tracking, Journal, post and 404 links. Review Elementor template conditions and SEO title, canonical and single product schema output.
- [ ] Validate first and warm shop response times and filter freshness after a staging price, variation or stock change. Inspect cache exclusions from the README.

## Catalog and checkout

- [ ] Search by term, test empty search, category and tag archives, pagination, back button, date, bestseller and price ordering. Check combinations of colour, size, finish, gender and stock using real variations.
- [ ] Verify ₹849 is excluded, ₹850 and ₹2,000 belong to both under-price edits, and ₹4,000 belongs to Under ₹4,000 and Luxe Edit. Verify the highest priced piece appears in Luxe Edit.
- [ ] Test simple quick add, size only, colour only, both, any-value variations, disabled combinations, clear, gallery, zoom, SKU, price, backorders, out-of-stock, stock changes and sold-individually limits. Check mobile sticky purchase and reviews.
- [ ] Confirm WPC add, remove, red heart animation, guest persistence, login sync, and assigned wishlist page. Ensure swatches and wishlist plugins do not insert duplicate controls.
- [ ] Verify session persistence, quantity, removal, invalid and restricted coupons, coupon removal, taxable totals, address-specific shipping, PIN limitations and selected delivery service.
- [ ] Try empty, 100-character, longer and special-character messages. Confirm one ₹99 fee, remove packaging and empty the cart. Confirm a new bag has no previous message. Check both gift values and fee in the order admin.
- [ ] Exercise guest and signed-in checkout, missing fields, password reset in captured mail, registration, order history, addresses, customer details and logout. Check order permissions with two dedicated test accounts.
- [ ] Run Easebuzz sandbox success, decline, cancellation, retry, interrupted return, delayed callback and duplicate callback. Verify order status, payment reference, stock, checkout return URL and no duplicate charges or orders. Verify shipping/notification plugins only against test endpoints.
- [ ] Check provider consent, malformed, duplicate and pending subscription states, confirmation, existing coupon validity, first-order restriction, repeated redemption and suppression. Do not issue a code on service failure.

Record defects and retest. No release until the store owner accepts visual differences, pricing, tax, fulfilment, legal copy and sandbox checkout evidence.
