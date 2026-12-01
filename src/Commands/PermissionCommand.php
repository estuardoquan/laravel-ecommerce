<?php

namespace EQ\LaravelEcommerce\Commands;

use Illuminate\Console\Command;
use Symfony\Component\Process\Process;

class PermissionCommand extends Command
{
    protected $signature = 'ecommerce:permission
                            {--composer=global : Absolute path to the Composer binary which should be used to install packages}';

    protected $description = 'Install spatie/laravel-permission with UUID migrations and the package Role and Permission models';

    public function handle(): int
    {
        if (! $this->hasComposerPackage('spatie/laravel-permission')
            && ! $this->requireComposerPackages(['spatie/laravel-permission:^8.5'])) {
            $this->components->error('spatie/laravel-permission could not be installed.');

            return self::FAILURE;
        }

        // A package required in this process is not registered until the next one.
        foreach (['permission-config', 'permission-migrations'] as $tag) {
            if (! $this->runArtisan(['vendor:publish', '--tag=' . $tag])) {
                $this->components->error("vendor:publish --tag={$tag} failed.");

                return self::FAILURE;
            }
        }

        $config = config_path('permission.php');

        if (! file_exists($config)) {
            $this->components->error('config/permission.php was not published.');

            return self::FAILURE;
        }

        $this->replaceInFile('use Spatie\Permission\Models\Permission;', 'use EQ\LaravelEcommerce\Models\Permission;', $config);
        $this->replaceInFile('use Spatie\Permission\Models\Role;', 'use EQ\LaravelEcommerce\Models\Role;', $config);

        $migrations = glob(database_path('migrations/*_create_permission_tables.php'));

        if (empty($migrations)) {
            $this->components->error('The create_permission_tables migration was not published.');

            return self::FAILURE;
        }

        foreach ($migrations as $migration) {
            $this->replaceInFile('$table->id(); // permission id', "\$table->uuid('id')->primary(); // permission id", $migration);
            $this->replaceInFile('$table->id(); // role id', "\$table->uuid('id')->primary(); // role id", $migration);
            $this->replaceInFile('$table->unsignedBigInteger($pivotPermission);', '$table->uuid($pivotPermission);', $migration);
            $this->replaceInFile('$table->unsignedBigInteger($pivotRole);', '$table->uuid($pivotRole);', $migration);
            $this->replaceInFile("\$table->unsignedBigInteger(\$columnNames['model_morph_key']);", "\$table->uuid(\$columnNames['model_morph_key']);", $migration);
        }

        $this->components->info('spatie/laravel-permission installed with UUID migrations.');

        return self::SUCCESS;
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
