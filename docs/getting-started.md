---
title: Getting started
description: Install the PHP avatar generator with Composer, render a first SVG avatar from an identity string, then name the styles your application uses.
order: 10
---

# Getting started

## Install

```bash
composer require atelier/avatar
```

Atelier Avatar requires PHP 8.3 or later.

## Render one avatar

Save this as `avatar.php` in your project directory and run `php avatar.php`.

```php
<?php

declare(strict_types=1);

use Atelier\Avatar\Avatar;

require __DIR__.'/vendor/autoload.php';

$avatar = Avatar::robot()
    ->circle()
    ->bright()
    ->identity('worker-2824');

file_put_contents('avatar.svg', $avatar->svg());
```

The file contains a 64 by 64 robot. Run the script again with the same settings
and you get the same SVG, byte for byte. Try [another mark](marks/index.md)
by replacing `robot()` with `planet()` or `plant()`.

## Reuse a style

Choose a mark, outline and size once. Call `create()` for each identity.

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

Each style change returns a new builder. For example, `$small = $avatars->size(32)`
leaves `$avatars` at 144 pixels. Both `identity()` and `create()` return an `Avatar`
and use the entire string as the identity, including any colons.

## Accessibility

The SVG is decorative by default (`aria-hidden="true"`). Use this when the person's name
already appears next to the avatar. For a standalone inline SVG, pass the name separately.

```php
echo $avatar
    ->label('Build worker')
    ->svg();
```

`label()` returns a copy with `role="img"` and `aria-label="Build worker"`.
The original stays decorative. For an HTML image, put the accessible name in `alt`.

```php
echo '<img src="'.$avatar->dataUri().'" alt="Build worker">';
```

## Named styles

Create the factory with your application styles, then pass an identity for each avatar.

```php
$avatars = Avatar::factory([
    'default' => 'people',
    'size' => 40,
    'styles' => [
        'people' => ['mark' => 'identicon', 'shape' => ['circle', 'squircle']],
        'team' => ['mark' => 'initials', 'shape' => 'rounded', 'tone' => 'vibrant'],
    ],
]);

echo $avatars
    ->create('ada@analytical.engine')
    ->svg();
echo $avatars
    ->create('team:Ada Lovelace')
    ->svg();
```

The prefix before the colon selects a style. An identity with no prefix, or with a prefix that
names no style, uses the default, so `inconnu:ada` is an identity and not an error.

Use `'shape' => 'circle'` to fix the outline or `'shape' => ['circle', 'squircle']`
to let each identity pick one. The factory accepts configuration from PHP, JSON or YAML
once you have it as a PHP array. It validates the settings when you create it.

## Size

Override the size when you create an avatar or resize a copy afterwards.

```php
$icon = $avatars->create('team:Ada Lovelace', 24);

echo $icon
    ->size(96)
    ->svg();
```

Only `width` and `height` change. The original icon stays at 24 pixels.

## Where to go next

[Styles](styles.md) lists every key with its default. [Determinism](determinism.md) documents
the seed contract, which is what you need before an avatar ends up in a cache key, a golden
file, or an email someone keeps.
