# AGENTS.md

## AI agent restrictions (MUST follow)

These override generic Laravel / accounting assumptions. **Do not "fix" or refactor these unless the
user explicitly asks.**

### No demo videos or GUI walkthroughs

- **Do NOT record demo videos, screen recordings, or walkthrough artifacts** (including
  `RecordScreen`, `computerUse` demos, and browser-based "prove it works" recordings).
- The maintainer tests manually. Implement, run `./vendor/bin/pest` / `curl` / tinker as needed, **commit**,
  and open a PR. Avoid burning tokens on GUI demos.

## Testing & workflow preferences (IMPORTANT)

- See **AI agent restrictions** above — no demo videos or GUI walkthroughs.
- Lightweight functional checks are still fine and encouraged before committing: run `./vendor/bin/pest`,
  and use `curl`/`php artisan tinker` to sanity‑check routes, queries, and JSON endpoints.
- Commit each logical change separately with a clear message; push to the working branch.

## Efficient debugging notes

- When probing the DOM, **target elements precisely** (by visible label, a scoped selector, or an
  `id`/`data-testid`) and confirm identity before trusting a reading. Gotcha: the sidebar contains a
  **"Log Out" `<button type="submit">`**, which is the *first* submit button on every page — a bare
  `querySelector('button[type=submit]')` will match it, not a form's Save button.
- Prefer adding stable `id` / `data-testid` hooks to key controls when editing a form.
- Alpine conventions are **AI agent restrictions** — see that section; do not refactor to getters,
  `$root`, or `@json(...)` in `x-data`.

## Environment / running

- Tooling in the VM image: **PHP 8.3+** (matches Laravel 13; + sqlite3, mbstring, xml, curl, zip, gd,
  bcmath, intl, mysql), **Composer 2**, **Node 22**. The startup update script only refreshes deps
  (`composer install`). After pulling `main`, run `composer install` locally; do not assume PHP 8.2.
- Config in `.env` (from `.env.example`), DB is SQLite at `database/database.sqlite` (both gitignored,
  persist in the VM snapshot). Migrate + seed: `php artisan migrate`, then `SuperAdminSeeder`,
  `SettingSeeder`, `DemoDataSeeder`. On a fresh dev DB, generate permissions once:
  `php artisan tinker --execute="app(\App\Services\PermissionGenerator::class)->generateAll(); \Spatie\Permission\Models\Role::findByName('superadmin', 'web')?->syncPermissions(\Spatie\Permission\Models\Permission::all());"`.
