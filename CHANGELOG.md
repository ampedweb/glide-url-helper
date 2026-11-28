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
### Added
- Each enum has a `tryParse()` method, which returns the case for a case or its string value,
  or `null` when the string matches no case.
- `jxl()`, `tiff()` and `heic()` encode the image to JPEG XL, TIFF and HEIC (`fm=jxl`,
  `fm=tiff`, `fm=heic`). Glide's GD driver cannot encode these formats, so a Glide server needs
  the Imagick or vips driver for them, and Glide 4.2 or later for JPEG XL.
- A `Format` enum lists Glide's `fm` values: `Avif`, `Gif`, `Heic`, `Jpeg`, `ProgressiveJpeg`,
  `JpegXl`, `Png`, `Tiff` and `Webp`.

### Changed
- PHP ^8.5 is now required. The package is tested on PHP 8.5 and 8.6.
- `league/glide` ^4.2 is now required (was ^3.0), which requires intervention/image ^4.2. An
  application must upgrade its Glide server to 4.2 or later. The same input produces the same
  signed URL as before.
- Methods and properties declare native types, and fluent methods return `static`. An argument
  of the wrong type raises a `TypeError` instead of a library exception or a PHP warning. A
  subclass that overrides a method or redeclares a property must match the new type. Calling
  `getPath()` or `url()` before `setPath()` raises an uninitialised property `Error` instead of
  a `TypeError`.
- The constant interfaces `Border`, `Crop`, `Filter`, `Fit`, `Flip`, `Position` and `Rotate`
  are now string-backed enums in the `AmpedWeb\GlideUrl\Enums` namespace, with PascalCase case
  names. `fit()`, `markFit()`, `markPos()`, `cropToPosition()`, `border()`, `filt()`,
  `filter()`, `flip()` and `orientation()` accept a case or its string value, so
  `->fit('crop')` still works, and they put the same string in the URL as before. To upgrade:
  - Change `use AmpedWeb\GlideUrl\Interfaces\<Name>;` to `use AmpedWeb\GlideUrl\Enums\<Name>;`.
    The `Interfaces` namespace no longer exists.
  - Rename each constant to its case. An old name raises an undefined constant `Error`.
    - `Border`: `OVERLAY`, `SHRINK`, `EXPAND` become `Overlay`, `Shrink`, `Expand`.
    - `Crop` and `Position`: `TOP_LEFT`, `TOP`, `TOP_RIGHT`, `LEFT`, `CENTER`, `RIGHT`,
      `BOTTOM_LEFT`, `BOTTOM`, `BOTTOM_RIGHT` become `TopLeft`, `Top`, `TopRight`, `Left`,
      `Centre`, `Right`, `BottomLeft`, `Bottom`, `BottomRight`. The values stay `center` and
      `crop-center`.
    - `Filter`: `GREYSCALE`, `SEPIA` become `Greyscale`, `Sepia`.
    - `Fit`: `CONTAIN`, `CROP`, `FILL`, `FILL_MAX`, `MAX`, `STRETCH` become `Contain`, `Crop`,
      `Fill`, `FillMax`, `Max`, `Stretch`.
    - `Flip`: `BOTH`, `HORIZONTAL`, `VERTICAL` become `Both`, `Horizontal`, `Vertical`.
    - `Rotate`: `AUTO` becomes `Auto`; `R0`, `R90`, `R180` and `R270` keep their names.
  - Add `->value` wherever a constant was used as a string (`Fit::Crop->value`). These uses
    raise an `Error` or `TypeError`: concatenation, `sprintf()`, an array key, a typed constant
    or property default (`const string X = Fit::Crop`), and `implements` or `extends` on one of
    the old interfaces.
  - These uses fail without any error, so check them by hand: `'crop' === Fit::Crop`,
    `'crop' == Fit::Crop`, `in_array('crop', [Fit::Crop])` and a `match` on the string are all
    false; an untyped constant or property (`const X = Fit::Crop;`) holds the case object;
    `interface_exists(Fit::class)` is false; and `ReflectionClass::getConstants()` and
    `constant()` return cases. After `preset()` with a case in its parameter array,
    `getParams()` holds the case rather than the string, though the URL and signature are
    unchanged.
- Every source file declares `strict_types=1`. Path and URL closures must return a `string`
  or a `Stringable`, which is converted to a string. A closure returning an `int`, `float` or
  `bool` now raises a `TypeError` instead of having the value converted to a string.

### Removed
- `SignatureValidationServiceInterface`. Nothing in this package used it, and framework
  integrations define their own.
- The public static properties `$ORIENTATION_*` and `$MARKPOS_*`. Pass a `Rotate` or `Position`
  case instead, or its string value. Reading one raises an
  `Error: Access to undeclared static property`. To upgrade, replace each property with its case:
  - `$ORIENTATION_AUTO`, `$ORIENTATION_0`, `$ORIENTATION_90`, `$ORIENTATION_180`,
    `$ORIENTATION_270` become `Rotate::Auto`, `Rotate::R0`, `Rotate::R90`, `Rotate::R180`,
    `Rotate::R270`.
  - `$MARKPOS_TOP_LEFT`, `$MARKPOS_TOP`, `$MARKPOS_TOP_RIGHT`, `$MARKPOS_LEFT`,
    `$MARKPOS_CENTER`, `$MARKPOS_RIGHT`, `$MARKPOS_BOTTOM_LEFT`, `$MARKPOS_BOTTOM`,
    `$MARKPOS_BOTTOM_RIGHT` become `Position::TopLeft`, `Position::Top`, `Position::TopRight`,
    `Position::Left`, `Position::Centre`, `Position::Right`, `Position::BottomLeft`,
    `Position::Bottom`, `Position::BottomRight`.

### Fixed
- Nullable parameters are now declared explicitly (`?int $width = null`), removing the
  implicit nullable parameter deprecation raised by PHP 8.4 and later.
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