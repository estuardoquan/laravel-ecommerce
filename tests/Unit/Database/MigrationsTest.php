<?php

namespace EQ\Laravel\Ecommerce\Tests\Unit\Database;

use App\Models\User;
use EQ\Laravel\Ecommerce\Tests\TestCase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use PHPUnit\Framework\Attributes\Test;

class MigrationsTest extends TestCase
{
    #[Test]
    public function orders_table_has_checkout_columns(): void
    {
        $this->assertTrue(Schema::hasColumns('orders', ['status', 'payment_reference', 'paid_at', 'payment_method']));
    }

    #[Test]
    public function orders_status_defaults_to_pending(): void
    {
        $id = DB::table('orders')->insertGetId(['user_id' => User::factory()->create()->getKey()]);

        $row = DB::table('orders')->find($id);

        $this->assertSame('pending', $row->status);
        $this->assertNull($row->paid_at);
        $this->assertNull($row->payment_reference);
    }

    #[Test]
    public function addresses_down_drops_both_tables(): void
    {
        $migration = require __DIR__ . '/../../../database/migrations/create_addresses_table.php';

        $migration->down();

        $this->assertFalse(Schema::hasTable('model_has_addresses'));
        $this->assertFalse(Schema::hasTable('addresses'));
    }
}
