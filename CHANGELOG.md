# Changelog

All notable changes to this project are documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/), and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [Unreleased]

### Changed

- **Breaking:** Requires Flarum 2.0, FoF OAuth 2.0 and PHP 8.2.
- **Breaking:** The email address from Spotify is suggested, not trusted. Users confirm it when they sign up, and it no longer logs in an existing account with the same address.
- Only the `user-read-email` scope is requested.
- The profile picture is the largest one Spotify has.

### Fixed

- Logging in failed with a `TypeError` when Spotify sent no email address or display name. Spotify no longer sends the email address to Personal tier apps.
- Spotify's error message was replaced with "Forbidden", or caused a `TypeError`.
- The "Configure with FoF OAuth" page was registered for the wrong extension.

### Removed

- **Breaking:** The `SpotifyScope` class and the unused getters of `SpotifyResourceOwner`.

[Unreleased]: https://github.com/datlechin/flarum-oauth-spotify/compare/v0.1.0...HEAD
