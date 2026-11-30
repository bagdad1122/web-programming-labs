# Web Programming Labs

![PHP CI Application](https://github.com/bagdad1122/web-programming-labs/actions/workflows/php-ci.yml/badge.svg?branch=main)

## Project description

Laboratory works for the Web Programming course using PHP and Laravel.

## Features

- Addition and subtraction operations.
- Automated unit testing with PHPUnit.
- Code style checking with Laravel Pint.
- CI pipeline using GitHub Actions.
- Secure management of GitHub Secrets.
- Branch protection.

## Technologies

- PHP 8.2
- Composer
- PHPUnit
- Laravel Pint
- Git
- GitHub Actions

## Running tests

```bash
composer install
./vendor/bin/pint --test
./vendor/bin/phpunit tests/Unit
```

## Getting started

1. Clone the repository.
2. Install dependencies using Composer.
3. Run unit tests to verify functionality.
4. Check the GitHub Actions tab for CI results.
