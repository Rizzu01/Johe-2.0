# JOHÉ theme changelog

## 2.0.0 · 18 December 2026

**Install on staging** using `johe-theme-v2.zip`. The folder stays `johe-theme` so this updates the existing installation and preserves its theme settings. Keep a copy of the previous ZIP. In the staging dashboard, open Appearance → Themes → Add New Theme → Upload Theme, upload the ZIP, then choose Install Now and Replace current with uploaded. Confirm JOHE 2.0.0 is active. Clear staging caches before testing.

### Store

The old renderer accepted WordPress menu assignments in the Men and Women locations, which could insert primary navigation links into both columns. The two locations have been removed from the theme. Existing database menus are untouched. The three approved columns, mobile ordering, transition timing and spacing are retained. All 14 desktop links use the Shop page or WooCommerce category permalinks. Both Brooches links go directly to the same WooCommerce category.

### My Account

The assigned WooCommerce account page now renders its shortcode directly in a dedicated template. The legacy page body no longer determines the interface. The theme supplies the sign-in and registration tabs, reset layout, navigation and dashboard cards. WooCommerce still handles authentication, nonces, registration policy, password recovery, orders, addresses, profile updates and logout. Live forms omit the preview notices and retain required plugin fields. Registration appears only when enabled in WooCommerce.

### About Us

A dedicated template restores the reference copy, image, headings, editorial split, closing section and Shop link. The existing about-us slug selects it automatically. The template is also selectable as JOHÉ About Us. The stored page and Elementor document remain unchanged. The account and About templates restrict legacy styling on these routes only.

### Homepage Journal

Featured media now fits an explicit 1.4∶1 desktop frame or square mobile frame, independent of uploaded dimensions. Equal-width cards share heading, excerpt and action rows. The archive link stays centered below them. Cards use the latest three WordPress posts, optional manual excerpts and existing fallback photography. The archive layout remains separate.

### Staging routing

Signed-out requests to both account and About pages returned HTTP 301 to the live domain root, which displayed Lamora. A scoped canonical redirect filter prevents WordPress from stripping the staging base on these two pages when the theme controls the request. It cannot change a redirect issued before the theme runs. Confirm that both final URLs remain under `/venture/` in an authorized staging browser before entering credentials. If they still leave staging, check the staging site addresses, WP Staging access configuration, cached redirects and server rewrite rules. Do not change the production pages.

See [verified test results](TEST-REPORT.md) and the [staging checklist](STAGING-TEST-CHECKLIST.md).
