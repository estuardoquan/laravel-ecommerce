<?php

namespace EQ\Laravel\Ecommerce\Commands;

use Illuminate\Console\Command;
use Illuminate\Filesystem\Filesystem;
use Symfony\Component\Process\Process;

class InitCommand extends Command
{
    protected $signature = 'ecommerce:init
                            {--uuid : Copy the models to app/Models with HasUuids and use UUID keys in the published migrations}
                            {--composer=global : Absolute path to the Composer binary which should be used to install packages}';

    protected $description = 'Install spatie/laravel-permission and laravel-json-api/laravel, and publish the ecommerce, permission, JSON:API and checkout files';

    public function handle(): int
    {
        $packages = array_filter([
            'spatie/laravel-permission' => '^8.5',
            'laravel-json-api/laravel' => '^5.3',
        ], fn($version, $package) => ! $this->hasComposerPackage($package), ARRAY_FILTER_USE_BOTH);

        $packages = array_map(fn($package, $version) => "{$package}:{$version}", array_keys($packages), $packages);

        if (! empty($packages) && ! $this->requireComposerPackages($packages)) {
            $this->components->error(implode(', ', $packages) . ' could not be installed.');

            return self::FAILURE;
        }

        // A package required in this process is not registered until the next one.
        foreach (['ecommerce-config', 'ecommerce-migrations', 'permission-config', 'permission-migrations'] as $tag) {
            if (! $this->runArtisan(['vendor:publish', '--tag=' . $tag])) {
                $this->components->error("vendor:publish --tag={$tag} failed.");

                return self::FAILURE;
            }
        }

        $this->installJsonApi();

        $this->installCheckout();

        if ($this->option('uuid')) {
            if (! $this->configureUuid()) {
                return self::FAILURE;
            }
        } else {
            $this->configurePermissionModels('EQ\Laravel\Ecommerce\Models');
        }

        $this->components->info('Ecommerce initialized. Run npm install and npm run build for the checkout pages.');

        return self::SUCCESS;
    }

    protected function configureUuid(): bool
    {
        $ecommerce = array_merge(
            glob(database_path('migrations/*_create_addresses_table.php')),
            glob(database_path('migrations/*_create_providers_table.php')),
            glob(database_path('migrations/*_create_departments_table.php')),
            glob(database_path('migrations/*_create_products_table.php')),
            glob(database_path('migrations/*_create_files_table.php')),
            glob(database_path('migrations/*_create_orders_table.php')),
            glob(database_path('migrations/*_create_order_details_table.php')),
        );

        $permission = glob(database_path('migrations/*_create_permission_tables.php'));

        if (empty($ecommerce) || empty($permission) || ! file_exists(config_path('permission.php')) || ! file_exists(config_path('ecommerce.php'))) {
            $this->components->error('The published migrations, config/permission.php or config/ecommerce.php were not found.');

            return false;
        }

        foreach ($ecommerce as $migration) {
            $this->replaceInFile('$table->id();', "\$table->uuid('id')->primary();", $migration);
            $this->replaceInFile('$table->unsignedBigInteger(', '$table->uuid(', $migration);
        }

        foreach ($permission as $migration) {
            $this->replaceInFile('$table->id(); // permission id', "\$table->uuid('id')->primary(); // permission id", $migration);
            $this->replaceInFile('$table->id(); // role id', "\$table->uuid('id')->primary(); // role id", $migration);
            $this->replaceInFile('$table->unsignedBigInteger($pivotPermission);', '$table->uuid($pivotPermission);', $migration);
            $this->replaceInFile('$table->unsignedBigInteger($pivotRole);', '$table->uuid($pivotRole);', $migration);
            $this->replaceInFile("\$table->unsignedBigInteger(\$columnNames['model_morph_key']);", "\$table->uuid(\$columnNames['model_morph_key']);", $migration);
        }

        (new Filesystem)->ensureDirectoryExists(app_path('Models'));

        foreach (glob(__DIR__ . '/../Models/*.php') as $source) {
            $target = app_path('Models/' . basename($source));

            if (file_exists($target)) {
                $this->components->warn('app/Models/' . basename($source) . ' already exists; skipped.');

                continue;
            }

            copy($source, $target);

            $this->replaceInFile('namespace EQ\Laravel\Ecommerce\Models;', 'namespace App\Models;', $target);

            $this->addHasUuids($target);
        }

        $this->configurePermissionModels('App\Models');

        $this->replaceInFile('\EQ\Laravel\Ecommerce\Models\\', '\App\Models\\', config_path('ecommerce.php'));

        foreach ($this->filesIn(app_path('JsonApi')) as $file) {
            $this->replaceInFile("ID::make('id'),", "ID::make('id')->uuid(),", $file);
            $this->replaceInFile('use EQ\Laravel\Ecommerce\Models;', 'use App\Models;', $file);
            $this->replaceInFile('EQ\Laravel\Ecommerce\Models\\', 'App\Models\\', $file);
        }

        return true;
    }

    protected function installJsonApi(): void
    {
        $this->copyStubs(realpath(__DIR__ . '/../../stubs/jsonapi'));

        if (! file_exists(base_path('routes/api.php'))) {
            $this->components->warn('routes/api.php not found; routes/jsonapi.php is not required.');

            return;
        }

        $api = file_get_contents(base_path('routes/api.php'));

        if (! str_contains($api, "require __DIR__.'/jsonapi.php';")) {
            file_put_contents(base_path('routes/api.php'), rtrim($api) . PHP_EOL . PHP_EOL . "require __DIR__.'/jsonapi.php';" . PHP_EOL);
        }
    }

