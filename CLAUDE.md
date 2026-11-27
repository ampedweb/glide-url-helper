# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## What this is

`ampedweb/glide-url-helper` is a framework-agnostic PHP library that builds signed image URLs for
[league/glide](https://glide.thephpleague.com/) through a fluent interface. It only produces URLs; it never
manipulates images. The Laravel integration lives in a separate package (laravel-glide-in-a-box), whose docs are
the closest thing to usage docs: https://ampedweb.github.io/laravel-glide-in-a-box/glide-url-helper/adjustments

Requirements come from `composer.json` (PHP `^8.5`, `league/glide ^3.0`). The requirements section in `README.md`
is out of date apart from its PHP line.

## Commands

PHP is managed by mise and pinned in `mise.toml` at the repo root (`php = '8.5'`). Run the commands below with mise
active, or prefix them with `mise exec --`; the system PHP can be older, and `vendor/composer/platform_check.php`
refuses anything below 8.5.

```bash
mise install                                         # once, installs the pinned PHP
composer install
vendor/bin/phpunit                                   # full suite (tests/Unit, per phpunit.xml)
vendor/bin/phpunit tests/Unit/SizeTest.php           # one file
vendor/bin/phpunit --filter testFitIsFluent          # one test
```

No linter, static analyser or CI configuration exists in the repository; PHPUnit is the only check.
`phpunit.xml` sets `convertDeprecationsToExceptions="true"`, so any deprecation raised by the code, the tests or a
dependency on the tested path fails the suite.

## Architecture

- `src/FluentUrlBuilder.php` is the single public entry point. It wraps a Glide `UrlBuilder`, holds the image
  path and a `$buildParams` array of Glide query parameters, and turns them into a URL in `url()` /
  `__toString()`. `build()` resets the parameters, `preset()` replaces them with a Glide preset (`p`), `custom()`
  builds from an arbitrary array, and `clone()` copies the builder.
- Optional `setPathClosure()` / `setUrlClosure()` hooks transform the path before signing and the URL after it.
  Framework integrations use these.
- All manipulation methods live in traits under `src/Can/`, one per Glide API area (size, crop, border,
  watermarks, encode and so on). Each trait validates its input, writes a Glide parameter key (`w`, `fit`, `fm`,
  `border`, for example) into `$buildParams`, and returns `$this`. A new Glide option means a new or extended
  trait, mixed into `FluentUrlBuilder`.
- `HasColourParser` and `HasDimensionParser` are internal helper traits, pulled in by other traits (`HasBorder`,
  `HasBackground`, `HasWatermarks`) rather than by `FluentUrlBuilder` directly. They validate Glide colour formats
  and relative dimensions (`50w`).
- `src/Interfaces/` holds constant-only interfaces (`Fit`, `Crop`, `Border`, `Position` and others) listing the
  allowed values for enumerated options. Traits compare input against these constants and throw a specific
  exception from `src/Exceptions/` (all extend `GlideUrlException`) on invalid input.
- `SignatureValidationServiceInterface` is not used in this package; it exists for framework integrations to
  implement.

## Conventions

- Calling a setter with no argument clears its parameter (`width()`, `filt()`, `flip()`, `mark()` and others).
  This is documented behaviour in `CHANGELOG.md`; keep new setters consistent with it.
- Tests extend `tests/TestCase.php`, which builds a real signed `FluentUrlBuilder` for path `foo.png`, and assert
  against `getParams()`. Protected parser methods are tested through `tests/Unit/MockColourParser.php` and
  `MockDimensionParser.php`, which alias and re-expose the trait methods.
- Record user-visible changes in `CHANGELOG.md` (Keep a Changelog format, semantic versioning).
- Declare nullable parameters explicitly (`?int $width = null`). The implicit form (`int $width = null`) is
  deprecated since PHP 8.4 and fails the suite.
- Read the traits' public static properties through the using class (`FluentUrlBuilder::$ORIENTATION_270`), not
  the trait (`HasOrientation::$ORIENTATION_270`), which PHP deprecates.
