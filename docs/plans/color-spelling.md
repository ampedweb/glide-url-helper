# Plan: American spelling in the public API and v3.0.0 re-release

## Goal

Rename the British spellings in the public API that confuse (`Colour` names and the `Centre` enum cases) to American
spelling, then replace the v3.0.0 tag and GitHub release
with ones pointing at the updated `main`, and confirm Packagist serves v3.0.0 from the new commit.

## User decisions (2026-11-30)

- Scope: all public names. `Colour` becomes `Color`, `InvalidColourException` becomes `InvalidColorException`, the
  `$colour` parameters become `$color`, and `ColourTest` becomes `ColorTest`. Prose in comments and docs stays
  British.
- Added mid-planning: find any other British spelling in the public API that causes a problem or confusion and
  correct it too. The sweep found `Position::Centre` and `Crop::Centre` (renamed to `Center`) and
  `Filter::Greyscale` (kept, see Verified).
- Release date: 2026-11-30 in `CHANGELOG.md` and the GitHub release.
- Merge route: local merges, `feature/color-spelling` into `dev`, then `dev` into `main`.
- The user explicitly allowed these steps outside the checkout: deleting the v3.0.0 GitHub release, deleting the
  remote v3.0.0 tag, pushing `dev` and `main`, pushing the new v3.0.0 tag, and recreating the release.

## Verified

- The class is a value type, not an enum. `src/Values/Colour.php`: `final class Colour` and
  `public static function parse(string $colour): self`.
- The exception: `src/Exceptions/InvalidColourException.php`: `class InvalidColourException extends GlideUrlException`.
- The public parameter names: `src/Can/HasBackground.php:24`: `public function bg(?string $colour = null): static`,
  `:37`: `public function background(?string $colour = null): static`; `src/Can/HasBorder.php:44`:
  `?string $colour = null,`. Since PHP 8, named arguments make these names part of the API. A test already uses one,
  `tests/Unit/BorderTest.php:92`: `$this->glideUrl->border(colour: 'blue');`.
