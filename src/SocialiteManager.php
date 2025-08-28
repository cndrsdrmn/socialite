<?php

declare(strict_types=1);

namespace Cndrsdrmn\Socialite;

use Illuminate\Support\Testing\Fakes\Fake;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\SocialiteManager as Manager;
use Throwable;

final class SocialiteManager extends Manager
{
    /**
     * Replace the bound instance with a fake.
     *
     * @param  string|array<int, string>|array<string, array<string, mixed>|\Laravel\Socialite\Contracts\User>|null  $providersToFake
     */
    public function fake($providersToFake = null, ?Throwable $withFailure = null): Fake
    {
        return tap(new Fakes\SocialiteFake($providersToFake, $withFailure), function ($fake): void {
            Socialite::swap($fake);
        });
    }
}
