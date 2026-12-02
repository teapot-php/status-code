# Teapot: Status Codes

[![Integrate](https://github.com/teapot-php/status-code/actions/workflows/integrate.yaml/badge.svg)](https://github.com/teapot-php/status-code/actions/workflows/integrate.yaml)
[![latest_stable_version_img]][latest_stable_version]
[![latest_unstable_version_img]][latest_unstable_version]
[![Total Downloads](https://poser.pugx.org/teapot/status-code/downloads)](https://packagist.org/packages/teapot/status-code)
[![Monthly Downloads](https://poser.pugx.org/teapot/status-code/d/monthly)](https://packagist.org/packages/teapot/status-code)
[![license_img]][license]
[![twitter_img]][twitter]

Part of the teapot library. This is a port of all of the status codes, so the exceptions etc don't get included in this one.

[latest_stable_version_img]: https://img.shields.io/packagist/v/teapot/status-code.svg "Latest Stable Version"
[latest_stable_version]: https://packagist.org/packages/teapot/status-code "Latest Stable Version"

[latest_unstable_version_img]: https://img.shields.io/packagist/vpre/teapot/status-code.svg "Latest Unstable Version"
[latest_unstable_version]: https://packagist.org/packages/teapot/status-code "Latest Unstable Version"

[license_img]: https://img.shields.io/packagist/l/teapot/status-code.svg "License"
[license]: https://packagist.org/packages/teapot/status-code

[twitter_img]: https://img.shields.io/badge/twitter-%40shrikeh-blue.svg "@shrikeh on Twitter"
[twitter]: https://twitter.com/shrikeh

## Installation

Run

```sh
composer require teapot/status-code
```

## Usage

This project provides interfaces with constants for HTTP status codes. Reference a constant instead of a number:

```php
<?php

use Teapot\StatusCode;

if (StatusCode\Http::NOT_FOUND === $response->getStatusCode()) {
    // ...
}
```

Pick the interface that covers the status codes you need:

- `Teapot\StatusCode\Http` for the status codes of the HTTP standards
- `Teapot\StatusCode\WebDAV` for the status codes of WebDAV
- `Teapot\StatusCode\Vendor` for vendor-specific status codes, for example from Apache, Cloudflare, Microsoft, nginx, and Twitter
- `Teapot\StatusCode\All` for all of the above
- `Teapot\StatusCode\RFC\RFC9110` and the other interfaces in `Teapot\StatusCode\RFC` for the status codes of a single RFC

### `ReasonPhrase`

Use `ReasonPhrase::forStatusCode()` to look up the reason phrase of a status code registered in the [IANA HTTP Status Code Registry](https://www.iana.org/assignments/http-status-codes/http-status-codes.xhtml):

```php
<?php

use Teapot\StatusCode;

echo StatusCode\ReasonPhrase::forStatusCode(StatusCode\Http::NOT_FOUND); // Not Found
```

For a status code that does not have a reason phrase in the registry, `ReasonPhrase::forStatusCode()` throws `Teapot\StatusCode\UnknownStatusCode`.

## Changelog

Please have a look at [`CHANGELOG.md`](CHANGELOG.md).

## Contributing

Please have a look at [`CONTRIBUTING.md`](.github/CONTRIBUTING.md).

## General Support Policy

The maintainers of this project provide limited support.

## PHP Version Support Policy

This project currently supports the following PHP versions:

- [PHP 7.4](https://www.php.net/releases/#7.4.0) (has reached its end of life on November 28, 2022)
- [PHP 8.0](https://www.php.net/releases/#8.0.0) (has reached its end of life on November 26, 2023)
- [PHP 8.1](https://www.php.net/releases/#8.1.0) (has reached its end of life on December 31, 2025)
- [PHP 8.2](https://www.php.net/releases/#8.2.0)
- [PHP 8.3](https://www.php.net/releases/#8.3.0)
- [PHP 8.4](https://www.php.net/releases/#8.4.0)
- [PHP 8.5](https://www.php.net/releases/#8.5.0)
- [PHP 8.6](https://www.php.net/releases/#8.6.0)

The maintainers of this project _may_ allow installation on a PHP version as soon as they become aware of it, but do not support it before its initial release.

The maintainers of this project add support for a PHP version following its initial release and _may_ drop support for a PHP version when it has reached its [end of life](https://www.php.net/supported-versions.php).

## Security Policy

This project has a [security policy](.github/SECURITY.md).
