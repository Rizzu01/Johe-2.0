# Future production procedure

No production deployment is part of this delivery. This procedure requires separate release authorization.

1. Complete [staging acceptance](STAGING-TEST-CHECKLIST.md) on the exact ZIP. Resolve payment, shipping, stock, privacy, accessibility and plugin conflicts. Record the approved hash, release owner, change window and rollback owner.
2. Capture a fresh recoverable database and file backup. Record current parent and child themes, menus, widgets, page assignments, cache settings, analytics, gateway callbacks and active integrations. Retain the prior theme files and verify administrator access.
3. Verify the live catalog and recent orders independently of staging. Do not copy a staging database, customer records, payment settings, URLs or test integrations into production.
4. During the authorized window, upload only the verified ZIP under Appearance → Themes. Activate it and apply the approved theme-specific settings and menu assignments. Preserve the production store's own gateway configuration and checkout type.
5. Clear only intended storefront caches. Confirm root URLs, HTTPS, product schema, canonical paths, robots settings, analytics, guest and logged-in navigation, bag totals, coupon validation, account access and checkout gateway availability. Remove any test bag contents. No test charge or shipment is part of this procedure.
6. Monitor errors, checkout abandonment, callback status, fee totals, inventory and notification queues. Use [rollback](ROLLBACK.md) immediately for payment, availability, security or data integrity issues. Reconcile all orders written during the window.
