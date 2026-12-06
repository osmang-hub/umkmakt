# SCAN UMKM AKT Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use `superpowers:executing-plans` for native implementation, or `superpowers:subagent-driven-development` if the user selects that approach. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Build a local Laravel application for a mobile-first UMKM directory with a protected desktop-friendly admin area.

**Architecture:** Use Laravel 13 with Blade views, Laravel Fortify for admin login, MySQL through Laragon, and local file storage for business photos. The public home page lists/searches businesses; a detail page shows the approved four fields and links to Google Maps directions from stored coordinates.

**Tech Stack:** Laravel 13, PHP 8.3+, Composer, MySQL, Blade, Fortify, Vite, Node.js/npm.

**Spec:** `docs/superpowers/specs/2026-12-05-scan-umkm-akt-design.md`

## Global Constraints

- Public pages are mobile-first; admin pages are optimized for desktop and remain responsive.
- One QR code opens the public directory; visitors do not sign in.
- Public details show only business name, location/address, photo, and business type.
- Search covers business name, address/location, and business type; type is the filter.
- Coordinates support the route link and are not shown as a separate public text field.
- Admin is the only authenticated user role; public registration is disabled.
- Admin deletion is permanent and requires confirmation.
- Existing UMKM data is imported later; do not modify the source data during this implementation.
- Do not add favorites, promotions, or per-business product catalogs.
- Use the first supplied image as the main logo and the fourth supplied image as the background.
- All public labels and messages are in Bahasa Indonesia.
- Local development uses Laragon. The currently selected PHP is 8.1.10; add PHP 8.3+ alongside it before creating Laravel 13.
- The root route is the target for the one public QR. A permanent printed QR needs a stable hosted URL; a local QR is only suitable for testing on the same LAN.
- Automated tests are not included in this plan; use the manual checks listed in each task.

## Review Focus

- Empty or unmatched search and unusual query text: render a useful empty state and keep the page usable.
- Missing or invalid coordinates: omit the route button instead of emitting a broken map URL.
- Missing photo: show a consistent fallback image without breaking the card or detail layout.
- Invalid upload type or oversized image: reject it with a visible validation message and preserve the existing record.
- Permanent deletion: remove the UMKM record and its stored photo after the admin confirms.

---

## File Structure

- `app/Models/Umkm.php`: six directory fields plus timestamps; route binding by numeric ID.
- `app/Models/User.php`: admin flag used to protect the admin area.
- `app/Http/Controllers/UmkmController.php`: public list, search/filter, and detail actions.
- `app/Http/Controllers/Admin/UmkmController.php`: admin list and CRUD actions.
- `app/Providers/FortifyServiceProvider.php`: connects Fortify to the custom login view and keeps the default login throttling.
- `app/Http/Middleware/EnsureAdmin.php`: blocks non-admin authenticated users.
- `app/Http/Requests/StoreUmkmRequest.php` and `UpdateUmkmRequest.php`: server-side field and photo validation.
- `app/Console/Commands/CreateAdminUser.php`: interactively creates an admin without putting credentials in source control.
- `database/migrations/*_add_is_admin_to_users_table.php`: adds a boolean admin flag.
- `database/migrations/*_create_umkms_table.php`: creates the directory table.
- `routes/web.php`: public and `/admin` routes.
- `bootstrap/app.php`: registers the `admin` middleware alias.
- `bootstrap/providers.php`: registers `FortifyServiceProvider`.
- `resources/views/layouts/public.blade.php`: public visual shell with logo and background.
- `resources/views/umkm/index.blade.php` and `show.blade.php`: public list and detail.
- `resources/views/admin/auth/login.blade.php`: admin login form.
- `resources/views/admin/umkm/index.blade.php`, `create.blade.php`, `edit.blade.php`: admin CRUD screens.
- `resources/css/app.css`: mobile-first public layout, desktop admin layout, image overlay, and responsive behavior.
- `public/images/scan-umkm-logo.png` and `public/images/background-masjid.jpg`: supplied brand assets.
- `public/images/umkm-placeholder.svg`: local photo fallback.
- `.env.example`: MySQL settings with a dedicated `scan_umkm_akt` database name and no real credentials.

## Task 1: Prepare Laragon and create the Laravel application

**Files:** Laravel scaffold in project root; preserve `docs/`.

