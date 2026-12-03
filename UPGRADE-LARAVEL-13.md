# Upgrade: Laravel 8 → Laravel 13

This branch moves the app from Laravel 8.x to Laravel 13 (latest stable, Dec 2026).

## Requirements

- **PHP 8.3 or newer** (Laravel 13 minimum). The old PHP 7.4/8.0 Sail images were removed; `docker-compose.yml` now builds Sail's PHP 8.4 runtime.
- Composer 2.

## Deploying

```bash
git pull
composer install --no-dev --optimize-autoloader
rm -f bootstrap/cache/packages.php bootstrap/cache/services.php   # stale caches listed removed packages
php artisan optimize:clear
php artisan migrate --force   # no new migrations; safe to run
php artisan optimize
```

No database changes are needed.

## What changed

### Packages

| Before | After |
|---|---|
| laravel/framework ^8.12 | ^13.0 |
| laravel/tinker ^2.5 | ^3.0 |
| owen-it/laravel-auditing ^12 | ^14 |
| spatie/laravel-robots-middleware ^1.3 | ^1.4 |
| fideloper/proxy | removed (built into Laravel) |
| fruitcake/laravel-cors | removed (built into Laravel) |
| doctrine/dbal | removed (no longer needed for `->change()`) |
| goldspecdigital/laravel-eloquent-uuid | removed (unused) |
| yajra/laravel-datatables-oracle | removed (unused) |
| rezaamini-ir/laravel-easypanel (+ Livewire 2) | removed, admin rebuilt (see below) |
| facade/ignition, laravel/breeze (dev) | removed (Laravel has its own error page; Breeze was only the installer) |
| phpunit 9, collision 5 | phpunit 12, collision 8 |

`intervention/image` stays on v2 (it has no Laravel version limit), but v2 is no longer maintained. Moving to v3 is a good follow-up.

### Admin panel (/admin)

EasyPanel only supports up to Laravel 10, so the admin is rebuilt as plain Laravel controllers and Blade views, keeping the same look (Adminmart theme in `public/assets/admin`):

- `/admin`: dashboard with article and review counts
- `/admin/articles`: list, search, sort, create, edit, delete (TinyMCE editor, image upload, categories, SEO fields, slug, language)
- `/admin/organization-reviews`: list, search, sort, review (status and remarks), delete

Access is the same as before: logged-in users with `users.is_superuser = 1`. The `AllowOnlyAdmin` middleware (alias `admin`) now checks that column.

The EasyPanel to-do feature is gone. Its `admin_todos` table is left in the database, unused.

### Fixes made along the way

- **`/audits` is now admin-only.** It previously had no authentication.
- **Route order:** `/admin` and `/audits` are registered before the `{language}` route group. Otherwise the group captures them as a language code (`/audits` used to render the home page).
- **`SetLanguage` middleware** only sets the locale on routes that have a `{language}` segment. It used to set it to `null` elsewhere.
- **`articles_layout.blade.php`:** escaped `@context` in the JSON-LD block (`@@context`), because Laravel 12+ has a `@context` Blade directive.
- **`verify-email` view:** the logout link now passes the language parameter.
- **Removed committed caches** (`bootstrap/cache/*.php`, `storage/framework/views/*.php`).

### Code structure

The Laravel 8 folder structure (`app/Http/Kernel.php`, `app/Exceptions/Handler.php`, `RouteServiceProvider`) is kept. Laravel 13 still supports it, and moving to the slimmer Laravel 11+ structure is optional.

## Testing done

- `php artisan migrate:fresh` on SQLite and MariaDB 10.11.
- PHPUnit: **25 tests pass**. The Breeze auth tests were updated to the app's `/{language}/…` URLs. A new `AdminPanelTest` covers access control and every admin action.
- Smoke test of all public pages.

## Known issues (not caused by the upgrade)

These behave the same on the old Laravel 8 code and were left alone:

- `/en` (without `/home`) and `/coming-soon` return 500. The language switcher calls `route(Route::currentRouteName())` on an unnamed route, and `/coming-soon` is captured by the `{language}` group.
- `/en/read-article/<unknown-slug>` returns 500 instead of 404.
- `RedirectIfAuthenticated` redirects to the literal string `'RouteServiceProvider::HOME'`.
- TinyMCE shows a "domain not registered" notice unless the site's domain is added in the TinyMCE customer portal.
