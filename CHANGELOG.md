# Changelog

All notable changes to this project will be documented in this file.

### Types of changes
- Added for new features.
- Changed for changes in existing functionality.
- Deprecated for soon-to-be removed features.
- Removed for now removed features.
- Fixed for any bug fixes.
- Security in case of vulnerabilities.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.0.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## Unreleased

## [4.0.0] - 2026-11-30
### Changed
- `AmpedWeb\GlideUrl\Values\Colour` is renamed `AmpedWeb\GlideUrl\Values\Color`, including
  `Color::parse()` and `Color::NAMES`. To upgrade, change the `use` statement and each `Colour::`
  to `Color::`.
- `InvalidColourException` is renamed `InvalidColorException`. A `catch` or `instanceof` that
  names `InvalidColourException` raises no error but never matches, so check those by hand. To
  upgrade, catch `InvalidColorException` (or `GlideUrlException`).
- The `$colour` parameter of `bg()`, `background()`, `border()` and `Color::parse()` is renamed
  `$color`. A named argument `colour:` raises `Error: Unknown named parameter $colour`. To
  upgrade, pass `color:`.
- `Position::Centre` and `Crop::Centre` are renamed `Center`. An old name raises an undefined
  constant `Error`. The values `center` and `crop-center` are unchanged, so URLs do not change.
  To upgrade, use `Position::Center` and `Crop::Center`.
- Exception messages use American spelling: `"%s" is not a Glide color: expected a color name,
  ...`, `A border of color "%s" needs a width.` and `A border of width "%s" needs a color.`. To
  upgrade, update any code that matches on the message text.

## [3.0.0] - 2026-11-28 [YANKED]
Withdrawn from Packagist on 2026-11-30, because its public API used British spellings (`Colour`,
`Centre`) that 4.0.0 renames. To upgrade from 2.x, go straight to 4.0.0 and read this section
together with 4.0.0's.

### Added
- Each enum has a `tryParse()` method, which returns the case for a case or its string value,
  or `null` when the string matches no case.
- Each enum has an `invalidValueMessage()` method, which words the rejection of a value: it
  names the value, what it was meant to be and every value of the enum. The setters that take
  a single enum use it, so each reports a rejected value the same way.
- `jxl()`, `tiff()` and `heic()` encode the image to JPEG XL, TIFF and HEIC (`fm=jxl`,
  `fm=tiff`, `fm=heic`). Glide's GD driver cannot encode these formats, so a Glide server needs
  the Imagick or vips driver for them, and Glide 4.2 or later for JPEG XL.
- A `Format` enum lists Glide's `fm` values: `Avif`, `Gif`, `Heic`, `Jpeg`, `ProgressiveJpeg`,
  `JpegXl`, `Png`, `Tiff` and `Webp`.
- `format()` sets the output format from a `Format` case or its Glide value and leaves the
  quality as it is, so `quality(60)->format('webp')` sends `q=60`. With no argument it removes
  `fm`. An unknown string throws the new `InvalidFormatException`.
- `Fit` has a `Cover` case (`cover`).
- `Fit::tryResolve()` returns the `Fit` or `Crop` case for a case or its string value, or `null`
  when the string matches neither.
- `fit()` and `markFit()` accept a `Crop` case or its value as well as a `Fit` case or its
  value, for example `fit(Crop::TopLeft)` or `fit('crop-top-left')`. Glide reads `crop`,
  `cover` and every crop position as `cover`, cropping to the position given.
- `dpr()` accepts a float, such as `dpr(1.5)`, which Glide reads as given.
- `fit()`, `bg()`, `background()`, `border()` and `cropToBoundingBox()` can be called with no
  argument, which removes their parameter. `cropToBoundingBox()` with some of its four
  arguments but not all throws `InvalidCropException`. `border()` with a width but no colour
  throws `InvalidColourException`, and with a colour but no width throws
  `InvalidDimensionException`.
- `AmpedWeb\GlideUrl\Values\Colour` and `AmpedWeb\GlideUrl\Values\Dimension` validate a
  colour and a dimension the way the setters do. `Colour::parse()` and `Dimension::parse()`
  return an object whose `value` is what Glide receives, or throw `InvalidColourException` or
  `InvalidDimensionException`. `Colour::NAMES` lists the 141 colour names Glide recognises.
- Every exception the library throws has a message that names the rejected value.

### Changed
- PHP ^8.4 is now required. The package is tested on PHP 8.4 and 8.5.
- `league/glide` ^4.2 is now required (was ^3.0), which requires intervention/image ^4.2. An
  application must upgrade its Glide server to 4.2 or later. The Glide upgrade on its own
  leaves the signed URL for the same input unchanged.
- Methods and properties declare native types, and fluent methods return `static`. An argument
  of the wrong type raises a `TypeError` instead of a library exception or a PHP warning.
  Calling `getPath()` or `url()` before `setPath()` raises an uninitialised property `Error`
  instead of a `TypeError`.
- `FluentUrlBuilder` is `final`, and its properties and helper methods are private, so it can
  no longer be extended, and a test double that extends it, such as a PHPUnit mock, can no
  longer be made. To upgrade, wrap the builder in a class of your own that calls it, and in a
  test use a real builder: `new FluentUrlBuilder(UrlBuilderFactory::create('/img/', 'a-key'))`.
