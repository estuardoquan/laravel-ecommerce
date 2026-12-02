# Checkout

Refs as of 2026-12-01: [`estuardoquan/laravel-ecommerce`](https://github.com/estuardoquan/laravel-ecommerce) `3999836` (checkout at `2f79629`, admin policies at `3999836`). Tests listed here are added on top of `3999836`.

## Context

- Checkout for orders created through the shop JSON:API server: address, card, payment, 3-D Secure.
- Source: V1 `ecomm/api.bak/app/Http/Controllers/Orders/CheckoutController.php` and `resources/ts/views/checkout/` in [`estuardoquan/projects`](https://github.com/estuardoquan/projects) `11dc34d`.
- Front end: Inertia, Vue, TypeScript and shadcn-vue as installed by [`estuardoquan/laravel-auth`](https://github.com/estuardoquan/laravel-auth) `laravel-auth:install vue --typescript`, run before `ecommerce:init`.
- Payment gateways: `fake` (default) and `n1co`. The n1co credentials used by V1 are not valid as of 2026-12-01.

## Install

`ecommerce:init` copies `stubs/checkout/` to the application (existing files are skipped), appends `require __DIR__.'/checkout.php';` to the end of `routes/web.php`, and adds `@googlemaps/js-api-loader` `^2.1.3`, `@types/google.maps` `^3.67.0` and `vue3-google-map` `^0.27.2` to `devDependencies` in `package.json` (versions already present are kept).

```bash
npm install
```

```bash
npm run build
```

## Configuration

`config/ecommerce.php`, key `checkout`:

| Key | Environment variable | Default |
|---|---|---|
| `gateway` | `ECOMMERCE_PAYMENT_GATEWAY` | `fake` |
| `currency` | `ECOMMERCE_CURRENCY` | `GTQ` |
| `return_url` | `ECOMMERCE_CHECKOUT_RETURN_URL` | `null`; `{order}` is replaced with the order key |
| `gateways.fake.class` | — | `EQ\LaravelEcommerce\Payments\Gateways\FakeGateway` |
| `gateways.fake.country_code` | — | `null` |
| `gateways.n1co.class` | — | `EQ\LaravelEcommerce\Payments\Gateways\N1coGateway` |
| `gateways.n1co.url` | `N1CO_API_URL` | — |
| `gateways.n1co.client_id` | `N1CO_CLIENT_ID` | — |
| `gateways.n1co.client_secret` | `N1CO_CLIENT_SECRET` | — |
| `gateways.n1co.timeout` | — | `30` |

Front end (`.env`, read by Vite):

| Variable | Use |
|---|---|
| `VITE_GOOGLE_API_KEY` | Map search on the address step; without it the address step shows the form only |
| `VITE_GOOGLE_MAP_ID` | Map ID for advanced markers; default `DEMO_MAP_ID` |

## Routes

`routes/checkout.php`, middleware `web` (from `routes/web.php`) and `auth`:

| Method | URI | Name | Action | Throttle |
|---|---|---|---|---|
| GET | `checkout/{order}` | `checkout.show` | `CheckoutController@show` | — |
| POST | `checkout/{order}/address` | `checkout.address.store` | `AddressController@store` | — |
| PATCH | `checkout/{order}/address` | `checkout.address.update` | `AddressController@update` | — |
| PATCH | `checkout/{order}/payment` | `checkout.payment.update` | `PaymentMethodController@update` | `10,1` |
| PATCH | `checkout/{order}/approve` | `checkout.approve` | `CheckoutController@approve` | `10,1` |
| GET | `checkout/{order}/authentication` | `checkout.fake-authentication` | `FakeAuthenticationController` | — (registered only when `checkout.gateway` is `fake`) |

V1 route names: `checkout.render` → `checkout.show`; the other names and URIs are unchanged.

## Fake gateway cards

Numbers must pass the Luhn check.

| Card number | Result |
|---|---|
| ending in `0002`, e.g. `4000 0000 0000 0002` | charge declined |
| ending in `3220`, e.g. `4000 0000 0000 3220` | 3-D Secure challenge at `checkout.fake-authentication`; succeeds with the `fake_auth_…` id it posts |
| any other, e.g. `4242 4242 4242 4242` | charge succeeds |

`FakeGateway` throws when `APP_ENV` is `production`.

## Files

Paths are relative to the package root.

### Configuration and database

#### `config/ecommerce.php` (changed)

Adds `checkout`. V1 read `N1CO_*` with `env()` in the controller, which returns `null` once the configuration is cached.

Tests: `tests/Unit/Payments/PaymentGatewayBindingTest.php` — `checkout_config_defaults`.

#### `database/migrations/create_orders_table.php` (changed)

Adds `status` (string, default `pending`, indexed), `payment_reference` (nullable string) and `paid_at` (nullable timestamp). V1 had no order state; `payment_method` being set was the only sign of payment.

Tests: `tests/Unit/Database/MigrationsTest.php` — `orders_table_has_checkout_columns`, `orders_status_defaults_to_pending`.

#### `database/migrations/create_addresses_table.php` (changed)

`down()` drops `model_has_addresses` before `addresses`. Before: `addresses` first, then `mode_has_addresses` (table name typo).

Tests: `tests/Unit/Database/MigrationsTest.php` — `addresses_down_drops_both_tables`.

### Models and support

#### `src/Enums/OrderStatus.php` (added)

`pending`, `paid`; cast of `orders.status`.

Tests: `tests/Unit/Models/OrderTest.php` — `new_orders_are_pending`, `paid_orders_cast_status_and_paid_at`.

#### `src/Support/Money.php` (added)

Decimal amount ↔ integer cents. Totals are summed in cents; V1 summed `float` prices.

Tests: `tests/Unit/Support/MoneyTest.php` — `converts_amounts_to_integer_cents`, `formats_cents_with_two_decimal_places`, `format_uses_no_thousands_separator`.

#### `src/Models/Order.php` (changed)

- `HasAddreses` (`addresses()` through `model_has_addresses`); V1 code and `Admins/Orders/IndexOrdersTest.php` call it.
- `status` default and cast, `paid_at` cast, `isPaid()`.
- `totalInCents()` and `total()`: sum of `OrderDetail::totalInCents()`. V1 `total()` added PLU prices once per detail, without quantity or multiplier, while the V1 checkout page and the V1 client showed `price × quantity × multiplier`.
- `serializeDate()` (relative dates, e.g. "3 minutes ago") removed.
- `#[UsePolicy(OrderPolicy::class)]` (at `3999836`).

Tests:
- `tests/Unit/Models/OrderTest.php` — `new_orders_are_pending`, `paid_orders_cast_status_and_paid_at`, `total_is_quantity_times_multiplier_times_plu_prices`, `total_avoids_float_rounding`, `order_without_details_totals_zero`, `addresses_are_attached_through_model_has_addresses`, `serialized_dates_are_not_relative`.
- `tests/Feature/JsonApi/V1/Admins/Orders/IndexOrdersTest.php` (existing, 3 tests; failed in `setUp()` at `b3dac29` on `Order::addresses()`).

#### `src/Models/OrderDetail.php` (changed)

`units()` (quantity × product multiplier), `unitPriceInCents()` (sum of PLU prices), `totalInCents()`. Same formula as the V1 client (`quantity * multiplier * plus_price`).

Tests: `tests/Unit/Models/OrderDetailTest.php` — `units_are_quantity_times_product_multiplier`, `unit_price_is_the_sum_of_plu_prices`, `total_is_unit_price_times_units`.

#### `src/Models/{Category,Department,OrderDetail,Order,Plu,Product,ProductVariant,Role}.php` (changed at `3999836`)

`#[UsePolicy(…Policy::class)]`. `ecommerce:init --uuid` copies the models to `App\Models`; Gate policy discovery for `App\Models\X` looks in `App\Policies` and `App\Models\Policies`, so the attribute carries the package policy to the copies.

Tests: `tests/Unit/Policies/AdminPolicyResolutionTest.php` — `model_declares_its_admin_policy`, `gate_resolves_the_admin_policy`.

### Payments

#### `src/Contracts/PaymentGateway.php` (added)

`createPaymentMethod(Card, array $customer): PaymentMethod`, `charge(Charge): ChargeResult`. V1 called n1co inline in the controller.

Tests: implemented by both gateways and `tests/Fixtures/Payments/RecordingGateway.php`; see the gateway tests.

#### `src/Payments/Card.php` (added)

Card entered by the customer. `number` and `cvv` are `#[\SensitiveParameter]`; `__debugInfo()` shows the masked number only; `masked()` keeps the last four digits.

Tests: `tests/Unit/Payments/CardTest.php` — `masked_number_shows_only_the_last_four_digits`, `expiration_is_formatted_as_month_and_four_digit_year`, `debug_output_hides_the_number_and_cvv`, `number_and_cvv_are_sensitive_parameters`.

#### `src/Payments/PaymentMethod.php` (added)

Gateway reference plus the details shown to the customer. `details()` excludes the gateway reference; it is the array stored on `orders.payment_method` and sent to the page.

Tests: `tests/Unit/Payments/PaymentMethodTest.php` — `to_array_and_from_array_round_trip`, `details_exclude_the_gateway_reference`, `optional_details_default_to_null`.

#### `src/Payments/Charge.php`, `src/Payments/ChargeResult.php`, `src/Payments/ChargeStatus.php` (added)

Charge request (order key, amount as a decimal string, currency, description, payment method, billing state and ZIP code, 3-D Secure id) and result (`succeeded` with reference, `authentication_required` with URL, `failed` with message).

Tests:
- `tests/Unit/Payments/ChargeResultTest.php` — `succeeded_keeps_the_gateway_reference`, `authentication_required_keeps_the_challenge_url`, `failed_keeps_the_message`.
- `tests/Feature/Checkout/ApproveCheckoutTest.php` — `charges_the_server_computed_total_and_the_order_address`.

#### `src/Payments/PaymentException.php` (added)

Gateway error with a message for the customer and an optional form field.

Tests: `tests/Unit/Payments/PaymentExceptionTest.php` — `keeps_message_field_and_previous_exception`, `field_defaults_to_null`.

#### `src/Payments/Gateways/FakeGateway.php` (added)

Gateway without a payment service; behaviour by card number (see Fake gateway cards). Stand-in while the n1co credentials are not valid.

Tests: `tests/Unit/Payments/Gateways/FakeGatewayTest.php` — `creates_a_masked_payment_method`, `detects_mastercard_and_amex`, `country_code_comes_from_config`, `rejects_numbers_that_fail_the_luhn_check`, `charges_succeed_for_other_cards`, `cards_ending_in_0002_are_declined`, `cards_ending_in_3220_require_authentication`, `cards_ending_in_3220_succeed_with_a_fake_authentication_id`, `cards_ending_in_3220_fail_with_another_authentication_id`, `rejects_payment_methods_from_other_gateways`, `refuses_to_run_in_production`.

#### `src/Payments/Gateways/N1coGateway.php` (added)

V1 n1co calls: `POST /token`, `POST /paymentmethods` (`singleUse: true`), `POST /charges`; `zipCode` defaults to `00000` and `phoneNumber` is `000`, as in V1. Errors become `PaymentException`; V1 indexed a `null` token response and used an undefined `$response` after a failed charge request.

Tests: `tests/Unit/Payments/Gateways/N1coGatewayTest.php` (`Http::fake`) — `requires_url_client_id_and_client_secret`, `requests_a_token_with_the_client_credentials`, `rejected_credentials_throw`, `unreachable_service_throws`, `creates_a_single_use_payment_method`, `payment_method_errors_use_the_service_message`, `payment_method_errors_fall_back_to_the_first_listed_error`, `charges_send_the_order_billing_info_and_card`, `missing_zip_code_is_sent_as_00000`, `authentication_required_returns_the_challenge_url`, `authentication_required_without_url_fails`, `other_statuses_fail_with_the_service_message`, `other_statuses_without_message_fail_with_the_default_message`.

### Checkout state

#### `src/Checkout/CheckoutSession.php` (added)

Session keys per order under `ecommerce.checkout.{order}`: `payment_method` (gateway reference and masked details) and `authentication` (3-D Secure URL, flashed for the next request). V1 used `selected_address`, `payment_method` and `auth3ds` shared by all orders, and never removed `auth3ds`.

Tests: `tests/Unit/Checkout/CheckoutSessionTest.php` — `payment_method_is_stored_per_order`, `forget_payment_method_keeps_other_orders`, `forget_clears_everything_for_the_order`, `authentication_lasts_for_the_next_request_only`, `authentication_is_null_when_absent_or_malformed`.

#### `src/Checkout/CheckoutPresenter.php` (added)

Props for `Checkout/Show`: order with line `units`, `unit_price`, `total` and order `total` computed on the server, ISO 8601 dates; address fields. V1 sent the models and the page computed line amounts.

Tests: `tests/Unit/Checkout/CheckoutPresenterTest.php` — `presents_the_order_with_server_computed_totals`, `dates_are_iso_8601`, `presents_only_the_address_fields`.

### HTTP

#### `src/Http/Requests/Checkout/CheckoutRequest.php` (added)

Resolves `{order}` with `config('ecommerce.models.order')` and authorizes the order's owner. Base of every checkout request. V1 checked the owner on the page only.

Tests: `other_users_are_forbidden` in `ShowCheckoutTest`, `StoreCheckoutAddressTest`, `SelectCheckoutAddressTest`, `UpdateCheckoutPaymentMethodTest`, `ApproveCheckoutTest`, `FakeAuthenticationTest`; `ShowCheckoutTest` — `missing_orders_are_not_found`.

#### `src/Http/Requests/Checkout/StoreAddressRequest.php` (added)

`line_1`, `city`, `state`, `country` required; `line_2` nullable; `zip_code` nullable, max 20. V1 sent `postcode`, had no rule for it, and read `zip_code`.

Tests: `tests/Feature/Checkout/StoreCheckoutAddressTest.php` — `line_2_and_zip_code_are_optional`, `required_fields_are_validated`, `zip_code_is_limited_to_20_characters`.

#### `src/Http/Requests/Checkout/SelectAddressRequest.php` (added)

`address_id` must belong to the current user (`model_type`, `model_id`). V1 used `Address::find()` on any id.

Tests: `tests/Feature/Checkout/SelectCheckoutAddressTest.php` — `another_users_address_is_rejected`, `address_id_is_required_and_must_exist`.

#### `src/Http/Requests/Checkout/UpdatePaymentMethodRequest.php` (added)

`card_holder`; `card_number` 12–19 digits (spaces and dashes removed first); `expiration_month` 1–12; `expiration_year` current year to +20; `cvv` 3–4 digits; card not expired (end of the expiration month). `card()` builds the `Card` from validated fields only; V1 forwarded `$request->all()`.

Tests: `tests/Feature/Checkout/UpdateCheckoutPaymentMethodTest.php` — `card_fields_are_validated` (10 cases), `cards_expiring_this_month_are_accepted`, `cards_that_expired_last_month_are_rejected`, `sends_validated_card_fields_and_the_customer_to_the_gateway`.

#### `src/Http/Requests/Checkout/ApproveRequest.php` (added)

`authentication_id` nullable string, max 255.

Tests: `tests/Feature/Checkout/ApproveCheckoutTest.php` — `authentication_id_is_limited_to_255_characters`.

#### `src/Http/Controllers/Checkout/Concerns/ValidatesOrderState.php` (added)

`ensurePending()` (order not paid), `ensurePayable()` (not paid, total above zero), `PaymentException` → validation error on its field or `payment`.

Tests: `paid_orders_are_rejected` in `StoreCheckoutAddressTest`, `SelectCheckoutAddressTest`, `UpdateCheckoutPaymentMethodTest`; `ApproveCheckoutTest` — `paid_orders_are_not_charged_again`, `orders_without_items_are_not_charged`; `UpdateCheckoutPaymentMethodTest` — `gateway_field_errors_are_reported_on_the_field`, `other_gateway_errors_are_reported_on_payment`.

#### `src/Http/Controllers/Checkout/CheckoutController.php` (added)

- `show()`: renders `Checkout/Show`; addresses queried by owner (`whereMorphedTo('addressable', $user)`), so `App\Models\User` needs no address relation; no gateway token in the props (V1 sent the n1co access token as `token` and requested a new one on every page load).
- `approve()`: checks payable state, payment method and address; one charge per order at a time (`Cache::lock`, status checked again inside the lock); on success sets `status`, `paid_at`, `payment_method` (details only), `payment_reference` and clears the order's session; on `authentication_required` flashes the URL; on failure removes the single-use payment method and returns the message. Redirects to `return_url` or `checkout.show`; V1 redirected to `/orders`, which neither package defines.

Tests:
- `tests/Feature/Checkout/ShowCheckoutTest.php` — `guests_are_rejected`, `other_users_are_forbidden`, `missing_orders_are_not_found`, `owner_sees_the_checkout_page`, `lists_only_the_users_addresses`, `marks_the_address_attached_to_the_order`, `shows_the_session_payment_method_without_the_gateway_reference`, `payment_method_of_another_order_is_not_shown`, `return_url_has_the_order_key`, `paid_orders_show_the_paid_state`.
- `tests/Feature/Checkout/ApproveCheckoutTest.php` — `pays_the_order_with_the_fake_gateway`, `charges_the_server_computed_total_and_the_order_address`, `redirects_to_the_return_url_when_configured`, `inertia_requests_get_an_external_location_for_the_return_url`, `declined_cards_report_the_error_and_drop_the_payment_method`, `authentication_required_flashes_the_challenge_url`, `challenge_url_is_shown_on_the_next_page_only`, `pays_after_fake_authentication`, `payment_method_is_required`, `address_is_required`, `paid_orders_are_not_charged_again`, `orders_without_items_are_not_charged`, `a_payment_in_progress_blocks_another`, `the_lock_is_released_after_a_gateway_error`, `other_users_are_forbidden`.

#### `src/Http/Controllers/Checkout/AddressController.php` (added)

- `store()`: saves the address to the user's address book (`addressable` = user) and attaches it to the order (`sync`). V1 kept the unsaved address model in the session until payment.
- `update()`: attaches one of the user's saved addresses to the order.

Tests:
- `tests/Feature/Checkout/StoreCheckoutAddressTest.php` — `saves_the_address_to_the_users_address_book_and_the_order`, `replaces_the_address_already_on_the_order`, `other_users_are_forbidden`, `paid_orders_are_rejected`.
- `tests/Feature/Checkout/SelectCheckoutAddressTest.php` — `owner_can_use_a_saved_address`, `selecting_again_replaces_the_previous_address`, `other_users_are_forbidden`, `paid_orders_are_rejected`.

#### `src/Http/Controllers/Checkout/PaymentMethodController.php` (added)

Registers the card with the gateway and keeps the returned `PaymentMethod` in the session for the order. Card number and CVV are not stored.

Tests: `tests/Feature/Checkout/UpdateCheckoutPaymentMethodTest.php` — `stores_a_masked_payment_method_for_the_order`, `sends_validated_card_fields_and_the_customer_to_the_gateway`, `other_users_are_forbidden`, `paid_orders_are_rejected`, `is_rate_limited_to_10_requests_per_minute`.

#### `src/Http/Controllers/Checkout/FakeAuthenticationController.php`, `resources/views/checkout/fake-authentication.blade.php` (added)

3-D Secure page of the fake gateway, shown in the checkout iframe. Posts `{"Status": "SUCCESS" | "FAILED", "AuthenticationId": "fake_auth_…"}` to the parent window with the application origin, the message format V1 read from the n1co page.

Tests: `tests/Feature/Checkout/FakeAuthenticationTest.php` — `owner_sees_the_fake_challenge_page`, `other_users_are_forbidden`, `guests_are_rejected`, `route_is_not_registered_for_other_gateways`.

#### `src/Http/Controllers/Orders/CheckoutController.php` (removed)

V1 copy; replaced by the controllers above.

### Service provider and install

#### `src/EcommerceServiceProvider.php` (changed)

- Binds `PaymentGateway` to `checkout.gateways.{checkout.gateway}.class`, constructed with that gateway's config.
- Loads views from `resources/views` as `ecommerce::`.
- Adds `card_number` and `cvv` to the exception handler's `dontFlash`; a failed validation otherwise flashes them to the session as old input.

Tests:
- `tests/Unit/Payments/PaymentGatewayBindingTest.php` — `resolves_the_fake_gateway_by_default`, `resolves_the_configured_gateway`, `resolves_a_custom_gateway_class_with_its_config`, `passes_the_gateway_config_to_the_gateway`, `unknown_gateways_throw`.
- `tests/Feature/Checkout/FakeAuthenticationTest.php` — `owner_sees_the_fake_challenge_page` (view).
- `tests/Feature/Checkout/UpdateCheckoutPaymentMethodTest.php` — `card_number_and_cvv_are_not_flashed_to_the_session`.

#### `src/Commands/InitCommand.php` (changed)

`installCheckout()`: `copyStubs()` of `stubs/checkout`, `require __DIR__.'/checkout.php';` appended to `routes/web.php` once, `addNodePackages()`, warning when `components.json` is absent. `copyStubs()` is shared with `installJsonApi()`.

Tests: `tests/Feature/Commands/InitCommandInstallCheckoutTest.php` (through `tests/Fixtures/Commands/InstallCheckoutCommand.php`) — `copies_every_checkout_stub`, `requires_the_checkout_routes_once_at_the_end_of_web_php`, `existing_files_are_kept`, `adds_missing_node_packages_and_keeps_existing_versions`, `warns_when_components_json_is_missing`, `warns_when_web_php_is_missing`. `installJsonApi()`: no test.

#### `stubs/checkout/routes/checkout.php` (added)

Routes table above.

Tests: `tests/Feature/Checkout/CheckoutRoutesTest.php` — `route_is_registered` (6 routes: method, URI, action, `web`, `auth`, `throttle:10,1`); `tests/Feature/Checkout/FakeAuthenticationTest.php` — `route_is_not_registered_for_other_gateways`.

### Observers and policies

#### `src/Observers/*.php` (changed)

Model parameters typed `Illuminate\Database\Eloquent\Model`; under `--uuid` the JSON:API servers observe the `App\Models` copies. `OrderDetailObserver::creating()` reduces PLU stock by `units()` (quantity × multiplier; V1: quantity) and resolves the PLU class from `config('ecommerce.models.plu')`.

Tests:
- `tests/Unit/Observers/OrderDetailObserverTest.php` — `stock_is_reduced_by_quantity_times_multiplier`, `stock_is_reduced_by_quantity_when_multiplier_is_one`, `observers_accept_any_eloquent_model`.
- `tests/Feature/JsonApi/V1/Shop/OrderDetails/StoreShopOrderDetailsTest.php` (existing; multiplier 1).

#### `src/Policies/{Category,Department,OrderDetail,Order,Plu,Product,ProductVariant,Role}Policy.php` (changed at `3999836`)

Model parameters typed `Illuminate\Database\Eloquent\Model`.

Tests: `tests/Unit/Policies/AdminPolicyResolutionTest.php` — `model_parameters_accept_any_eloquent_model`.

### Front-end stubs

Copied by `ecommerce:init` to the application under `resources/js/`.

| Stub | Added for |
|---|---|
| `Pages/Checkout/Show.vue` | Page `Checkout/Show` (laravel-auth page naming; V1 `checkout/CheckoutView`); stepper, paid state; URLs from Ziggy `route()` |
| `Components/Checkout/CheckoutStepper.vue` | Steps address → payment → checkout; a step opens once the previous data exists |
| `Components/Checkout/CheckoutPayment.vue` | Card form; month and year checks use 1-based months (V1 compared with 0-based `getMonth()`); 12–19 digits; CVV as password input |
| `Components/Checkout/PaymentPreview.vue` | Card preview; CVV not shown |
| `Components/Checkout/CheckoutSummary.vue` | Address, card, server-computed lines and total, pay button, errors `order`, `address`, `payment` |
| `Components/Checkout/AuthenticationFrame.vue` | 3-D Secure iframe; listener kept until a message from the challenge page origin arrives, JSON parsed with error handling, removed on unmount (V1: `{ once: true }` removed it on the first message from any origin) |
| `Components/Checkout/CheckoutComplete.vue` | Paid order view; link to `return_url` or `dashboard` |
| `Components/Addresses/AddressContainer.vue`, `AddressList.vue`, `AddressForm.vue`, `AddressTabs.vue` | Saved addresses, new address form (`zip_code`) |
| `Components/Addresses/AddressMap.vue`, `AddressSearch.vue`, `AddressSearchList.vue` | Google Maps search; Places API (New) address components mapped by type (V1 depended on component order) |
| `composables/useGoogleMaps.ts` | `@googlemaps/js-api-loader` 2.x `setOptions()` and `importLibrary()` (the `Loader` class used by V1 is deprecated in 2.x) |
| `lib/checkout.ts` | Currency (`ecommerce.checkout.currency`), date and card number formatting |
| `types/checkout.ts` | Page prop and component types |
| `Components/ui/select/*`, `Components/ui/stepper/*`, `Components/ui/spinner/*` | shadcn-vue `new-york-v4` components from [`unovue/shadcn-vue`](https://github.com/unovue/shadcn-vue) `v2.9.0` not shipped by laravel-auth (laravel-auth ships `button`, `card`, `field`, `input`, `label`, `separator`); imports `cn` from `cn` and icons from `@lucide/vue`, as the laravel-auth components |

Changes against V1 for the shadcn-vue stack of laravel-auth: import paths `@/ts/components/ui` → `@/Components/ui`; `lucide-vue-next` → `@lucide/vue`; Breeze `InputError`/`Label` → shadcn-vue `Field`, `FieldLabel`, `FieldError`; Tailwind 4 `bg-gradient-to-r` → `bg-linear-to-r`; V1 `no-scrollbar` utility (absent from the laravel-auth `app.css`) → scoped style; V1 `Loading.vue` → `Spinner`; V1 `useAppearance` (absent from laravel-auth) → map `color-scheme="FOLLOW_SYSTEM"`; Inertia 3 `preserveState: 'errors'`.

Tests:
- `tests/Feature/Commands/InitCommandInstallCheckoutTest.php` — `copies_every_checkout_stub`.
- `tests/Feature/Checkout/ShowCheckoutTest.php` — `owner_sees_the_checkout_page`: `component('Checkout/Show')` checks `stubs/checkout/resources/js/Pages/Checkout/Show.vue` exists (`inertia.pages.paths` in `tests/CheckoutTestCase.php`).
- No component tests; the package has no JavaScript test runner.
- Build check 2026-12-01: `vue-tsc --noEmit` and `vite build` with the stubs on a copy of the laravel-auth `stubs/inertia-vue-ts` tree, `typescript` `^5.6.3`, `@inertiajs/vue3` `3.11.0`, `reka-ui` `2.12.0`: passed.

### Test support

| File | Use |
|---|---|
| `tests/CheckoutTestCase.php` | `TestCase` plus Inertia service provider, root view, `inertia.pages.paths` = `stubs/checkout/resources/js/Pages`, checkout routes under `web`; helpers `orderFor()`, `addressFor()`, `paymentMethodSession()`, `readyToPay()` |
| `tests/Fixtures/resources/views/app.blade.php` | Inertia root view (`@inertia`) |
| `tests/Fixtures/Payments/RecordingGateway.php` | `PaymentGateway` double: records card and charge calls, returns a preset result or throws |
| `tests/Fixtures/Commands/InstallCheckoutCommand.php` | Runs `InitCommand::installCheckout()` only, without Composer or `vendor:publish` |

## Running the tests

From the package checkout, inside `estuardoquan/phpfpm:alpine` (see the setup document):

```bash
vendor/bin/phpunit tests/Unit tests/Feature/Checkout tests/Feature/Commands
```

Status: written at `3999836`, not run (Composer packages were not installable in the session that wrote them).

## Known issues

- Stock is reduced in `OrderDetailObserver::creating()`, when the order detail is created through JSON:API, not at payment; it is not restored for orders that are never paid. `StoreShopOrderDetailsTest` asserts the reduction at creation.
- PLU prices are read at payment time; `order_details` stores no price.
- Card number and CVV pass through the application (`checkout.payment.update` → gateway `paymentmethods`), as in V1.
- `checkout/{order}` uses the web session (`auth`). Orders are created by the PWA client with an OAuth token (`auth:api`); a request without a web session is unauthenticated, and a web session of another user gets 403.
- Admin policies: the model argument is not checked with `instanceof` against `config('ecommerce.models.*')` (`RolePolicy`: `config('permission.models.role')`). Status: pending.
