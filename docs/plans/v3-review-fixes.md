# Plan: resolve the v3.0.0 review findings

Slug: `v3-review-fixes`. Branch: `feature/v3-review-fixes`, created from `dev` before the first change.
Source of findings: the review at https://claude.ai/artifact/9ZmTWbv54G2rCzPDznemb7 (IDs G1 to R6 below).

## 1. Goal

Resolve all 52 findings of the v3.0.0 pre-release review on `feature/v3-review-fixes`, so that `dev` can be
released as v3.0.0 once the branch is merged.

## 2. Verified

Each claim the plan depends on, with the text relied on and its file. Paths starting `../` are the local
checkout of the Laravel integration, read only.

| # | Claim | Quote | File |
|---|---|---|---|
| 1 | `pixel()` defaults to 0 and clamps to 0 | `public function pixel(int $pixelation = 0): static` and `$pixelation = max(0, $pixelation);` | `src/Can/HasEffects.php` |
| 2 | The server rejects a pixel size of 0 | `throw new InvalidArgumentException('Invalid pixelation size. Must be int<1, max>');` | `vendor/intervention/image/src/Modifiers/PixelateModifier.php` |
| 3 | The library accepts any four hex digits as a colour | `$argbRegex = '/^[0-9A-F]{4}$/';` | `src/Can/HasColourParser.php` |
| 4 | Glide publishes its four colour patterns as constants, and needs decimal alpha digits | `public const SHORT_ARGB = '/^[0-9]{1}[0-9a-f]{3}$/i';` and `public const LONG_ARGB = '/^[0-9]{2}[0-9a-f]{6}$/i';` (beside `SHORT_RGB` and `LONG_RGB`) | `vendor/league/glide/src/Manipulators/Helpers/Color.php` |
| 5 | The colour docblock says 140 names | "In addition to the 140 color names supported by all modern browsers" | `src/Can/HasColourParser.php` |
| 6 | A test expects `AFFF` to be accepted | `$this->glideUrl->border(8, 'afff');` then `sprintf('%s,%s,%s', 8, 'AFFF', Border::Overlay->value),` | `tests/Unit/BorderTest.php` |
| 7 | A negative dimension keeps its magnitude today | `return (int) ltrim($value, '-');` | `src/Can/HasDimensionParser.php` |
| 8 | Tests pin the magnitude, the saturation and the leading-zero cases | `$this->assertEquals(999999999, $this->mock->parseDimension(-999999999));`, `$this->assertSame(PHP_INT_MAX, $this->mock->parseDimension('99999999999999999999'));`, `$this->assertSame(7, $this->mock->parseDimension('007'));` | `tests/Unit/DimensionParserTest.php` |
| 9 | `markFit()` validates against the whole `Fit` enum | `$markFit = Fit::tryParse($fit) ?? throw new InvalidMarkFitException();` | `src/Can/HasWatermarks.php` |
| 10 | Glide's watermark fit allowlist has no `fill`, `fill-max` or `cover` | `$fitMethods = [ 'contain', 'max', 'stretch', 'crop', 'crop-top-left',` (continues with the other eight crop positions) | `vendor/league/glide/src/Manipulators/Watermark.php` |
| 11 | Glide's watermark position default is `bottom-right` | `return 'bottom-right';` | `vendor/league/glide/src/Manipulators/Watermark.php` |
| 12 | `markPos()` with no argument writes `center` today | `$this->assertSame('center', $this->glideUrl->getParams()['markpos']);` in `testMarkPosDefaultsToCentre` | `tests/Unit/WatermarksTest.php` |
| 13 | `dpr()` takes an integer | `public function dpr(int $ratio = 1): static` | `src/Can/HasPixelDensity.php` |
| 14 | Glide accepts any numeric `dpr` up to 8 | `if ($dpr < 0 \|\| $dpr > 8) {` then `return 1.0;` then `return (float) $dpr;` | `vendor/league/glide/src/Manipulators/Size.php` |
| 15 | Glide ignores a non-positive width | `return $w <= 0 ? null : $w;` | `vendor/league/glide/src/Manipulators/Size.php` |
| 16 | Glide reads `cover`, `crop` and positioned crops as `cover` | `if (in_array($fit, ['contain', 'fill', 'max', 'stretch', 'fill-max', 'cover'], true)) {` and `if (preg_match('/^(crop\|cover)(-top-left\|-top\|-top-right\|-left\|-center\|-right\|-bottom-left\|-bottom\|-bottom-right?)*$/', $fit)) {` then `return 'cover';` | `vendor/league/glide/src/Manipulators/Size.php` |
| 17 | `quality()` does not clamp | `if ($quality !== null) {` then `$this->buildParams['q'] = $quality;` | `src/Can/HasEncode.php` |
| 18 | Glide discards an out-of-range quality | `\|\| $q < 0` and `\|\| $q > 100` then `return $default;` | `vendor/league/glide/src/Api/Encoder.php` |
| 19 | Glide passes no quality to the GIF and PNG encoders | `case 'gif':` `case 'png':` `$encoderOptions['interlaced'] = $shouldInterlace;` | `vendor/league/glide/src/Api/Encoder.php` |
| 20 | Builder methods return the class, not `static` | `public function setPath(string $path): FluentUrlBuilder` | `src/FluentUrlBuilder.php` |
| 21 | Parameters passed to `preset()` can overwrite `p` | `$this->buildParams = array_merge($this->parsePresets($presets), $params);` | `src/FluentUrlBuilder.php` |
| 22 | The builder class is open to extension, with protected members | `class FluentUrlBuilder implements Stringable` and `protected array $buildParams = [];` | `src/FluentUrlBuilder.php` |
| 23 | The no-argument convention is to clear | "Calling a setter with no argument clears its parameter (`width()`, `filt()`, `flip()`, `mark()` and others)." | `CLAUDE.md` |
| 24 | Project notes that go stale | "`static`, while `FluentUrlBuilder`'s own fluent methods return `FluentUrlBuilder`.", "No linter or CI configuration exists in the repository.", "Protected parser methods are tested through `tests/Unit/MockColourParser.php`", "refuses anything below 8.5." | `CLAUDE.md` |
| 25 | Integrations are meant to use closures | "Framework integrations use these." | `CLAUDE.md` |
| 26 | The PHP floor is 8.5 | `"php": "^8.5"` | `composer.json` |
| 27 | The README states the same floor | "* PHP ^8.5" | `README.md` |
| 28 | PHPUnit 13 runs on PHP 8.4 | `"php": ">=8.4.1",` | `vendor/phpunit/phpunit/composer.json` |
| 29 | Glide 4.2 needs PHP 8.3 | `"php": "^8.3",` | `vendor/league/glide/composer.json` |
| 30 | Changelog lines that go stale | "The package is tested on PHP 8.5 and 8.6.", "fluent methods return `static`.", "A subclass that overrides a method or redeclares a property must match the new type." | `CHANGELOG.md` |
| 31 | The Laravel integration calls `build()` | `$glideUrl = glide_url('cat.png')->build();` | `../laravel-glide-in-a-box/tests/Feature/ImageResponseTest.php` |
| 32 | The Laravel integration composes the builder and does not extend it | `return new FluentUrlBuilder($app->make(UrlBuilder::class));` | `../laravel-glide-in-a-box/src/Providers/PackageServiceProvider.php` |
| 33 | The Laravel integration, and so its pages, target 2.x | `"ampedweb/glide-url-helper": "^2.0",` | `../laravel-glide-in-a-box/composer.json` |
| 34 | `InvalidSizeException` exists | `class InvalidSizeException extends GlideUrlException` | `src/Exceptions/InvalidSizeException.php` |
| 35 | The signing key is local to the test base class | `$signatureKey =  'v-LK4WCdhcfcc%jt*VC2cj%nVpu...` inside `setUp()` | `tests/TestCase.php` |
| 36 | A directory inside the checkout is already ignored for test artefacts | `/.phpunit.cache/` | `.gitignore` |
| 37 | Task work needs its own branch | "Before the first change, create `feature/<slug>` from `dev`" | `CLAUDE.md` |
| 38 | Glide skips brightness when the parameter is absent, and the same shape guards contrast, gamma, sharpen and blur | `if ($brightness !== null) {` then `$image->brightness($brightness);` | `vendor/league/glide/src/Manipulators/Brightness.php` |
| 39 | Glide's watermark opacity default is 100 | `if (!is_numeric($markalpha)) {` then `return 100;` | `vendor/league/glide/src/Manipulators/Watermark.php` |
| 40 | An absent `markfit` reaches Glide's size step as null, which resolves to `contain` | `'fit' => $markfit,` | `vendor/league/glide/src/Manipulators/Watermark.php` |
| 41 | Glide's fit fallback is `contain` | `return 'contain';` | `vendor/league/glide/src/Manipulators/Size.php` |
| 42 | The `dpr()` docblock requires a width or a height | "You must specify either a width, a height, or both for this parameter to work." | `src/Can/HasPixelDensity.php` |
| 43 | Glide uses the image's own size when both are absent | `if (is_null($width) and is_null($height)) {` then `$width = $image->width();` | `vendor/league/glide/src/Manipulators/Size.php` |
| 44 | The `cropToPosition()` docblock states a default the parameter does not have | "Default is `crop-center` and is the same as crop." | `src/Can/HasCrop.php` |
| 45 | The `size()` docblock covers omitting one argument only | "If $width is not passed, the width Glide parameter is removed and the height parameter is set" | `src/Can/HasSize.php` |
| 46 | The colour names are a mutable instance property | `protected array $colours = [` | `src/Can/HasColourParser.php` |
| 47 | The relative clamp's lower bound cannot trigger, because the pattern admits digits only | `$numberRegex = '/^([0-9]+)/';` then `$number = max(0, $number);` | `src/Can/HasDimensionParser.php` |
| 48 | Today's no-argument defaults for the adjustment and blur setters | `public function bri(int $brightness = 0): static`, `public function gam(float $gamma = 1.0): static` (and `con` and `sharp` at 0), `public function blur(int $blur = 0): static` | `src/Can/HasAdjustments.php`, `src/Can/HasEffects.php` |
| 49 | Today's no-argument defaults for the watermark fit and opacity | `public function markFit(Fit\|string $fit = Fit::Contain): static` and `public function markAlpha(int $alpha = 100): static` | `src/Can/HasWatermarks.php` |
| 50 | Two docblock texts that stage 7 corrects | "See colors {@link https://glide.thephpleague.com/1.0/api/background/}" and "Sets the colour border." | `src/Can/HasBackground.php`, `src/Can/HasBorder.php` |

