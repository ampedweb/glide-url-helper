# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## What this is

`ampedweb/glide-url-helper` is a framework-agnostic PHP library that builds signed image URLs for
[league/glide](https://glide.thephpleague.com/) through a fluent interface. It only produces URLs; it never
manipulates images. `README.md` holds runnable usage examples. The Laravel integration lives in a separate package
(laravel-glide-in-a-box), whose docs describe version 2.x of this library:
https://ampedweb.github.io/laravel-glide-in-a-box/glide-url-helper/adjustments

Requirements come from `composer.json` (PHP `^8.4`, `league/glide ^4.2`, and `ext-gd` for development only, for the
render harness). The requirements section in `README.md` matches it and adds what a Glide server needs.

## Commands

PHP is managed by mise and pinned in `mise.toml` at the repo root (`php = '8.5'`). Run the commands below with mise
active, or prefix them with `mise exec --`; the system PHP can be older, and `vendor/composer/platform_check.php`
refuses anything older than PHP 8.4. The suite must pass on PHP 8.4 as well as on the pinned 8.5, as the workflow
below checks.

```bash
mise install                                         # once, installs the pinned PHP
composer install
vendor/bin/phpunit                                   # full suite (tests/Unit, per phpunit.xml)
vendor/bin/phpunit tests/Unit/SizeTest.php           # one file
vendor/bin/phpunit --filter testFitIsFluent          # one test
vendor/bin/phpstan analyse                           # static analysis (src and tests, per phpstan.neon)
```

The checks are PHPUnit and PHPStan. PHPStan runs at level 10, the maximum, from `phpstan.neon`, with no baseline
and no `ignoreErrors`. No linter is configured. `.github/workflows/tests.yml` runs both checks on PHP 8.4 and 8.5
with the GD extension, on pushes to `dev` and `main` and on pull requests into them.
`phpunit.xml` sets `failOnDeprecation`, `failOnNotice`, `failOnWarning` and `failOnPhpunitDeprecation`, so a
deprecation, notice or warning raised by the code, the tests or a dependency on the tested path, or a deprecation
raised by PHPUnit itself (a stale config attribute or command-line option), makes the run exit non-zero. The test
still completes; the run ends "OK, but there were issues!" and lists where each issue was raised.

## Architecture

- `src/FluentUrlBuilder.php` is the single public entry point. It wraps a Glide `UrlBuilder`, holds the image
  path and a `$buildParams` array of Glide query parameters, and turns them into a URL in `url()` /
  `__toString()`. `build()` resets the parameters, `preset()` replaces them with a Glide preset (`p`), `custom()`
  builds from an arbitrary array, and `clone()` copies the builder. The class is `final` and its properties and
  helper methods are private, so integrations compose it rather than extend it.
- Optional `setPathClosure()` / `setUrlClosure()` hooks transform the path before signing and the URL after it.
  Framework integrations use these.
- All manipulation methods live in traits under `src/Can/`, one per Glide API area (size, crop, border,
  watermarks, encode and so on). Each trait validates its input, writes a Glide parameter key (`w`, `fit`, `fm`,
  `border`, for example) into `$buildParams`, and returns `$this`. A new Glide option means a new or extended
  trait, mixed into `FluentUrlBuilder`.
- `src/Concerns/WritesParams.php` is a private helper trait mixed into `FluentUrlBuilder`. Its
  `setOrClearParam()` writes a parameter, or removes it for `null`, and its `clamp()` holds a number to a range.
  Every setter writes through it; no trait under `src/Can/` writes `$buildParams` directly.
- `src/Values/` holds two final value types, `Color` and `Dimension`. Each is built by a static `parse()` that
  throws `InvalidColorException` or `InvalidDimensionException`, and exposes what Glide receives as `->value`.
  `Color` accepts Glide's colour names (`Color::NAMES`) and its four hex formats, whose leading alpha digits are
  decimal. `Dimension` accepts a non-negative integer or a relative value (`50w`). `HasBackground`, `HasBorder`
  and `HasWatermarks` use them.
- `src/Enums/` holds string-backed enums (`Fit`, `Crop`, `Border`, `Position` and others), with PascalCase case
  names, listing the allowed values for enumerated options. Each uses the `src/Concerns/ParsesValue.php` trait,
  whose `tryParse()` accepts a case or its string value. Setters take `<Enum>|string`, convert the input with
  `tryParse()`, store the case's `->value` in `$buildParams`, and throw a specific exception from
  `src/Exceptions/` (all extend `GlideUrlException`) when a string matches no case, with the message the enum's
  `invalidValueMessage()` builds. `fit()` and `markFit()` take `Fit|Crop|string`, resolve it with
  `Fit::tryResolve()` and word their own message, because Glide's `fit` also takes a crop position.

## Conventions

- Calling a setter with no argument clears its parameter, for every setter that writes one parameter (`width()`,
  `filt()`, `flip()`, `mark()`, `markPos()`, `bri()` and others). Only `crop()`, `cropToPosition()` and
  `cropToFocalPoint()` keep required arguments; what they write is cleared through `size()` and `fit()`. This is
  documented behaviour in `CHANGELOG.md`; keep new setters consistent with it.
- A setter validates its input before it writes anything, so a call that throws leaves the builder unchanged.
  Every exception carries a message naming the rejected value.
- Tests extend `tests/TestCase.php`, which builds a real signed `FluentUrlBuilder` for path `foo.png`, and assert
  against `getParams()`. Its constants `SIGNATURE_KEY`, `BASE_URL` and `IMAGE_PATH` are shared with the render
  harness.
- `tests/Support/GlideServer.php` is the render harness: it checks a builder URL's signature and serves it through
  a real Glide server on the GD driver, from a generated 200x100 source and a 40x20 watermark kept under
  `.phpunit.cache/glide-harness/`. Use it to prove that Glide renders what a setter writes; it needs `ext-gd`.
- `tests/Unit/EnumValuesTest.php` pins every enum case to its literal Glide value, and
  `tests/Unit/ExceptionHierarchyTest.php` pins every exception to its parent. Each fails until a new enum, enum
  case or exception is added to it.
- Record user-visible changes in `CHANGELOG.md` (Keep a Changelog format, semantic versioning).
- Code is written in American English, as is the PHP convention: identifiers, comments, docblocks, exception
  messages and test names alike (`Color`, `$color`, `Position::Center`, "is not a Glide color"). This overrides
  any preference for British spelling in code. Named arguments make parameter names part of the public API, so a
  British name that ships becomes a breaking change to fix. Where Glide's own name or value is British, keep
  Glide's spelling (`Filter::Greyscale` writes `greyscale`). Markdown docs (this file, `README.md`, `CHANGELOG.md`,
  `docs/`) stay British.
- Every PHP file starts with `<?php`, a blank line, then `declare(strict_types=1);`, in `src` and `tests` alike.
- Declare native types for every parameter, return value, property and constant; every fluent method returns
  `static`, in the traits and in `FluentUrlBuilder` alike.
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
