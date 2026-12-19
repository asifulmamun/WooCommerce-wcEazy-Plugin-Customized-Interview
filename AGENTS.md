# AGENTS.md

Main guide for AI coding agents working on **WooCommerce wcEazy Plugin (Customized for interview)**.

## Project in one line

A copy of the free **wcEazy 1.1.3** WooCommerce plugin (11 store modules in one plugin), customised for a job-interview task: the Product Filter module got a drag-and-drop **Sequence Customizer** so the admin can choose the order of the storefront filters.

## Read first

- [docs/analysis.md](docs/analysis.md): what it does, what was customised, quality notes, known issues.
- [docs/architecture.md](docs/architecture.md): boot flow, module pattern, AJAX endpoints, settings storage.
- [docs/structure.md](docs/structure.md): full file map.
- [docs/tasks/index.md](docs/tasks/index.md) and [docs/plans/index.md](docs/plans/index.md): open work.

Do not read `docs/logs/` by default (see below).

## How to run

Copy the repo folder into `wp-content/plugins/`, activate WooCommerce and then **wcEazy**, open **wcEazy** in the WordPress admin, switch on a module. Full steps are in [README.md](README.md).

## Rules

- Entry point: `wceazy.php`. It loads `includes/`, `backend/` (admin) and `frontend/` (store) only when `wceazy-pro` is not active.
- Each module lives in `modules/<slug>/` (`class-module-admin.php`, `class-module-client.php`, `ModuleUtils.php`). Admin views are in `backend/templates/views/<slug>/`, admin AJAX handlers in `backend/api/<slug>/`, store AJAX handlers in `frontend/api/<slug>/`, assets in `assets/{css,js,img}/<slug>/`. Follow that layout for any change.
- AJAX handler files are plain includes run from a class method (`$this->base_admin` / `$this->base_client` are in scope). Every admin handler must check `current_user_can('manage_options')`. Every included PHP file starts with `defined( 'ABSPATH' ) || exit;`.
- Escape every value you print (`esc_html`, `esc_attr`, `esc_url`, `wp_json_encode` inside `<script>`). Module settings are stored as JSON strings in options named `wceazy_<slug>_settings`.
- Most files use CRLF line endings. Keep them when editing.
- `modules/pdf_invoice/library/` is the bundled TCPDF library (third-party). Do not edit it by hand.
- Do not rename the plugin, change its version or upstream credits; this is a fork of a GPL plugin.
- No build step and no automated tests. Test by hand on a WordPress + WooCommerce site.
- Do not rewrite git history or force-push. Write docs and code comments in English.

## Docs, tasks, plans and logs (the release-log convention)

The owner uses the same convention in all their projects:

- `docs/tasks/` holds one file per task plus `docs/tasks/index.md`. Prepare frontend (store, assets) and backend (admin, PHP, AJAX) tasks before starting work.
- `docs/plans/` holds larger designs, linked from `docs/plans/index.md` and from the tasks they create.
- When a task is finished it becomes a **log**: `docs/logs/YYYY-MM-DD-slug.md` (what was done, files, result, open issues), with a row added to `docs/logs/index.md`. Together the logs are the project's release log.
- Log files and the logs index start with a **"do not read unless needed"** header.

Why: tasks and plans keep the next agent focused on what is open; the logs keep a full history of what changed and why without anyone having to dig through git; and the "do not read" header stops agents from loading old logs into context on every run, which saves tokens. Open a log only when the index or a task points to it.

Future agents must keep this going: every finished task gets a log and an index row. Use the skill in [skills/task-log-manage/SKILL.md](skills/task-log-manage/SKILL.md).