Run results relied on, from the review, as further evidence: the suite passes (174 tests) and PHPStan level
10 is clean on PHP 8.5.4; a URL using every setter came out byte-identical on PHP 8.4.19; a script counted
141 colour names in the library and 141 in Glide, the same set; `pixel=0`, `border=49w,red,shrink` and a
centred watermark with `markx=50` were rendered through a Glide 4.2 server on the GD driver. A search of
the local Laravel checkout (branch `dev`) for `extends FluentUrlBuilder` and for mocks of the class found
none.

## 3. Decisions

Made by the user before and at approval:

1. A no-argument call clears the parameter for every setter that writes one parameter (A2, G1). The three
   composite setters `crop()`, `cropToPosition()` and `cropToFocalPoint()` keep their required arguments;
   what they write is cleared through `width()`, `height()` and `fit()`.
2. `composer.json` requires `php: ^8.4` (A5).
3. Colour and dimension parsing become value types now (S1, A3).
4. A zero or negative size throws `InvalidSizeException` (G11, A4).
5. `markFit()` and `fit()` accept `Fit|Crop|string`, checked at run time (G3, G9).
6. A format call with no quality keeps clearing `q`; the docblocks state it (G7).
7. A GitHub Actions workflow is added (R5).
8. No brainstorm round.
9. `FluentUrlBuilder` becomes `final`.

