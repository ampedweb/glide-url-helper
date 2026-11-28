# Plan: v3 loose ends

Branch: `feature/v3-loose-ends`, cut from `dev` at `a9b8d70`. Follows `docs/plans/v3-review-fixes.md`.

## 1. Goal

Before 3.0.0 is tagged, apply the owner's rulings of 2026-11-28 on the loose ends the v3 review fixes left:
three behaviour changes, four test pins, and one tidy of the enum-parsing and parameter-writing code.

## 2. Verified

Each row quotes the text relied on and names its file, as it stands on `dev` at `a9b8d70`. Renders ran through
`tests/Support/GlideServer.php` (Glide 4.2, GD driver, 200x100 source) on PHP 8.5.4.

| Row | Claim | Quote and file |
|---|---|---|
| 1 | `cropToBoundingBox()` checks the width and height but not `x` and `y`. | `src/Can/HasCrop.php`: `sprintf('%d,%d,%d,%d', $this->positiveSize($width), $this->positiveSize($height), $x, $y),` |
| 2 | Glide drops the whole crop when an offset is negative. | `vendor/league/glide/src/Manipulators/Crop.php`: `\|\| ($coordinates[2] < 0)` and `\|\| ($coordinates[3] < 0)`, followed by `return null;`. Render: `cropToBoundingBox(50, 50, -1, 10)` wrote `{"crop":"50,50,-1,10"}` and rendered 200x100; `cropToBoundingBox(50, 50, 10, 10)` rendered 50x50. |
| 3 | `mark('')` writes an empty `mark`. | `src/Can/HasWatermarks.php`: `$this->setOrClearParam('mark', $filename);`. `src/Concerns/WritesParams.php`: `if ($value === null) {` then `unset($this->buildParams[$key]);`, so only `null` removes. Run: `mark('')` gave `{"mark":""}`. |
| 4 | Glide renders no watermark for an empty `mark`. | `vendor/league/glide/src/Manipulators/Watermark.php`: `$path = (string) $this->getParam('mark');` then `if ($path === '') {` then `return null;`. Render: `mark('')` rendered 200x100 with no error. |
| 5 | An empty preset name is written to `p`. | `src/FluentUrlBuilder.php`: `return ['p' => implode(',', $presets)];` and `return ['p' => $presets];`, after `if ($presets === []) {` `return [];`. Run: `preset('')` gave `{"p":""}`, `preset([''])` gave `{"p":""}`, `preset(['a',''])` gave `{"p":"a,"}`. |
| 6 | Glide ignores a preset name it does not know, the empty one included. | `vendor/league/glide/src/Server.php`: `foreach (explode(',', (string) $params['p']) as $preset) {` then `if (isset($this->presets[$preset])) {`. Render: `preset('')` rendered 200x100. |
| 7 | Three setters write the parameter array directly. | `src/Can/HasEffects.php`: `$this->buildParams['filt'] = $parsedFilter->value;` and `unset($this->buildParams['filt']);`. `src/Can/HasFlip.php`: `$this->buildParams['flip'] = $parsedFlip->value;`. `src/Can/HasOrientation.php`: `$this->buildParams['or'] = $parsedRotation->value;` and `unset($this->buildParams['or']);`. |
| 8 | The shared writer's docblock and `CLAUDE.md` describe that gap. | `src/Concerns/WritesParams.php`: `Gives every setter the same way to write a Glide parameter`. `CLAUDE.md`: ``Setters write through it; `filt()`, `flip()` and `orientation()` still write `$buildParams` directly.`` |
| 9 | Three traits build the same rejection message. | `src/Can/HasEffects.php`: `'"%s" is not a Glide filter: expected one of "%s".',` with `implode('", "', array_column(Filter::cases(), 'value')),`. `src/Can/HasFlip.php`: `'"%s" is not a Glide flip: expected one of "%s".',`. `src/Can/HasOrientation.php`: `'"%s" is not a Glide orientation: expected one of "%s".',`. |
| 10 | Four more sites parse an enum strictly, each with its own wording. | `src/Can/HasEncode.php`: `return Format::tryFrom($format) ?? throw new InvalidFormatException(sprintf(` with `'"%s" is not a Glide format: expected one of %s.',`. `src/Can/HasBorder.php`: `'"%s" is not a Glide border method: expected "overlay", "shrink" or "expand".',`. `src/Can/HasCrop.php`: `'"%s" is not a Glide crop position: expected a Crop case or its value, such as "crop-top-left".',`. `src/Can/HasWatermarks.php`: `'"%s" is not a Glide watermark position: expected a Position case or its value, such as "top-left".',`. |
| 11 | The enum trait offers only a nullable parse. | `src/Concerns/ParsesValue.php`: `public static function tryParse(self\|string $value): ?self`, its only method. `Format::tryParse()` has no caller in `src`: `grep -rn "tryParse(" src/Can` lists `HasBorder`, `HasCrop`, `HasEffects`, `HasFlip`, `HasOrientation`, `HasWatermarks`, and `HasEncode` uses `tryFrom`. |
| 12 | The exception pin lists one directory level. | `tests/Unit/ExceptionHierarchyTest.php`: `$files = glob(dirname(__DIR__, 2) . '/src/Exceptions/*.php');` |
| 13 | A quality given to a format method goes through the clamp, with no test. | `src/Can/HasEncode.php`: `return $this->format($format)->quality($quality);` and `$this->setOrClearParam('q', $quality === null ? null : $this->clamp($quality, 0, 100));`. `grep -rnE "(webp\|jpeg\|png\|gif\|avif\|pjpeg\|jxl\|tiff\|heic)\((-[0-9]\|[0-9]{3,})" tests` finds no format method called with an out-of-range quality (exit 1). Run for this plan: with `encodeAs()` changed to write `q` through `setOrClearParam('q', $quality)` directly, `vendor/bin/phpunit` still reports `OK (383 tests, 871 assertions)`, so no existing test catches a quality that skips the clamp on this route. |
| 14 | The shrink-border limit is stated in a docblock, with no test. | `src/Can/HasBorder.php`: `A shrink border makes Glide fail when twice its width reaches the image's width or height, that is, when it` `is half the shorter side or wider.` `grep -n "Shrink" tests/Unit/BorderTest.php` finds no call that passes `Border::Shrink` to a render. Render, run for this plan: `border(49, 'red', Border::Shrink)` renders 200x100; `border(50, 'red', Border::Shrink)` throws `Intervention\Image\Exceptions\InvalidArgumentException: Invalid target size 100x0`. |
| 15 | The `markY()` and `markPad()` docblocks make render claims, with no render test. | `src/Can/HasWatermarks.php`: ``With `markpos` set to `center`, it moves the watermark below`` `the centre.` and ``A shortcut for using both `markx` and `marky`, which it overrides.`` `grep -nE "function test.*Mark(Y\|Pad)" tests/Unit/WatermarksTest.php` lists `testMarkYIsFluent`, `testMarkPadIsFluent`, `testMarkYSetsCorrectValue`, `testMarkPadSetsCorrectValue`, `testMarkYRejectsAWord`, and no line of `tests/` holds both `markY(` or `markPad(` and `render`. Renders, run for this plan, as the watermark's top-left corner: centred `80,40`; with `markY(20)` `80,60`; with `markX(50)` and `markY(20)` `130,60`; with those and `markPad(10)` `90,50`; with `markPad(10)` alone `90,50`. |
| 16 | Two lines named by the stage 5 review exceed 120 characters. | `awk 'length($0)>120'` reports `src/Can/HasCrop.php:110: 125` and `src/Can/HasSize.php:101: 124`. It also reports `src/FluentUrlBuilder.php:25`, `src/Enums/Fit.php:67`, `:68` and `:69`, which the ruling did not name. |
| 17 | The four hand-written messages of row 10 are in no release. | `git show v2.0.0:src/Can/HasBorder.php`: `throw new InvalidBorderMethodException();`, with no message. The messages were added by `docs/plans/v3-review-fixes.md`, whose section 5 says each stage `adds a message naming the rejected value to every exception it throws (G14)`, and `CHANGELOG.md` lists them under `## Unreleased`: `Every exception the library throws has a message that names the rejected value.` |
| 18 | `fit()` and `markFit()` parse through a different method. | `src/Can/HasSize.php`: `return Fit::tryResolve($option) ?? throw new InvalidFitException(sprintf(`. `src/Can/HasWatermarks.php`: `$resolved = Fit::tryResolve($fit);`, under the docblock ``Glide's `markfit` allowlist, in its watermark manipulator, is narrower than the fits `Fit::tryResolve()` knows.`` |
| 19 | `CHANGELOG.md` already has an `Unreleased` entry on `preset()`. | `CHANGELOG.md`: `` - `preset()` keeps its own presets in `p` when the parameter array also has a `p`, which used `` |

