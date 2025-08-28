<?php

declare(strict_types=1);

namespace Cndrsdrmn\Socialite\Fakes;

use Illuminate\Support\Arr;
use Illuminate\Support\Str;
use Laravel\Socialite\AbstractUser;

final class UserFake extends AbstractUser
{
    /**
     * Create a new fake user instance.
     */
    public static function default(): self
    {
        return self::from([
            'id' => Str::uuid()->toString(),
            'name' => 'Fake User',
            'email' => 'fake@example.com',
            'nickname' => 'fake',
            'avatar' => 'https://example.com/avatar.jpg',
        ]);
    }

    /**
     * Create a new fake user instance.
     *
     * @param  array<string, mixed>  $attributes
     */
    public static function from(array $attributes): self
    {
        $user = Arr::get($attributes, 'user', []);

        if (! is_array($user)) {
            $user = ['user' => $user];
        }

        return (new self)->setRaw($user)->map([
            'id' => Arr::get($attributes, 'id'),
            'name' => Arr::get($attributes, 'name'),
            'email' => Arr::get($attributes, 'email'),
            'nickname' => Arr::get($attributes, 'nickname'),
            'avatar' => Arr::get($attributes, 'avatar'),
        ]);
    }
}