10. The `LICENSE` copyright line is `Copyright (c) 2021 Chris Powell`.
11. `Dimension` throws `InvalidDimensionException` for a negative value (watermark sizes, offsets and
    border width), so `markWidth(-5)` and `width(-5)` both throw. Zero stays valid, because a zero offset
    is meaningful. This replaces today's magnitude (rows 7 and 8).

Approval, given on 2026-11-28:

- **Commit choice: one commit per stage.** This covers the initial implementation of each stage only.
  Follow-up work afterwards (review feedback, refactors, fixes) is ordinary follow-up commits, never an
  amend to keep a stage at one commit.
- **Run mode: in parallel.** Stages with no dependency path between them run concurrently, each in a
  worktree-isolated subagent, in the waves listed in section 4. `work-parallel` governs how.

Rulings after implementation, given on 2026-11-28, on two points the plan was silent about:

- **`border()` with a colour and no width throws `InvalidDimensionException`.** As built by stage 7 it
  removed the border and ignored the colour.
- **`format()` keeps an earlier quality in place**, as built by stage 6, and a test pins it. The format
  methods such as `webp()` keep removing it when called with no quality (decision 6).

## 4. Options

1. **One branch, twelve stages partitioned by file, run in five parallel waves (recommended).** Blast
   radius: every file under `src/Can`, `FluentUrlBuilder`, two enums, every test file, the root
   documentation and packaging files, and the new directories `src/Values/`, `tests/Support/` and
   `.github/`. Consumer impact: every item in the changelog's upgrade notes is a breaking change, and one
   changes rendered output without an error: `markPos()` with no argument now clears, so Glide places the
   watermark `bottom-right` where it was `center` (rows 11 and 12). `dpr()`, `markFit()` and `markAlpha()`
   with no argument write 1, `contain` and 100 today (rows 13, 49), which are Glide's own defaults (rows 14, 39, 40, 41), so their
   output does not change. For `bri()`, `con()`, `gam()`, `sharp()` and `blur()` Glide has no default: it
   skips the operation when the parameter is absent (row 38), where today it runs it with 0, or 1.0 for
   gamma (row 48). Whether those two renders are identical is not yet verified; stage 4 checks it and stage 12
   records the result. Reasoning: the user asked for parallel
   work where it is quicker; each `src/Can` trait file and its test file is owned by exactly one stage; the
   files every stage wants to touch (`CHANGELOG.md`, `README.md`, `CLAUDE.md`) are held back for one final
   stage, which removes the main source of conflict.
