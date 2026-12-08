# AGENTS.md

## AI agent restrictions (MUST follow)

These override generic Laravel assumptions. **Do not "fix" or refactor these unless the user explicitly asks.**

### No demo videos or GUI walkthroughs

- **Do NOT record demo videos, screen recordings, or walkthrough artifacts** (including
  `RecordScreen`, `computerUse` demos, and browser-based "prove it works" recordings).
- The maintainer tests manually. Implement, run `./vendor/bin/pest` / `curl` / tinker as needed, **commit**,
  and open a PR. Avoid burning tokens on GUI demos.

## Testing & workflow preferences (IMPORTANT)

- Lightweight functional checks before committing: `./vendor/bin/pest`, `curl`, `php artisan tinker`.
- Commit each logical change separately with a clear message; push to the working branch.
- Prefer stable `id` / `data-testid` on forms. Breeze nav uses Alpine — do not refactor to getters,
  `$root`, or `@json(...)` in `x-data` unless the user asks.

## Environment / running

- **PHP 8.3+**, **Composer 2**, **Node 22** (Vite).
- SQLite at `database/database.sqlite` (gitignored). `php artisan migrate` && `php artisan db:seed`.
- Admin seed: `admin@gym.test` / `password`.
- RFID webhook jobs use the queue — `QUEUE_CONNECTION=sync` locally or `php artisan queue:work`.