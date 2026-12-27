---
title: Styles
description: Compare the effect of changing one Avatar style setting at a time.
order: 20
---

# Styles

Start with a [mark](marks/index.md), then choose an outline, a tone and a fill.
Each comparison below keeps the identity `Ada Lovelace` and changes one setting.

## Choosing a mark

<figure>
<img src="images/styles-marks.svg" width="360" alt="Ada Lovelace as an identicon, as the initials AL, and as a face">
</figure>

Identicons, initials, Bauhaus, totems and pixel sprites work at small sizes. Allow more room for faces, robot screens and planetary rings.
See [Marks](marks/index.md) for all eleven designs and their examples.

## Choosing an outline

<figure>
<img src="images/styles-outlines.svg" width="360" alt="The same face in a circle, a squircle, and a rounded square">
</figure>

Try three outlines with one PHP builder. Each call leaves the original builder unchanged.

```php
use Atelier\Avatar\Avatar;

$face = Avatar::face();

foreach ([$face->circle(), $face->squircle(), $face->rounded()] as $style) {
    echo $style
        ->identity('Ada Lovelace')
        ->svg();
}
```

Use `shape(Shape::Squircle)` when you already have an `Atelier\Avatar\Shape` value.

## Choosing a tone

<figure>
<img src="images/styles-light-dark-tones.svg" width="232" alt="Pastel uses a pale ground and a saturated face. Negative uses a dark ground and a pale face.">
</figure>

<figure>
<img src="images/styles-saturated-tones.svg" width="232" alt="Vibrant pairs a saturated ground with a dark face. Bright pairs a deeper ground of the same hue with a white face.">
<figcaption>Bright uses fine white strokes on a deeper shade of the same hue.</figcaption>
</figure>

A tone selects both the ground and the mark colour. For the same identity and tone,
[Robot](marks/robot.md) and [Planet](marks/planet.md) draw from the same palette. Planet mixes those colours to shade the surface.

Choose a method below or pass an `Atelier\Avatar\Tone` to `tone()`.

| Method | Ground | Mark |
|---|---|---|
| `pastel()` | pale tint | saturated |
| `vibrant()` | saturated accent | near black |
| `negative()` | near black | pale |
| `bright()` | deeper shade of the accent | white |

## Choosing a fill

<figure>
<img src="images/styles-fills.svg" width="360" alt="The same face on solid, shaded and transparent backgrounds">
</figure>

`solid()` paints a flat background. `gradient()` takes its direction from the identity.
`transparent()` removes the background and keeps the mark colour. Check its contrast
against the page. You can also pass an `Atelier\Avatar\Fill` to `fill()`.

## Named styles

Use [a factory](getting-started.md#named-styles) to select a style by prefix.
In the configuration array, `'fill' => 'none'` corresponds to `transparent()`.
A list of shapes lets each identity select one outline.

| Key | Type | Default | Values |
|---|---|---|---|
| `mark` | string | `identicon` | `bauhaus`, `face`, `identicon`, `initials`, `pixel`, `planet`, `plant`, `robot`, `stars`, `stones`, `totem` |
| `shape` | string or list | `circle` | `circle`, `squircle`, `rounded` |
| `tone` | string | `pastel` | `pastel`, `vibrant`, `negative`, `bright` |
| `fill` | string | `solid` | `solid`, `gradient`, `none` |

The factory accepts three top-level keys.

| Key | Type | Default | What it does |
|---|---|---|---|
| `default` | string | the first style defined | the style used when the identity carries no known prefix |
| `size` | positive integer | `64` | the `width` and `height` written on the root element |
| `styles` | map | one `default` style | the styles, keyed by the name a prefix will use |

`Avatar::factory()` uses the defaults in these tables. Unknown keys raise an
`InvalidArgumentException` when the factory is created.

## Sizes

```php
$avatars = Avatar::face()
    ->size(96);

echo $avatars
    ->create('ada@analytical.engine', 24)
    ->svg();
```

The second argument overrides the configured `size`. The drawing is unchanged; only `width`
and `height` differ. The `viewBox` is always `0 0 100 100`, so CSS can size it too.

<details>
<summary>Marks, outlines, tones, fills and colors</summary>

![All marks, outlines, tones, fills, and hue anchors](images/catalogue.svg)

</details>
