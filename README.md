# laravel-ecommerce

Laravel package `EQ\Laravel\Ecommerce` (Composer `estuardoquan/laravel-ecommerce`): ecommerce domain models, roles and permissions, JSON:API servers (stubs), checkout with payment gateways, products cache; commands `ecommerce:init`, `ecommerce:cache-reset`.

## Context

- An earlier Laravel ecommerce application (VueJS PWA, Laravel API, Passport OAuth with PKCE, checkout) is being split into reusable Laravel packages. Symfony equivalents of the same packages are planned.
- V1 reference: [`estuardoquan/projects`](https://github.com/estuardoquan/projects) at `11dc34d`. V1 paths are relative to `ecomm/api.bak/` unless prefixed.
- Authentication, OAuth and settings: [`estuardoquan/laravel-auth`](https://github.com/estuardoquan/laravel-auth). Addresses: [`estuardoquan/laravel-geolocation`](https://github.com/estuardoquan/laravel-geolocation) (Pending b).
- Checkout files and tests: [`docs/checkout.md`](docs/checkout.md).

## Dependencies

`composer.json` has no `require` section (Known issues 2). `ecommerce:init` requires [`spatie/laravel-permission`](https://github.com/spatie/laravel-permission) `^8.5` and [`laravel-json-api/laravel`](https://github.com/laravel-json-api/laravel) `^5.3` in the application.

`require-dev`:

| Package | Constraint | Locked |
|---|---|---|
| [`laravel/framework`](https://github.com/laravel/framework) | `13.43.*` (Known issues 1) | `v13.43.0` |
| [`orchestra/testbench`](https://github.com/orchestral/testbench) | `^11.1` | `v11.3.0` (`orchestra/testbench-core` `v11.6.2`) |
| [`laravel-json-api/laravel`](https://github.com/laravel-json-api/laravel) | `^5.3` | `v5.3.0` |
| [`laravel-json-api/testing`](https://github.com/laravel-json-api/testing) | `^3.3` | `v3.3.0` |
| [`spatie/laravel-permission`](https://github.com/spatie/laravel-permission) | `^8.5` | `8.5.2` |
| [`laravel/passport`](https://github.com/laravel/passport) | `^13.7` | `v13.12.0` |
| [`inertiajs/inertia-laravel`](https://github.com/inertiajs/inertia-laravel) | `^3.1` | `v3.8.0` |
| [`laravel/octane`](https://github.com/laravel/octane) | `^2.17` | `v2.26.0` |

`phpunit/phpunit` locked `13.4.8`. Provider `EQ\Laravel\Ecommerce\EcommerceServiceProvider` declared in `extra.laravel.providers`.

## Installation

Runs after `laravel-auth:install vue --typescript` ([`estuardoquan/laravel-auth`](https://github.com/estuardoquan/laravel-auth)), which writes Inertia, `components.json` and `Components/ui` used by the checkout pages.

```bash
php artisan ecommerce:init --uuid
```

*`ecommerce:init {--uuid} {--composer=global}`. `--composer` is the path of the Composer binary.*

Steps (`src/Commands/InitCommand.php`):

1. `composer require` of `spatie/laravel-permission:^8.5` and `laravel-json-api/laravel:^5.3`, for each one not in `composer.json` `require` or `require-dev`.
2. `vendor:publish` of the tags `ecommerce-config`, `ecommerce-migrations`, `permission-config`, `permission-migrations`, each in a separate `artisan` process.
3. Copy of `stubs/jsonapi/` to the application (existing files skipped); `require __DIR__.'/jsonapi.php';` appended to `routes/api.php`.
4. Copy of `stubs/checkout/` to the application (existing files skipped); `require __DIR__.'/checkout.php';` appended to `routes/web.php`; `@googlemaps/js-api-loader` `^2.1.3`, `@types/google.maps` `^3.67.0`, `vue3-google-map` `^0.27.2` added to `package.json` `devDependencies`; warning when `components.json` is absent.
5. Without `--uuid`: `config/permission.php` models → `EQ\Laravel\Ecommerce\Models\Permission`, `EQ\Laravel\Ecommerce\Models\Role`.
6. With `--uuid`:
   1. Published ecommerce migrations: `$table->id();` → `$table->uuid('id')->primary();`, `$table->unsignedBigInteger(` → `$table->uuid(`.
   2. Published permission migration: permission and role ids, pivot keys and `model_morph_key` → UUID.
   3. `src/Models/*.php` copied to `app/Models` (namespace `App\Models`, `HasUuids` added; existing files skipped).
   4. `config/permission.php` and `config/ecommerce.php` → `App\Models`.
   5. `app/JsonApi`: `ID::make('id')` → `ID::make('id')->uuid()`; model namespace → `App\Models`.

`npm install` and `npm run build` are not run by the command.

## Configuration

`config/ecommerce.php`:

- `models`: `address`, `category`, `department`, `order`, `order_detail`, `plu`, `product`, `product_variant`, `provider`, `subcategory`.
- `cache`: `expiration_time` 24 hours, `key` `eq.ecommerce.cache`, `store` `default`; read by `EcommerceRegistrar`.
- `checkout`: `gateway` (`ECOMMERCE_PAYMENT_GATEWAY`, default `fake`), `currency` (`ECOMMERCE_CURRENCY`, default `GTQ`), `return_url` (`ECOMMERCE_CHECKOUT_RETURN_URL`); `gateways.fake` (`class`, `country_code`), `gateways.n1co` (`class`, `N1CO_API_URL`, `N1CO_CLIENT_ID`, `N1CO_CLIENT_SECRET`, `timeout` 30).
- `table_names`, `column_names`, `events_enabled`: not read (Known issues 11).

Front end (checkout stubs): `VITE_GOOGLE_API_KEY`, `VITE_GOOGLE_MAP_ID`.

## Contents

### Service provider

`src/EcommerceServiceProvider.php`:

- `register()`: merges `config/ecommerce.php`; singleton `EcommerceRegistrar`; binds `Contracts\PaymentGateway` to `ecommerce.checkout.gateways.{gateway}.class` (`InvalidArgumentException` when not configured).
- `boot()`: publish tags `ecommerce-config` and `ecommerce-migrations` (order: `addresses`, `providers`, `departments`, `products`, `files`, `orders`, `order_details`); commands `ecommerce:init`, `ecommerce:cache-reset`; binds `Contracts\Plu`, `Contracts\Product`, `Contracts\ProductVariant` to `config('ecommerce.models.*')`; views from `resources/views` under the namespace `ecommerce`; `dontFlash(['card_number', 'cvv'])` on the exception handler; `registerOctaneListener()` commented out (Known issues 13).

### Models, traits and contracts

- Models `src/Models/`: `Address`, `Category`, `Department`, `Order`, `OrderDetail`, `Permission` (extends Spatie `Permission`), `Plu`, `Product`, `ProductVariant`, `Provider`, `Role` (extends Spatie `Role`), `Subcategory`. Relations resolve classes through `config('ecommerce.models.*')`.
- Contracts `src/Contracts/`: `Plu`, `Product`, `ProductVariant`, implemented by the models of the same name; `PaymentGateway`.
- `#[UsePolicy]` on `Category`, `Department`, `Order`, `OrderDetail`, `Plu`, `Product`, `ProductVariant`, `Role`, with the policy of the same name in `src/Policies/`.
- Traits `src/Traits/`: `HasAddreses` (`addresses()`, `morphToMany` through `model_has_addresses`; used by `Order`), `HasPlu` (`plus()`, `morphToMany` through `model_has_plus`), `MorphAddresses` (`addresses()`, `morphMany`).
- Observers `src/Observers/`: `Department`, `OrderDetail`, `Order`, `Product`, `ProductVariant`.
- Rules `src/Rules/`: `Rule`, `Slug`.
- `src/Enums/OrderStatus.php`, `src/Support/Money.php`.
- `src/helpers.php` (Known issues 14).

### Products cache

`src/EcommerceRegistrar.php` (singleton): products with their PLUs and variants under `ecommerce.cache.key`, in `ecommerce.cache.store`, for `ecommerce.cache.expiration_time`; attribute names aliased to letters; `getProducts(array $params, bool $onlyOne)`, `forgetCachedProducts()`, `clearProductsCollection()`. `ecommerce:cache-reset` (`src/Commands/CacheResetCommand.php`) calls `forgetCachedProducts()`. Readers: Known issues 12.

### Migrations and factories

`database/migrations/` (integer ids; `ecommerce:init --uuid` edits the published copies):

| File | Tables |
|---|---|
| `create_addresses_table.php` | `addresses`, `model_has_addresses` |
| `create_providers_table.php` | `providers` |
| `create_departments_table.php` | `departments`, `categories`, `subcategories` |
| `create_products_table.php` | `products`, `product_variants`, `plus`, `model_has_plus` |
| `create_files_table.php` | `files`, `model_has_files` (Known issues 9, 10) |
| `create_orders_table.php` | `orders` (`status`, cast to `OrderStatus`, default `pending`; `payment_reference`; `paid_at`) |
| `create_order_details_table.php` | `order_details` |

`database/factories/` (namespace `EQ\Laravel\Ecommerce\Database\Factories`): `Address`, `Category`, `Department`, `Order`, `OrderDetail`, `Plu`, `Product`, `ProductVariant`, `Provider`, `Role`, `Subcategory`. `modelName()` returns the class from `config('ecommerce.models.*')`; `RoleFactory`: `config('permission.models.role')`.

### JSON:API

[`laravel-json-api/laravel`](https://github.com/laravel-json-api/laravel). [`laravel-json-api/hashids`](https://github.com/laravel-json-api/hashids) (V1): not used.

- `stubs/jsonapi/`, copied by `ecommerce:init`: `app/JsonApi/V1/Admins`, `app/JsonApi/V1/Shop` (servers `v1.admins`, `v1.shop`; 22 schemas, 11 requests, `Shop/Products/ProductResource.php`), `app/JsonApi/Fields/EncodedId.php`, `app/Http/Controllers/Api/V1/Users/UserController.php`, `config/jsonapi.php`, `routes/jsonapi.php`.
- Proxies `src/JsonApi/Proxies/Admin/` and `src/JsonApi/Proxies/Shop/` (12 each: `Account`, `Address`, `Category`, `Department`, `File`, `Order`, `OrderDetail`, `Plu`, `Product`, `ProductVariant`, `Provider`, `Subcategory`), constructed from `?Model` with the configured model class as default. `Account` wraps `App\Models\User`; `File` wraps `App\Models\File` (Known issues 10).
- Admin `users` schema: `ProxySchema`, model `EQ\Laravel\Ecommerce\JsonApi\Proxies\Admin\Account`.
- Admin policies `src/Policies/` (9): `Account`, `Category`, `Department`, `Order`, `OrderDetail`, `Plu`, `Product`, `ProductVariant`, `Role`; models through `#[UsePolicy]`, proxies through Gate policy discovery (Known issues 7, 8).
- Shop policies `src/JsonApi/Proxies/Shop/Policies/` (9): `Account`, `Category`, `Department`, `File`, `Order`, `OrderDetail`, `Product`, `Provider`, `Subcategory`; Gate policy discovery (`{namespace}\Policies\{class}Policy`).

### Checkout

File-by-file purpose and tests: [`docs/checkout.md`](docs/checkout.md).

- Controllers `src/Http/Controllers/Checkout/`: `CheckoutController` (`show`, `approve`), `AddressController` (`store`, `update`), `PaymentMethodController` (`update`), `FakeAuthenticationController`; concern `Concerns/ValidatesOrderState.php`; base `src/Http/Controllers/Controller.php`.
- Requests `src/Http/Requests/Checkout/`: `ApproveRequest`, `CheckoutRequest`, `SelectAddressRequest`, `StoreAddressRequest`, `UpdatePaymentMethodRequest`.
- State: `src/Checkout/CheckoutSession.php`, `src/Checkout/CheckoutPresenter.php`.
- Payments `src/Payments/`: `Card`, `PaymentMethod`, `Charge`, `ChargeResult`, `ChargeStatus`, `PaymentException`; gateways:
  - `FakeGateway`: Luhn check; numbers ending in `0002` declined, ending in `3220` 3-D Secure challenge at `checkout.fake-authentication` (view `resources/views/checkout/fake-authentication.blade.php`); throws when `APP_ENV` is `production`.
  - `N1coGateway`: `POST /token`, `/paymentmethods`, `/charges`. Tested with `Http::fake()` only (`tests/Unit/Payments/Gateways/N1coGatewayTest.php`); not run against the n1co API.
- `Order`: `HasAddreses`.
- Stubs `stubs/checkout/`, copied by `ecommerce:init`:
  - `routes/checkout.php`, middleware `auth`, prefix `checkout/{order}`: `checkout.show`, `checkout.address.store`, `checkout.address.update`, `checkout.payment.update` (`throttle:10,1`), `checkout.approve` (`throttle:10,1`), `checkout.fake-authentication` (gateway `fake` only).
  - `resources/js/`: page `Pages/Checkout/Show.vue`; `Components/Checkout/`, `Components/Addresses/`; shadcn-vue `Components/ui/select`, `stepper`, `spinner`; `composables/useGoogleMaps.ts`, `lib/checkout.ts`, `types/checkout.ts`.

## Decisions

- Roles and permissions belong to this package. [`spatie/laravel-permission`](https://github.com/spatie/laravel-permission) has no UUID option; `ecommerce:init --uuid` edits the published permission migration.
- `Role` and `Permission` models live in the package (`EQ\Laravel\Ecommerce\Models`).
- Without `--uuid`, the application uses the package models with integer ids. With `--uuid`, `ecommerce:init` copies the package models to `app/Models` with `HasUuids`, and `config/permission.php`, `config/ecommerce.php` and `app/JsonApi` point at `App\Models`.
- Model classes are resolved through `config('ecommerce.models.*')` in relations, proxies and factories. The `Account` and `File` proxies use `App\Models`.
- The JSON:API servers (`app/JsonApi`, `config/jsonapi.php`, `routes/jsonapi.php`, `app/Http/Controllers/Api/V1`) ship as stubs in `stubs/jsonapi/` and are copied by `ecommerce:init`; existing files are skipped.
- JSON:API proxies live in `src/JsonApi/Proxies/Admin` and `src/JsonApi/Proxies/Shop`. Shop policies live in `src/JsonApi/Proxies/Shop/Policies`, resolved by Gate policy discovery. Admin policies live in `src/Policies`.
- The admin `users` schema is a `ProxySchema` with model `EQ\Laravel\Ecommerce\JsonApi\Proxies\Admin\Account`; its policy is `EQ\Laravel\Ecommerce\Policies\AccountPolicy`, resolved by Gate policy discovery. Set aside: `EQ\Laravel\Ecommerce\Policies\UserPolicy` for `App\Models\User` (Gate policy discovery for `App\Models\User` looks for `App\Policies\UserPolicy` and `App\Models\Policies\UserPolicy`).
- `File` model, `HasFiles` and uploads: set aside; to come from [`spatie/laravel-medialibrary`](https://github.com/spatie/laravel-medialibrary) (Pending a). Tests that read `files` are to be written against it, not converted from V1 `File` and `HasFiles`.
- Checkout lives in this package; its controllers are package classes, its pages and routes ship as stubs in `stubs/checkout/` copied by `ecommerce:init`; `routes/checkout.php` is required at the end of `routes/web.php`.
- Install order: `laravel-auth:install vue --typescript` runs before `ecommerce:init`. Set aside: install in either order.
- Payment gateway: `fake` by default (`ECOMMERCE_PAYMENT_GATEWAY`); `n1co` kept (V1 credentials not valid as of 2026-12-01).
- Authentication, OAuth and settings controllers and requests: not in this package; [`estuardoquan/laravel-auth`](https://github.com/estuardoquan/laravel-auth).
- Package tests use [`orchestra/testbench`](https://github.com/orchestral/testbench) and [`laravel-json-api/testing`](https://github.com/laravel-json-api/testing) assertions, one file per action, converted from V1 `tests/Feature/JsonApi/V1`. V1 test defects are copied unchanged (Known issues 16).
- `require-dev` pins `laravel/framework` `13.43.*` (Known issues 1).

## Tests

- `tests/TestCase.php`: [`orchestra/testbench`](https://github.com/orchestral/testbench), `RefreshDatabase`, `MakesJsonApiRequests`; JSON:API exception renderer registered in `setUp()`; `$this->admin` (role `admin`, guard `api`).
- `getPackageProviders()`: Passport, Permission, JSON:API `encoder-neomerx`, `spec`, `validation`, `laravel`, `EcommerceServiceProvider`. Testbench does not auto-discover the dependencies' providers.
- `defineDatabaseMigrations()`: `loadMigrationsFrom(default_migration_path())` and `tests/database/migrations/` (wrappers requiring the permission stub and the package migrations in order).
- `defineRoutes()`: `stubs/jsonapi/routes/jsonapi.php` under prefix `api`, middleware `api`.
- `tests/CheckoutTestCase.php`: `login` route stand-in, Inertia, root view.
- `phpunit.xml`: suites `Unit`, `Feature`; `DB_CONNECTION=testing` (SQLite in memory); `DB_FOREIGN_KEYS=true` (Testbench default: foreign keys off).
- Fixtures `tests/Fixtures/`: `App/Models/User.php` (`HasApiTokens`, `HasFactory`, `HasRoles`, `MorphAddresses`, `Notifiable`; `OAuthenticatable`; `orders()`, `is_admin()`), `Factories/UserFactory.php`, `App/Http/Controllers/Controller.php`, `Commands/`, `Payments/`, `resources/views/`.
- `composer.json` `autoload-dev`: `App\JsonApi\` → `stubs/jsonapi/app/JsonApi/`, `App\Http\Controllers\` → `stubs/jsonapi/app/Http/Controllers/` and the fixture, `App\Models\` → the fixture.
- JSON:API feature tests: `tests/Feature/JsonApi/V1/{Admins,Shop}/…`, one file per action. Request documents: resource identifier ids as `(string) $model->getRouteKey()`; relationships as relationship objects, to-one `['data' => ['type' => …, 'id' => …]]`, to-many `['data' => [['type' => …, 'id' => …], …]]`; `attributes` omitted when empty. V1 equivalent: `tests/Traits/HasJsonApiData.php`.
- Checkout tests: `tests/Unit/{Support,Payments,Checkout,Models,Observers,Policies,Database}/`, `tests/Feature/Checkout/`, `tests/Feature/Commands/InitCommandInstallCheckoutTest.php`.

Run, from the package checkout:

```bash
docker run --rm -it -v ./:/var/www/html estuardoquan/phpfpm:alpine sh
```

```bash
vendor/bin/phpunit
```

*The second command runs inside the container.*

Last recorded run: `e85f1ba`, 2026-12-04 (PHP `8.3.6`, PHPUnit `12.5.47`, `laravel/framework` `13.43.0`): 595 tests, 2792 assertions, 571 passing, 23 failures, 1 error (Pending e). Not run at `631b29e`.

## Pending

### a. Files

Replaces V1 `File` and `HasFiles` with [`spatie/laravel-medialibrary`](https://github.com/spatie/laravel-medialibrary) `11.23.15` (Decisions). Non-passing tests: Pending e (24).

V1 sources:

- `app/Models/File.php`: attributes `client_original_name`, `path`; `storage_put(mixed $file, ?string $name)` and `storage_delete(string $path, ?string $name)` on `Storage::disk($name)`.
- `app/Traits/HasFiles.php`: `files()`, `morphToMany` through `model_has_files`. Used by `app/Models/Product.php`; `database/seeders/ProviderSeeder.php` attaches a logo to each provider (`Provider` model absent from the snapshot).
- `app/Http/Controllers/Uploads/PublicUploadController.php`: `store()`, disk `local`; `POST /api/upload/file` (`api.upload.file`) in `routes/api.php`.
- `app/Http/Controllers/Uploads/S3UploadController.php`: `s3_store()`, disk `s3`; no route in `ecomm/api.bak`. Routed as `POST upload/file` in `spotlight/api/routes/api.d/v1.php`; `spotlight/api/app/JsonApi/V1/Public/Files/FileSchema.php` serves `temporaryUrl()` with a 1-minute lifetime.
- `config/filesystems.php`: disks `local` (`storage/app/private`), `public` (`storage/app/public`, URL `APP_URL/storage`), `s3` (`AWS_ACCESS_KEY_ID`, `AWS_SECRET_ACCESS_KEY`, `AWS_DEFAULT_REGION`, `AWS_BUCKET`, `AWS_URL`, `AWS_ENDPOINT`, `AWS_USE_PATH_STYLE_ENDPOINT`). `.env.example`: `FILESYSTEM_DISK=local`.
- `database/seeders/FileSeeder.php`, `database/seeders/data/files.php`: 63 rows, `path` `storage/logos/` (6) and `storage/products/` (57). Image files are not in the repository (`storage/app/public/.gitignore`). `database/seeders/ProductSeeder.php` attaches files by `client_original_name`; `nsl_200_lt.png` is attached to every product with a `200 Lt` variant.
- `tests/Unit/Storage/PublicDiskTest.php` (`public` disk); `tests/Unit/Storage/MinioS3Disabled.php` (class `MinioS3Test`, `s3` disk; file name does not match `*Test.php`).
- `ecomm/compose.yml`: service `minio` (`$TEMPLATE_STORAGE_MINIO`).
- Client, `vue-app/app/src/`: `attributes.default_file` (`components/order/OrderDrawerItem.vue:7`, `components/products/ProductListItem.vue:18`); `meta.hasFiles` (`components/products/ProductListItem.vue:129`); `include=files` (`views/Product.vue:27`) and included `files` `attributes.path` (`components/products/ProductItem.vue:49`, `components/products/ProductCarousel.vue:10`, `:35`).

Package sources:

- `database/migrations/create_files_table.php`: tables `files`, `model_has_files` (foreign key `file_id` → `files`, cascade on delete); published by `ecommerce-migrations`; edited by `ecommerce:init --uuid`.
- `src/JsonApi/Proxies/Admin/File.php`, `src/JsonApi/Proxies/Shop/File.php`: wrap `App\Models\File` (absent). `src/JsonApi/Proxies/Shop/Policies/FilePolicy.php`.
- `stubs/jsonapi/app/JsonApi/V1/Shop/Files/FileSchema.php`: `path` serialized with `asset()`. `stubs/jsonapi/routes/jsonapi.php`: shop `files`, `show` only.
- `stubs/jsonapi/app/JsonApi/V1/Shop/Products/ProductSchema.php:58`: `BelongsToMany::make('files')`.
- `stubs/jsonapi/app/JsonApi/V1/Shop/Products/ProductResource.php`: attribute `default_file` = `asset($this->files->pluck('path')->first())` (`:29`); relation `files` (`:60`–`:64`); meta `hasFiles` (`:77`). `Product` has no `files` relation; `$this->files` is `null`.

[`spatie/laravel-medialibrary`](https://github.com/spatie/laravel-medialibrary) `11.23.15`:

- `composer.json` `require`: `php` `^8.2`, `ext-exif`, `ext-fileinfo`, `ext-json`, `illuminate/*` `^12.0|^13.0`, `spatie/image` `^3.3.2`.
- Migration `create_media_table`: table `media`, `$table->morphs('model')`. One owner per row: `InteractsWithMedia::media()` is `morphMany`, `Media::model()` is `morphTo`; no pivot table. `Media::copy()` attaches a copy to another model (new row, new stored file); `Media::move()` copies, then deletes the original.
- Publish tags: `medialibrary-migrations`, `medialibrary-config` (`docs/installation-setup.md`).
- `config/media-library.php`: `disk_name` = `env('MEDIA_DISK', 'public')`; `temporary_url_default_lifetime` = `env('MEDIA_TEMPORARY_URL_DEFAULT_LIFETIME', 5)` (minutes).
- Adding: `addMedia()`, `addMediaFromRequest()`, `addMultipleMediaFromRequest()`, `addMediaFromDisk()`, then `FileAdder::toMediaCollection($collection, $disk)`. Reading: `getMedia()`, `getFirstMediaUrl()`, `getFirstTemporaryUrl()`, `Media::getUrl()`, `Media::getTemporaryUrl()`. Collections: `registerMediaCollections()`, `useDisk()`, `singleFile()`, `acceptsMimeTypes()`.
- No routes or controllers.

Work items:

1. Dependency: [`spatie/laravel-medialibrary`](https://github.com/spatie/laravel-medialibrary) in `ecommerce:init` (`composer require`; `vendor:publish` of `medialibrary-migrations`) and in the package `require-dev`. Status: pending.
2. Migrations: `create_files_table.php` removed from `ecommerce-migrations` and from `ecommerce:init --uuid`. Under `--uuid`, `morphs('model')` in the published `media` migration stays numeric (`InitCommand` replaces `$table->id();` and `$table->unsignedBigInteger(` only); UUID owners need `uuidMorphs('model')`, or `Schema::morphUsingUuids()` (`Blueprint::morphs()` follows `Builder::$defaultMorphKeyType`). Status: pending.
3. Owner models: `implements HasMedia`, `use InteractsWithMedia`. Status: open.
   1. `Product`: as V1 `HasFiles`. A file on several products (V1 `nsl_200_lt.png`) is one `media` row and one stored copy per product.
   2. `Plu`: products reach media through `model_has_plus` (`HasPlu::plus()`) and `media` (`morphMany`); requires [`staudenmeir/eloquent-has-many-deep`](https://github.com/staudenmeir/eloquent-has-many-deep) `v1.22.1` (`illuminate/database` `^13.0`). In `laravel/framework` `13.43.0`, `hasManyThrough()` joins one intermediate model holding the foreign key (`plus` has none), and `through()->has()` (`PendingHasThroughRelationship::has()`) calls `getForeignKeyName()` and `getLocalKeyName()`, which `BelongsToMany` does not define.
   3. `Provider`: logos (V1 `ProviderSeeder`).
4. JSON:API: `ProductResource` `default_file`, `files` and `hasFiles`; `ProductSchema` `files`; shop `files` resource (`FileSchema`, `File` proxies, `FilePolicy`) rebased on `Spatie\MediaLibrary\MediaCollections\Models\Media`. Client contract: `attributes.default_file`, `meta.hasFiles`, `include=files` with `attributes.path`. Status: pending.
5. URLs: `asset($path)` → `getFirstMediaUrl()`, `Media::getUrl()` (disk `public`); `getFirstTemporaryUrl()`, `Media::getTemporaryUrl()` (private `s3`). Status: pending.
6. Uploads: V1 `PublicUploadController` and `S3UploadController` ported to `addMediaFromRequest()`, with routes; the owner model is identified by the request. Status: pending. V1 defects (both controllers unless stated):
   1. Rules on `files.*.attachment`; `$validated['attachment']` is read (line 64 and 65), a key the validated data does not contain. With no `files` in the request, the wildcard rules pass.
   2. `S3UploadController:68`: `File::storage_put($file)`; the `ecomm/api.bak` signature `storage_put(mixed $file, ?string $name)` has no default for `$name` (`ArgumentCountError`).
   3. `S3UploadController`: `App\JsonApi\Proxies\Models\PublicFile` and server `v1.public` are absent from `ecomm/api.bak` (`config/jsonapi.php`: `admins`, `shop`).
   4. `$model->user()->associate()`: `File` has no `user()` relation; `files` has no `user_id`.
   5. Route group `upload` has no `auth:api` middleware; `$request->user('api')` is `null` for guests.
   6. `PublicUploadController`: disk `local` (`storage/app/private`); `FileSchema` serves `asset($path)`; seeded paths are under `storage/` (`public` disk link).
7. Seeders: `FileSeeder` rows to `addMedia()` or `addMediaFromDisk()`; image files to be supplied (not in [`estuardoquan/projects`](https://github.com/estuardoquan/projects)). Pending d. Status: pending.
8. Tests: the 24 tests in Pending e, rewritten against medialibrary (Decisions). `tests/TestCase.php`: `Spatie\MediaLibrary\MediaLibraryServiceProvider` in `getPackageProviders()`, `create_media_table` in `defineDatabaseMigrations()`, `Storage::fake()` of the media disk. Status: pending.

### b. Addresses

`Address`, `HasAddreses`, `MorphAddresses` and `create_addresses_table.php` to be replaced by [`estuardoquan/laravel-geolocation`](https://github.com/estuardoquan/laravel-geolocation) (at `58c5b9b`; not required by this package). The `AddressSchema` stub, the `Address` proxies and the address policy stay in this package. Status: pending.

- `AddressSchema` stub (`zip_code`) based on `geolocation.models.address`.
- `src/JsonApi/Proxies/Admin/Address.php` and `src/JsonApi/Proxies/Shop/Address.php` declare `class Account` (Known issues 5).
- Address policy through a proxy of this package. Gate discovery candidates for `EQ\Laravel\Geolocation\Models\Address`: `EQ\Policies`, `EQ\Laravel\Policies`, `EQ\Laravel\Geolocation\Policies`, `EQ\Laravel\Geolocation\Models\Policies`, class `AddressPolicy`.
- User relation: `HasAddresses` (`model_has_addresses`); no owner relation, no counterpart of `MorphAddresses`.

laravel-geolocation decisions that apply here:

- Column `zipcode`, not `zip_code`.
- Ids are big integers. UUID ids: deferred.
- No owner relation: an address is assigned to a model only through `model_has_addresses` (`HasAddresses`).
- Address JSON:API schema stub, proxies and policy: this package.

Correspondence at `631b29e`:

- The `table_names`, `column_names`, `events_enabled` and `cache` layout of `config/ecommerce.php` is the layout of `config/geolocation.php`.
- `addresses` (`create_addresses_table.php`): owner `model_id`, `model_type` and their index, `latitude`, `longitude`, `zip_code`; no `map_id`. Shared columns: `city`, `country`, `line_1`, `line_2`, `state`, timestamps.
- `model_has_addresses`: same layout; fixed names `address_id`, `model_id`.
- `HasAddreses` (`morphToMany`; `Order`) and `HasAddresses`. `MorphAddresses` (`morphMany`; test fixture `User`): no counterpart.
- `stubs/checkout/resources/js/` keeps its own `Components/Addresses/`, `Components/ui/spinner/`, `composables/useGoogleMaps.ts`.

### c. Application user model

`ecommerce:init` does not change `App\Models\User`. Used by the package: `HasRoles`; `MorphAddresses` (with laravel-geolocation: `HasAddresses`, Pending b); `orders()`. Reference: `tests/Fixtures/App/Models/User.php`. Source: V1 `app/Models/User.php`. Status: pending.

### d. Seeders

No `database/seeders/` in the package. Status: pending.

- Admin role and user. Source: V1 `database/seeders/DatabaseSeeder.php`.
- Domain data. Source: V1 `database/seeders/`, including `data/`.
- Files: Pending a, work item 7.

### e. Non-passing tests

At `e85f1ba` (24: 23 failures, 1 error), paths relative to `tests/Feature/JsonApi/V1/`:

| Cause | Tests | Files |
|---|---|---|
| `files` relation absent; `$this->files->pluck()` on null in `stubs/jsonapi/app/JsonApi/V1/Shop/Products/ProductResource.php:29`; 500 (error in `Shop/Products/Relationships/Variants/Includes/IncludeShopProductsVariantsIndexTest.php`) | 24 | `Shop/Products/{Index,Show}ShopProductsTest.php`, `Shop/Products/Relationships/{Categories,Variants}/Includes/*`, `Shop/{Categories,Departments,Providers,Subcategories}/Relationships/Products/IndexShop*ProductsTest.php`, `Shop/OrderDetails/UpdateShopOrderDetailTest.php` |

To be written against [`spatie/laravel-medialibrary`](https://github.com/spatie/laravel-medialibrary) (Decisions, Pending a). Status: pending.

## Known issues

1. **`laravel-json-api/laravel` `v5.3.0` and `laravel/framework` `13.44`.** `laravel/framework` `13.44.0` adds `model()` and `modelOrFail()` to `FormRequest`. The declarations of `ResourceRequest::model(): ?object` and `ResourceQuery` in [`laravel-json-api/laravel`](https://github.com/laravel-json-api/laravel) `v5.3.0` are incompatible with them, and loading those classes is a fatal error. Upstream: [`laravel-json-api/laravel#333`](https://github.com/laravel-json-api/laravel/pull/333), open as of 2026-12-01; latest release `v5.3.0`. `require-dev` pins `laravel/framework` `13.43.*` (locked `v13.43.0`).
2. **No `require` section.** `laravel-json-api/laravel` and `spatie/laravel-permission` are installed by `ecommerce:init`.
3. **JSON:API exception renderer.** Registered in `tests/TestCase.php`; `ecommerce:init` does not register it in the application.
4. **`stubs/jsonapi/app/JsonApi/Fields/EncodedId.php`** contains `dd()` (`:33`).
5. **Address proxies.** `src/JsonApi/Proxies/Admin/Address.php` and `src/JsonApi/Proxies/Shop/Address.php` declare `class Account` (as V1).
6. **Shop `Role` proxy absent.** `stubs/jsonapi/app/JsonApi/V1/Shop/Roles/RoleSchema.php` uses `EQ\Laravel\Ecommerce\JsonApi\Proxies\Shop\Role`.
7. **Shop `Plu` and `ProductVariant` proxies.** No policy in `src/JsonApi/Proxies/Shop/Policies`; Gate discovery resolves the admin policies in `src/Policies`.
8. **Admin policies.** The model parameter of the 8 model policies in `src/Policies` is type-hinted `Illuminate\Database\Eloquent\Model`; the argument is not checked with `instanceof` against `config('ecommerce.models.*')` (`RolePolicy`: `config('permission.models.role')`).
9. **`create_files_table.php` `down()`** drops `files` before `model_has_files`, whose foreign key references `files`.
10. **Files.** The `File` proxies wrap `App\Models\File`, absent from the package and the fixture; the shop `ProductResource` and `ProductSchema` read `files`, a relation `Product` does not define (Pending a, e).
11. **Unused configuration.** `config/ecommerce.php` `table_names`, `column_names` and `events_enabled` are not read in `src`, `stubs`, `database` or `tests`.
12. **Products cache.** `EcommerceRegistrar::getProducts()` is not called in `src` or `stubs`; the cache is read only through `ecommerce:cache-reset`.
13. **Octane.** `registerOctaneListener()` in `src/EcommerceServiceProvider.php` is commented out; its imports `Illuminate\Contracts\Events\Dispatcher` and `Laravel\Octane\Contracts\OperationTerminated` are used only in the commented code. `laravel/octane` is in `require-dev`.
14. **`src/helpers.php`** contains only `<?php`; not listed in `composer.json` `autoload`.
15. **Checkout** ([`docs/checkout.md`](docs/checkout.md), Known issues): stock reduced at order detail creation; PLU prices read at payment; card number and CVV pass through the application; `checkout/{order}` uses the web session while orders are created with `auth:api`.
16. **V1 test defects, copied unchanged** (paths relative to `tests/Feature/JsonApi/V1/`):
    1. `Admins/Categories/UpdateCategoriesTest.php` `admin_user_can_not_update_categories_products` and `Admins/Departments/UpdateDepartmentsTest.php` `admin_user_can_not_update_departments_products` assert `products.department_id`; `products` has `category_id`, no `department_id`.
    2. `Admins/Plus/Relationships/OrderDetails/ShowPlusOrderDetailsTest.php` requests the related route `v1.admins.plus.order-details`, not `v1.admins.plus.order-details.show`.
    3. `Admins/ProductVariants/UpdateProductVariantTest.php` `admin_user_can_update_product_variants_product` asserts `assertDatabaseMissing` of the new `product_id`.
    4. `Admins/Roles/StoreShopRoleTest.php`: `Shop` in the class name, under `Admins`.