## 3. Rulings already given (2026-11-28)

1. A dimension at `PHP_INT_MAX`: leave as it is.
2. `cropToBoundingBox()` with a negative `x` or `y`: throw.
3. `mark('')`: remove the parameter.
4. An empty preset name: drop it.
5. `fit('crop-30-40')`: leave for 3.x.
6. Code tidy: do it now. The form put it as "one shared parse-or-throw for the six enum setters,
   filt()/flip()/orientation() routed through the shared writer (the unfinished part of finding S2), and two
   over-long lines wrapped", so the two line wraps of row 16 are part of this ruling. Planning found seven
   strict sites, not six (row 10 adds the watermark position).
7. Test pins: all four.
8. Clean-up: delete the two merged local branches (done) and update the review artifact.

## 4. Options, for the one open design choice (ruling 6)

The form described the tidy as "adds a public parse() method to the enums". Rows 9 and 10 show why a throwing
`parse()` does not fit as described: each of the seven sites throws its own exception class, so a shared
throwing method needs the class passed in, or every enum needs to know its exception.

1. **Shared message, exceptions stay at the call site (recommended).** `ParsesValue` gains one public method,
   `invalidValueMessage(self|string $value, string $noun): string`, which returns
   `"<value>" is not a Glide <noun>: expected one of "<a>", "<b>".` All seven strict sites become
   `X::tryParse($v) ?? throw new XException(X::invalidValueMessage($v, '<noun>'))`.
   Blast radius: `ParsesValue` and seven traits; the wording of four exception messages changes (border
   method, crop position, watermark position, format), all added on this unreleased work, none released.
   Reasoning: the message is the only logic written more than once; the exception class stays visible and
   statically checked where it is thrown; `Format::tryParse()` gains its caller; nothing is instantiated from
   a string.