- [ ] **Step 1: Check and select PHP 8.3 or later in Laragon.** Keep the existing PHP 8.1.10 installation available. Confirm `php -v` reports the selected compatible version and required PDO MySQL, OpenSSL, Mbstring, Fileinfo, XML, and Ctype extensions.
- [ ] **Step 2: Create a Laravel 13 application using the Laragon Composer bundle.** Run `C:\laragon\bin\composer\composer.bat create-project laravel/laravel <temporary-directory> "^13.0"` (or the equivalent bundled `composer.phar` command), then copy the generated application files into the project root without replacing the approved `docs/` files.
- [ ] **Step 3: Set up local application configuration.** Copy `.env.example` to `.env`, set `APP_NAME="SCAN UMKM AKT"`, `APP_URL=http://127.0.0.1:8000`, and a new `DB_DATABASE=scan_umkm_akt`; leave credentials local and uncommitted.
- [ ] **Step 4: Install and publish Laravel Fortify.** Run `composer require laravel/fortify` and `php artisan fortify:install`; keep frontend behavior server-rendered with Blade and use Vite for the stylesheet bundle.
- [ ] **Step 5: Verify the scaffold manually.** Run `php artisan --version`, `php artisan route:list`, and `npm run build`; confirm the version is 13.x, the app routes load, and the asset build completes.

## Task 2: Add the UMKM data model and admin-only authentication

**Files:**
- Create `app/Models/Umkm.php`, `app/Http/Middleware/EnsureAdmin.php`, `app/Console/Commands/CreateAdminUser.php`.
- Create migrations for `users.is_admin` and `umkms`.
- Modify `routes/web.php`, `bootstrap/app.php`, and Fortify configuration.

**Interfaces:**
- `Umkm` fields: `nama_tempat:string`, `jenis_umkm:string`, `alamat:text`, `latitude:decimal(10,7)|null`, `longitude:decimal(10,7)|null`, `foto_path:string|null`, timestamps.
- `EnsureAdmin::handle(Request $request, Closure $next): Response` allows only authenticated users with `is_admin = true`.
- Artisan command `admin:create` prompts for name, email, and hidden password; stores a password hash and `is_admin = true`.

- [ ] **Step 1: Define the `umkms` schema.** Use nullable latitude/longitude so imported records with incomplete coordinate data remain representable; require the admin form to provide both for new/edited records. Set `foto_path` nullable.
- [ ] **Step 2: Add admin identity.** Add `is_admin` default false to users; create `EnsureAdmin` and register the middleware alias in `bootstrap/app.php`.
- [ ] **Step 3: Configure Fortify for login/logout only.** Register `App\Providers\FortifyServiceProvider` in `bootstrap/providers.php`, point `Fortify::loginView` to `admin.auth.login`, disable public registration and password-reset flows in `config/fortify.php`, and retain Fortify login throttling.
- [ ] **Step 4: Add `admin:create`.** Prompt interactively and hash the password; do not add a default account or credentials to source files.
- [ ] **Step 5: Connect a fresh local database.** Create `scan_umkm_akt` in the Laragon MySQL instance if it does not exist; run migrations only against this database, not the later-import source database.
- [ ] **Step 6: Verify manually.** Run `php artisan route:list` and confirm login/logout exist, public registration does not, and `/admin` routes require admin authentication. Run `php artisan migrate:status` against the new database.

## Task 3: Build the public mobile-first directory

**Files:**
- Create `app/Http/Controllers/UmkmController.php`, `resources/views/layouts/public.blade.php`, `resources/views/umkm/index.blade.php`, `resources/views/umkm/show.blade.php`.
- Modify `routes/web.php` and `resources/css/app.css`.
- Copy supplied image 1 to `public/images/scan-umkm-logo.png` and image 4 to `public/images/background-masjid.jpg`.

**Interfaces:**
- `UmkmController::index(Request $request): View` reads optional `q` and `jenis` query parameters; searches `nama_tempat`, `alamat`, and `jenis_umkm`; paginates results and provides distinct `jenis_umkm` values for filtering.
- `UmkmController::show(Umkm $umkm): View` provides only the approved public fields and a route URL when both coordinates are valid.
- Routes: `GET /` named `umkm.index`; `GET /umkm/{umkm}` named `umkm.show`.

