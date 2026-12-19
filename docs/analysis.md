# Analysis

## What it is

A WordPress plugin for WooCommerce stores. It is the free **wcEazy 1.1.3** plugin by the wcEazy team (GPL-2.0+), downloaded on 2023-11-23 and then customised by asifulmamun for a job-interview task set by WPCommerz. The task brief and the demo video of the finished work are linked from `documentation/README.md` and from the top of `readme.txt`.

wcEazy bundles 11 modules that the admin switches on and off from one dashboard:
Auto Apply Coupon, BOGO Deal, Coupon Generator, URL Coupon, Product Sticky Bar, One Click Checkout, Floating Cart, PDF Invoice and Packing Slips (TCPDF), Free Shipping Bar, Address Book, Product Filter.

## What was customised (2023-11-23 to 2023-11-26)

All changes are in the **Product Filter** module:

- Admin: a new **Sequence Customizer** tab in `backend/templates/views/product_filter/settings.php` with a jQuery UI sortable list (Search, Price, Rating, Category, Stock).
- Admin JS (`assets/js/product_filter/admin_main.js`): reads the saved order (`getCustomOrder`), sorts the list, tracks drag changes in `wceazy_seq_temp` and sends it as `updatedOrder` with the normal Save call.
- Storefront (`modules/product_filter/template.php`, shortcode `[wceazy_product_filter]`): renders the filters in the saved order with a `switch` over the sorted `updatedOrder` array; default order is search, price, rating, category, stock.
- Small CSS for the sortable list, and new default values for some filter settings.

The rest of the code is upstream wcEazy.

## Quality notes

- Clear per-module layout; every admin AJAX handler checks `manage_options`.
- No nonces on any admin or store AJAX call (upstream design).
- Settings are saved as raw JSON from `$_REQUEST['data']` without sanitising; output escaping is uneven across modules.
- `session_start()` runs in most `ModuleUtils.php` files on every request.
- Bundled TCPDF is 6.5.0 (old).
- Mixed CRLF/LF line endings, no tests, no build step.

## Fixes applied on 2026-12-19

See "Changelog — fixes applied" in [README.md](../README.md). Short version: direct-access guards on 52 included PHP files; Product Filter template escapes its output and reads the saved order safely; the sortable admin script now loads `jquery-ui-sortable` itself and no longer errors when the list is not on the page.

## Known issues

See "Known issues / security notes" in [README.md](../README.md).