2. **Shared message for the three identical sites and format only.** Same method, four sites. Blast radius:
   `ParsesValue` and four traits; one message changes (format gains quotes). The pattern then exists in two
   shapes, shared and hand-written.
3. **A throwing `parse()` that takes the exception class.** `X::parse($v, XException::class, '<noun>')`.
   Blast radius: as option 1, plus a public enum method whose signature carries a class name and builds the
   exception with `new $exception(...)`.

The `fit()` and `markFit()` sites resolve two enums through `Fit::tryResolve()` (row 18), and `markFit()` then
applies an allowlist, so neither fits the one-enum shape. Both stay as they are under every option.

Under options 1 and 2 the proposed line type-checks at PHPStan level 10 as written at five sites. At two it
needs what is already there: `orientation()` keeps its integer-to-string step before parsing
(`src/Can/HasOrientation.php`: `$rotation = is_int($orientation) ? (string) $orientation : $orientation;`),
and `format()` keeps the string check that stops `null` reaching the parser (`src/Can/HasEncode.php`:
`$parsedFormat = is_string($format) ? $this->parseFormat($format) : $format;`). The plan's reviewer prototyped option 1 on a scratch copy with both and reported no
PHPStan errors and all 383 tests passing unchanged, because every existing message assertion is a substring
the new wording keeps.

