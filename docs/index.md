---
title: Atelier Avatar
description: A PHP avatar generator that turns an identity string into a deterministic SVG avatar, with eleven marks, three outlines and four tones.
order: 0
---

# atelier/avatar

`atelier/avatar` turns an identity string into a deterministic SVG avatar. Give it a name,
email address, or account ID and get SVG markup or a data URI. The same identity, style, size
and label yield the same markup within the same rendering contract.

## Marks

Choose from eleven designs.

| Mark | Design |
|---|---|
| [Bauhaus](marks/bauhaus.md) | Geometric shapes in two colours |
| [Face](marks/face.md) | A face assembled from five features |
| [Identicon](marks/identicon.md) | A mirrored five-by-five grid |
| [Initials](marks/initials.md) | Up to two letters from the identity |
| [Pixel](marks/pixel.md) | A mirrored eight-by-eight sprite |
| [Planet](marks/planet.md) | A planet with optional rings and moons |
| [Plant](marks/plant.md) | One of nine plants in a patterned or plain pot |
| [Robot](marks/robot.md) | A robot with a screen and interchangeable parts |
| [Stars](marks/stars.md) | A star chart with a graduated dial |
| [Stones](marks/stones.md) | A stack of river stones above ripples |
| [Totem](marks/totem.md) | Four stacked, symmetric bands |

## Styles

Combine a mark with a circle, squircle, or rounded square. Pick one of four tones and give
the background a solid fill, a gradient or transparency. Define a named style once and reuse it
across identities and sizes.

[Getting started](getting-started.md) installs the package and renders a first avatar.
[Styles](styles.md) shows what each setting changes. [Determinism](determinism.md) explains
how identities map to SVGs and what can change on an upgrade.