2. **Same twelve stages, run in order.** Same blast radius, no worktrees, twelve steps where option 1 has five.
3. **Two branches: breaking API changes first, then tests, docblocks and packaging.** Smaller reviews, but
   the docblocks and tests live in the same files as the API changes, so the second branch re-edits every
   file the first one touched.

Waves under option 1: stages 1, 2, 3; then 4, 5, 6, 7, 11; then 8, 10; then 9; then 12.

## 5. Stages

One stage is one commit. Each stage also does the following for the files it owns, without a separate
stage: adds a message naming the rejected value to every exception it throws (G14); replaces a regex end
anchor `$` with `\z` (G13); removes `@package` tags, stale trait names and name-only docblocks (D10);
points its Glide documentation URL, whether in an `@link` or an `@see` tag, at the `/4.0/` page after
fetching that page to confirm it loads, a read-only request to a public site outside the checkout (D9);
uses `assertSame` for identity checks and removes its own `test*ParsesItsGlideValueIntoTheCase` method
(T10, T11).

### Stage 1 `scaffold`: tooling floor and render harness

Depends on: none.
Files: `composer.json`, `composer.lock`, `tests/TestCase.php`, `tests/Support/GlideServer.php` (new),
`tests/Unit/GlideServerSmokeTest.php` (new).
Outcome: `php: ^8.4` (A5); `ext-gd` in `require-dev`; the signing key becomes a constant on
`tests/TestCase.php` that the harness reads; a test helper that takes a builder URL, validates its signature
with Glide's `Signature::validateRequest`, serves it through a real Glide 4.2 server on the GD driver
against a 200x100 source and a 40x20 watermark, and returns the rendered image. The harness keeps its
source, watermark and cache under `.phpunit.cache/glide-harness/`, which is inside the checkout and
already ignored (row 36). This is the base that T1 needs.
Outside the checkout: `composer update --lock` reads Packagist metadata (read-only).
Proving check: the smoke test renders an unmodified URL at 200x100 and rejects a tampered signature;
`vendor/bin/phpunit` and `vendor/bin/phpstan analyse` pass on PHP 8.5; `mise exec php@8.4 -- vendor/bin/phpunit`
passes on PHP 8.4.19.

### Stage 2 `tdd`: Colour and Dimension value types

