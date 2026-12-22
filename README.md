# Log in with Spotify

![License](https://img.shields.io/badge/license-MIT-blue.svg) [![Latest Stable Version](https://img.shields.io/packagist/v/datlechin/flarum-oauth-spotify.svg)](https://packagist.org/packages/datlechin/flarum-oauth-spotify) [![Total Downloads](https://img.shields.io/packagist/dt/datlechin/flarum-oauth-spotify.svg)](https://packagist.org/packages/datlechin/flarum-oauth-spotify)

A [Flarum](https://flarum.org) extension. Adds Spotify as a login provider to [FoF OAuth](https://github.com/FriendsOfFlarum/oauth).

## Features

- Log in and sign up with a Spotify account.
- Link Spotify to an existing account from the account settings.
- The sign-up form is filled in with the Spotify display name and profile picture.

## Installation

Requires Flarum 2.0 and FoF OAuth 2.0.

```sh
composer require datlechin/flarum-oauth-spotify
php flarum cache:clear
```

## Updating

```sh
composer update datlechin/flarum-oauth-spotify
php flarum cache:clear
```

## Settings

1. Create an app in the [Spotify Developer Dashboard](https://developer.spotify.com/dashboard) and add `https://your-forum.com/auth/spotify` as a redirect URI.
2. Enable FoF OAuth and this extension.
3. Go to **Admin → Extensions → FoF OAuth**, enable Spotify, and enter the app's client ID and client secret.

Apps on Spotify's Personal tier only let the app owner and the users added under **User Management** log in. Logging in fails for everyone else.

Spotify does not share the email address with Personal tier apps, and does not verify it. Users confirm their email address when they sign up, and an existing account is never logged in by its email address. To use Spotify with an existing account, log in and link it from the account settings.

## Links

- [Packagist](https://packagist.org/packages/datlechin/flarum-oauth-spotify)
- [GitHub](https://github.com/datlechin/flarum-oauth-spotify)
- [Discuss](https://discuss.flarum.org/d/33338)