- [ ] **Step 1: Install the supplied visual assets.** Copy the first attachment as the primary logo and the fourth attachment as the background; do not use the other two attachments in the initial interface.
- [ ] **Step 2: Add public routes and query behavior.** Add `GET /` and `GET /umkm/{umkm}`; constrain search to the approved fields, preserve filter parameters across pagination, and avoid exposing owner/contact columns.
- [ ] **Step 3: Create the public layout and list view.** Build a narrow-screen-first search/filter header, business cards, pagination, readable empty state, and a dark overlay over the supplied background for text contrast.
- [ ] **Step 4: Create the business detail view.** Show name, type, photo, and address. Build a Google Maps directions URL with `api=1&destination=latitude,longitude` only when coordinates are present; use `target="_blank"` and `rel="noopener"`.
- [ ] **Step 5: Add responsive CSS and photo fallback.** Keep controls touch-friendly, avoid horizontal overflow, and use a local fallback image when `foto_path` is empty.
- [ ] **Step 6: Verify manually at mobile and desktop widths.** Check list, filter, search, empty results, detail, no-photo fallback, and no-route-button behavior when coordinates are absent.

## Task 4: Build the admin UMKM management area

**Files:**
- Create `app/Http/Controllers/Admin/UmkmController.php`, `app/Http/Requests/StoreUmkmRequest.php`, `app/Http/Requests/UpdateUmkmRequest.php`, and the admin Blade views.
- Modify `routes/web.php` and `resources/css/app.css`.

**Interfaces:**
- Admin routes under `/admin`, all protected by `auth` and `admin` middleware.
- `StoreUmkmRequest`/`UpdateUmkmRequest`: validate `nama_tempat` (required, max 255), `jenis_umkm` (required, max 255), `alamat` (required), `latitude` and `longitude` (numeric and within geographic ranges for new/edited records), and `foto` (JPEG/PNG/WebP, max 5 MB; nullable on update).
- CRUD actions: `index`, `create`, `store`, `edit`, `update`, `destroy`.

- [ ] **Step 1: Add admin CRUD routes.** Group `GET /admin/umkm`, `GET /admin/umkm/create`, `POST /admin/umkm`, `GET /admin/umkm/{umkm}/edit`, `PUT /admin/umkm/{umkm}`, and `DELETE /admin/umkm/{umkm}` behind `auth` and `admin` middleware.
- [ ] **Step 2: Add request validation.** Share the same approved fields and coordinate bounds; on update, only replace the photo when a new valid upload is present.
- [ ] **Step 3: Implement admin list/create/edit/update.** Paginate the UMKM list and build forms for business name, type, address, coordinates, and photo.
- [ ] **Step 4: Implement permanent deletion and photo replacement.** Store new images on the `public` disk, delete the previous image after a successful replacement, and delete both the row and stored image after confirmed deletion.
- [ ] **Step 5: Add desktop-friendly admin styling.** Ensure forms and list remain usable on narrow screens without compromising the desktop layout.
- [ ] **Step 6: Verify manually.** Check that guests and non-admin users cannot access CRUD routes; an admin can create, edit, replace a photo, cancel deletion, and permanently delete a row and its photo; invalid and oversized uploads show validation errors.

## Task 5: Run the local application and review the full flow

**Files:** no new application files; local runtime configuration only.

- [ ] **Step 1: Create the local admin account.** Run `php artisan admin:create` and use credentials supplied interactively; keep them out of committed files.
- [ ] **Step 2: Enable public storage access.** Run `php artisan storage:link` so uploaded photos load from the local public disk.
- [ ] **Step 3: Start the app locally.** Run `php artisan serve --host=0.0.0.0 --port=8000`; open `http://127.0.0.1:8000` on the Laragon computer and use its LAN IP from a phone on the same network for mobile checks. A printed QR is not finalized until a stable hosted URL exists.
- [ ] **Step 4: Walk through the user flow manually.** Confirm the directory is the QR landing page, the public cards/detail show only approved fields, search/type filters work, and the directions link resolves from coordinates.
- [ ] **Step 5: Walk through the admin flow manually.** Sign in, perform create/edit/delete, then log out and confirm admin pages are protected.

## Implementation Notes

- Laravel 13 requires PHP 8.3 or newer; current CLI PHP is 8.1.10. Add a PHP 8.3+ version alongside the current Laragon version before scaffolding.
- Composer is bundled under `C:\laragon\bin\composer` but not on `PATH`; use the bundled executable path.
- Laravel 13 and Laravel Maps URLs references: [Laravel 13 requirements](https://laravel.com/php/docs/13.x/releases), [Laravel installation](https://laravel.com/php/docs/13.x/installation), [Google Maps URLs](https://developers.google.com/maps/documentation/urls/get-started).
- This workspace is not currently a Git repository, so the plan has no commit steps.
