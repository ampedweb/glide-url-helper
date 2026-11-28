
Fluent Glide URL Helper
============  

A framework agnostic fluent URL builder for the Glide PHP image library

The package builds signed image URLs for a [Glide](https://glide.thephpleague.com/) server. It never
touches an image: the Glide server that receives the URL does that.

Installation
------------

```bash
composer require ampedweb/glide-url-helper
```

Examples
------------

Each example is a complete script, run from the root of a project that has installed the package. The
base URL and signing key passed to `UrlBuilderFactory::create()` must be the ones your Glide server
uses; `/img/` and `your-signing-key` are placeholders.

Resize, crop and encode an image:

```php
<?php

declare(strict_types=1);

require 'vendor/autoload.php';

use AmpedWeb\GlideUrl\Enums\Fit;
use AmpedWeb\GlideUrl\FluentUrlBuilder;
use League\Glide\Urls\UrlBuilderFactory;

$glide = new FluentUrlBuilder(UrlBuilderFactory::create('/img/', 'your-signing-key'));

echo $glide->setPath('cat.jpg')
    ->size(400, 300)
    ->fit(Fit::Crop)
    ->webp(80)
    ->url(), PHP_EOL;
```

Crop to a position, adjust the image and add a watermark. A setter that takes an enum, such as
`cropToPosition()` or `markPos()`, also accepts the case's Glide value as a string (`'crop-bottom'`,
`'bottom-right'`):

```php
<?php

declare(strict_types=1);

require 'vendor/autoload.php';

use AmpedWeb\GlideUrl\Enums\Crop;
use AmpedWeb\GlideUrl\Enums\Position;
use AmpedWeb\GlideUrl\FluentUrlBuilder;
use League\Glide\Urls\UrlBuilderFactory;

$glide = new FluentUrlBuilder(UrlBuilderFactory::create('/img/', 'your-signing-key'));

echo $glide->setPath('beach.jpg')
    ->cropToPosition(800, 600, Crop::Bottom)
    ->bri(10)
    ->sharp(5)
    ->bg('5FFF')
    ->border(2, 'black')
    ->mark('logo.png')
    ->markWidth('20w')
    ->markPos(Position::BottomRight)
    ->markPad(10)
    ->markAlpha(70)
    ->url(), PHP_EOL;
```

Reuse one configuration, remove a parameter, and use a Glide preset. `clone()` copies the builder, a
setter called with no argument removes its parameter, `build()` removes every parameter, and `preset()`
replaces them with the presets and the parameters given:

```php
<?php

declare(strict_types=1);

require 'vendor/autoload.php';

use AmpedWeb\GlideUrl\Enums\Fit;
use AmpedWeb\GlideUrl\FluentUrlBuilder;
use League\Glide\Urls\UrlBuilderFactory;

$glide = new FluentUrlBuilder(UrlBuilderFactory::create('/img/', 'your-signing-key'));
$glide->setPath('cat.jpg')->quality(70);

$thumbnail = $glide->clone()->size(150, 150)->fit(Fit::Crop);
$retina = $glide->clone()->width(1200)->dpr(2);

echo $thumbnail->url(), PHP_EOL;
echo $retina->url(), PHP_EOL;
echo $retina->dpr()->url(), PHP_EOL;
echo $glide->build()->width(600)->url(), PHP_EOL;
echo $glide->preset('small', ['fm' => 'webp'])->url(), PHP_EOL;
```

Handle invalid input. Every exception the package throws extends
`AmpedWeb\GlideUrl\Exceptions\GlideUrlException`, names the rejected value, and leaves the builder as it
was:

```php
<?php

declare(strict_types=1);

require 'vendor/autoload.php';

use AmpedWeb\GlideUrl\Exceptions\GlideUrlException;
use AmpedWeb\GlideUrl\FluentUrlBuilder;
use League\Glide\Urls\UrlBuilderFactory;

$glide = new FluentUrlBuilder(UrlBuilderFactory::create('/img/', 'your-signing-key'));
$glide->setPath('cat.jpg')->width(300);

try {
    $glide->width(0);
} catch (GlideUrlException $exception) {
    echo $exception->getMessage(), PHP_EOL;
}

echo $glide->url(), PHP_EOL;
```

Things to know
------------

* A setter called with no argument removes its parameter. The Glide server then uses the value its
  `defaults` option or a preset sets, and Glide's own default when neither sets one. A value in the URL
  overrides both, so pass the value to override a server default or a preset: `blur(0)`, not `blur()`.
  `crop()`, `cropToPosition()` and `cropToFocalPoint()` take required arguments; remove what they set
  with `size()` and `fit()`.
* A format method such as `webp()` sets the quality too, so called without a quality it removes one set
  earlier. Pass the quality to the format method, call `quality()` after it, or use `format()`, which
  sets only the format.
* Glide 4.2 passes no quality to its PNG and GIF encoders, so a quality has no effect on those formats.
* `FluentUrlBuilder` is `final`. To add behaviour, wrap it in a class of your own. A framework
  integration can transform the path before it is signed with `setPathClosure()`, and the URL after it is
  signed with `setUrlClosure()`.
* The Laravel integration, laravel-glide-in-a-box, has
  [API docs](https://ampedweb.github.io/laravel-glide-in-a-box/glide-url-helper/adjustments) for each
  setter. They describe version 2.x of this package; `CHANGELOG.md` lists what changed since.

Requirements
------------

* PHP ^8.4
* league/glide ^4.2, installed by Composer with its dependencies. Two of them need PHP
  extensions: intervention/image needs `mbstring`, and league/flysystem needs `fileinfo`.

This package only builds URLs. The Glide server that serves them processes the images, and needs:

* an image driver, chosen by Glide's `driver` option: `gd` (the default) or `imagick`, which need
  the GD or Imagick extension, or `vips`, which needs the intervention/image-driver-vips package,
  the FFI extension and libvips
* the Imagick or vips driver for `jxl()`, `tiff()` and `heic()`, because the GD driver cannot encode
  those formats. Its image library must also be built with support for the format.
* the Exif extension, which intervention/image recommends for reading EXIF data
