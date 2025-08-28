<?php

declare(strict_types=1);

namespace Tests;

use Cndrsdrmn\Socialite\SocialiteServiceProvider;
use Laravel\Socialite\SocialiteServiceProvider as LaravelSocialiteServiceProvider;
use Orchestra\Testbench\TestCase as OrchestraTestCase;
use Override;

abstract class TestCase extends OrchestraTestCase
{
    /**
     * {@inheritDoc}
     */
    #[Override]
    protected function getPackageProviders($app): array
    {
        return [
            SocialiteServiceProvider::class,
            LaravelSocialiteServiceProvider::class,
        ];
    }
}
