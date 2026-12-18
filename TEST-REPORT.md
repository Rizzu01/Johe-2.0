# JOHÉ 2.0.0 verification

**18 December 2026 · Local pass, authenticated staging acceptance pending**

The archive `johe-theme-v2.zip` contains 43 files in one `johe-theme/` folder and is 1,174,574 bytes. SHA-256 is `91a36a887b923017d9fc17405887b7360b746e19f04df6fc57343d5dbfe73e14`.

## Reference and staging observations

The approved main branch at `a54785162f2e0a0ab659da4e44eb4319c20c446f` was inspected before editing. Its storefront JavaScript matched the public Vercel script by Git blob hash. The integration checkout had the same original JavaScript and CSS, which served as the browser comparison source.

| Public request | Observed response |
| --- | --- |
| [Staging homepage](https://johe.in/venture/) | WP Staging login screen |
| [My Account](https://johe.in/venture/my-account/) | WordPress HTTP 301 to the live /my-account/ URL |
| [About Us](https://johe.in/venture/about-us/) | WordPress HTTP 301 to the live /about-us/ URL |

The final pages carried Lamora theme classes, Elementor kit classes and optimized legacy CSS. About Us also identified an Elementor page and legacy homepage template. These were live-site responses. Public inspection could not determine which installation or cache issued the redirect. No hosted settings, database content, Elementor pages or deployments were changed. Confirm routing after the staging upgrade in a fresh authenticated browser. See [the changelog](CHANGELOG.md).

## Completed tests

Tests ran under a disposable local `/venture/` installation with WordPress 7.2, WooCommerce 11.4.1, PHP 8.3.38, MySQL 9.6, WPC Smart Wishlist 6.3.1, Variation Swatches 2.7.0 and headless Chrome. External WordPress requests and mail delivery were blocked. The ZIP was installed with WP-CLI over the local copy and reported active version 2.0.0.

| Area | Verified result |
| --- | --- |
| Syntax and original regression tests | All 22 theme PHP files and the PHP test script passed lint. Node syntax checks passed for the theme and both browser suites. The preview syntax command and all 27 preview DOM groups passed. |
| PHP integration | 29 checks passed. They cover the earlier 19 commerce checks, route selection and canonical redirect scope for Account, About and Contact, and disabled registration. |
| Desktop Store | All 14 links matched the expected subdirectory product terms and Shop URL, including both direct Brooches links. Column, label and link geometry matched the approved implementation within one CSS pixel at 820 and 1440 px. The 480 ms reveal transition and Escape behavior passed. |
| Mobile Store | Approved Men and Women link order matched. Local legacy primary-menu assignments did not replace the category links. |
| About Us | Full visible text and measured title, photo, section and link geometry matched within one CSS pixel at 320, 390, 820 and 1440 px. Shop stayed in the subdirectory. |
| Account | Heading, breadcrumb and tab geometry matched at all four widths. Sign-in and registration forms exposed native WooCommerce nonces. Login, dashboard, order history, addresses, account details and nonce-protected logout passed. A separate local run registered a disposable customer, intercepted a reset link without sending email, changed the password, logged in with it and saved updated account details. |
| Legacy presentation | Local test hooks simulated inherited Elementor classes and CSS, a competing page template and legacy content. Neither affected these two pages. This was a controlled conflict test, not a run of the merchant's plugin stack. |
| Journal | Three real local posts with mixed source image dimensions, title lengths and optional excerpts passed ratio and CTA checks at all four widths. Desktop and tablet cards matched row height, title and action position, column width and 24 px gaps. Mobile displayed square photos with copy alongside. |
| Existing store | Both browser suites passed on the installed ZIP. Coverage included search, inclusive gift filters, sorting, stock and variant validation, cart, coupon, gift session clearing, checkout entry, Journal and policy pages. No uncaught page errors in the suites. |
| Packaging | Required paths and version, one top-level directory, CRC and every archived file verified. Development files and test data are excluded. |

WordPress logged update-check warnings because outbound requests were disabled. WP-CLI noted the already active theme and deprecated status command. No theme runtime errors were observed. Earlier local checkout and order tests are documented in [the v1 report](TEST-REPORT-v1.md). No new payment, shipment, real email or real customer account was used.

## Reproduction

Use the isolated fixture described in the v1 report. Add the product-category hierarchy in `johe-theme/inc/view.php`, About and Contact pages, and three posts with differently proportioned thumbnails and varied text. Assign an existing disposable test customer with order history. Run `npm run check`, `npm test`, and `python scripts/theme-zip.py`. Install the archive and run `wp eval-file scripts/theme-integration.php` with the appropriate WordPress path.

With Playwright and Chrome available, set `JOHE_TEST_URL` to the loopback store URL ending in `/venture/`. Use `JOHE_TEST_USER` and `JOHE_TEST_PASSWORD` only for the disposable account. Run `node scripts/theme-pages.cjs` and `node scripts/theme-browser.cjs`. The account login section is optional when no test credentials are supplied. Mail interception, registration, reset submission and legacy conflict injection were separate disposable test runs.

## Remaining acceptance

Check the actual WP Staging redirect chain, active theme, real WooCommerce category slugs, registration settings, Elementor and minification stack, and merchant posts. The theme cannot remedy a delivery-layer redirect before WordPress loads it. Retest on real touch devices and the installed gateway's sandbox before production approval.