Depends on: none.
Files: `src/Values/Colour.php` (new), `src/Values/Dimension.php` (new), `tests/Unit/ColourTest.php` (new),
`tests/Unit/DimensionTest.php` (new).
Outcome: two final classes, each built by a static `parse()` that throws `InvalidColourException` or
`InvalidDimensionException` with a message. `Colour` accepts a named colour, three or six hex digits, one
decimal digit plus three hex digits, or two decimal digits plus six hex digits; the names are a class
constant, which replaces the mutable `$colours` property in row 46 (A3). `Dimension` accepts a non-negative integer
or integer string, saturating at `PHP_INT_MAX`, or a relative value, which it normalises (`007w` becomes
`7w`, `4452w` becomes `100w`); a negative throws (decision 11). Its
docblocks say that a decimal is rejected and that Glide ignores a zero size (D7 for dimensions). One
variable holds one meaning and the unreachable lower clamp in row 47 is gone (S3). Resolves G2, G10, G13, D2 and
the regex part of S2.
Test evidence: `AFFF`, `ABCD` and `FFFFFFAA` throw; `5ABC` and `50FF0000` parse; every hex form `Colour`
accepts matches one of Glide's four pattern constants (row 4) and every hex-like form it rejects matches
none; every name in the constant resolves through Glide's `Color::getHexFromColorName()`; `"fff\n"`
throws; `007w` gives `7w`, and Glide's `Helpers\Dimension` reads `7w` of a 200 pixel width as 14;
`99999999999999999999` gives `PHP_INT_MAX` and `007` gives 7 (row 8); `-5` and `-999999999` throw, where
row 8 shows the magnitude pinned today.

### Stage 3 `tdd`: builder core and its first setter

Depends on: none.
Files: `src/FluentUrlBuilder.php`, `src/Concerns/WritesParams.php` (new), `src/Can/HasPixelDensity.php`,
`tests/Unit/FluentUrlTest.php`, `tests/Unit/PixelDensityTest.php`.
Outcome: the class is `final`, and its properties and its `parsePresets()`, `buildUrl()` and
`closureResultToString()` helpers are `private` (decision 9). `setPath()`, `setPathClosure()`,
`setUrlClosure()`, `preset()`, `build()` and `clone()` return `static`, so one rule covers every fluent
method and the changelog sentence in row 30 becomes true (A1, R1). A private helper trait gives setters
one clear-on-null writer and one clamp (S2). `dpr()` is converted here as the helper's first caller, so
the helper is exercised in the commit that adds it: it takes `int|float|null`, clamps to 1 to 8 and
clears with no argument (G4, A2), and its docblock drops the width-or-height requirement in row 42,
which row 43 shows to be false, and names `$ratio` (D6). `preset()` keeps its own `p` when the parameter array also has one and omits `p` for an
empty list (A7). Docblocks state that `build()` resets, that `setPath()` keeps parameters and that
`custom()` ignores them (S4). `testSubsequentOptionsOverrideExistingOnes`, `testSetAndGetPath` and the
misspelt test name go (T10, T11).
Test evidence: `build()` after `width(10)` leaves no parameters (T2); `preset()` after `width(10)` leaves
only the preset and its own parameters, and `custom()` after `width(10)` sends only what it was given (T4);
`preset('a', ['p' => 'b'])` keeps `a` and `preset([])` has no `p` (A7); `url()` and `custom()` with a path
closure put the transformed path in the URL and the signature validates against it, on a builder the
test constructs with its own key so that it needs nothing from `tests/TestCase.php` (T5);
`ReflectionClass::isFinal()` is true and each of the six methods reports a `static` return type; `url()`
before `setPath()` raises `Error`; `dpr(1.5)` stores 1.5 and Glide's `Size::getDpr()` reads 1.5; `dpr(9)`
stores 8; `dpr()` removes a value set before; Glide's `Size` manipulator, run directly on a 200x100 GD
image with only `dpr=2`, returns 400x200, pinning the corrected docblock without the stage 1 harness.

### Stage 4 `tdd`: single-value setters

