<?php

declare(strict_types=1);

namespace Cndrsdrmn\Socialite;

use Illuminate\Support\ServiceProvider;
use Laravel\Socialite\Contracts\Factory;
use Override;

final class SocialiteServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    #[Override]
    public function register(): void
    {
        $this->app->booted(function (): void {
            $this->configureSocialite();
        });
    }

    /**
     * Configure the Socialite services.
     */
    private function configureSocialite(): void
    {
        if ($this->app->bound(Factory::class)) {
            $this->app->extend(Factory::class, fn (): SocialiteManager => new SocialiteManager($this->app));
        }
    }
}
