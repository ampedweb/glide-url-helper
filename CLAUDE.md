# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## What this is

`ampedweb/glide-url-helper` is a framework-agnostic PHP library that builds signed image URLs for
[league/glide](https://glide.thephpleague.com/) through a fluent interface. It only produces URLs; it never
manipulates images. The Laravel integration lives in a separate package (laravel-glide-in-a-box), whose docs are
the closest thing to usage docs: https://ampedweb.github.io/laravel-glide-in-a-box/glide-url-helper/adjustments

Requirements come from `composer.json` (PHP `^8.5`, `league/glide ^4.2`). The requirements section in `README.md`
matches it and adds what a Glide server needs.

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
vendor/bin/phpstan analyse                           # static analysis (src and tests, per phpstan.neon)
```

The checks are PHPUnit and PHPStan. PHPStan runs at level 10, the maximum, from `phpstan.neon`, with no baseline
and no `ignoreErrors`. No linter or CI configuration exists in the repository.
`phpunit.xml` sets `failOnDeprecation`, `failOnNotice`, `failOnWarning` and `failOnPhpunitDeprecation`, so a
deprecation, notice or warning raised by the code, the tests or a dependency on the tested path, or a deprecation
raised by PHPUnit itself (a stale config attribute or command-line option), makes the run exit non-zero. The test
still completes; the run ends "OK, but there were issues!" and lists where each issue was raised.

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
- `src/Enums/` holds string-backed enums (`Fit`, `Crop`, `Border`, `Position` and others), with PascalCase case
  names, listing the allowed values for enumerated options. Each uses the `src/Concerns/ParsesValue.php` trait,
  whose `tryParse()` accepts a case or its string value. Setters take `<Enum>|string`, convert the input with
  `tryParse()`, store the case's `->value` in `$buildParams`, and throw a specific exception from
  `src/Exceptions/` (all extend `GlideUrlException`) when a string matches no case.

## Conventions

- Calling a setter with no argument clears its parameter (`width()`, `filt()`, `flip()`, `mark()` and others).
  This is documented behaviour in `CHANGELOG.md`; keep new setters consistent with it.
- Tests extend `tests/TestCase.php`, which builds a real signed `FluentUrlBuilder` for path `foo.png`, and assert
  against `getParams()`. Protected parser methods are tested through `tests/Unit/MockColourParser.php` and
  `MockDimensionParser.php`, which alias and re-expose the trait methods.
- Record user-visible changes in `CHANGELOG.md` (Keep a Changelog format, semantic versioning).
- Every PHP file starts with `<?php`, a blank line, then `declare(strict_types=1);`, in `src` and `tests` alike.
- Declare native types for every parameter, return value, property and constant; fluent trait methods return
  `static`, while `FluentUrlBuilder`'s own fluent methods return `FluentUrlBuilder`.
  Use PHPDoc types only where PHP has no native syntax: array value types (`array<string, mixed>`) and closure
  signatures (`Closure(string): (string|Stringable)`). A docblock tag that only repeats a native type is removed;
  a tag that carries a description keeps it, with a type that matches the native one.
- Use an inline `@phpstan-ignore <identifier> (reason)` only in a test that deliberately breaks a declared type to
  prove it is enforced, never in `src`.
- Declare nullable parameters explicitly (`?int $width = null`). The implicit form (`int $width = null`) is
  deprecated since PHP 8.4 and fails the suite.

## Branching and releases

- `main` holds released code only. Only `dev` and hotfix branches merge into `main`, and every merge into `main`
  is a release: it is tagged with a semantic version (major, minor or patch) and then pushed.
- `dev` is the integration branch and is kept up to date with `main`. If `main` ever gains a commit that `dev`
  lacks, merge `main` into `dev` straight away.
- Feature branches start from `dev` and merge back into `dev` when done. Never branch a feature off `main`, and
  never merge a feature branch into `main`.
- Every task that changes files or behaviour is done on its own branch, including documentation and tooling
  changes. Before the first change, create `feature/<slug>` from `dev`, with `<slug>` a short kebab-case name for
  the task (`feature/phpstan`). Never commit task work directly to `dev` or `main`. The release and hotfix steps
  below are the only exceptions, and they name the branch they commit to.
- `dev` merges into `main` only when its changes are ready to be tagged. The release steps are:
  1. On `dev`, move the `## Unreleased` entries in `CHANGELOG.md` under `## [x.y.z] - <date>`, leave an empty
     `## Unreleased` above it, and commit.
  2. Merge `dev` into `main`.
  3. Tag that commit `vx.y.z`, as a lightweight tag with a `v` prefix to match earlier tags (`v2.0.0`).
  4. Push `main` and the tag. Only the repository owner pushes.
- A hotfix is an urgent fix to the released version that cannot wait for `dev`, because `dev` holds unreleased
  work. It ships as a patch release without that work. The hotfix steps are:
  1. Branch `hotfix/x.y.z` from `main`, named for the patch version it will become (`hotfix/3.0.1` after
     `v3.0.0`).
  2. Make the fix with a test, add its entry to `CHANGELOG.md` under `## [x.y.z] - <date>` directly below the
     empty `## Unreleased`, and commit.
  3. Merge the hotfix branch into `main` and tag that commit `vx.y.z`.
  4. Merge `main` into `dev` straight away. In `CHANGELOG.md`, keep `dev`'s `## Unreleased` entries at the top,
     with the patch section below them.
  5. Push `main` and the tag (repository owner only), then delete the hotfix branch.
