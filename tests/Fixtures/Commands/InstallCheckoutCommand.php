<?php

namespace EQ\Laravel\Ecommerce\Tests\Fixtures\Commands;

use EQ\Laravel\Ecommerce\Commands\InitCommand;

/**
 * Runs only InitCommand::installCheckout(), without Composer or vendor:publish.
 */
class InstallCheckoutCommand extends InitCommand
{
    protected $signature = 'ecommerce:test-install-checkout';

    public function handle(): int
    {
        $this->installCheckout();

        return self::SUCCESS;
    }
}