Approval, given on 2026-11-28:

- **Design: option 1**, the shared message with each exception left at its call site.
- **Commit choice: one commit per stage.** This covers the initial implementation of each stage only.
  Follow-up work afterwards (review feedback, refactors, fixes) is ordinary follow-up commits, never an
  amend to keep a stage at one commit.
- **Run mode: in order.** Stages 3 and 4 are independent of each other and run one after the other, in the
  main checkout, with no worktrees.

Rulings changed after implementation, on 2026-11-28:

- **Ruling 3 is reversed.** The stage 2 review showed that an empty `mark` is not dead: Glide merges URL
  values over the server's `defaults` and presets (`vendor/league/glide/src/Server.php`:
  `array_merge($all, $params)`), so `mark=` switches off a watermark the server sets. Row 4 tested a server
  with no defaults. Stage 2 was reverted, and `mark('')` sends an empty `mark` again, with a render test.
- **Wording corrected.** For the same reason, a setter called with no argument falls back to the server's
  defaults or a preset where one sets the parameter, and to Glide's own default only otherwise.
  `CHANGELOG.md`, `README.md` and the `WritesParams` docblock now say so.

## 5. Stages

Every pair of stages that shares a file is ordered by a dependency path. Stages 3 and 4 share no file and
neither depends on the other, so they are the one independent pair; the approval above records that they run
in order.

### Stage 1 `tdd`: reject a negative bounding-box offset

Depends on: none.
Files: `src/Can/HasCrop.php`, `tests/Unit/CropTest.php`, `CHANGELOG.md`.
Outcome: `cropToBoundingBox()` throws `InvalidCropException`, naming the box, when `x` or `y` is below zero,
and does so before it writes; zero is accepted. The docblock and an `Unreleased` entry with its upgrade step
say so.
Test evidence: `cropToBoundingBox(50, 50, -1, 10)` and `cropToBoundingBox(50, 50, 10, -1)` throw with the
message asserted; `cropToBoundingBox(50, 50, 0, 0)` stores `50,50,0,0`; a rejected call leaves an earlier
`crop` in place.

### Stage 2 `tdd`: `mark('')` removes the parameter

Depends on: 1 (`CHANGELOG.md`).
Files: `src/Can/HasWatermarks.php`, `tests/Unit/WatermarksTest.php`, `CHANGELOG.md`.
Outcome: `mark('')` removes `mark`, as `mark()` does. The docblock and an `Unreleased` entry say so.
Test evidence: `mark('logo.png')->mark('')` leaves no `mark` key; `mark('')` on a new builder writes nothing;
`mark('logo.png')` still stores `logo.png`.

### Stage 3 `tdd`: drop empty preset names

Depends on: 2 (`CHANGELOG.md`).
Files: `src/FluentUrlBuilder.php`, `tests/Unit/FluentUrlTest.php`, `CHANGELOG.md`.
Outcome: `preset()` skips a name that is the empty string, so `preset('')` and `preset([''])` write no `p`
and `preset(['a', ''])` writes `p=a`. A name of spaces is not treated as empty, and a string is one name: a
string that holds commas, such as `'a,'`, is sent as given, as it is today. The docblock and the existing
`Unreleased` entry on `preset()` (row 19) say so.
Test evidence: the three calls above; `preset(['a', 'b'])` still writes `p=a,b`; `preset('', ['w' => 5])`
gives exactly `['w' => 5]`.

### Stage 4 `scaffold`: four test pins

