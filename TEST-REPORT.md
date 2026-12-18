# JOHÉ 1.0.0 test report

**Result on 18 December 2026** — Local acceptance checks passed. Merchant staging, real provider settings and Easebuzz sandbox acceptance are outstanding. This is a staging candidate.

- Integration branch `development/woocommerce-integration`, audited baseline `a54785162f2e0a0ab659da4e44eb4319c20c446f`.
- Upload archive `johe-theme.zip`, 1,166,095 bytes, 36 files. SHA-256 `db805cee491e7352aa74824436ecb66114432f68c0f3bf522899214bd0fdcdaa`.
- Test host was a disposable loopback installation under `/venture/` running Windows, PHP 8.3.38, MySQL 9.6, WordPress 7.2, WooCommerce 11.4.1, WPC Smart Wishlist 6.3.1 and Variation Swatches for WooCommerce 2.7.0. Chrome ran headlessly with Playwright. The database and test-only records were independent of merchant data. Outbound WordPress HTTP and mail were intercepted. The browser was restricted to the local site. No real payment, message, shipment, import or deployment was performed.

## Audit and implementation decisions

The preview shell loads catalog, variation and editorial snapshots, then routes in the browser. The original preview covers 304 products and 240 variations. Its README and some DOM assertions predate the approved navigation, quick add and price-range changes. The latest rendered branch and conversion brief governed this port. The original preview remains a comparison target.

| Preview behavior | Theme behavior |
| --- | --- |
| Browser navigation, hardcoded root links, header, mega menu, responsive carousel, editorial and Journal | PHP templates with WordPress links, bundled photography, original local fonts and approved component CSS. Posts and media come from WordPress. |
| Static products, inferred categories, variation options, filter chips, instant client-side sorting and search | WooCommerce archives, grouped categories, option index, URL-backed filters, native ordering, incremental pagination and live suggestions. Filters reload the archive. |
| Browser cart, fabricated coupons, gift requests and assumed delivery date | Validated WooCommerce cart session and coupons, server fee, order metadata and zone check. No invented arrival date. |
| Browser-only hearts, local reviews, comparison list and sandbox account/payment | WPC wishlist and WooCommerce reviews, customer, tracking, checkout and order endpoints. No preview account, comparison, order or review data migration. The legacy comparison view is excluded. |
| Demo contact, policy pages, hardcoded blog stories | Existing WordPress pages, form embeds, posts and a real posts archive. No legal text or testimonials imported. |
| Local newsletter code reveal | Verified existing coupon and provider confirmation required. The baseline popup contained the logo with no separate model file. Optional newsletter and gift-packaging images can be assigned in the Customizer. |

## Passed locally

