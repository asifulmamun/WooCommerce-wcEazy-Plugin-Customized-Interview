> Do not read unless needed. This is a finished-work log; open it only when the logs index or a task points here.

# 2026-12-19: docs, analysis and safe fixes

## Done

- Analysed the plugin (upstream wcEazy 1.1.3 plus the interview customisation in the Product Filter module) and the git history.
- Added `docs/analysis.md`, `docs/architecture.md`, `docs/structure.md`, `docs/tasks/`, `docs/plans/`, `docs/logs/`.
- Added `AGENTS.md` (main agent file, with the task/plan/log convention and why), `CLAUDE.md` (links to AGENTS.md), `skills/task-log-manage/SKILL.md`.
- Added `README.md` (what it is, who/when, run steps, changelog, known issues). The old `readme.md` (WordPress-style plugin readme) was renamed back to its original name `readme.txt`, unchanged, so it does not clash with `README.md` on case-insensitive systems.
- Code fixes (no feature change):
  - 9188332: ABSPATH guard on 52 included PHP files.
  - 275f629: Product Filter safe read of `updatedOrder`, escaped storefront output, `typeof` guard in admin JS, `jquery-ui-sortable` dependency.

## Files changed

52 PHP files under `backend/`, `frontend/`, `modules/product_filter/template.php`; `backend/class-wceazy-admin.php`; `assets/js/product_filter/admin_main.js`; docs files above.

## Result

`php -l` passes on every changed PHP file; `node --check` passes on the changed JS. Not tested on a live WordPress site.

## Open issues

See "Known issues / security notes" in README.md (no AJAX nonces, unsanitised settings, old TCPDF, `session_start`, search notices).
