---
metaTitle: 'SVG Planet avatar in PHP'
title: Planet
description: Generate SVG planet avatars in PHP with rings, moons, craters and bands.
order: 70
---

# Planet

Generate a planet avatar in PHP for each project or workspace. Its name determines the surface, rings, moons and stars.

<figure>
<img src="../images/planet-trio.svg" width="480" alt="A cratered green planet, a blue planet with two rings and a pink planet with two moons">
</figure>

## Example

```php
use Atelier\Avatar\Avatar;

$avatars = Avatar::planet()
    ->squircle()
    ->negative()
    ->size(144);

foreach (['orbit-3324', 'orbit-377', 'orbit-12547'] as $identity) {
    echo $avatars
        ->create($identity)
        ->svg();
}
```

## Variants

### Identities

<figure>
<img src="../images/planet.svg" width="480" alt="Eighteen planet avatars in three rows of six">
<figcaption>Each row uses a different tone, from pastel to vibrant to bright.</figcaption>
</figure>

### Tones

Each row shows one planet. The `negative` tone puts the planet against a dark sky.

<figure>
<img src="../images/planet-tones.svg" width="408" alt="Three planet avatars, each shown in pastel, vibrant, negative and bright">
</figure>

### Fills

The `bright` pair compares `solid` and `gradient`. The `pastel` pair shows how `none` removes the background.

<figure class="avatar-fills">
<img src="../images/planet-fills.svg" width="510" alt="The same planet on a solid color, a gradient, a pale tint and the page itself">
</figure>

## Surfaces and rings

The surface can show cloud bands, craters, an equatorial stripe or a smooth disk.
The shadow follows the curve of the planet, leaving the surface visible on both sides.
A planet can have up to two rings and two moons. Some moons follow a dotted orbit.
