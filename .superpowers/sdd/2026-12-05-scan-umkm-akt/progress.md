# SDD ledger — plan: docs/superpowers/plans/2026-12-05-scan-umkm-akt.md

## Setup
- Worktree: project has no `.git`; proceed in `C:\laragon\www\umkm` because there is no Git branch/history to isolate and no native worktree can attach to a non-repository. Cost if wrong: edits are not branch-isolated; tracked rollback is unavailable.
- Ruling: no automated tests will be added or run — higher-priority session instruction prohibits tests unless the user asks; use the plan's manual checks. Cost if wrong: regressions receive less automated coverage.
- Baseline: folder held only `docs/`; PHP CLI is 8.1.10; Composer exists under Laragon but is not on PATH; Node.js/npm are present. No application tests exist.

## Pre-flight interfaces
- Task 1 -> Task 2: Laravel skeleton supplies `bootstrap/app.php`, `bootstrap/providers.php`, the User model, routes, migrations, and asset build tooling; inspected plan targets these paths.
- Task 2 -> Task 3: `Umkm` model and public query schema expose `nama_tempat`, `jenis_umkm`, `alamat`, `latitude`, `longitude`, and `foto_path`; public controller will query these fields.
- Task 2 -> Task 4: `EnsureAdmin` middleware and `is_admin` gate protect all CRUD routes; CRUD uses the same `Umkm` model.
- Tasks 3 and 4 -> Task 5: public and admin routes, storage disk, and generated assets are exercised during manual local review.

## Progress
- Task 1: not started (PHP 8.3+ prerequisite requires approval to write outside workspace).

- Task 1: Laravel 13 scaffold generated in temporary staging and copied into project root without overwriting docs; stage reports Laravel Framework 13.45.0.
- Task 1: Ruling: use the PHP 8.3.37 executable directly with module flags for project commands instead of changing Laragon's global PHP selection — preserves PHP 8.1 for other projects — cost: user must use the direct PHP executable when launching commands unless they later switch Laragon.
- Setup Ruling: scaffold `AGENTS.md` requires Laravel Boost before application changes; add it as a development dependency and follow its generated guidance — cost: one additional developer tool package.

- Task 1: Ruling: remove Laravel's default Bunny font downloader and use the CSS system-font stack — initial Vite build failed at `fonts.bunny.net` DNS lookup, and this removes an unnecessary network dependency; cost: Instrument Sans is not bundled, so typography follows device system fonts.
- Task 1: Manual verification completed — `php artisan --version` → Laravel Framework 13.45.0; `php artisan route:list --except-vendor` → PASS (root route loads) when run outside the filesystem sandbox; `npm run build` → PASS after font change.
- Task 1: complete (manual verification recorded; automated tests not run per higher-priority instruction).
- Task 2 implementation: created `umkms` schema, admin flag and middleware, Fortify admin-only login, protected CRUD routes, and interactive `admin:create`. Manual `route:list` shows login/logout and no public registration; CRUD routes are grouped behind `auth` and `admin`.
- Task 2 database setup remains pending: no `mysqld` process and TCP `127.0.0.1:3306` refuses connections. `.env` targets only the new `scan_umkm_akt` database. Do not start/alter the existing MySQL data directory or migrate until the intended Laragon service is running and isolated from source data.
- Task 3 implementation: public mobile-first directory and detail pages, search by business/location/type, type filter, pagination, map route link, empty state, photo fallback, and the supplied logo/background assets are in place.
- Task 4 implementation: admin list and CRUD forms, validation, photo upload/replacement, permanent deletion, confirmation prompt, and responsive desktop-first panel are in place.
- Manual verification on 2026-12-05: PHP 8.3 syntax checks pass for all app/migration/routes files; `npm run build` passes (Vite retains `/images/background-masjid.jpg` for runtime); `php artisan route:list` succeeds outside sandbox and reports 19 routes including public list/detail, Fortify login/logout, and admin CRUD. No automated tests run.
- Original MySQL block was cleared after starting the configured Laragon MySQL service, creating the dedicated application database, and running the migrations. Account setup and visual browser review still remain.
- User update: legacy database is now available as `umkmakt.data_ekonomi`. Read-only inspection found 65 source rows, 62 `kategori='UMKM'`, 57 UMKM with blank address, 1 with blank type, and 3 with blank coordinates. Coordinates are decimal `latitude,longitude`. All 62 UMKM photo files exist in `C:\laragon\www\e-musang\assets\data_ekonomi`.
- Imported 62 UMKM into the dedicated `scan_umkm_akt.umkms` table using repeat-safe `php artisan umkm:import-legacy`; copied 62 JPGs into `storage/app/public/umkm/legacy`. Source DB remained read-only. Target summary matches: 62 rows, 62 photos, 57 blank addresses, 1 blank type, 3 missing coordinates. Added `legacy_id` mapping and nullable imported fields. `storage:link` exists.
- Task 5 progress: Laravel DB migrations (including import support) are all `Ran`; `migrate:status` confirms eight migrations. `route:list -v --path=admin` confirms all seven admin routes have `web`, `auth`, and `admin`; Artisan lists `admin:create` and `umkm:import-legacy`. `npm run build` passes and PHP syntax checks pass.
- First admin account has not been created; the secure interactive `php artisan admin:create` command is ready. The user should enter the password in their local Laragon terminal rather than sharing it in chat.
- Local PHP review note: automated web request smoke attempts returned HTTP 500 because child web processes loaded inconsistent PHP extension settings. PHP 8.3's own `php.ini` now enables required extensions with an absolute extension directory, but visual browser review remains unverified. Temporary probe file was removed and PHP web test servers were stopped. MySQL remains running for the local app.
