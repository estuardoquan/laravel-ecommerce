<?php

namespace EQ\Laravel\Ecommerce;

use EQ\Laravel\Ecommerce\Commands\CacheResetCommand;
use EQ\Laravel\Ecommerce\Commands\InitCommand;
use EQ\Laravel\Ecommerce\Contracts\PaymentGateway;
use EQ\Laravel\Ecommerce\Contracts\Plu as PluContract;
use EQ\Laravel\Ecommerce\Contracts\Product as ProductContract;
use EQ\Laravel\Ecommerce\Contracts\ProductVariant as ProductVariantContract;
use Illuminate\Contracts\Debug\ExceptionHandler;
use Illuminate\Contracts\Events\Dispatcher;
use Illuminate\Filesystem\Filesystem;
use Illuminate\Support\Collection;
use Illuminate\Support\ServiceProvider;
use InvalidArgumentException;
use Laravel\Octane\Contracts\OperationTerminated;

class EcommerceServiceProvider extends ServiceProvider
{
    public function register()
    {
        $this->mergeConfigFrom(
            __DIR__ . '/../config/ecommerce.php',
            'ecommerce'
        );

        // Container bindings belong in register(), not boot():
        // anything resolving the registrar during another provider's
        // register() phase must already get the singleton.
        $this->app->singleton(EcommerceRegistrar::class);

        $this->registerPaymentGateway();
    }

    public function boot()
    {
        $this->offerPublishing();

        $this->registerCommands();

        $this->registerModelBindings();

        $this->loadViewsFrom(__DIR__ . '/../resources/views', 'ecommerce');

        $this->keepCardDataOutOfSession();

        // $this->registerOctaneListener();
    }

    protected function offerPublishing(): void
    {
        if (! $this->app->runningInConsole()) {
            return;
        }

        if (! function_exists('config_path')) {
            // function not available and 'publish' not relevant in Lumen
            return;
        }

        $this->publishes([
            __DIR__ . '/../config/ecommerce.php' => config_path('ecommerce.php'),
        ], 'ecommerce-config');

        $migrations = [
            'create_addresses_table.php',
            'create_providers_table.php',
            'create_departments_table.php',
            'create_products_table.php',
            'create_files_table.php',
            'create_orders_table.php',
            'create_order_details_table.php',
        ];

        $this->publishes(Collection::make($migrations)->mapWithKeys(fn($migration, $index) => [
            __DIR__ . '/../database/migrations/' . $migration => $this->getMigrationFileName($migration, $index),
        ])->all(), 'ecommerce-migrations');
    }

    protected function registerCommands(): void
    {
        if (! $this->app->runningInConsole()) {
            return;
        }

        $this->commands([
            CacheResetCommand::class,
            InitCommand::class,
        ]);
    }

    protected function registerModelBindings(): void
    {
        $this->app->bind(
            PluContract::class,
            fn($app) => $app->make($app->config['ecommerce.models.plu'])
        );

        $this->app->bind(
            ProductContract::class,
            fn($app) => $app->make($app->config['ecommerce.models.product'])
        );

        $this->app->bind(
            ProductVariantContract::class,
            fn($app) => $app->make($app->config['ecommerce.models.product_variant'])
        );
    }

    protected function registerPaymentGateway(): void
    {
        $this->app->bind(PaymentGateway::class, function ($app) {
            $name = $app['config']->get('ecommerce.checkout.gateway');
            $config = $app['config']->get("ecommerce.checkout.gateways.{$name}");

            if (! is_array($config) || empty($config['class'])) {
                throw new InvalidArgumentException("Payment gateway [{$name}] is not configured in ecommerce.checkout.gateways.");
            }

            return $app->make($config['class'], ['config' => $config]);
        });
    }

    /**
     * A failed validation flashes the request input to the session; the card
     * number and CVV must not be part of it.
     */
    protected function keepCardDataOutOfSession(): void
    {
        $this->callAfterResolving(ExceptionHandler::class, function ($handler) {
            if (method_exists($handler, 'dontFlash')) {
                $handler->dontFlash(['card_number', 'cvv']);
            }
        });
    }

    /**
     * On Octane/Swoole the registrar singleton outlives the request, so its
     * in-memory $products collection would otherwise go stale: a flush from
     * another worker (or another server) clears the shared cache store, but
     * this worker would keep serving its hydrated copy forever.
     * Clearing the collection after each operation forces the next request
     * to re-read the cache store (cheap on a hit — no DB involved).
     */
    // protected function registerOctaneListener(): void
    // {
    //     if ($this->app->runningInConsole() || ! $this->app['config']->get('octane.listeners')) {
    //         return;
    //     }

    //     if (! $this->app['config']->get('ecommerce.cache.register_octane_reset_listener')) {
    //         return;
    //     }

    //     $this->app[Dispatcher::class]->listen(function (OperationTerminated $event) {
    //         $event->sandbox()->make(EcommerceRegistrar::class)->clearProductsCollection();
    //     });
    // }

    /**
     * Returns existing migration file if found, else uses the current timestamp.
     */
    protected function getMigrationFileName(string $migrationFileName, int $offset = 0): string
    {
        $timestamp = date('Y_m_d_His', time() + $offset);

        $filesystem = $this->app->make(Filesystem::class);

        return Collection::make([$this->app->databasePath() . DIRECTORY_SEPARATOR . 'migrations' . DIRECTORY_SEPARATOR])
            ->flatMap(fn($path) => $filesystem->glob($path . '*_' . $migrationFileName))
            ->push($this->app->databasePath() . "/migrations/{$timestamp}_{$migrationFileName}")
            ->first();
    }
}