Depends on: 2 (`tests/Unit/WatermarksTest.php`).
Files: `tests/Unit/EncodeTest.php`, `tests/Unit/BorderTest.php`, `tests/Unit/WatermarksTest.php`,
`tests/Unit/ExceptionHierarchyTest.php`.
Outcome: tests pin (a) `webp(500)` storing `q=100` and `webp(-5)` storing `q=0`; (b) through the harness, a
shrink border of 49 rendering and one of 50 making the server throw, on the 200x100 source; (c) through the
harness, a centred watermark moved down by `markY()`, and `markPad()` overriding `markX()` and `markY()`;
(d) every PHP file under `src/Exceptions/`, at any depth, being pinned.
Tagged `scaffold` because the behaviour exists, so no test can be watched failing against unchanged code.
Proving check: on a scratch copy, each new test fails under its mutation and passes without it: (a)
`encodeAs()` writing `q` directly, past the clamp, which no existing test catches (row 13); (b) the two widths swapped in the test; (c) `markY()` writing `markx`, and
`markPad()` writing nothing; (d) a class added at `src/Exceptions/Sub/InvalidThingException.php`.

### Stage 5 `tdd`: one rejection message and one writer

Depends on: 1, 2, 3, 4.
Files: `src/Concerns/ParsesValue.php`, `src/Concerns/WritesParams.php` (docblock), `src/Can/HasEffects.php`,
`src/Can/HasFlip.php`, `src/Can/HasOrientation.php`, `src/Can/HasEncode.php`, `src/Can/HasBorder.php`,
`src/Can/HasCrop.php`, `src/Can/HasWatermarks.php`, `src/Can/HasSize.php` (line wrap only),
`tests/Unit/ParsesValueTest.php`, `tests/Unit/EncodeTest.php`, `tests/Unit/BorderTest.php`,
`tests/Unit/CropTest.php`, `tests/Unit/WatermarksTest.php`, `CLAUDE.md`, `CHANGELOG.md`.
Outcome, under option 1: the seven strict sites use `tryParse()` with `invalidValueMessage()`, keeping the
integer-to-string step in `orientation()` and the string check in `format()`; `filt()`,
`flip()` and `orientation()` write through `setOrClearParam()`; no trait under `src/Can/` writes
`$this->buildParams[` directly; the two lines of row 16 named by the review are wrapped; the `WritesParams`
docblock and the `CLAUDE.md` sentence of row 8 are true; `CHANGELOG.md` lists the new enum method.
Test evidence: `Filter::invalidValueMessage('foo', 'filter')` returns
`"foo" is not a Glide filter: expected one of "greyscale", "sepia".`, and a case is described by its value;
the four reworded messages are asserted in full and watched failing before the code changes.
The writer switch cannot be watched failing, because the output is the same before and after; the parity
check below covers it.
Parity: a scratch script calls `filt()`, `flip()`, `orientation()`, `filter()` with no argument, every case,
every string value, an integer for `orientation()`, an unknown value, a set followed by a clear, a set
followed by a set, and a rejected call after a set, on `dev` before the stage and on the branch after it. The
parameters and the exception class and message of every call are identical. For the other four sites the
script shows the exception class unchanged and lists the old and new message.

## 6. Steps outside the local checkout

- After stage 5: republish the review artifact with each finding's resolving commit and the new verdict
  (ruling 8). **Acts outside the checkout.**
- No push, pull request, merge or tag is part of this plan.

## 7. Out of scope

- A ceiling on dimensions (ruling 1) and focal-point strings in `fit()` (ruling 5).
- The `Fit::tryResolve()` sites in `fit()` and `markFit()`.
- `src/FluentUrlBuilder.php:25` and `src/Enums/Fit.php:67` to `:69`, which exceed 120 characters and which no
  ruling named. The repository states no line limit.
- `HasCrop` calling a private method declared in `HasSize`.
- Moving `## Unreleased` under a version heading, and the release itself.

## 8. Acceptance criteria

1. `vendor/bin/phpunit` passes on PHP 8.5.4 and 8.4.19, and `vendor/bin/phpstan analyse` reports no errors.
2. Each of rulings 2, 3 and 4 has a test that was watched failing first.
3. The 18 mutations of `docs/plans/v3-review-fixes.md`, criterion 2, still fail the suite.
4. The four README examples still run and their URLs validate.
5. `grep -rnF 'buildParams[' src/Can` finds nothing.
6. The agent has not pushed, merged or tagged.