| Area | Evidence |
| --- | --- |
| Source | All 16 theme PHP files and the PHP integration suite passed syntax checks. Theme JavaScript and browser test syntax passed. Original preview syntax and 27 DOM groups passed after updating stale expectations for the menu, closed filter panel, inclusive boundaries and quick buttons. These 27 groups exercise the preview only. |
| Archive | Single top-level johe-theme directory, required templates, paths, CRC and byte checks. Installed using WP-CLI over the disposable source copy and verified active JOHE 1.0.0. Reran the browser suite on the installed archive. |
| WordPress integration | 19 checks passed for inclusive bounds, no-provider behavior, local coupon settings, newsletter rejection paths, session and draft order gift metadata including 100 multibyte characters. |
| Layout | Compared header, logo, hero, headline, actions, benefits and category bounds against the preview in Chrome at widths 390, 820, 1200 and 1440 px. These matched within one pixel. The story section shifted up by 9 px at 390 and 29 px at 820. The Journal height differed by up to 442 px with one local article. No horizontal overflow in home, listing and product checks at 390, 820 and 1440. No pixel-perfect comparison of real catalog imagery or full device coverage. |
| Catalog | Desktop and mobile navigation, Escape, AJAX search, search results, category, price sorting, all three gift edits, same-variation matching, mobile filters, loading a second page using a local three-item page size, quick selection, price updates, unavailable option disabling, zoom, PIN zone response. One canonical and one Product schema on the sampled product page. |
| Session and validation | Simple and variable cart adds from cards and product detail, quantity, removal, persistence, coupon application and removal, invalid nonce, excess stock, missing and mismatched variation, 101-character message rejection. Corrected a form ID collision and gift state surviving last-item removal. The final rerun verified both fixes. |
| Wishlist | WPC heart selected on detail and persisted on the listing as a guest. No second list. |
| Guest and block checkout | Invalid email returned HTTP 400. Local Store API submission with the offline bank transfer method reached on-hold and a thank-you page. Verified ₹850 + ₹99 = ₹949 and both gift metadata fields on the HPOS order. |
| Account and classic checkout | Logged in locally. Submitted the native checkout AJAX request using the classic form nonce. Verified an on-hold order with ₹4,000 product, ₹120 test tax, ₹50 test shipping and ₹99 wrap, total ₹4,269. Confirmed persisted gift details, confirmation page, order history, address book, reset and tracking forms. |
| Runtime and content | Journal, policy and account pages loaded. No uncaught JavaScript errors in the final theme browser suite. No theme PHP errors observed during final requests. Offline WordPress update checks logged warnings. Initial CLI WooCommerce setup logged a missing pre-install table and translation notice. Verified installed tables, plugin activation and working transactions afterwards. |

## Still requires staging

- No access to the merchant database, coupon settings, real gallery assets, actual theme-builder conditions, production caches or installed version matrix was used. Test all page and category mappings, customer-specific prices, tax display, wishlist removal and login sync, large variable products, photos and inventory concurrency. Test the actual shipping service, callbacks and notification routing in a sandbox.
- Easebuzz was not installed locally. No Easebuzz payment or webhook was attempted. Account registration, reset delivery, review moderation, newsletter delivery, double opt-in, duplicate subscriber responses, first-order coupon redemption, contact delivery and production SEO plugin output need provider or staging evidence.
- Native checkout, account, reviews and existing editable pages use real WooCommerce or plugin markup. Their visual parity with simulated forms is incomplete. Check animation timing, gestures, assistive technology, browser coverage, full responsiveness, loaded performance and production-root behavior on an isolated copy. Verify all integrations that depend on standard loop or add-to-cart hooks because the custom card and purchase forms replace those surfaces.
- Use the [staging checklist](STAGING-TEST-CHECKLIST.md). No production approval or deployment is implied.

## Reproduce the automated suites

Run the preview and packaging commands in the README. The browser test requires Playwright and local Chrome as development tools. In an isolated loopback store only, activate JOHE, WooCommerce and the two tested wishlist and swatch plugins. Use INR, no tax for the browser suite, pretty permalinks, the standard WooCommerce page slugs, a posts page at blog with an article and a shipping-policy page. Use local test data only. The suites do not seed or import anything.

The browser fixture consists of simple products named Silver followed by each price in 849, 850, 1500, 2000, 4000 and 4001. The 1500 piece is out of stock and 850 has two units. Silver Ring has Size and Colour as custom attributes, S/Blue at 2100 and M/Pink at 3300 in stock, S/Pink at 3100 unavailable. All seven belong to rings-women. Configure the local-only 5% coupon local5 with one use per user and the same Customizer value, without an active newsletter provider.

```sh
wp eval-file scripts/theme-integration.php
JOHE_TEST_URL=http://127.0.0.1:8796/venture/ node scripts/theme-browser.cjs
```

Run WP-CLI with the test site's path and an absolute script path if needed. The browser suite stops before order submission. Order, responsive comparison, pagination, wishlist and additional endpoint checks above were separate local runs. No credentials, seeded records, test orders, database dumps or development dependencies are bundled.
