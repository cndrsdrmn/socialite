<?php

declare(strict_types=1);

use Laravel\Socialite\Facades\Socialite;

uses(Tests\TestCase::class);

it('fakes socialite and tracks redirects', function (): void {
    Socialite::fake();

    // Initially, nothing redirected
    Socialite::assertNotRedirected();

    // Redirect using the default driver configured by the fake
    $response = Socialite::driver('default')->redirect();

    // Assert a redirect happened and our fake marked it
    Socialite::assertRedirected();

    expect($response)
        ->getStatusCode()->toBe(302)
        ->headers->get('X-Socialite-Fake')->toBe('1');
});

it('fakes socialite and retrieve a user fake', function (): void {
    Socialite::fake();

    $user = Socialite::driver('google')->user();

    expect($user)
        ->getId()->toBeUuid()
        ->getName()->toBe('Fake User')
        ->getEmail()->toBe('fake@example.com')
        ->getNickname()->toBe('fake')
        ->getAvatar()->toBe('https://example.com/avatar.jpg');
});

it('returns a fake user with configured attributes', function (): void {
    Socialite::fake([
        'github' => [
            'id' => 'user-1',
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'nickname' => 'john.doe',
            'avatar' => 'https://example.com/john.jpg',
        ],
    ]);

    $user = Socialite::driver('github')->user();

    // Via helper on the fake
    Socialite::assertUser([
        'id' => 'user-1',
        'name' => 'John Doe',
        'email' => 'john@example.com',
        'nickname' => 'john.doe',
        'avatar' => 'https://example.com/john.jpg',
    ]);

    // And directly via the user instance
    expect($user)
        ->getId()->toBe('user-1')
        ->getName()->toBe('John Doe')
        ->getEmail()->toBe('john@example.com')
        ->getNickname()->toBe('john.doe')
        ->getAvatar()->toBe('https://example.com/john.jpg');
});

it('returns a fake user with configured attributes called by user from token', function (): void {
    Socialite::fake([
        'github' => [
            'id' => 'user-1',
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'nickname' => 'john.doe',
            'avatar' => 'https://example.com/john.jpg',
        ],
    ]);

    $user = Socialite::driver('github')->userFromToken('dummy');

    // Via helper on the fake
    Socialite::assertUser([
        'id' => 'user-1',
        'name' => 'John Doe',
        'email' => 'john@example.com',
        'nickname' => 'john.doe',
        'avatar' => 'https://example.com/john.jpg',
    ]);

    // And directly via the user instance
    expect($user)
        ->getId()->toBe('user-1')
        ->getName()->toBe('John Doe')
        ->getEmail()->toBe('john@example.com')
        ->getNickname()->toBe('john.doe')
        ->getAvatar()->toBe('https://example.com/john.jpg');
});

it('asserts stateless across chains and terminal calls', function (): void {
    Socialite::fake([
        'github' => [
            'id' => 'user-2',
            'name' => 'Jane Smith',
            'email' => 'jane@example.com',
        ],
        'google' => [
            'id' => 'user-3',
            'name' => 'Token User',
            'email' => 'token@example.com',
        ],
    ]);

    Socialite::assertNotStateless();

    Socialite::driver('github')->stateless()->user();
    Socialite::assertStateless();

    Socialite::driver('github')->user();
    Socialite::assertNotStateless();

    $provider = Socialite::driver('google')->stateless();
    $provider->user();
    $provider->user();
    Socialite::assertStateless();

    Socialite::driver('google')->stateless()->userFromToken('dummy');
    Socialite::assertStateless();

    Socialite::driver('google')->stateless()->redirect();
    Socialite::assertStateless();
});