Depends on: 1, 3.
Files: `src/Can/HasAdjustments.php`, `HasEffects.php`, `HasFlip.php`, `HasOrientation.php`;
`tests/Unit/AdjustmentsTest.php`, `EffectsTest.php`, `FlipTest.php`, `OrientationTest.php`.
Outcome: `bri()`, `con()`, `gam()`, `sharp()`, `blur()` and `pixel()` clear when called with no argument
(A2). `pixel()` clamps to 1 to 1000 (G1). Docblock ranges match the code (D1, D5).
Test evidence: `pixel()` leaves no `pixel` key, and `pixel(0)`, `pixel(1)` and `pixel(1000)` each render
through the harness without an exception (T1); each of `brightness()`, `contrast()`, `gamma()`,
`sharpen()` and `pixelate()` writes its own key (T3); each no-argument call removes a value set before it;
for each of `bri`, `con`, `sharp` and `blur` at 0 and `gam` at 1.0, a harness render with the value is
compared pixel for pixel with a render without it. The committed test asserts whichever result is found,
equal or different, and a difference becomes a changelog entry in stage 12.

### Stage 5 `tdd`: size and crop

Depends on: 1, 3.
Files: `src/Can/HasSize.php`, `HasCrop.php`, `src/Enums/Fit.php`, `src/Enums/Crop.php`;
`tests/Unit/SizeTest.php`, `CropTest.php`.
Outcome: `width()`, `height()`, `size()`, `crop()`, `cropToPosition()`, `cropToFocalPoint()` and
`cropToBoundingBox()` throw `InvalidSizeException` for a zero or negative width or height (G11, A4).
`cropToFocalPoint()` clamps `x` and `y` to 0 to 100 and rejects a zoom of `NAN` (G5). `Fit` gains `Cover`.
One resolver, a static method in `src/Enums/Fit.php`, turns a `Fit|Crop|string` into the Glide value, and
`fit()` uses it and clears with no argument (G9, A2). `cropToBoundingBox()` with no arguments clears `crop`; with some but not all it throws
`InvalidCropException` (A2). The sixteen `@see` tags in the two enums resolve (D8). The `cropToPosition()`
docblock loses the default in row 44 and the `size()` docblock also covers omitting both arguments, where
row 45 covers one (D7 for these files).
Test evidence: `width(0)` and `crop(-1, 5)` throw; `cropToFocalPoint(50, 50, -5, 40)` stores `crop-0-40`
and renders 50x50 through the harness (T1); `fit('cover')`, `fit(Crop::TopLeft)` and `fit('crop-top-left')`
are stored and Glide's `Size::getFit()` reads each as `cover` (row 16); the duplicate fit test goes (T10).

### Stage 6 `tdd`: encode

Depends on: 1, 3.
Files: `src/Can/HasEncode.php`, `src/Exceptions/InvalidFormatException.php` (new);
`tests/Unit/EncodeTest.php`, `FormatTest.php`.
Outcome: `quality()` clamps to 0 to 100 (G6). A public `format(Format|string|null)` sets `fm`, clears it
with no argument and throws `InvalidFormatException` for an unknown string (A6, A2). Docblocks state that
a format call with no quality clears `q` (G7), that Glide 4.2 ignores quality for PNG and GIF (G8, row
19), and that `quality()` with no argument clears (D7 for this file). The commented-out block and its
`@todo` go (T11).
Test evidence: `quality(500)` stores 100 and `quality(-5)` stores 0; `quality(60)` alone stores 60 (T8);
`format(Format::Webp)`, `format('webp')` and `format()` behave as stated; `quality(60)->webp()` has no `q`.

### Stage 7 `tdd`: background and border

Depends on: 1, 2, 3.
Files: `src/Can/HasBackground.php`, `HasBorder.php`; `tests/Unit/BackgroundTest.php`, `BorderTest.php`.
Outcome: both use `Colour` and `Dimension` and no longer use the parser traits (S1). `bg()` and `border()`
with no arguments clear (A2); `border()` with a width and no colour throws `InvalidColourException`. The
border docblock states that Glide fails when a shrink border is wider than half the image, which the
library cannot check without the image (G12). The background link and the border colour sentence in row 50
are corrected (D7 for these files).
Test evidence: `border(8, 'afff')` throws where the test expects `AFFF` today (T9, row 6); `bg('5ABC')`
renders through the harness (T1); `bg('nope')` and `border('x', 'red')` throw through the public setters;
`bg()` and `border()` remove a value set before.

### Stage 8 `tdd`: watermarks

