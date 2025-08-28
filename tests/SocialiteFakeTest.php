<?php

declare(strict_types=1);

use Cndrsdrmn\Socialite\Fakes\SocialiteFake;
use Cndrsdrmn\Socialite\Fakes\UserFake;
use Laravel\Socialite\Contracts\User as UserProvider;

it('marks redirected only when redirect is called on a faked provider', function (): void {
    $fake = new SocialiteFake(['github']);

    // No redirect yet
    $fake->assertNotRedirected();

    // Using an unfaked provider should not mark redirected
    $fake->driver('google')->redirect();
    $fake->assertNotRedirected();

    // Using a faked provider should mark redirected
    $fake->driver('github')->redirect();
    $fake->assertRedirected();
});

it('returns configured user provider instance', function (): void {
    $john = UserFake::from([
        'id' => '42',
        'name' => 'John',
        'email' => 'john@example.com',
    ]);

    $fake = new SocialiteFake(['github' => $john]);

    $user = $fake->driver('github')->user();

    expect($user)
        ->toBeInstanceOf(UserProvider::class)
        ->getId()->toBe('42')
        ->getName()->toBe('John')
        ->getEmail()->toBe('john@example.com');
});

it('throws provided exception when using user() without force on currentUser', function (): void {
    $this->expectException(RuntimeException::class);
    $this->expectExceptionMessage('Boom');

    $fake = new SocialiteFake(null, new RuntimeException('Boom'));
    $fake->driver('default');
    $fake->user();
});
