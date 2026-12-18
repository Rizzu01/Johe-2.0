# JOHÉ 3.0.0 visual review

Compared the approved Vercel build and the WordPress theme in a disposable installation under /venture/. The deployed JavaScript matched the approved Git blob. Signed-out requests to staging Shop, About Us and My Account returned 301 redirects to the live site. The staging homepage returned HTTP 200 and previously showed a WP Staging login screen. Authenticated staging screenshots and merchant content were unavailable.

## Changes

- The empty wishlist badge now stays hidden. WPC count updates reveal it when an item is saved.
- WooCommerce screen-reader labels remain available to assistive technology without affecting the visible price or form layout.
- The mobile purchase button now prompts for the missing variation option, consistent with the detail form.
- Clearing variation options restores the original responsive product image and full-size zoom URL.
- Stock fallback text reflects availability.

## Layout comparison

At 390, 820, 1200 and 1440 px, the measured homepage header, logo, hero, headline, actions, benefits, and category strip matched the reference within one CSS pixel. Before the final fixes, the story section began 9 px higher at 390 px and 29 px higher at 820 px. The comparison used local products with different titles and attributes from the reference. Journal height also differed with local posts and excerpts. These sections still reflect their WordPress content.

## Verification

PHP and JavaScript lint and all 27 preview regression groups passed. The responsive browser suite checks the Store menu, About Us, account pages and Journal layout at 320, 390, 820 and 1440 px. The commerce suite exercises live search, filtering, variations, cart updates, coupons, gift details and checkout entry on the local installation. Actual staging and gateway validation remain pending.

Upgrade the existing JOHE theme on staging with `johe-theme-v3.zip`. Confirm the browser stays under /venture/ before testing guest and authenticated routes. Compare the merchant product cards, galleries, Journal articles, checkout and account forms once staging routing is available.