Depends on: 1, 2, 3, 5.
Files: `src/Can/HasWatermarks.php`; `tests/Unit/WatermarksTest.php`.
Outcome: `markFit()` accepts `Fit|Crop|string|null` through stage 5's resolver, allows `contain`, `max`,
`stretch`, `crop` and the nine crop positions, and throws `InvalidMarkFitException` for anything else
(G3). `markFit()`, `markPos()` and `markAlpha()` clear with no argument (A2). The five dimension setters
share one private writer and use `Dimension` (S1, S2). Docblocks drop the false "Ignored if `markpos` is
set to center" and state Glide's `bottom-right` default (D3, D4, row 11).
Test evidence: `markFit('fill')`, `markFit(Fit::FillMax)` and `markFit(Fit::Cover)` throw (T9);
`markFit(Crop::TopLeft)` and `markFit(Fit::Crop)` are stored and Glide's `Watermark::getFit()` returns
them; `markWidth('nope')` and `markY('nope')` throw (T8); a watermark with
`markPos(Position::Centre)->markX(50)` renders offset through the harness, pinning the corrected docblock
(T1); `markPos()` leaves no `markpos` key.

### Stage 9 `scaffold`: remove the parser traits

Depends on: 7, 8.
Files: deletes `src/Can/HasColourParser.php`, `src/Can/HasDimensionParser.php`,
`tests/Unit/MockColourParser.php`, `MockDimensionParser.php`, `ColourParserTest.php`,
`DimensionParserTest.php`.
Outcome: no parser trait, no `Mock*Parser` class, no pasted colour list in a test (S1, A3, T10).
Proving check: `grep -rn "HasColourParser\|HasDimensionParser\|MockColourParser\|MockDimensionParser" src tests`
finds nothing; `vendor/bin/phpunit` and `vendor/bin/phpstan analyse` pass.

### Stage 10 `scaffold`: contract pins

Depends on: 5, 6.
Files: `tests/Unit/EnumValuesTest.php` (new), `tests/Unit/ExceptionHierarchyTest.php` (new).
Outcome: every case of every enum is pinned to its literal Glide value (T6); every exception is pinned to
its parent and to `GlideUrlException` (T7). Tagged `scaffold` because the behaviour already exists, so
there is no failing-first step to take.
Proving check: with `Crop::Top` misspelt, then `Border::Shrink` misspelt, a test in `EnumValuesTest` fails;
with `InvalidFitException` re-parented to `\Exception`, a test in `ExceptionHierarchyTest` fails; with
each reverted, the suite passes.

### Stage 11 `scaffold`: release files

Depends on: 1.
Files: `LICENSE` (new), `.gitattributes` (new), `.gitignore`, `.github/workflows/tests.yml` (new).
Outcome: MIT licence text with the copyright line from decision 10 (R3). `export-ignore` for `/tests`,
`/docs`, `/.github`, `/CLAUDE.md`, `/mise.toml`, `/phpstan.neon`, `/phpunit.xml`, `/.gitattributes` and
`/.gitignore`, written without a trailing slash because a pattern ending in one does not match here; `.idea/` and `.phpunit.result.cache` ignored (R5). A workflow that runs PHPUnit and PHPStan
on PHP 8.4 and 8.5 with the GD extension, on pushes and pull requests to `dev` and `main` (R5).
Outside the checkout: action versions are looked up at implementation time (read-only).
Proving check: `git check-attr export-ignore -- tests docs .github CLAUDE.md mise.toml phpstan.neon phpunit.xml .gitattributes .gitignore`
reports `set` for each and `git check-attr export-ignore -- src composer.json LICENSE README.md CHANGELOG.md`
reports `unspecified` for each; `git status --short` no longer lists `.idea/` or `.phpunit.result.cache`;
the workflow file parses as YAML; each command in it gives the same result when run locally on PHP 8.4 and
8.5. The workflow itself ends "unverified, pending push".

### Stage 12 `scaffold`: changelog, README and project notes

