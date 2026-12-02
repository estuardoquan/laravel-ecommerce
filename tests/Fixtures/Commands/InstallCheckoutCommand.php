<?php

namespace EQ\LaravelEcommerce\Tests\Fixtures\Commands;

use EQ\LaravelEcommerce\Commands\InitCommand;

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
