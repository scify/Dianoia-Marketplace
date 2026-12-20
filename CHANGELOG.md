# Changelog

All notable changes to this project are documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/), and this project adheres to
[Semantic Versioning](https://semver.org/spec/v2.0.0.html). The version is defined in `package.json`; see
"Releasing" in `README.md`.

## [Unreleased]

### Added

- The footer shows the short hash of the deployed commit next to the version, for example `version 1.4.0 (e8d4008)`.
  The app reads it from `.git` on the server, or from a `REVISION` file that a deploy without `.git` writes.

## [1.4.0] - 2026-12-20

### Changed

- Node.js 22 is no longer supported: `engines` and `devEngines` allow Node.js 24.22.1+ and 26.12.1+. Node.js 22 ships
  npm 10, which does not meet the required npm 11.19.1.
- Composer 2.11 or newer is required (`require-dev`). `composer.json` sets a 7-day cooldown for new package releases
  and fails `composer audit` on abandoned packages.

### Security

- Composer packages with security advisories are updated where the fix is older than 7 days: `laravel/framework`
  13.46.0, `spomky-labs/cbor-php` 3.5.0, `spomky-labs/pki-framework` 1.6.4 and `web-auth/webauthn-lib` 5.3.19.
- Dependabot security updates: `laravel/framework` 13.44.1, and the npm build tools `cross-spawn` and `minimatch`.

### Upgrade notes

- Use Composer 2.11 or newer on the server. An older Composer still runs `composer install --no-dev`, but it warns
  that the lock file is not up to date.
- DDEV 1.25.6 or newer is required (`ddev_version_constraint`); older DDEV versions keep an older Composer.

## [1.3.0] - 2026-11-24

### Added

- `php artisan email-notification:test {email}`: queues a test email notification to the given address, the same way
  as the app's other notifications. Use it to test the mail delivery and, with a queue worker, the queue.

## [1.2.0] - 2026-11-24

### Upgrade notes

- PHP 8.4.1 or newer is required. `composer.json` now says `^8.4.1`; `composer.lock` already required it since 1.1.0.
- Node.js 24.22.1 or newer (or 22.23.4+ / 26.12.1+) and npm 11.19.1 or newer are required to build the frontend.
  `npm ci` and `npm run` refuse older versions (`engines` and `devEngines` in `package.json`).
- Set `HEALTH_TOKEN` (`openssl rand -hex 32`) and `HEALTH_EXPECTED_ENV=production` in `.env` to enable `GET /health`.
  Run `schedule:run` every minute as the PHP-FPM user. With a queue worker, run `php artisan queue:restart` on every
  deployment. README "Health endpoint" has the steps.

### Added

- `GET /health` for the SciFY monitoring app, from the package `scify/laravel-health-endpoint`. It is protected by a
  token in the `X-Health-Token` header and checks the database, cache, mail, scheduler, queue worker, disk, debug
  mode, environment and error tracker.

- DDEV setup (`.ddev/`): PHP 8.4, MySQL 8.4, Node.js from `.nvmrc`, Mailpit, and a start hook that runs
  `composer setup` and the migrations. The Vite dev server runs in DDEV on port 5179.
- `ddev coverage`: runs the tests with coverage and restores the previous Xdebug state.
- `AGENTS.md` with guidance for AI coding agents; `CLAUDE.md` imports it.

### Changed

- Laravel 13 (from 12), Laravel Tinker 3, PHPUnit 12, Spatie Laravel Sitemap 8, and Symfony Mailgun Mailer and HTTP
  Client 8. The other Composer packages are updated within their version ranges.
- The CSRF middleware extends `PreventRequestForgery`, the Laravel 13 name. Laravel 13 also accepts a same-origin
  request (`Sec-Fetch-Site`) without a token.
- `@sentry/browser` 11. The frontend keeps the earlier privacy level: no user info, cookies or HTTP bodies are sent.
- ESLint 10 and `@eslint/js` 10. The other npm packages are updated within their version ranges.
- The README describes the DDEV workflow (with a short section for running without DDEV), and its release steps use
  a pull request, as the `master` ruleset requires.
- `composer setup` runs `npm ci` only when `package-lock.json` changed, and creates `public/storage` as a relative
  link that works on the host and in DDEV.
- The cookie consent assets are republished after every Composer autoload dump (also on `composer install`) and are
  no longer tracked in git (`public/vendor/scify`). Override their colours in `resources/sass` (README "Cookie consent").
- `phpunit.xml` fixes `APP_URL`, so the tests do not depend on `.env`.
- `.env.example` has a `MAIL_FROM_ADDRESS` value.
- The README has a table of contents.

### Removed

- `doctrine/dbal`: the app does not use it, and Laravel 11 and newer change columns without it.
- `config/sitemap.php`: it configured only the sitemap crawler, which the app does not use.

### Fixed

- Every page with the navbar failed after `composer install --no-dev` ("Call to undefined function
  UrlMatchesMenuItem()"): `app/Utils/UrlHelpers.php` was in `autoload-dev`. It is in `autoload` now.
- The PHP 8.5 deprecation of `PDO::MYSQL_ATTR_SSL_CA` in `config/database.php`.

### Security

- Node.js 24.22.1 in `.nvmrc` and DDEV (CVE-2026-111497, CVE-2026-105483, CVE-2026-106069, CVE-2026-105482).
- Laravel 13.43 (the version in `composer.lock`, see "Changed") includes the fix from Laravel 12.70.1: Mail Markdown
  did not escape inline Markdown in user input (laravel/framework #61755, #62027).
- `follow-redirects` 1.16.1 (npm audit, high).
- Symfony 8.1 and 7.4.23 components, through the Laravel 13 update: 13 Composer advisories from November 2026
  (`symfony/http-foundation`, `http-kernel`, `routing`, `serializer`, `http-client`, `mime`, `yaml`).

## [1.1.0] - 2026-10-17

### Upgrade notes

This release changes how the application is built and configured. Before you deploy it:

- PHP 8.4.1 or newer is required (the dependency updates of this release need it; note added on 2026-10-19).
- Install Node.js 24.21.0 on the build machine and build with `npm ci && npm run build` (Vite writes to
  `public/build`; the `npm run prod` script no longer exists).
- In `.env`, rename `MIX_SENTRY_DSN_PUBLIC` to `VITE_SENTRY_DSN_PUBLIC`, and delete `MIX_APP_URL`, `VITE_APP_URL`
  and `APP_VERSION`.
- Make sure that `APP_URL` matches the host name that users open: requests for other hosts now get HTTP 400.
- Check the `user_roles` table for unexpected administrators (role 1). Earlier versions let any member grant
  themselves the admin role.

### Added

- Composer scripts: `setup`, `test`, `test:coverage`, `lint:check` and `lint:fix`.
- Feature tests for pages, access control, metadata endpoints, ratings, the mobile API and the profile forms. They
  run on SQLite in memory, with a guard that refuses to reset any other database.
- CI and security checks through the shared SciFY workflows (`ci.yml`, `security.yml`).
- Larastan (PHPStan) static analysis with a baseline, and an ESLint flat configuration with Vue 2 rules.
- npm supply-chain settings in `.npmrc` (`ignore-scripts`, `min-release-age=7`, `engine-strict`).
- This changelog and a documented release process.

### Changed

- The frontend is built with Vite 7 instead of Laravel Mix and webpack.
- Node.js 24.21.0 is required (`.nvmrc`, `engines` in `package.json`).
- The application version comes from `package.json` instead of the `APP_VERSION` environment variable.
- The frontend builds API URLs from the runtime base URL instead of a build-time `VITE_APP_URL`.
- The server, not the browser, calculates the average rating of an exercise.
- Deleting an exercise is a `DELETE` request.
- The README is rewritten around the Composer scripts, with a deployment checklist.
- The PHP code is formatted with Pint, and `phpunit.xml` uses the PHPUnit 11 schema.

### Removed

- Laravel Mix, webpack and their loaders.
- Routes to controller methods that did not exist (they returned HTTP 500).
- The public endpoint that set an exercise's average rating.
- The StackShare files `techstack.md` and `techstack.yml`.

### Fixed

- Deleting an exercise without an image failed with HTTP 500.
- Uploading a PDF to an exercise without one failed.
- An admin who saved their own profile lost the admin role.
- An admin edit made the admin the owner of the exercise.
- The profile forms showed the wrong user type for admins.
- Registration with an unknown role failed with HTTP 500.
- Mobile ratings by exercise id failed, and rating updates without a matching previous rating failed with HTTP 500.
- `/js/translations.js` cleared the whole application cache on every page view.
- Inline scripts that use jQuery ran before jQuery was loaded.

### Security

- Users can update only their own profile and cannot change their own role (privilege escalation).
- Only the creator or an administrator can edit or delete an exercise; deletion requires CSRF protection.
- Only administrators can approve or reject exercises.
- User lists, reports and report responses require an administrator; public exercise data contains only the
  creator's id and name.
- Ratings require a login and use the logged-in user; the mobile API accepts ratings only for approved exercises.
- Pending and rejected exercises are visible only to administrators and to their creator, also in the mobile API.
- `TrustHosts` accepts only the application host and its subdomains.
- Composer and npm packages with security advisories are updated.

## [1.0.0]

The state of the application before release tags were introduced. It is not tagged.

[Unreleased]: https://github.com/scify/Dianoia-Marketplace/compare/v1.4.0...HEAD
[1.4.0]: https://github.com/scify/Dianoia-Marketplace/compare/v1.3.0...v1.4.0
[1.3.0]: https://github.com/scify/Dianoia-Marketplace/compare/v1.2.0...v1.3.0
[1.2.0]: https://github.com/scify/Dianoia-Marketplace/compare/v1.1.0...v1.2.0
[1.1.0]: https://github.com/scify/Dianoia-Marketplace/compare/57960ac...v1.1.0
