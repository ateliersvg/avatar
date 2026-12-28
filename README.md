<h1 align="center">
  <img src=".github/atelier-avatar.svg" alt="Atelier Avatar">
</h1>

<p align="center">Generate deterministic SVG avatars in PHP.</p>

<p align="center">
  <img alt="PHP Version" src="https://img.shields.io/badge/PHP-8.3%2B-f6bf49?labelColor=14141c">
  <img alt="PHPUnit" src="https://img.shields.io/badge/PHPUnit-12%20%7C%2013-f6bf49?labelColor=14141c">
  <img alt="PHPStan" src="https://img.shields.io/badge/PHPStan-max-f6bf49?labelColor=14141c">
  <img alt="License" src="https://img.shields.io/badge/License-MIT-f6bf49?labelColor=14141c">
</p>

```php
use Atelier\Avatar\Avatar;

echo Avatar::robot()
    ->circle()
    ->bright()
    ->identity('worker-2824')
    ->svg();
```

[Marks](#marks) · [Styles](#styles) · [Accessibility](#accessibility) · [Documentation](#documentation)

## Installation

```bash
composer require atelier/avatar
```

Requires PHP 8.3 or later. No runtime dependencies.

## Marks

Each mark has a PHP method, from `Avatar::bauhaus()` to `Avatar::totem()`. Choose one to see its variations.

<table>
  <tr>
    <td align="center" width="25%"><a href="docs/marks/bauhaus.md"><img src="docs/images/bauhaus-example.svg" width="112" alt="Geometric shapes in two colors"><br>Bauhaus</a></td>
    <td align="center" width="25%"><a href="docs/marks/face.md"><img src="docs/images/face-example.svg" width="112" alt="Eyes, brows and a mouth that vary by identity"><br>Face</a></td>
    <td align="center" width="25%"><a href="docs/marks/identicon.md"><img src="docs/images/identicon-example.svg" width="112" alt="A mirrored 5 × 5 grid, the default"><br>Identicon</a></td>
    <td align="center" width="25%"><a href="docs/marks/initials.md"><img src="docs/images/initials-example.svg" width="112" alt="Up to two letters from a name"><br>Initials</a></td>
  </tr>
  <tr>
    <td align="center" width="25%"><a href="docs/marks/pixel.md"><img src="docs/images/pixel-example.svg" width="112" alt="A mirrored 8 × 8 sprite"><br>Pixel</a></td>
    <td align="center" width="25%"><a href="docs/marks/planet.md"><img src="docs/images/planet-example.svg" width="112" alt="A planet with optional rings and moons"><br>Planet</a></td>
    <td align="center" width="25%"><a href="docs/marks/plant.md"><img src="docs/images/plant-example.svg" width="112" alt="A flowering cactus in a pot"><br>Plant</a></td>
    <td align="center" width="25%"><a href="docs/marks/robot.md"><img src="docs/images/robot-example.svg" width="112" alt="A robot with a screen and interchangeable parts"><br>Robot</a></td>
  </tr>
  <tr>
    <td align="center" width="25%"><a href="docs/marks/stars.md"><img src="docs/images/stars-example.svg" width="112" alt="Connected stars on a graduated dial"><br>Stars</a></td>
    <td align="center" width="25%"><a href="docs/marks/stones.md"><img src="docs/images/stones-example.svg" width="112" alt="A stack of river stones above water"><br>Stones</a></td>
    <td align="center" width="25%"><a href="docs/marks/totem.md"><img src="docs/images/totem-example.svg" width="112" alt="Four symmetric bands"><br>Totem</a></td>
  </tr>
</table>

## Styles

Reuse a style across identities. Each method returns a new builder.

```php
$avatars = Avatar::totem()
    ->squircle()
    ->size(144);

foreach (['ada@example.org', 'grace@example.org', 'lin@example.org'] as $identity) {
    echo $avatars
        ->create($identity)
        ->svg();
}
```

Use [named styles](docs/getting-started.md#named-styles) with `Avatar::factory()` to select a style by prefix.

### Outlines

Choose `circle()`, `squircle()` or `rounded()`. The default is a circle.

<img src="docs/images/styles-outlines.svg" width="300" alt="The same face in a circle, a squircle and a rounded square">

### Colors

Pair the drawing and its background with `pastel()`, `vibrant()`, `negative()` or `bright()`.

<img src="docs/images/styles-light-dark-tones.svg" width="194" alt="Pastel and negative tones swap the light and dark colors">
<img src="docs/images/styles-saturated-tones.svg" width="194" alt="Vibrant uses dark strokes and bright uses white strokes">

## Accessibility

Inline avatars are decorative by default. Give a standalone SVG an accessible name with `label()`.

```php
$avatar = Avatar::initials()
    ->rounded()
    ->identity('Ada Lovelace');

echo $avatar
    ->label('Ada Lovelace')
    ->svg();
```

For an HTML image, set `alt` on the image itself.

```php
echo '<img src="'.$avatar->dataUri().'" alt="Ada Lovelace">';
```

## Documentation

- [Getting started](docs/getting-started.md)
- [Outlines, tones and fills](docs/styles.md)
- [How identities determine the drawing](docs/determinism.md)

## Contributing

[Report a bug or suggest a feature](https://github.com/ateliersvg/avatar/issues/new)
or [open a pull request](https://github.com/ateliersvg/avatar/pulls).

Run the checks before submitting a change.

```bash
composer qa
```

Please add tests for your changes and update the documentation where needed.

The [reference SVGs](tests/golden/) capture the rendering contract.

## License

Atelier Avatar is released under the [MIT License](LICENSE).