Depends on: 4, 5, 6, 7, 8, 9, 10, 11.
Files: `CHANGELOG.md`, `README.md`, `CLAUDE.md`.
Outcome: `## Unreleased` records every behaviour change from stages 2 to 8 with its upgrade step, with the
`markPos()` output change called out and with stage 4's render comparison stated as found; records that the builder is `final` and can no longer be extended
or mocked, replacing the subclass sentence in row 30; says "tested on PHP 8.4 and 8.5" (R2); the two
headings gain their space (R6). The README states `PHP ^8.4`, has an install line and runnable examples
for the 3.0 API, and says the Laravel pages describe 2.x (R4, row 33). `CLAUDE.md` loses the four stale
texts in row 24 and describes the final class, the value types, the helper trait, the workflow and the
single no-argument convention.
Proving check: every fenced PHP example in the README runs against the branch and the URL it prints
validates with `Signature::validateRequest`; every `Unreleased` entry names a behaviour that a test from
stages 2 to 10 pins; `grep -n "8\.6" CHANGELOG.md` and `grep -n "8\.5" README.md` find nothing.

## 6. Finding to stage map

| Finding | Stage | Finding | Stage | Finding | Stage |
|---|---|---|---|---|---|
| G1 | 4 | A1 | 3 | D1 | 4 |
| G2 | 2, 7 | A2 | 3, 4, 5, 6, 7, 8 | D2 | 2 |
| G3 | 8 | A3 | 2, 9 | D3 | 8 |
| G4 | 3 | A4 | 5 | D4 | 8 |
| G5 | 5 | A5 | 1 | D5 | 4 |
| G6 | 6 | A6 | 6 | D6 | 3 |
| G7 | 6, documented | A7 | 3 | D7 | 2, 5, 6, 7 |
| G8 | 6, documented | T1 | 1, then 4, 5, 7, 8 | D8 | 5 |
| G9 | 5 | T2 | 3 | D9 | 3 to 8, shared paragraph |
| G10 | 2, part documented | T3 | 4 | D10 | 3 to 8, shared paragraph |
| G11 | 5 | T4 | 3 | S1 | 2, 7, 8, 9 |
| G12 | 7, documented | T5 | 3 | S2 | 2, 3, 8 |
| G13 | 2, shared paragraph | T6 | 10 | S3 | 2 |
| G14 | 2 to 8, shared paragraph | T7 | 10 | S4 | 3, documented |
| R1 | 3, 12 | T8 | 6, 8 | R4 | 12 |
| R2 | 12 | T9 | 7, 8 | R5 | 11 |
| R3 | 11 | T10 | 3 to 9 | R6 | 12 |
|  |  | T11 | 3 to 8 |  |  |

## 7. Out of scope

- Renaming `build()`, passing the path to the constructor, or changing what `custom()` returns. S4 is
  resolved by docblocks, because the Laravel integration calls `build()` (row 31).
- The Laravel documentation site and package, which are another repository. R4 is resolved in this README only.
- Removing the quality argument from `png()` and `gif()` (G8), validating a shrink border against the
  image (G12), and accepting decimal dimensions (G10). Each is documented instead.
- Pinning that Glide has no colour name the library lacks. The review script showed the sets are equal;
  Glide keeps its list inside a method, so a test can only prove the library's names all resolve.
- Running on PHP 8.6, and the Imagick and vips drivers.
- The release: the version heading in the changelog, the merge to `dev` and `main`, the tag and every push.

## 8. Acceptance criteria

1. `vendor/bin/phpunit` passes on PHP 8.5.4 and on PHP 8.4.19, and `vendor/bin/phpstan analyse` reports no
   errors at level 10 with no baseline and no `@phpstan-ignore` in `src`.
2. Each of the 18 mutations that survived in the review, reapplied to the branch, now fails the suite.
   The nineteenth changed an unreachable line that stage 2 removes.
3. No documented call produces a URL that makes the Glide 4.2 server throw on the GD driver, shown by the
   harness tests of stages 4, 5, 7 and 8.
4. The hand-back lists all 52 findings, each with the commit that resolved it.
5. The workflow is reported as "unverified, pending push". Corrected on 2026-11-28 after the stage 11
   review: the workflow runs on pushes to `dev` and `main` and on pull requests into them, so pushing the
   feature branch alone starts no run. The check is one of these, each expecting `completed` and `success`:
   after the user opens a pull request from `feature/v3-review-fixes` into `dev`,
   `gh run list --workflow tests.yml --branch feature/v3-review-fixes --limit 1`; or after the user merges
   into `dev` and pushes, `gh run list --workflow tests.yml --branch dev --limit 1`.
6. The agent has not pushed, merged or tagged.
