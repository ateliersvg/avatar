---
title: Marks
description: Eleven SVG avatar styles for PHP, from a mirrored grid to a ringed planet, each generated from the same seed.
order: 15
---

# Marks

Each grid shows six identities, with `pastel` on top and `bright` below.
Choose a mark to see more examples.

<div class="figure-grid figure-grid--large">
<figure><a href="bauhaus.md"><img src="../images/bauhaus-preview.svg" alt="Flat primitives on a three by three grid"></a><figcaption><a href="bauhaus.md">bauhaus</a></figcaption></figure>
<figure><a href="face.md"><img src="../images/face-preview.svg" alt="Five features, one character"></a><figcaption><a href="face.md">face</a></figcaption></figure>
<figure><a href="identicon.md"><img src="../images/identicon-preview.svg" alt="A mirrored five by five grid"></a><figcaption><a href="identicon.md">identicon</a></figcaption></figure>
<figure><a href="initials.md"><img src="../images/initials-preview.svg" alt="One or two initials from each name"></a><figcaption><a href="initials.md">initials</a></figcaption></figure>
<figure><a href="pixel.md"><img src="../images/pixel-preview.svg" alt="A mirrored eight by eight sprite"></a><figcaption><a href="pixel.md">pixel</a></figcaption></figure>
<figure><a href="planet.md"><img src="../images/planet-preview.svg" alt="Planets with bands, craters, rings and moons"></a><figcaption><a href="planet.md">planet</a></figcaption></figure>
<figure><a href="plant.md"><img src="../images/plant-preview.svg" alt="Six potted plants"></a><figcaption><a href="plant.md">plant</a></figcaption></figure>
<figure><a href="robot.md"><img src="../images/robot-preview.svg" alt="Robots with different antennas and displays"></a><figcaption><a href="robot.md">robot</a></figcaption></figure>
<figure><a href="stars.md"><img src="../images/stars-preview.svg" alt="Six star charts with different paths"></a><figcaption><a href="stars.md">stars</a></figcaption></figure>
<figure><a href="stones.md"><img src="../images/stones-preview.svg" alt="Six stacks of river stones"></a><figcaption><a href="stones.md">stones</a></figcaption></figure>
<figure><a href="totem.md"><img src="../images/totem-preview.svg" alt="Four symmetric bands"></a><figcaption><a href="totem.md">totem</a></figcaption></figure>
</div>

## Choosing one

| You want | Use |
| --- | --- |
| a graphic, high contrast figure | [bauhaus](bauhaus.md) |
| a character on a profile card, at 40 pixels or more | [face](face.md) |
| a dense list, comments, a table | [identicon](identicon.md) |
| the letters of a name, next to the name | [initials](initials.md) |
| a playful sprite | [pixel](pixel.md) |
| a planet for a project or workspace | [planet](planet.md) |
| a cactus, a trailing vine or a leafy houseplant | [plant](plant.md) |
| a robot for a service account | [robot](robot.md) |
| a personal star chart | [stars](stars.md) |
| a stack of river stones | [stones](stones.md) |
| a calm, symmetric mask | [totem](totem.md) |

Choose the mark per kind of account, in a style, and let the call site pass an identity alone.
See [Styles](../styles.md) for every key.

## Shared by every mark

- The same identity gives the same figure, byte for byte. [Determinism](../determinism.md) lists
  what is frozen.
- `identicon`, `bauhaus`, `totem`, `pixel`, `robot` and `planet` carry only integers: no trigonometric
  function, no opacity, no transform.
- A mark never draws its own ground or clip. The factory owns both, so one mark sits on every
  outline.
