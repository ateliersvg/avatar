<?php

declare(strict_types=1);

namespace Atelier\Avatar;

use Atelier\Avatar\Exception\InvalidArgumentException;

/**
 * A named recipe: which mark, which outlines are allowed, which side the mark sits on.
 *
 * A scalar pins a value, a list opens it to the seed. That distinction is the whole variant
 * model, reduced to data so the configuration stays serializable.
 *
 * The list of shapes belongs to the style, never to the catalogue. If the seed picked from
 * "every shape the library knows", growing that catalogue from three to five outlines would
 * change the shape of every existing avatar without a line of the contract having moved.
 */
final readonly class Style
{
    /**
     * @param non-empty-list<Shape> $shapes
     */
    private function __construct(
        public string $name,
        public string $mark,
        public array $shapes,
        public Tone $tone,
        public Fill $fill,
    ) {
    }

    /**
     * Accepts any key, and rejects every one it does not know. A numeric key falls through
     * the same check as a misspelt one and gets the same message.
     *
     * @param array<array-key, mixed> $definition
     */
    public static function fromArray(string $name, array $definition): self
    {
        foreach (array_keys($definition) as $key) {
            if (!\in_array($key, ['mark', 'shape', 'tone', 'fill'], true)) {
                throw new InvalidArgumentException(sprintf('Unknown key "%s" in style "%s". Known keys: mark, shape, tone, fill.', $key, $name));
            }
        }

        $mark = $definition['mark'] ?? 'identicon';
        if (!\is_string($mark)) {
            throw new InvalidArgumentException(sprintf('Key "mark" of style "%s" must be a string.', $name));
        }

        return new self(
            $name,
            $mark,
            self::shapes($name, $definition['shape'] ?? null),
            self::enum($name, 'tone', $definition['tone'] ?? null, Tone::class, Tone::Pastel),
            self::enum($name, 'fill', $definition['fill'] ?? null, Fill::class, Fill::Solid),
        );
    }

    /**
     * The outline this identity gets, chosen by the seed among what the style allows.
     */
    public function shape(Seed $seed): Shape
    {
        return $this->shapes[$seed->stream('ground')->byte(0) % \count($this->shapes)];
    }

    /**
     * @return non-empty-list<Shape>
     */
    private static function shapes(string $name, mixed $shape): array
    {
        if (null === $shape) {
            return [Shape::Circle];
        }

        $values = \is_array($shape) ? array_values($shape) : [$shape];
        if ([] === $values) {
            throw new InvalidArgumentException(sprintf('Key "shape" of style "%s" cannot be an empty list.', $name));
        }

        $shapes = [];
        foreach ($values as $value) {
            if (!\is_string($value) || null === Shape::tryFrom($value)) {
                throw new InvalidArgumentException(sprintf('Unknown shape "%s" in style "%s". Known shapes: %s.', \is_string($value) ? $value : get_debug_type($value), $name, implode(', ', array_column(Shape::cases(), 'value'))));
            }
            $shapes[] = Shape::from($value);
        }

        return $shapes;
    }

    /**
     * @template T of \BackedEnum
     *
     * @param class-string<T> $enum
     * @param T               $default
     *
     * @return T
     */
    private static function enum(string $style, string $key, mixed $value, string $enum, \BackedEnum $default): \BackedEnum
    {
        if (null === $value) {
            return $default;
        }

        if (!\is_string($value) || null === $enum::tryFrom($value)) {
            throw new InvalidArgumentException(sprintf('Unknown %s "%s" in style "%s". Known values: %s.', $key, \is_string($value) ? $value : get_debug_type($value), $style, implode(', ', array_column($enum::cases(), 'value'))));
        }

        return $enum::from($value);
    }
}
