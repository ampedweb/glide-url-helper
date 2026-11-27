# Changelog

All notable changes to this project will be documented in this file.

###Types of changes
- Added for new features.
- Changed for changes in existing functionality.
- Deprecated for soon-to-be removed features.
- Removed for now removed features.
- Fixed for any bug fixes.
- Security in case of vulnerabilities.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.0.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## Unreleased
### Changed
- PHP ^8.5 is now required. The package is tested on PHP 8.5 and 8.6.
- Methods, properties and interface constants declare native types, and fluent methods return
  `static`. An argument of the wrong type raises a `TypeError` instead of a library exception
  or a PHP warning. A subclass that overrides a method or redeclares a property must match the
  new type, a class that implements one of the constant interfaces (`Fit`, `Crop` and the
  others) and overrides a constant must keep it a string, and assigning a non-string to one of
  the public static properties raises a `TypeError`. Calling `getPath()` or `url()` before
  `setPath()` raises an uninitialised property `Error` instead of a `TypeError`.
- Every source file declares `strict_types=1`. Path and URL closures must return a `string`
  or a `Stringable`, which is converted to a string. A closure returning an `int`, `float` or
  `bool` now raises a `TypeError` instead of having the value converted to a string.

### Removed
- `SignatureValidationServiceInterface`. Nothing in this package used it, and framework
  integrations define their own.

### Fixed
- Nullable parameters are now declared explicitly (`?int $width = null`), removing the
  implicit nullable parameter deprecation raised by PHP 8.4 and later.
- Tests no longer read the orientation static properties through the `HasOrientation` trait,
  which PHP deprecates.
- `markFit()` now throws `InvalidMarkFitException`, as documented, instead of `InvalidFitException`.
  Code that catches `InvalidFitException` around `markFit()` must catch `InvalidMarkFitException`
  or `GlideUrlException` instead.
- `markWidth()`, `markHeight()`, `markX()`, `markY()`, `markPad()` and `orientation()` accept
  integers, as documented, including from code that declares `strict_types=1`. Previously an
  integer raised a `TypeError` under strict types.
- Absolute dimensions beyond the integer range now clamp to `PHP_INT_MAX`. Previously they
  wrapped to an unrelated number and raised a warning.

## [2.0.0] - 2025-03-23
### Changed
- Upgrading to league/glide ^3.0.0

## [1.0.0] - 2022-09-20

### Added
- Height and width parameter can be cleared by calling `height()` or `width()` with no argument.
  This also applies to `size()` - both `width` and `height` arguments are optional and the 
  relevant Glide parameter is removed as appropriate
- Filters can be cleared by calling `filt()` with no arguments
- Flip can be cleared by calling `flip()` with no arguments
- Orientation can be cleared by calling `orientation()` with no arguments
- Most watermark parameters can be cleared:
  - `mark()`
  - `markWidth()`
  - `markHeight()`
  - `markX()`
  - `markY()`
  - `markPad()`
- Glide FluentUrlBuilder instances can now be cloned using the `FluentUrlBuilder::clone()`
- Avif support via `FluentUrlBuilder::avif()`
- Added fill-max format for "fit" parameter

### Fixed
- Setting an encoding option without an explicit quality value clears the quality parameter

## [0.3.0] - 2022-03-14

###Changed
- Upgrading to league/glide 2.0.0