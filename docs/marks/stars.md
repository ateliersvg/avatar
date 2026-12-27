---
metaTitle: 'SVG Stars avatar in PHP'
title: Stars
description: Generate a personal star chart in PHP with six to eight connected stars.
order: 76
---

# Stars

Turn a workspace name into a constellation. Two stars stand out against a graduated dial.

<figure>
<img src="../images/stars-trio.svg" width="480" alt="Three star charts with different paths and a pair of prominent stars on each dial">
</figure>

## Example

```php
use Atelier\Avatar\Avatar;

$avatars = Avatar::stars()
    ->squircle()
    ->negative()
    ->size(144);

foreach (['Atlas', 'June', 'Lynn'] as $identity) {
    echo $avatars
        ->create($identity)
        ->svg();
}
```

## Variants

### Identities

The identity sets the position of each star. Lines join nearby stars until all of them connect, then one extra line closes a loop.

<figure>
<img src="../images/stars.svg" width="480" alt="Eighteen Stars avatars in three rows of six">
<figcaption>Each row uses a different tone, from pastel to vibrant to bright.</figcaption>
</figure>

### Tones

Each row keeps the same drawing while its colours change.

<figure>
<img src="../images/stars-tones.svg" width="408" alt="Three Stars avatars, each shown in pastel, vibrant, negative and bright">
</figure>

### Fills

The `bright` pair compares `solid` and `gradient`. The `pastel` pair shows how `none` removes the background.

<figure class="avatar-fills">
<img src="../images/stars-fills.svg" width="510" alt="The same drawing on a solid color, a gradient, a pale tint and the page itself">
</figure>
