# Architecture

## Boot

1. `wceazy.php` defines constants (`WCEAZY_PATH`, `WCEAZY_URL`, asset dirs, version `1.1.3`).
2. On the `wceazy_pro_check_init` action it checks that `wceazy-pro/wceazy.php` is not active, then requires `includes/WcEazyUtils.php`, `includes/WcEazySettings.php`, `backend/class-wceazy-admin.php` + `backend/class-wceazy-ajax.php`, `frontend/class-wceazy-client.php` + `frontend/class-wceazy-ajax.php`.
3. `WcEazyAdmin` (admin) and `WcEazyClient` (store) are created at the end of their files. Each creates `WcEazyUtils`, `WcEazySettings`, its AJAX class, and one module object per module that is switched on.

## Module status

`WcEazySettings` stores which modules are on in the option `wceazy_modules`. The dashboard toggles call the AJAX action `wceazy_update_module_status` (`backend/api/update_module_status.php`).

## Module pattern

```
modules/<slug>/class-module-admin.php   admin object, holds ->utils
modules/<slug>/class-module-client.php  store hooks (filters, shortcodes, enqueue)
modules/<slug>/ModuleUtils.php          saveSettings(), helpers
backend/templates/views/<slug>/         admin settings screen (tabs)
backend/api/<slug>/*.php                admin AJAX handlers
frontend/api/<slug>/*.php               store AJAX handlers
frontend/templates/views/<slug>/        store markup injected in wp_footer
assets/{css,js,img}/<slug>/             module assets
```

Settings for each module are one JSON string in the option `wceazy_<slug>_settings`.

## Admin UI

One menu page, **wcEazy** (`wceazy-dashboard`, `manage_options`). `backend/templates/dashboard.php` renders the module list and includes every active module's settings view in the same page; `assets/js/admin_main.js` switches between them. Each module's admin JS posts its form to `admin-ajax.php` with action `wceazy_<slug>_save` (or similar).

## AJAX endpoints

- Admin (`wp_ajax_` only, `manage_options` checked in each file): module status, auto apply coupon list/add/remove, BOGO get/save rules and product search, coupon generator, URL coupon list, sticky bar / one click checkout / floating cart / PDF invoice / shipping bar / address book / product filter save, PDF invoice and shipping label generation.
- Store (`wp_ajax_` and `wp_ajax_nopriv_`): sticky bar and one click checkout add to cart, floating cart get/remove/update/apply coupon, shipping bar refresh. Logged-in only: address book delete/make primary/get address, product filter search and add to cart.

## Product Filter and the Sequence Customizer

- Shortcode `[wceazy_product_filter]` (`modules/product_filter/class-module-client.php`) renders `modules/product_filter/template.php`.
- The template reads `updatedOrder` from `wceazy_product_filter_settings`, sorts it ascending and prints each enabled filter block in that order. Default: search 1, price 2, rating 3, category 4, stock 5.
- Product results come from the `wceazy_product_filter_search` AJAX call (`frontend/api/product_filter/search.php`), which builds a `get_posts` query from the filter values and pages the result.
- Admin side: the Sequence Customizer tab uses jQuery UI sortable; the new order is saved with the other filter settings by `wceazy_product_filter_save`.

## PDF invoice

`modules/pdf_invoice/ModuleUtils.php` builds invoice/label HTML from `backend/templates/views/pdf_invoice/{invoice,shipping_label}.php` and renders it with the bundled TCPDF in `modules/pdf_invoice/library/`.
