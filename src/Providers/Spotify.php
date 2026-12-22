<?php

/*
 * This file is part of datlechin/flarum-oauth-spotify.
 *
 * Copyright (c) 2023 Ngo Quoc Dat.
 *
 * For the full copyright and license information, please view the LICENSE.md
 * file that was distributed with this source code.
 */

namespace Datlechin\OAuthSpotify\Providers;

use Flarum\Forum\Auth\Registration;
use FoF\OAuth\Provider;
use Illuminate\Support\Arr;
use League\OAuth2\Client\Provider\AbstractProvider;

class Spotify extends Provider
{
    public function name(): string
    {
        return 'spotify';
    }

    public function link(): string
    {
        return 'https://developer.spotify.com/dashboard';
    }

    public function fields(): array
    {
        return [
            'client_id' => 'required',
            'client_secret' => 'required',
        ];
    }

    public function provider(string $redirectUri): AbstractProvider
    {
        return new SpotifyProvider([
            'clientId' => $this->getSetting('client_id'),
            'clientSecret' => $this->getSetting('client_secret'),
            'redirectUri' => $redirectUri,
        ]);
    }

    public function pkceEnabled(): bool
    {
        return false;
    }

    /**
     * @param  SpotifyResourceOwner  $user
     */
    public function suggestions(Registration $registration, mixed $user, string $token): void
    {
        $registration
            ->suggestEmail($user->getEmail())
            ->suggestUsername($user->getDisplayName())
            ->setPayload($user->toArray());

        $this->provideAvatar($registration, $this->avatarUrl($user, $token));
    }

    /**
     * @param  SpotifyResourceOwner  $user
     */
    public function avatarUrl(mixed $user, string $token): ?string
    {
        return Arr::get($user->getImages(), '0.url');
    }

    /**
     * Spotify does not verify email addresses, so none is trusted.
     */
    public function getProviderVerifiedEmail(mixed $user, string $token): ?string
    {
        return null;
    }
}
