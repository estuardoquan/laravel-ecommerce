<?php

namespace EQ\Laravel\Ecommerce\Tests;

use App\Models\User;
use EQ\Laravel\Ecommerce\EcommerceServiceProvider;
use EQ\Laravel\Ecommerce\Models\Permission;
use EQ\Laravel\Ecommerce\Models\Role;
use Illuminate\Contracts\Debug\ExceptionHandler;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Passport\PassportServiceProvider;
use LaravelJsonApi\Core\Exceptions\JsonApiException;
use LaravelJsonApi\Encoder\Neomerx\ServiceProvider as JsonApiEncoderServiceProvider;
use LaravelJsonApi\Exceptions\ExceptionParser;
use LaravelJsonApi\Laravel\ServiceProvider as JsonApiServiceProvider;
use LaravelJsonApi\Spec\ServiceProvider as JsonApiSpecServiceProvider;
use LaravelJsonApi\Testing\MakesJsonApiRequests;
use LaravelJsonApi\Validation\ServiceProvider as JsonApiValidationServiceProvider;
use Orchestra\Testbench\TestCase as Orchestra;
use Spatie\Permission\PermissionServiceProvider;

use function Orchestra\Testbench\default_migration_path;

abstract class TestCase extends Orchestra
{
    use MakesJsonApiRequests;
    use RefreshDatabase;

    protected Role $admin_role;

    protected User $admin;

    private static ?array $passportKeys = null;

    protected function setUp(): void
    {
        parent::setUp();

        $handler = $this->app->make(ExceptionHandler::class);
        $handler->renderable(ExceptionParser::renderer());
        $handler->dontReport(JsonApiException::class);

        $this->admin_role = Role::factory()->create([
            'name' => 'admin',
            'guard_name' => 'api',
        ]);

        $this->admin = User::factory()
            ->hasAttached($this->admin_role)
            ->create();
    }

    protected function getPackageProviders($app): array
    {
        return [
            PassportServiceProvider::class,
            PermissionServiceProvider::class,
            JsonApiEncoderServiceProvider::class,
            JsonApiSpecServiceProvider::class,
            JsonApiValidationServiceProvider::class,
            JsonApiServiceProvider::class,
            EcommerceServiceProvider::class,
        ];
    }

    protected function defineEnvironment($app): void
    {
        $config = $app['config'];

        $config->set('auth.guards.api', ['driver' => 'passport', 'provider' => 'users']);
        $config->set('auth.providers.users.model', User::class);

        $config->set('jsonapi', require __DIR__ . '/../stubs/jsonapi/config/jsonapi.php');

        $config->set('permission.models.permission', Permission::class);
        $config->set('permission.models.role', Role::class);

        [$private, $public] = self::passportKeys();
        $config->set('passport.private_key', $private);
        $config->set('passport.public_key', $public);
    }

    protected function defineDatabaseMigrations(): void
    {
        $this->loadMigrationsFrom(default_migration_path());
        $this->loadMigrationsFrom(__DIR__ . '/database/migrations');
    }

    protected function defineRoutes($router): void
    {
        $router->prefix('api')
            ->middleware('api')
            ->group(__DIR__ . '/../stubs/jsonapi/routes/jsonapi.php');
    }

    private static function passportKeys(): array
    {
        if (self::$passportKeys === null) {
            $key = openssl_pkey_new(['private_key_bits' => 2048, 'private_key_type' => OPENSSL_KEYTYPE_RSA]);
            openssl_pkey_export($key, $private);

            self::$passportKeys = [$private, openssl_pkey_get_details($key)['key']];
        }

        return self::$passportKeys;
    }
}
