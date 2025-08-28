<?php

declare(strict_types=1);

namespace Cndrsdrmn\Socialite\Fakes;

use Illuminate\Support\Arr;
use Illuminate\Support\Testing\Fakes\Fake;
use InvalidArgumentException;
use Laravel\Socialite\Contracts\Factory;
use Laravel\Socialite\Contracts\Provider;
use Laravel\Socialite\Contracts\User as UserProvider;
use Override;
use PHPUnit\Framework\Assert as PHPUnit;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Throwable;

final class SocialiteFake implements Factory, Fake, Provider
{
    /**
     * The current driver being used.
     */
    private string $currentDriver = 'default';

    /**
     * The registered OAuth providers.
     *
     * @var array <string, UserProvider>
     */
    private array $providers = [];

    /**
     * Indicates if a Socialite redirect was performed.
     */
    private bool $redirected = false;

    /**
     * Indicates if stateless has been called in the current chain.
     */
    private bool $stateless = false;

    /**
     * Indicates the stateless method is pending in the current chain.
     */
    private bool $statelessPending = false;

    /**
     * Indicates if all OAuth providers should be faked.
     */
    private bool $fakeAllProviders;

    /**
     * Create a new class instance.
     *
     * @param  string|array<int, string>|array<string, array<string, mixed>|UserProvider>|null  $providersToFake
     */
    public function __construct($providersToFake = null, private readonly ?Throwable $exception = null)
    {
        foreach (Arr::wrap($providersToFake) as $provider => $user) {
            if (is_int($provider)) {
                $provider = $user;
                $user = UserFake::default();
            }

            $this->addProvider($provider, $user);
        }

        $this->fakeAllProviders = blank($providersToFake);
    }

    /**
     * Assert that no Socialite redirect was performed.
     */
    public function assertNotRedirected(): void
    {
        PHPUnit::assertFalse($this->redirected, 'A Socialite redirect was performed.');
    }

    /**
     * Assert that stateless has not been invoked.
     */
    public function assertNotStateless(): void
    {
        PHPUnit::assertFalse($this->stateless, 'A Socialite stateless was invoked.');
    }

    /**
     * Assert that a Socialite redirect was performed.
     */
    public function assertRedirected(): void
    {
        PHPUnit::assertTrue($this->redirected, 'A Socialite redirect was not performed.');
    }

    /**
     * Assert that stateless has been invoked.
     */
    public function assertStateless(): void
    {
        PHPUnit::assertTrue($this->stateless, 'A Socialite stateless was not invoked.');
    }

    /**
     * Assert that the fake user has the given attributes.
     *
     * @param  array<string, mixed>  $attributes
     *
     * @throws Throwable
     */
    public function assertUser(array $attributes): void
    {
        foreach ($attributes as $key => $value) {
            $this->assertUserHasAttribute($key, $value);
        }
    }

    /**
     * Assert that the fake user has the given attribute.
     *
     * @throws Throwable
     */
    public function assertUserHasAttribute(string $attribute, mixed $value): void
    {
        $user = $this->currentUser(true);

        PHPUnit::assertEquals(
            $value,
            Arr::get($user->attributes, $attribute),
            "The fake user does not have the expected value for attribute '{$attribute}'."
        );
    }

    /**
     * Get an OAuth provider implementation.
     *
     * @param  string  $driver
     */
    #[Override]
    public function driver($driver = null): Provider
    {
        $this->currentDriver = $driver ?? throw new InvalidArgumentException('No Socialite driver was specified.');

        $this->stateless = false;
        $this->statelessPending = false;

        if ($this->fakeAllProviders) {
            $this->addProvider($this->currentDriver, UserFake::default());
        }

        return $this;
    }

    /**
     * Redirect the user to the authentication page for the provider.
     */
    #[Override]
    public function redirect(): RedirectResponse
    {
        $this->redirected = $this->fakeAllProviders || isset($this->providers[$this->currentDriver]);

        $this->finalizeStatelessOperation();

        return new RedirectResponse('about:blank', 302, ['X-Socialite-Fake' => '1']);
    }

    /**
     * Indicate that the provider should not maintain the session state.
     */
    public function stateless(): Provider
    {
        $this->stateless = true;
        $this->statelessPending = true;

        return $this;
    }

    /**
     * Get the User instance for the authenticated user.
     *
     * @throws Throwable
     */
    #[Override]
    public function user(): UserProvider
    {
        $this->finalizeStatelessOperation();

        return $this->currentUser();
    }

    /**
     * Get the User instance for the given access token.
     *
     * @throws Throwable
     */
    public function userFromToken(string $token): UserProvider
    {
        return $this->user();
    }

    /**
     * Add a fake user provider.
     *
     * @param  array<string, mixed>|UserProvider  $user
     */
    private function addProvider(string $provider, UserProvider|array $user): void
    {
        $this->providers[$provider] = $user instanceof UserProvider ? $user : UserFake::from($user);
    }

    /**
     * Get the current user provider.
     *
     * @throws Throwable
     */
    private function currentUser(bool $force = false): UserFake
    {
        if ($this->exception && $force === false) {
            throw $this->exception;
        }

        return $this->providers[$this->currentDriver];
    }

    /**
     * Finalize the stateless operation.
     */
    private function finalizeStatelessOperation(): void
    {
        if ($this->stateless && $this->statelessPending) {
            $this->statelessPending = false;
        }
    }
}
