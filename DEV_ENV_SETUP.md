# Development environment setup

How this directory was set up so `kasparsb/ui` can be developed against a real
Laravel application.

## Layout

```
/var/www/lui/                  ← this repo (the kasparsb/ui package itself)
├── src/                       package PHP source
├── public/dist/               built frontend assets (CSS + per-component JS)
├── package.json / gulpfile.js frontend build tooling (gulp + esbuild + less)
└── sandbox/                   throwaway Laravel app for testing (gitignored)
```

`sandbox/` is a standard Laravel application (created with
`composer create-project laravel/laravel sandbox`) that has this package
installed from a local path, so the package code runs live inside a real app.

## Package wiring

### 1. Path repository (symlinked)

`sandbox/composer.json` contains:

```json
{
    "repositories": [
        {
            "type": "path",
            "url": "..",
            "options": { "symlink": true }
        }
    ],
    "require": {
        "kasparsb/ui": "dev-master"
    }
}
```

Because the path repository is **symlinked**, `sandbox/vendor/kasparsb/ui` is a
symlink back to this repo — any PHP edit in `src/` is picked up immediately,
no reinstall needed.

### 2. Service provider

The package has no `extra.laravel` auto-discovery entry, so it is registered
manually in `sandbox/bootstrap/providers.php`:

```php
use Kasparsb\Ui\UiServiceProvider;

return [
    AppServiceProvider::class,
    UiServiceProvider::class,
];
```

### 3. Migrations, config, assets

After wiring:

```bash
cd sandbox

php artisan migrate                          # runs the package's files table migration
php artisan vendor:publish \
    --provider="Kasparsb\Ui\UiServiceProvider"
```

This publishes:

- `src/config/ui.php` → `sandbox/config/ui.php`
- `public/` → `sandbox/public/vendor/ui` (the built dist assets)

### 4. Environment

`sandbox/.env` has:

```
UI_FILES_DISK=public
UI_ADD_CACHE_BUSTER=true
```

`UI_ADD_CACHE_BUSTER=true` appends `?r=<timestamp>` to the dist CSS URL so
rebuilt assets are not cached during development.

### 5. Demo page

`sandbox/resources/views/ui-demo.blade.php` + route
`Route::view('/ui-demo', 'ui-demo')` in `sandbox/routes/web.php` render a few
package components (`<x-ui::button>`, `<x-ui::card>`, `<x-ui::checkbox>` …)
for quick visual checks. Note the package uses the `<x-ui::component>`
(double-colon) tag syntax.

**Important:** do not define a `/` route in the sandbox app. When examples
are enabled the package registers its own `/` route; a duplicate in the host
app would overwrite it (RouteCollection is keyed by method+uri).

## Examples (dev mode)

All component usage examples live in the package repo under `examples/`
(migrated from the old Laravel 10 dev environment on note2
`/var/www/laravelpackage`). They are **not registered by default**.

### Enabling

Add to the config (or publish `config/ui.php` and edit it):

```php
// src/config/ui.php
'dev_examples' => env('UI_DEV_EXAMPLES', false),
```

```dotenv
# sandbox/.env
UI_DEV_EXAMPLES=true
```

When `ui.dev_examples` is true, `UiServiceProvider::bootExamples()`:

- adds `examples/views` to the default view location (example views use
  unqualified names like `@extends('layout')`, so no namespace is used)
- registers `examples/routes/web.php` (~80 example routes)
- loads `examples/database/migrations` (products, projects tables)
- registers `Kasparsb\Ui\Examples\View\Components` as `<x-ui-examples.*>`
- switches pagination to the bootstrap-4 views overridden in
  `examples/views/vendor/pagination`

Example PHP classes live under the `Kasparsb\Ui\Examples\` namespace
(mapped in the package `composer.json` PSR-4 autoload to `examples/src/`).

### Example pages

With the flag on, browse e.g.:

```
/                 index with links to all examples
/buttons          button variants
/fields           form fields
/table            table component
/calendar         calendar components
/dropdown-menu    dropdown menus (+ configuration/position/buttons)
/repeatable       repeatable fieldsets
/pagination       pagination
/avatars          avatar component
/lazy-load        lazy loading blocks
/form             forms (incl. file upload, validation)
/showcase         js-split / fragment showcase
```

### Environment-specific examples

Some examples need database connections that only exist on the old server:

- `/optionslist`, `/options-single` — need an `ipinfo` connection
  (returns 503 with an explanatory message when missing)
- `/la`, `/la/{postId}` — need a `pgsql` connection with a `posts` table
  (will fail to connect when missing)

These are kept as-is from the original environment; configure the connections
in the host app's `config/database.php` / `.env` if you want them working.

### Tabler icons

Examples and some package components reference `x-tabler-*` icons from the
`secondnetwork/blade-tabler-icons` package (built on `blade-ui-kit/blade-icons`).
The host app must have it installed when examples are enabled:

```bash
cd sandbox && composer require secondnetwork/blade-tabler-icons
```

The package registers `<x-tabler-*>` components automatically (set prefix
`tabler-`). If components are not found after install, refresh the icons
manifest: `php artisan icons:clear`.

### Other adaptations made during migration

- `App\*` namespaces rewritten to `Kasparsb\Ui\Examples\*`
- `logout` route stub added (originally from the separate `kasparsb/auth`
  package; example menus reference `route('logout')`)
- removed leftover `dump()`/`dd()` debug code from `Helpers::registerFieldSelectOptionsRoute()`
  and `ProductsFieldSelect` (ported from uncommitted changes on note2)
- `dom-helpers.min.js` and `images/unnamed.webp` copied from the old server's
  `public/` into `examples/public/` — copy them into the host app's `public/`
  (done in the sandbox already)
- `ProductSeeder` seeds 434 products for field-select examples:
  `php artisan db:seed --class="Kasparsb\Ui\Examples\Database\Seeders\ProductSeeder"`

## Frontend build

The package ships prebuilt assets in `public/dist/`, but when JS/LESS sources
change they must be rebuilt:

```bash
cd /var/www/lui
npm install          # once
npx gulp dist        # build versioned bundles + git-add them
```

Or watch mode: `npx gulp watch`.

After rebuilding, re-publish the assets into the sandbox:

```bash
cd sandbox
php artisan vendor:publish --tag=public --force
```

## Nginx vhost

`/etc/nginx/http.d/lui.conf` serves the sandbox at **http://lui.darbs.xyz**:

- root: `/var/www/lui/sandbox/public`
- PHP via php-fpm85 on `127.0.0.1:9000` (pool runs as `nobody`)
- files in `sandbox/` are owned by `nobody:nobody` so Laravel can write
  logs/sessions/cache

Reload after vhost changes: `nginx -s reload`.

## Quick start (from scratch)

```bash
# 1. package deps + build
cd /var/www/lui && npm install && npx gulp dist

# 2. sandbox app
composer create-project laravel/laravel sandbox
cd sandbox
composer config repositories.local '{"type":"path","url":"..","options":{"symlink":true}}'
composer require kasparsb/ui:@dev

# 3. register provider in bootstrap/providers.php, then:
php artisan migrate
php artisan vendor:publish --provider="Kasparsb\Ui\UiServiceProvider"
echo 'UI_ADD_CACHE_BUSTER=true' >> .env

# 4. serve
php artisan serve            # or use the nginx vhost
```