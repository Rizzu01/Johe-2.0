# JOHÉ rollback

1. Record the failure time, page, theme version and last verified order. Protect checkout if there is a risk of duplicate payment or incorrect totals. Do not retry a payment with an unknown result.
2. In the affected site's dashboard, open **Appearance → Themes** and activate the previous theme or child theme. If the dashboard is unavailable, use the hosting recovery interface or WP-CLI from the verified installation. Use `wp theme list` to confirm the previous slug, then `wp theme activate PREVIOUS-SLUG --skip-themes` with that slug.
3. Restore prior menu assignments, widget areas, theme-specific settings and only the configuration changed during the release. Purge affected page and CDN caches. Do not delete the JOHE files during investigation.
4. Check home, shop, bag, login, account, checkout and gateway callbacks. JOHE fee hooks stop when the theme changes. Review in-flight carts for missing gift options. Saved order fee lines and metadata remain in WooCommerce. Use order CRUD to read `_johe_packaging` and `_johe_message` if the old theme lacks the JOHE admin display.
5. Reconcile payments, refunds, reserved stock, gift requests, orders and fulfilment from the change window. Do not restore an older database over new orders. If data repair is necessary, restore into an isolated environment and have the store owner approve a reconciled recovery.
6. Record the restored version, evidence and outstanding issues. Retest a corrected build on staging before requesting another release.