- 2.x already had the exception and the parameter names, so renaming them breaks 2.x code, not only 3.0 code.
  `git ls-tree -r --name-only v2.0.0 src` lists `src/Exceptions/InvalidColourException.php`;
  `git show v2.0.0:src/Can/HasBackground.php`: `public function bg(string $colour)`;
  `git show v2.0.0:src/Can/HasBorder.php`: `public function border($width, $colour, $method = 'overlay')`.
  The `Colour` value class is new in 3.0.0 (`CHANGELOG.md:45`: "`AmpedWeb\GlideUrl\Values\Colour` and
  `AmpedWeb\GlideUrl\Values\Dimension` validate a colour ...", under `### Added`).
- The class test already imports Glide's own `Color`, which clashes with the renamed class.
  `tests/Unit/ColourTest.php:10`: `use League\Glide\Manipulators\Helpers\Color;`, used at `:139`:
  `$glideColour = new Color('fff');`.
- `tests/Unit/ExceptionHierarchyTest.php:42`: `InvalidColourException::class => GlideUrlException::class,`.
- `CLAUDE.md:56-58` names `Colour`, `InvalidColourException` and `Colour::NAMES`. `README.md` has no `colour` match
  (`grep -i colour README.md` is empty).
- `CHANGELOG.md:16`: `## Unreleased` (empty), `:18`: `## [3.0.0] - 2026-11-28`. The removed 2.x names at `:165-166`
  (`HasColourParser`, `parseColour()`, `$colours`) are historical and stay as they are. `:167` names the 3.0 names
  ("To upgrade, use `Colour::parse()`, `Dimension::parse()` and `Colour::NAMES`") and is renamed.
- The current tag and release. `git ls-remote --tags origin`: `c846ec55... refs/tags/v3.0.0`; `main` and `dev`
  are both at `c846ec5 chore: release 3.0.0`. `gh release view v3.0.0`: `"isImmutable":false`,
  `"name":"v3.0.0 - league/glide 4.2, PHP 8.4 and enums"`, `"assets":[]`, and the body is the 3.0.0 changelog
  section unwrapped, with an intro paragraph and a `**Full Changelog**` line.
- The public API sweep. The enum cases (`grep -rnE '^\s*case ' src/Enums`), public method signatures
  (`grep -rnhE 'public (static )?function' src`), constants and class names hold three British spellings:
  `Colour` (above), `Centre` and `Greyscale`.
  - `src/Enums/Position.php:18`: `case Centre = 'center';` and `src/Enums/Crop.php:41`: `case Centre = 'crop-center';`.
    The name disagrees with the value it writes, and 2.x spelled it the American way:
    `git show v2.0.0:src/Interfaces/Position.php`: `const CENTER = 'center';`. Used in `tests/Unit/EnumValuesTest.php:53,84`,
    `tests/Unit/WatermarksTest.php:342-382`, the docblocks `src/Can/HasCrop.php:43` and `src/Can/HasWatermarks.php:155`,
    and `CHANGELOG.md:77,129,163`.
  - `src/Enums/Filter.php:14`: `case Greyscale = 'greyscale';`. Glide's own value is British:
    `vendor/league/glide/src/Manipulators/Filter.php:26`: `'greyscale' => $this->runGreyscaleFilter($image),`, and 2.x
    had `const GREYSCALE = 'greyscale';`. The name matches the value, so renaming it to `Grayscale` would create the
    mismatch that `Centre` has. Kept.
  - No public method or parameter name other than `$colour` is British. Exception messages ("is not a Glide colour",
    "A border of colour") are prose and stay British under the global language rule.
- Packagist updates from a GitHub push webhook. `gh api repos/ampedweb/glide-url-helper/hooks`:
  `"config":"https://packagist.org/api/github","events":["push"],"active":true`. The metadata at
  `https://repo.packagist.org/p2/ampedweb/glide-url-helper.json` currently lists
  `v3.0.0 c846ec552146e72ca856f05ceeb0ae66efb88ef6`.

## Options

1. **Rename in place and move the tag (recommended).** New commits land on `dev` and `main`, and v3.0.0 moves to the
   new `main` head. `c846ec5` stays in `main`'s history, so no branch is force-pushed, and any `composer.lock` that
   pinned `c846ec5` can still install it. Blast radius: one tag moves, so anyone who has already cached v3.0.0 holds
   the old code under the same version. The user says nobody uses this release yet.
2. **Release 4.0.0 instead.** No tag is rewritten, but it is a second major version two days after the first, which
   the user ruled out.
3. **Rewrite `main` so that the release commit itself carries the rename.** This needs a force-push of `main` and
   `dev` and orphans `c846ec5`, which breaks any lock file that pinned it, for no benefit over option 1.

Option 1 is recommended because it meets the user's goal (same tag, no new major version) with the smallest
remote rewrite: one tag, and no branch history.

## Stages

### Stage 1 `tdd`: rename the code to the Color spelling

Depends on: none. Branch `feature/color-spelling` from `dev`.

- Red: `git mv tests/Unit/ColourTest.php tests/Unit/ColorTest.php`, then point the tests at the new names:
  `AmpedWeb\GlideUrl\Values\Color`, `InvalidColorException`, the class name `ColorTest`, Glide's helper imported as
  `use League\Glide\Manipulators\Helpers\Color as GlideColor;`, `border(color: 'blue')` and its failure message at `BorderTest.php:92-93`, and the
  imports in `BackgroundTest.php`, `BorderTest.php`, `WatermarksTest.php` (if it imports one) and
  `ExceptionHierarchyTest.php`. Watch the suite fail on a class that is not found and on an unknown named
  parameter `$color`.
- Green: `git mv src/Values/Colour.php src/Values/Color.php` and rename the class.
  `git mv src/Exceptions/InvalidColourException.php src/Exceptions/InvalidColorException.php` and rename the class.
  Rename the `$colour` parameter of `Color::parse()`, `bg()`, `background()` and `border()` to `$color`, and the
  matching `@param` tags. Update the `use` lines in `HasBackground.php` and `HasBorder.php`.
- Left as they are: prose in comments and exception messages ("is not a Glide colour"), private names such as
  `$borderColour`, `$glideColour` and `GlideServer::WATERMARK_COLOUR`, and test method names, data provider names
  and test method parameters (`string $colour` in `ColorTest.php`). None of these are public API.
- Evidence: `vendor/bin/phpunit` and `vendor/bin/phpstan analyse` pass on PHP 8.5, and on PHP 8.4 if mise has it
  installed; otherwise the 8.4 run is reported as unrun. `grep -rnE 'Values\\Colour|Colour::|InvalidColourException|[(,] *colour:' src tests` prints nothing,
  and `grep -rnE '\$colour\b' src` prints nothing.
- Parity: before the change, a scratch script prints the signed URL for a fixed set of `bg()`, `background()` and
  `border()` inputs, plus the message of each rejected input. After the change, the same script (with the new
  names) prints byte-identical output.

### Stage 2 `tdd`: rename the Centre enum cases to Center

Depends on: Stage 1 (run in order on one branch).

- Red: in `tests/Unit/EnumValuesTest.php` pin `'Center' => 'center'` and `'Center' => 'crop-center'`, and in
  `tests/Unit/WatermarksTest.php` use `Position::Center`. Watch the suite fail on an undefined case.
- Green: rename `case Centre` to `case Center` in `src/Enums/Position.php` and `src/Enums/Crop.php`, and the case
  names in the docblocks at `src/Can/HasCrop.php:43` and `src/Can/HasWatermarks.php:155`. The values `center` and
  `crop-center` do not change, so every URL stays the same.
- Left as they are: test method names such as `testACentredWatermarkRendersInTheCentre`, which are prose.
- Evidence: the suite and PHPStan pass; `grep -rnE '::Centre|case Centre' src tests` prints nothing. Parity: the
  Stage 1 scratch script also prints the URLs for `markPos('center')`, `cropToPosition(10, 10, 'crop-center')` and
  `fit('crop-center')`, which must be byte-identical before and after.

### Stage 3 `scaffold`: update CHANGELOG.md and CLAUDE.md

Depends on: Stages 1 and 2 (the documents describe the renamed code).

- `CHANGELOG.md`, 3.0.0 section: change the date to `2026-11-30`. Rename `Colour`, `Colour::parse()`,
  `Colour::NAMES` and `InvalidColourException` in the existing entries. Add an entry under `### Changed` for the 2.x
  breaks: `InvalidColourException` is renamed `InvalidColorException`, and the named argument `colour:` of `bg()`,
  `background()` and `border()` is renamed `color:`, each with its upgrade step. `## Unreleased` stays empty, and
  the 2.x names `HasColourParser`, `parseColour()` and `$colours` at lines 165-166 stay as they are, while line
  167's `Colour::parse()` and `Colour::NAMES` become `Color::...`. Change `Centre` to `Center` at
  `CHANGELOG.md:77,129,163`, so the 2.x upgrade step reads `CENTER` becomes `Center`. This needs no new entry,
  because the 2.x constant was `CENTER` and the enums are new in 3.0.0.
- `CLAUDE.md:56-58`: rename to `Color`, `InvalidColorException` and `Color::NAMES`, and add one sentence saying the
  public API uses American spelling (`Color`, `Center`) as a deliberate exception to British identifiers, except
  where Glide's own value is British (`Filter::Greyscale`). This stops a later agent from renaming them back.
- Proving check: `grep -nE 'Colour|::Centre|Centre,' CHANGELOG.md CLAUDE.md` matches only two places: the 2.x
  `HasColourParser`/`parseColour()` line, and the new Changed entry naming `InvalidColourException` as the old name.
  No match names `Colour::`, `Values\Colour`, `::Centre` or a `Centre` case; `grep -n '^## \[3.0.0\] - 2026-11-30' CHANGELOG.md` matches once.

### Stage 4 `tdd`: American spelling throughout the code

Depends on: Stage 3. Added 2026-11-30 at the user's request, after Stages 1 to 3 were committed: code in this repo
follows American English, as is the PHP convention, and existing code is brought in line before the re-tag.

- Scope: identifiers, comments, docblocks and exception messages in `src` and `tests`. Markdown docs (README,
  CHANGELOG, plans) stay British. `Filter::Greyscale` and its value `greyscale` stay, because the value is Glide's.
- The sweep (`grep -rniE 'colour|centre|centred|recognises|initialised' src tests`, after a wider search for
  `-our`, `-ise`, `-yse`, `-ogue`, `-lled`, `-ence` and `grey` forms found nothing else) lists: `colour`,
  `colours`, `coloured`, `true-colour`, `centre`, `centred`, `recognises`, `initialised`, across comments, the
  messages `"%s" is not a Glide colour: expected a colour name, ...`, `A border of colour "%s" needs a width.` and
  `A border of width "%s" needs a colour.`, the private names `$borderColour`, `$glideColour` and
  `GlideServer::WATERMARK_COLOUR`, test method names, data provider names and test parameters.
- Red: `tests/Unit/BorderTest.php:74,82` expect `needs a color.` and `A border of color "red"`, and
  `tests/Unit/ColorTest.php:172` expects `'"nope" is not a Glide color: expected a color name'`. Watch them fail on
  the British message.
- Green: change the three messages in `src/Values/Color.php` and `src/Can/HasBorder.php`.
- Refactor, staying green: the comments, docblocks, private names, test method names, data providers and test
  parameters listed above.
- Evidence: the suite and PHPStan pass on PHP 8.5 and 8.4; `grep -rniE 'colour|centre|centred|recognis|initialis' src tests`
  prints nothing. Parity: the Stage 1 script's URLs are byte-identical, and the messages differ only by
  `colour` becoming `color`.

### Stage 5 `scaffold`: record the American English convention in CLAUDE.md

Depends on: Stage 4.

- Replace the Stage 3 bullet in `CLAUDE.md` Conventions with one saying code in this repo (identifiers, comments,
  docblocks, exception messages) uses American English, as is the PHP convention; Markdown docs stay British; a
  name or value Glide spells the British way keeps Glide's spelling (`Filter::Greyscale`, `greyscale`).
- Proving check: `grep -n 'American English' CLAUDE.md` matches the new bullet, and
  `grep -nE 'stay British' CLAUDE.md` matches only its Markdown-docs clause.

### Stage 6 `scaffold`: merge to dev and main, then push both [OUTSIDE CHECKOUT: push]

Depends on: Stage 5.

- Run the full suite and PHPStan once more on the feature branch.
- `git checkout dev && git merge --no-ff feature/color-spelling`, so the feature keeps a merge commit as the earlier
  pull request merges did.
- `git checkout main && git merge --ff-only dev`. `main` and `dev` are both at `c846ec5`, so this is a fast-forward.
- **[OUTSIDE CHECKOUT]** `git push origin dev main`. Ordinary pushes, with no force.
- Proving check: `git ls-remote origin refs/heads/dev refs/heads/main` matches `git rev-parse dev main`.
- Gate: wait for the GitHub Actions run on the pushed `main` commit (`gh run watch <id> --exit-status`) to finish
  green before Stage 7. A red run stops the plan, and I report it before touching the tag.

### Stage 7 `scaffold`: replace the v3.0.0 tag and GitHub release [OUTSIDE CHECKOUT: GitHub writes]

Depends on: Stage 6.

1. Save the current release body to the scratchpad as a backup (local).
2. Build the new body: the same intro paragraph, the new 3.0.0 changelog section unwrapped into one line per entry
   as before, and the `**Full Changelog**` line. Diff it against the backup; the diff must show only the Color
   and Center renames and the new Changed entry.
3. **[OUTSIDE CHECKOUT]** `gh release delete v3.0.0 --yes`.
4. **[OUTSIDE CHECKOUT]** `git push origin :refs/tags/v3.0.0`.
5. `git tag -d v3.0.0 && git tag v3.0.0 main`: a lightweight tag, as the release steps require.
6. **[OUTSIDE CHECKOUT]** `git push origin v3.0.0`.
7. **[OUTSIDE CHECKOUT]** `gh release create v3.0.0 --verify-tag --latest --title "v3.0.0 - league/glide 4.2, PHP 8.4 and enums" --notes-file <new body>`.

- Between steps 4 and 6 the push webhook can make Packagist drop v3.0.0 for a moment; Stage 8 confirms it returns.
- Deviation from the CLAUDE.md release steps: the 3.0.0 date changes on the feature branch rather than in a
  release commit on `dev`, because this re-tags an existing section rather than moving `## Unreleased` entries.
- Proving check, by read-back: `git ls-remote origin refs/tags/v3.0.0` equals `git rev-parse main`;
  `gh release view v3.0.0 --json tagName,isDraft,name,body` shows the new body; `gh release list` marks v3.0.0
  `Latest`.

### Stage 8 `scaffold`: confirm Packagist serves the new commit [OUTSIDE CHECKOUT: read-only]

Depends on: Stage 7.

- Poll `https://repo.packagist.org/p2/ampedweb/glide-url-helper.json` until v3.0.0's `source.reference` and
  `dist.reference` equal the new `main` SHA, for up to 15 minutes, because the CDN caches the metadata.
- If it has not changed by then, read the webhook delivery log
  (`gh api repos/ampedweb/glide-url-helper/hooks/305864411/deliveries`) and report what Packagist answered. A
  redelivery or a manual update on Packagist is a further write, so I ask before doing either.
- Proving check: the p2 metadata shows `v3.0.0 <new main SHA>`.

## Out of scope

- `Filter::Greyscale`, kept because it matches Glide's British value `greyscale`.
- Historical text: the 2.x names in the CHANGELOG's Removed section, and `docs/plans/v3-review-fixes.md` and
  `v3-loose-ends.md`.
- laravel-glide-in-a-box and its docs. If it uses `InvalidColourException` or `colour:` against 3.x, it needs its own
  change.
- Rewriting `main` or `dev` history, and releasing a new version number.

## Acceptance criteria

- `AmpedWeb\GlideUrl\Values\Color` and `InvalidColorException` exist, `bg(color: ...)` and `border(color: ...)` work,
  `Position::Center` and `Crop::Center` replace `Centre`, and the suite and PHPStan pass.
- The 3.0.0 section of `CHANGELOG.md` is dated 2026-11-30 and documents the renames with upgrade steps.
- The remote v3.0.0 tag points at the new `main` head, and the GitHub release v3.0.0 is Latest with the updated notes.
- Packagist's v3.0.0 metadata names the new commit.

## Approval (2026-11-30)

- Approved by the user.
- Commit choice: one commit per stage for Stages 1 to 5. Stages 6 to 8 make no commits of their own.
- Stages 4 and 5 were added at the user's request on 2026-11-30, with the scope and timing chosen in a form:
  code including comments and messages, brought in line before the re-tag.
- Parallel: not asked, because every stage depends on the one before it.
- The commit choice covers the initial implementation of each stage only. Follow-up work (review feedback,
  refactors, fixes) lands as ordinary follow-up commits, never as an amend.
