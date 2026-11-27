
Fluent Glide URL Helper
============  

A framework agnostic fluent URL builder for the Glide PHP image library

Examples
------------  

Coming soon... For now, we have docs for the Laravel specific implementation which should give you an idea of how it all works:

[Glide-In-A-Box URL Helper API Docs](https://ampedweb.github.io/laravel-glide-in-a-box/glide-url-helper/adjustments)

Requirements
------------

* PHP ^8.5
* league/glide ^4.2, installed by Composer with its dependencies. Two of them need PHP
  extensions: intervention/image needs `mbstring`, and league/flysystem needs `fileinfo`.

This package only builds URLs. The Glide server that serves them processes the images, and needs:

* an image driver, chosen by Glide's `driver` option: `gd` (the default) or `imagick`, which need
  the GD or Imagick extension, or `vips`, which needs the intervention/image-driver-vips package,
  the FFI extension and libvips
* the Imagick or vips driver for `jxl()`, `tiff()` and `heic()`, because the GD driver cannot encode
  those formats. Its image library must also be built with support for the format.
* the Exif extension, which intervention/image recommends for reading EXIF data
