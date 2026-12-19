# Project structure

Full file map. Third-party library folders are summarised.

```
.gitignore
AGENTS.md
CLAUDE.md
README.md
assets/css/address_book/admin_main.css
assets/css/address_book/client_main.css
assets/css/admin_main.css
assets/css/admin_modules.css
assets/css/auto_apply_coupon/admin_main.css
assets/css/bogo_deal/admin_main.css
assets/css/coupon_generator/admin_main.css
assets/css/dataTables.min.css
assets/css/floating_cart/admin_main.css
assets/css/floating_cart/client_main.css
assets/css/one_click_checkout/admin_main.css
assets/css/one_click_checkout/client_main.css
assets/css/pdf_invoice/admin_main.css
assets/css/product_filter/admin_main.css
assets/css/product_filter/client_main.css
assets/css/product_sticky_bar/admin_main.css
assets/css/product_sticky_bar/client_main.css
assets/css/select2.min.css
assets/css/shipping_bar/admin_main.css
assets/css/shipping_bar/client_main.css
assets/css/toastr.min.css
assets/css/url_coupon/admin_main.css
assets/img/popup_close.svg
assets/img/popup_spinner.svg
assets/img/wceazy_back_to_dashboard.svg
assets/img/wceazy_icon.svg
assets/img/wceazy_module_settings.svg
assets/img/wceazy_module_settings_active.svg
assets/js/address_book/admin_main.js
assets/js/address_book/client_main.js
assets/js/admin_main.js
assets/js/auto_apply_coupon/admin_main.js
assets/js/bogo_deal/admin_main.js
assets/js/coupon_generator/admin_main.js
assets/js/dataTables.min.js
assets/js/floating_cart/admin_main.js
assets/js/floating_cart/client_main.js
assets/js/one_click_checkout/admin_main.js
assets/js/one_click_checkout/client_main.js
assets/js/pdf_invoice/admin_main.js
assets/js/product_filter/admin_main.js
assets/js/product_filter/client_main.js
assets/js/product_sticky_bar/admin_main.js
assets/js/product_sticky_bar/client_main.js
assets/js/select2.min.js
assets/js/shipping_bar/admin_main.js
assets/js/shipping_bar/client_main.js
assets/js/toastr.min.js
assets/js/url_coupon/admin_main.js
backend/api/address_book/save.php
backend/api/auto_apply_coupon/add_to_auto_apply.php
backend/api/auto_apply_coupon/coupon_list.php
backend/api/auto_apply_coupon/remove_from_auto_apply.php
backend/api/bogo_deal/get_products.php
backend/api/bogo_deal/get_rules.php
backend/api/bogo_deal/save_rules.php
backend/api/coupon_generator/generate.php
backend/api/floating_cart/save.php
backend/api/one_click_checkout/save.php
backend/api/pdf_invoice/generate_invoice.php
backend/api/pdf_invoice/generate_shipping_label.php
backend/api/pdf_invoice/save.php
backend/api/product_filter/save.php
backend/api/product_sticky_bar/save.php
backend/api/shipping_bar/save.php
backend/api/update_module_status.php
backend/api/url_coupon/coupon_list.php
backend/class-wceazy-admin.php
backend/class-wceazy-ajax.php
backend/templates/dashboard.php
backend/templates/views/address_book/settings.php
backend/templates/views/auto_apply_coupon/settings.php
backend/templates/views/bogo_deal/settings.php
backend/templates/views/coupon_generator/settings.php
backend/templates/views/floating_cart/settings.php
backend/templates/views/modules.php
backend/templates/views/one_click_checkout/settings.php
backend/templates/views/pdf_invoice/invoice.php
backend/templates/views/pdf_invoice/settings.php
backend/templates/views/pdf_invoice/shipping_label.php
backend/templates/views/product_filter/settings.php
backend/templates/views/product_sticky_bar/settings.php
backend/templates/views/shipping_bar/settings.php
backend/templates/views/url_coupon/settings.php
backend/templates/views/url_coupon/url_coupon_tab.php
docs/analysis.md
docs/architecture.md
docs/logs/2026-12-19-docs-analysis-and-fixes.md
docs/logs/index.md
docs/plans/index.md
docs/structure.md
docs/tasks/index.md
documentation/README.md
frontend/api/address_book/delete.php
frontend/api/address_book/get_address_on_checkout.php
frontend/api/address_book/make_primary.php
frontend/api/floating_cart/apply_coupon.php
frontend/api/floating_cart/get_cart.php
frontend/api/floating_cart/remove_cart_item.php
frontend/api/floating_cart/update_quantity.php
frontend/api/one_click_checkout/ajax_add_to_cart.php
frontend/api/product_filter/add_to_cart.php
frontend/api/product_filter/search.php
frontend/api/product_sticky_bar/add_to_cart.php
frontend/api/shipping_bar/get_updated_content.php
frontend/class-wceazy-ajax.php
frontend/class-wceazy-client.php
frontend/templates/dashboard.php
frontend/templates/views/floating_cart/view.php
frontend/templates/views/one_click_checkout/view.php
frontend/templates/views/product_sticky_bar/view.php
frontend/templates/views/shipping_bar/view.php
includes/WcEazySettings.php
includes/WcEazyUtils.php
modules/address_book/ModuleUtils.php
modules/address_book/class-module-admin.php
modules/address_book/class-module-client.php
modules/address_book/template.php
modules/auto_apply_coupon/ModuleUtils.php
modules/auto_apply_coupon/class-module-admin.php
modules/auto_apply_coupon/class-module-client.php
modules/bogo_deal/ModuleUtils.php
modules/bogo_deal/class-module-admin.php
modules/bogo_deal/class-module-client.php
modules/coupon_generator/ModuleUtils.php
modules/coupon_generator/class-module-admin.php
modules/floating_cart/ModuleUtils.php
modules/floating_cart/class-module-admin.php
modules/floating_cart/class-module-client.php
modules/one_click_checkout/ModuleUtils.php
modules/one_click_checkout/class-module-admin.php
modules/one_click_checkout/class-module-client.php
modules/pdf_invoice/ModuleUtils.php
modules/pdf_invoice/class-module-admin.php
modules/pdf_invoice/class-module-client.php
modules/product_filter/ModuleUtils.php
modules/product_filter/class-module-admin.php
modules/product_filter/class-module-client.php
modules/product_filter/template.php
modules/product_sticky_bar/ModuleUtils.php
modules/product_sticky_bar/class-module-admin.php
modules/product_sticky_bar/class-module-client.php
modules/shipping_bar/ModuleUtils.php
modules/shipping_bar/class-module-admin.php
modules/shipping_bar/class-module-client.php
modules/url_coupon/ModuleUtils.php
modules/url_coupon/class-module-admin.php
modules/url_coupon/class-module-client.php
readme.txt
skills/task-log-manage/SKILL.md
wceazy.php
modules/pdf_invoice/library/     bundled TCPDF 6.5.0 (tcpdf.php, config/, fonts/, include/, tools/)
assets/img/modules/<slug>/       module images used by the admin and store views
```

## Where to look

| Need | Path |
|---|---|
| Plugin header, constants, boot | `wceazy.php` |
| Module on/off storage | `includes/WcEazySettings.php` |
| Admin menu, admin asset enqueue | `backend/class-wceazy-admin.php` |
| Admin AJAX routing | `backend/class-wceazy-ajax.php` |
| Store asset enqueue, footer views | `frontend/class-wceazy-client.php` |
| Store AJAX routing | `frontend/class-wceazy-ajax.php` |
| Sequence Customizer (admin) | `backend/templates/views/product_filter/settings.php`, `assets/js/product_filter/admin_main.js`, `assets/css/product_filter/admin_main.css` |
| Sequence Customizer (store) | `modules/product_filter/template.php` |
| Interview task brief and demo | `documentation/README.md` |
| WordPress.org-style plugin readme | `readme.txt` |
| Agent guide and docs | `AGENTS.md`, `CLAUDE.md`, `docs/`, `skills/` |
