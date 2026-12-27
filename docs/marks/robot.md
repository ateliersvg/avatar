---
metaTitle: 'SVG Robot avatar in PHP'
title: Robot
description: Generate retro robot avatars in PHP for CI jobs, integrations and service accounts.
order: 73
---

# Robot

Give each service a robot avatar in PHP. The same service ID always gets the same chassis, antenna and expression.

<figure>
<img src="../images/robot-trio.svg" width="480" alt="A robot with a level meter, a single eye with a waveform and a smiling robot with a dish">
</figure>

## Example

```php
use Atelier\Avatar\Avatar;

$avatars = Avatar::robot()
    ->squircle()
    ->bright()
    ->size(144);

foreach (['worker-2824', 'robot-118352', 'api-4524'] as $identity) {
    echo $avatars
        ->create($identity)
        ->svg();
}
```

## Variants

### Identities

<figure>
<img src="../images/robot.svg" width="480" alt="Eighteen robot avatars in three rows of six">
<figcaption>Each row uses a different tone, from pastel to vibrant to bright.</figcaption>
</figure>

### Tones

Each row keeps the same identity. Changing `tone` changes the colors of the drawing and its background together.

<figure>
<img src="../images/robot-tones.svg" width="408" alt="Three robot avatars, each shown in pastel, vibrant, negative and bright">
</figure>

### Fills

The `bright` pair compares `solid` and `gradient`. The `pastel` pair shows how `none` removes the background.

<figure class="avatar-fills">
<img src="../images/robot-fills.svg" width="510" alt="The same robot on a solid color, a gradient, a pale tint and the page itself">
</figure>

## Robot parts

The service ID selects a rounded, octagonal, monitor, domed or trapezoidal head.
It also selects the side panels, an antenna, dish or fin, and the eyes and mouth
on the screen. The signal color stays the same when you change the [tone](../styles.md).