- The traits in the `AmpedWeb\GlideUrl\Can` namespace are internal to `FluentUrlBuilder`. They
  now call each other and the private helpers of `AmpedWeb\GlideUrl\Concerns\WritesParams`, so
  a class of your own that uses one of them raises `Error: Call to undefined method`. To
  upgrade, wrap `FluentUrlBuilder` in that class and call the builder.
- Calling a setter with no argument removes its parameter, for every setter that writes one
  parameter. The Glide server then uses the value its `defaults` option or a preset in the URL
  sets for that parameter, and Glide's own behaviour when neither sets one. A value in the URL
  overrides both, so where a server default or a preset sets a parameter, the value these
  setters used to write overrode it and no longer does: `preset('soft')->blur()` used to send
  `blur=0` and now leaves the preset's blur in force. To keep sending a value, pass it
  (`blur(0)`). These setters used to write a value instead:
  - `markPos()` wrote `center`. Glide's default is `bottom-right`, so a watermark whose
    position was set with `markPos()` and no argument now renders in the bottom-right corner
    instead of the centre. To keep it centred, call `markPos(Position::Centre)`.
  - `bri()`, `con()`, `sharp()` and `blur()` wrote 0, and `gam()` wrote 1.0, as did their
    aliases `brightness()`, `contrast()`, `sharpen()` and `gamma()`. With the parameter absent
    and no server default or preset setting it, Glide skips the adjustment. On Glide's GD
    driver, `bri(0)`, `sharp(0)`, `blur(0)` and `gam(1.0)` render pixel for pixel the same as
    no parameter, but `con(0)` does not: a contrast of 0 changes some pixels by rounding. So
    `con()` with no argument now leaves the image untouched, where it used to apply that
    rounding.
  - `pixel()` and `pixelate()` wrote 0, which makes a Glide 4.2 server throw.
  - `dpr()` wrote 1, `markFit()` wrote `contain` and `markAlpha()` wrote 100. These are
    Glide's own defaults, so the image changes only where a server default or a preset sets
    one of them.
- `width()`, `height()`, `size()`, `crop()`, `cropToPosition()`, `cropToFocalPoint()` and
  `cropToBoundingBox()` throw `InvalidSizeException` for a width or height of zero or less,
  which Glide ignored. The builder is left as it was. To upgrade, pass a positive size, or call
  `width()`, `height()` or `size()` with no argument to remove the size.
- `cropToBoundingBox()` throws `InvalidCropException` for an `x` or `y` below zero. Glide
  applied no crop at all for such a box and served the whole image. Zero is still accepted. To
  upgrade, pass offsets of zero or more.
- `border()` and the watermark setters `markWidth()`, `markHeight()`, `markX()`, `markY()` and
  `markPad()` throw `InvalidDimensionException` for a negative dimension, which used to be sent
  as its magnitude (`-5` as `5`). Zero is still accepted. To upgrade, pass the value without
  its sign.
- `bg()`, `background()` and `border()` throw `InvalidColourException` for a hex colour whose
  alpha is written in hex digits, such as `AFFF`, `ABCD` or `FFFFFFAA`. Glide reads the alpha
  as one or two decimal digits, so it did not read these as written. To upgrade, write the
  alpha in decimal digits: `5FFF` or `50FFFFFF` for white at half opacity.
- `markFit()` accepts only the fits Glide's watermark code honours: `contain`, `max`,
  `stretch`, `crop` and the nine crop positions. `fill` and `fill-max`, which Glide ignored for
  a watermark, now throw `InvalidMarkFitException`, as does the new `cover`. To upgrade, use
  one of the accepted fits, or call `markFit()` with no argument for Glide's default of
  `contain`.
- `quality()`, and the quality given to a format method such as `webp()`, is clamped to 0 to
  100. A value outside that range used to be sent as given, and Glide then encoded at its
  default of 85; it now encodes at 100 or 0. To keep Glide's default, pass no quality.
- `preset()` keeps its own presets in `p` when the parameter array also has a `p`, which used
  to replace them. To upgrade, pass every preset in the first argument.
- `preset()` skips an empty preset name. `preset('')`, `preset([])` and `preset([''])` write no
  `p`, where they used to write an empty one, and `preset(['a', ''])` writes `p=a`, where it
  used to write `p=a,`. Glide ignored the empty name, so the image does not change and no
  upgrade step is needed.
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
- The traits `HasColourParser` and `HasDimensionParser`, with their protected methods such as
  `parseColour()` and `parseDimension()`, and the `$colours` property. To upgrade, use
  `Colour::parse()`, `Dimension::parse()` and `Colour::NAMES`.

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
- `pixel()` and `pixelate()` clamp to 1 to 1000. A size of 0 or less used to be sent as
  `pixel=0`, which makes a Glide 4.2 server throw; it is now sent as 1.
- `cropToFocalPoint()` clamps the focal point `x` and `y` to 0 to 100. A negative value used to
  produce a `fit` Glide cannot read, such as `crop--5-40`. A value above 100 used to be sent as
  given, which Glide renders as a centred crop; it is now sent as 100, so the crop moves to
  that edge. To keep a centred crop, pass 50. A zoom of `NAN` throws `InvalidCropException`.
- A relative dimension loses its leading zeros, so `'007w'` is sent as `'7w'`, which Glide can
  read.
- A hex colour or a dimension followed by a newline throws `InvalidColourException` or
  `InvalidDimensionException`, where it used to be accepted and sent with the newline. To
  upgrade, trim the value before passing it.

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

### Changed
- Upgrading to league/glide 2.0.0