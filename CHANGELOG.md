# Changelog — luany/luany

All notable changes to this application skeleton are documented here.
Format follows [Keep a Changelog](https://keepachangelog.com/en/1.0.0/).
Versioning follows [Semantic Versioning](https://semver.org/).

---

## [2.0.0] — Unreleased

### Changed
- **`bootstrap/app.php` is one call**, `Application::create()`: the providers and the global middleware of the application. `public/index.php` is one line.
- Middleware go in `app/Middleware/`, next to `app/Controllers/`.
- `views/errors/error.lte` shows every other error, such as an expired form, with the look of the application.
- Requires luany/framework 2.0 and luany/database 2.0.

### Removed
- `app/Http/Kernel.php`, `app/Exceptions/Handler.php`, `app/Http/Middleware/CsrfMiddleware.php` and `app/Providers/DatabaseServiceProvider.php`: the framework does what they did. `views/errors/404.lte` and `500.lte` work as before.
- `LUANY_SYNTAX` and `LUANY_DEV_LANGUAGE` in `.env.example`, and `syntax` and `dev_language` in `config/app.php`: Luany 2.0 has one language for code, templates and commands.

## [1.12.0] — 2026-12-29

### Added
- `.env.example`: `QUEUE_DRIVER` and `STORAGE_DISK`, with the settings of S3.
- `AGENTS.md` explains authorization, file storage, the queue, the scheduler and the cache.

### Changed
- **Requires luany/framework 1.22** and luany/database 1.16: data cache, file storage, authorization, API tokens, queue and scheduler. Nothing needs to be configured to go on as before.
- `.gitignore`: the page and data caches and `storage/app/`, where uploaded files go. In an existing project, add the lines `/storage/cache/pages/`, `/storage/cache/data/`, `/storage/rate-limits/` and `/storage/app/`.

## [1.11.0] — 2026-12-28

### Changed
- **Requires luany/framework 1.18** (security fixes in the page cache, sessions and validation) and luany/database 1.13. Read their changelogs before updating an existing project.
- The example tests use the framework's `TestCase`: `$this->get('/')->assertOk()->assertSee('is ready.')`. `phpunit.xml` keeps emails in memory (`MAIL_MAILER=array`).

## [1.10.0] — 2026-12-28

### Changed
- **The layout no longer contains `<meta name="csrf-token">`.** `csrf_token()` opens a session, so every visitor of every page, crawlers included, got a session file and a cookie, although nothing shipped here reads the tag. Now only pages with a form (`@csrf`) open one.
  - Forms are unchanged.
  - If your JavaScript sends `X-CSRF-TOKEN`, add the tag to the pages that need it: `@push('head') <meta name="csrf-token" content="{{ csrf_token() }}"> @endpush`.
  - Existing projects keep their layout; delete the line there too if nothing reads it.
  - *Corrected on 2026-12-28: the figure first published here (1 585 → 4 006 requests per second) came from a benchmark whose query had no index. See the current figures in [luany-benchmarks](https://github.com/luany-ecosystem/luany-benchmarks#page-cache).*

## [1.9.0] — 2026-12-27

### Added
- **Worker mode** (luany/framework 1.16):
  - Under FrankenPHP worker mode, `public/index.php` hands over to `Worker::run($app)`. The app boots once and serves every request from memory, then `Kernel::reset()` cleans up after each request. On the public benchmark it served about 5× more requests per second than 1.14 in classic mode.
  - Anywhere else (php-fpm, Apache, `luany serve`), the front controller runs as before.
  - Try it with `luany serve --worker` (luany/cli 1.18).
- `tests/Feature/WorkerModeTest.php`: `StateLeakDetector` plays visits from two visitors on one booted app and fails if anything of one visitor reaches the next. Add your own flows to it.
- `.gitignore` covers the caches written by `luany optimize` (`storage/cache/`).

### Changed
- `luany/framework` is now `^1.16`.

## [1.8.1] — 2026-12-04

### Fixed
- `APP_LOCALE` was ignored: `config/app.php` fixed `supported_locales` to `['en']`, so `APP_LOCALE=pt_AO` still served English pages and validation messages. The list now comes from `APP_SUPPORTED_LOCALES` and, when unset, is `[locale, fallback_locale]`.
- The layout wrote `<html lang="pt_AO">`; it now writes the valid tag `pt-AO`.

## [1.8.0] — 2026-12-04

### Added
- `AGENTS.md` (and `CLAUDE.md`, which imports it): what coding assistants — Claude Code, Copilot, Cursor, Codex — must know about a Luany project, so they stop writing Laravel code. Rewrite it with `luany ai:context` (luany/cli 1.16) after installing `luany/pt` or changing `LUANY_SYNTAX`; your own notes outside the luany markers are kept. `luany new` regenerates it with the installed versions.

## [1.7.0] — 2026-11-23

### Added
- `config/mail.php` and the `MAIL_*` keys in `.env.example`: emails go to the log by default (`MAIL_MAILER=log`); set `smtp` and the `MAIL_HOST`… keys to send for real (requires luany/framework 1.10).

## [1.6.1] — 2026-11-22

### Added
- `LUANY_DEV_LANGUAGE` (`config/app.php` → `dev_language`, default `en`): `pt` shows the CLI messages in Portuguese (luany/cli 1.11).

## [1.6.0] — 2026-11-22

### Added
- `config/app.php` → `syntax` (`LUANY_SYNTAX`, default `en`): set `pt` to write views with the Portuguese directive names (`@se`, `@paracada`, `@secao`…). Needs luany/framework 1.7 / luany/lte 1.4.

## [1.5.1] — 2026-11-20

### Changed
- `.gitignore` ignores every plain `.env.*` file (`.env.production`, `.env.local`, …) but keeps `.env.example` and the encrypted `.env.*.encrypted` files (luany/framework 1.6, `luany env:encrypt`) committable.

## [1.5.0] — 2026-11-19

### Changed
- **Luany design system**: the welcome page, error pages, flash messages and global styles use the Luany identity — the real Luany mark (favicon, Apple touch icon), ink / crescent purple → coral → orange palette, Plus Jakarta Sans + Inter + JetBrains Mono, light and dark (system) themes.
- The welcome page shows the next steps (add a page, `make:feature`, `luany dev`) with links to the docs, and the PHP / luany/framework versions and `APP_ENV`. Its CSS and JS live in `views/pages/home.lte` (LTE `@style` / `@script`), so deleting the page leaves nothing behind.
- `public/assets/css/app.css` keeps only the design tokens, base styles, buttons and flash messages.

### Removed
- `public/favicon.svg` (placeholder) — replaced by `favicon.ico`, `favicon-32x32.png` and `apple-touch-icon.png`.

## [1.4.3] — 2026-11-16

### Changed
- `storage/cache/routes.php` (the route cache read by luany/framework 1.4) is git-ignored — it is built per deploy.

## [1.4.2] — 2026-11-16

### Fixed
- `storage/sessions/` is git-ignored — session files (CSRF tokens, user data) were picked up by `git add`.
- `App\Exceptions\Handler` no longer empties `$dontReport`, so 404s, `abort()` and validation errors are not logged as errors again.

## [1.4.1] — 2026-11-11

### Fixed
- The post-install script leaves the next steps to `luany new` (when `LUANY_CLI` is set), so they are not printed twice.

---

## [1.4.0] — 2026-11-11

A clean starting point: everything that was demonstration or framework code is gone.

### Changed
- **SQLite by default** — `DB_CONNECTION=sqlite`, `DB_NAME=database/database.sqlite`; the post-install script creates the file. MySQL and PostgreSQL via `DB_CONNECTION=mysql|pgsql`.
- `DatabaseServiceProvider` supports `DB_CONNECTION` (sqlite path relative to the project).
- Users migration uses the portable schema builder (anonymous class); the `User` model enables timestamps.
- Minimal views: one layout, a welcome page, `errors/404` and `errors/500`, a flash component; a single small stylesheet with light/dark support; a 164-byte SVG favicon.
- `App\Http\Kernel` uses the framework's `LiveReloadMiddleware`.
- `App\Exceptions\Handler` renders `views/errors/{404,500}.lte` (debug page for 5xx in debug mode).
- Requires `luany/framework ^1.3` and `luany/database ^1.7`.
- README reduced to getting started; details live in the documentation.

### Added
- `phpunit.xml`, a home page feature test, `composer test`; CI runs the tests.

### Removed
- Demo homepage, navbar and footer, locale switcher (controller, middleware, route, `lang/` demo strings), demo user seeder, `config/mail.php` (unused), `UPGRADE.md`, 656 KB of logo images.
- `app/Support/helpers.php` and `DevMiddleware` — now provided by luany/framework (`url()`, `route()`, `asset()`, `e()`, `flash()`, `get_flash()`, `LiveReloadMiddleware`).
- Translator binding and timezone/constant setup in `AppServiceProvider` — handled by the framework Kernel.

---

## [1.3.0] — 2026-11-11

### Changed
- Requires `luany/framework ^1.2` (method injection in controllers, `exists` / update-safe `unique` rules wired to the app database, `abort()` through the app Handler) and `luany/database ^1.4` (model queries, scopes, casts, timestamps, joins, aggregates, many-to-many, nested eager loading).
- Matches the code generated by `luany make:feature` from luany/cli 1.3.

---

## [1.2.0] — 2026-11-10

### Security
- **CSRF fixed (#2).** The app middleware now extends `Luany\Framework\Http\Middleware\CsrfMiddleware`: one token per session (`_csrf_token`), accepted from the `_token` field (`@csrf`, `csrf_field()`), the legacy `csrf_token` field or the `X-CSRF-TOKEN` header. Forms using `csrf_field()` no longer get 419, and the token is no longer rotated on every POST (multi-tab and concurrent AJAX work). Mismatch still returns 419.
- Locale switch redirects only to a same-host `Referer` (no open redirect); locale cookie is `Secure` on HTTPS (#3).
- LDE live-reload client is only served to loopback clients (#3).
- `.htaccess`: no hard-coded `RewriteBase`, dotfiles denied, `Authorization` forwarded, modern security headers (#3).

### Changed
- Requires `luany/framework ^1.1` and `luany/database ^1.2`.
- `csrf_field()` now comes from luany/framework (field name `_token`).
- README: production deployment checklist.

---

## [1.1.2] — 2026-04-11

### Added

- `database/seeders/DatabaseSeeder.php` — entry point for all seeders. Calls `UserSeeder` via `$this->call()`. Run with `luany db:seed`.
- `database/seeders/UserSeeder.php` — example seeder corresponding to the default `users` table. Inserts two example records using `INSERT IGNORE` (safe to re-run).
- `app/Models/User.php` — Active Record model corresponding to the default `users` migration. `$fillable = ['name', 'email']`. No auth assumptions.

### Changed

- `database/migrations/2026_01_01_000000_create_users_table.php` — removed `password` and `updated_at` columns. The default skeleton does not include authentication. Table now has only `id`, `name`, `email`, `created_at` — a clean, honest example that matches `User.php`.

## [1.1.1] - 2026-03-29

### Fixed
- Fix DevMiddleware failing to locate LDE client script by resolving path via `LDE_CLIENT_PATH` environment variable.

## [1.1.0] — 2026-03-28

### Added
- `app/Http/Middleware/DevMiddleware.php` — development-only middleware. Zero-cost passthrough in production (`APP_ENV !== development` fast-path). Two responsibilities:
  1. Serves `/__luany_dev/client.js` directly (no route registration required).
  2. Injects `<script src="/__luany_dev/client.js" defer></script>` before `</body>` in every 2xx HTML response.
  Only injects into `text/html` responses — JSON, redirects, downloads are never touched.
- LDE feature card added to home page — showcases live reload capability to new developers.
- Feature scaffolding (`make:feature`) highlighted in home page features and next steps sections.

### Changed
- `app/Http/Kernel.php` — `DevMiddleware` registered as the **first** global middleware (outermost position), ensuring it wraps the complete pipeline and receives the final rendered `Response` before `send()`.
- `package.json` — replaced BrowserSync with Luany Dev Engine:
  - `"dev"` script: `"luany dev"` (previously `concurrently + browser-sync --proxy`)
  - `devDependencies`: `chokidar ^3.6.0` + `ws ^8.18.0` (previously `browser-sync ^3.0.0` + `concurrently ^9.0.0`)
- Development architecture: browser now connects directly to PHP on port 8000 — no proxy layer. Live reload signals delivered via WebSocket on port 35729. CSS changes inject without page reload; PHP/LTE/JS changes trigger a clean full reload.
- Home page "Next steps" section updated — `luany dev` added as the development server command.
- Home page features section expanded from 4 to 6 cards (Dev Engine + Feature Scaffolding added).
- Page title handling simplified in `views/pages/home.lte` — removed redundant `$title ??` fallback.

### Fixed
- `hero.stat_tests` translation key was returning a numeric value instead of a label, causing `63 252` to render in the hero stats. Corrected to return `"tests"` / `"testes"`.
- Hero test count updated from `63` to `176` to reflect the current test suite.
- `hero.eyebrow` translation exposed `APP_ENV=development` in production UI. Replaced with `"v1.0 — Open source · MIT License"`.
- Various EN/PT translation inconsistencies corrected.

### Removed
- BrowserSync-based development workflow (`npm run dev` with `--proxy localhost:8000`).
- `browser-sync ^3.0.0` and `concurrently ^9.0.0` from `devDependencies`.
- Proxy layer between browser and PHP server — eliminated request loops, port conflicts (3000/8000), and session state corruption.

### Breaking Changes
- `npm run dev` (BrowserSync) replaced by `luany dev` (Luany Dev Engine).
- Node.js is now required for live reload (`chokidar` and `ws` via `npm install`).
- `APP_ENV=development` must be set in `.env` for `DevMiddleware` to activate.

---

## [1.0.0] — 2026-03-22

### Added
- Live reload development workflow via BrowserSync (`npm run dev`)
- Flash messaging helpers: `flash()` and `get_flash()`
- Flash component with animation and improved UI
- Basic CI workflow for installation and autoload validation

### Changed
- Minimum PHP version raised to 8.2
- Upgraded Luany core dependencies to stable 1.0 releases
- Improved README with development workflow and CLI commands
- Simplified route loading via auto-discovery

### Breaking Changes
- PHP 8.1 is no longer supported

---

## [0.2.0] — Initial skeleton

### Added
- `public/index.php` — single entry point. Bootstrap → Kernel boot → handle request → send → terminate.
- `bootstrap/app.php` — application bootstrap. Loads autoloader, creates `Application`, loads `.env`, registers service providers, binds custom `Kernel` and `Handler`.
- `app/Http/Kernel.php` — extends `BaseKernel` with `LocaleMiddleware` and `CsrfMiddleware` as global middleware.
- `app/Http/Middleware/CsrfMiddleware.php` — CSRF protection with `$except` list, 419 Page Expired styled response.
- `app/Http/Middleware/LocaleMiddleware.php` — extends framework `LocaleMiddleware`.
- `app/Controllers/Controller.php` — abstract base controller.
- `app/Controllers/HomeController.php` — renders home view with demo data.
- `app/Controllers/Locale/LocaleController.php` — handles `GET /locale/{lang}`, sets cookie, redirects.
- `app/Exceptions/Handler.php` — extends `BaseHandler`. Renders `pages.errors.404` on `RouteNotFoundException`, `pages.errors.500` in production. Debug page in development.
- `app/Providers/AppServiceProvider.php` — registers `Translator`, configures timezone, defines URL/path constants, loads application helpers.
- `app/Providers/DatabaseServiceProvider.php` — registers `Connection` as lazy singleton, wires into `Model::setConnection()`.
- `config/app.php` — application name, env, debug, URL, locale settings.
- `config/mail.php` — mail configuration stub.
- `routes/http.php` — home route and locale switching route.
- `views/layouts/main.lte` — base layout with navbar, flash, main content, footer, `@styles`, `@scripts`.
- `views/components/navbar.lte` — sticky navbar with dark/light theme toggle, locale switcher.
- `views/components/footer.lte` — footer with links and attribution.
- `views/components/flash.lte` — flash message bar with auto-dismiss and type colours.
- `views/pages/home.lte` — extends layout, includes hero, playground, pipeline, features, nextsteps sections.
- `views/pages/errors/404.lte` and `500.lte` — standalone error views (no layout dependency for resilience). Full design system with animations, dark/light theme support.
- `lang/en.php` and `lang/pt.php` — complete translations for all UI strings.
- `.env.example` — complete environment configuration template.
- `public/assets/` — CSS design system (`base.css`, `app.css`, component styles), JS (`app.js` with theme toggle), SVG logo and icon.