    /**
     * Checkout pages, components and routes. The pages use the Inertia, Vue
     * and shadcn-vue setup written by laravel-auth:install vue --typescript.
     */
    protected function installCheckout(): void
    {
        $this->copyStubs(realpath(__DIR__ . '/../../stubs/checkout'));

        $web = base_path('routes/web.php');

        if (! file_exists($web)) {
            $this->components->warn('routes/web.php not found; routes/checkout.php is not required.');
        } else {
            $routes = file_get_contents($web);

            if (! str_contains($routes, "require __DIR__.'/checkout.php';")) {
                file_put_contents($web, rtrim($routes) . PHP_EOL . PHP_EOL . "require __DIR__.'/checkout.php';" . PHP_EOL);
            }
        }

        $this->addNodePackages([
            '@googlemaps/js-api-loader' => '^2.1.3',
            '@types/google.maps' => '^3.67.0',
            'vue3-google-map' => '^0.27.2',
        ]);

        if (! file_exists(base_path('components.json'))) {
            $this->components->warn('components.json not found; the checkout pages need laravel-auth:install vue --typescript.');
        }
    }

    /**
     * Copy every file under $stubs to the same path in the application; existing files are skipped.
     */
    protected function copyStubs(string $stubs): void
    {
        foreach ($this->filesIn($stubs) as $source) {
            $relative = substr($source, strlen($stubs) + 1);
            $target = base_path($relative);

            if (file_exists($target)) {
                $this->components->warn("{$relative} already exists; skipped.");

                continue;
            }

            (new Filesystem)->ensureDirectoryExists(dirname($target));

            copy($source, $target);
        }
    }

    /**
     * Add packages to devDependencies in package.json. Packages already listed
     * in dependencies or devDependencies keep their version.
     *
     * @param  array<string, string>  $packages
     */
    protected function addNodePackages(array $packages): void
    {
        $path = base_path('package.json');

        if (! file_exists($path)) {
            $this->components->warn('package.json not found; ' . implode(', ', array_keys($packages)) . ' not added.');

            return;
        }

        $json = json_decode(file_get_contents($path), true);
        $existing = ($json['dependencies'] ?? []) + ($json['devDependencies'] ?? []);

        $json['devDependencies'] = ($json['devDependencies'] ?? []) + array_diff_key($packages, $existing);

        ksort($json['devDependencies']);

        file_put_contents($path, json_encode($json, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) . PHP_EOL);
    }

    protected function filesIn(string $directory): array
    {
        if (! is_dir($directory)) {
            return [];
        }

        $files = [];

        foreach (new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($directory, \FilesystemIterator::SKIP_DOTS)) as $file) {
            $files[] = $file->getPathname();
        }

        sort($files);

        return $files;
    }

    protected function configurePermissionModels(string $namespace): void
    {
        $config = config_path('permission.php');

        $this->replaceInFile('use Spatie\Permission\Models\Permission;', "use {$namespace}\\Permission;", $config);
        $this->replaceInFile('use Spatie\Permission\Models\Role;', "use {$namespace}\\Role;", $config);
    }

    protected function addHasUuids(string $path): void
    {
        $model = file_get_contents($path);

        if (str_contains($model, 'use Illuminate\Database\Eloquent\Concerns\HasUuids;')) {
            return;
        }

        $model = preg_replace_callback('/(?:^use [^;]+;\n)+/m', function ($matches) {
            $imports = array_filter(explode("\n", $matches[0]));
            $imports[] = 'use Illuminate\Database\Eloquent\Concerns\HasUuids;';

            sort($imports);

            return implode("\n", $imports) . "\n";
        }, $model, 1, $count);

        if ($count === 0) {
            $model = str_replace("namespace App\\Models;\n", "namespace App\\Models;\n\nuse Illuminate\\Database\\Eloquent\\Concerns\\HasUuids;\n", $model);
        }

        [$header, $body] = explode("\nclass ", $model, 2);

        if (preg_match('/^([^\n]*\n\{\n)    use ([^;]+);/', $body, $matches)) {
            $traits = array_map('trim', explode(',', $matches[2]));
            $traits[] = 'HasUuids';

            sort($traits);

            $body = $matches[1] . '    use ' . implode(', ', $traits) . ';' . substr($body, strlen($matches[0]));
        } elseif (preg_match('/^([^\n]*\n\{\n)\}/', $body, $matches)) {
            $body = $matches[1] . "    use HasUuids;\n}" . substr($body, strlen($matches[0]));
        } else {
            $body = preg_replace('/^([^\n]*\n\{\n)/', "\$1    use HasUuids;\n\n", $body, 1);
        }

        file_put_contents($path, $header . "\nclass " . $body);
    }

    protected function hasComposerPackage(string $package): bool
    {
        $packages = json_decode(file_get_contents(base_path('composer.json')), true);

        return array_key_exists($package, $packages['require'] ?? [])
            || array_key_exists($package, $packages['require-dev'] ?? []);
    }

    protected function requireComposerPackages(array $packages): bool
    {
        $composer = $this->option('composer');

        if ($composer !== 'global') {
            $command = ['php', $composer, 'require'];
        }

        $command = array_merge($command ?? ['composer', 'require'], $packages);

        return (new Process($command, base_path(), ['COMPOSER_MEMORY_LIMIT' => '-1']))
            ->setTimeout(null)
            ->run(function ($type, $output) {
                $this->output->write($output);
            }) === 0;
    }

    protected function runArtisan(array $arguments): bool
    {
        return (new Process([\Illuminate\Support\php_binary(), 'artisan', ...$arguments], base_path()))
            ->setTimeout(null)
            ->run(function ($type, $output) {
                $this->output->write($output);
            }) === 0;
    }

    protected function replaceInFile(string $search, string $replace, string $path): void
    {
        file_put_contents($path, str_replace($search, $replace, file_get_contents($path)));
    }
}
