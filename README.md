# WooCommerce wcEazy Plugin (Customized for interview)

A WordPress plugin for WooCommerce stores. It is the free **wcEazy 1.1.3** plugin (11 store tools in one plugin: coupons, BOGO deals, floating cart, one click checkout, PDF invoices, free shipping bar, address book, product filter and more), customised for a job-interview task.

The customisation adds a **drag-and-drop Sequence Customizer** to the Product Filter module, so the shop admin can choose the order in which the Search, Price, Rating, Category and Stock filters appear on the storefront.

- Interview task brief (video): https://youtu.be/nhLxAXC25tE
- Finished work demo (video): https://youtu.be/G4y1iXU07i0

## Who made it and when

- Base plugin: wcEazy 1.1.3 by the wcEazy / WPCommerz team (https://wceazy.com), GPL-2.0+.
- Customisation: **asifulmamun** (Al Mamun), 2023-11-23 to 2023-11-26 (git history: "downloaded" on 2023-11-23, "solved" on 2023-11-24, default-value tweaks on 2023-11-26). Readme updated on 2024-03-02.
- Docs, agent files and safe fixes added on 2026-12-19.

## Requirements

- WordPress 5.1 or later (tested up to 6.3 by upstream)
- WooCommerce active
- PHP 5.6 or later (PHP 7.4 to 8.x recommended)
- The paid **wcEazy Pro** plugin must not be active; if it is, this plugin stays idle.

## Open and run, step by step

1. Get a local WordPress site (for example LocalWP, XAMPP or Docker `wordpress` image) and install and activate **WooCommerce**. Add a few products with categories, prices and stock.
2. Download this repo: `git clone https://github.com/asifulmamun/WooCommerce-wcEazy-Plugin-Customized-Interview.git wceazy`
3. Copy the `wceazy` folder into `wp-content/plugins/`.
4. In the WordPress admin, go to **Plugins** and activate **wcEazy**.
5. Open the **wcEazy** menu in the admin sidebar. Switch on the modules you want (for the customised feature, switch on **Product Filter**).
6. Open **Product Filter > Settings**, go to the **Sequence Cusotmizer** tab, drag the filters into the order you want, then click **Save**.
7. Create a page with the shortcode `[wceazy_product_filter]` and view it on the storefront. The filters show in the saved order.

No build step: the CSS and JS in `assets/` are used as they are.

## Project layout

See [docs/structure.md](docs/structure.md) for the full map and [docs/architecture.md](docs/architecture.md) for how it works. AI agents start at [AGENTS.md](AGENTS.md). The upstream WordPress.org-style readme (feature list per module) is in [readme.txt](readme.txt).

## History

### Changelog — fixes applied

| Date | Commit | Fix |
|---|---|---|
| 2026-12-19 | 9188332 | Added `defined( 'ABSPATH' ) \|\| exit;` to 52 plugin PHP files that run on include (AJAX handlers, templates, views) and had no direct-access guard. |
| 2026-12-19 | 275f629 | Product Filter: the store template reads the saved filter order only if it exists and is an array (no PHP warning on a fresh install); admin-saved labels, placeholders and colours are now escaped on the storefront; the admin script checks `getCustomOrder` with `typeof` and skips drag-and-drop when the list is not on the page; `jquery-ui-sortable` is now enqueued as a dependency (it was used but never loaded by the plugin). |

No feature or behaviour changes. Git history was not rewritten.

### Known issues / security notes

- **No nonces on AJAX calls.** All admin saves check `manage_options` but have no nonce, so a logged-in admin who opens a malicious page could be made to change settings (CSRF). Store-side address book delete / make primary have the same gap for logged-in customers. Fixing this needs a nonce in every module's JS and PHP; left as is.
- **Settings saved unsanitised.** Module settings are stored straight from `$_REQUEST['data']`. Output in other modules (not Product Filter) is not always escaped.
- **Bundled TCPDF 6.5.0** in `modules/pdf_invoice/library/` is old; newer TCPDF releases fix security bugs. Consider updating it.
- `session_start()` runs on every request in most `ModuleUtils.php` files; this can disable page caching on some hosts.
- `frontend/api/product_filter/search.php` reads request values and `$pagedArray[$page]` without checking they exist (PHP notices on odd requests).
- Tab label typo "Sequence Cusotmizer" kept as is (UI text).
- No secrets were found in the code.

## License

GPL-2.0+, same as the upstream wcEazy plugin.
