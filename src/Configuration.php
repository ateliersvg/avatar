<?php

declare(strict_types=1);

namespace Atelier\Avatar;

use Atelier\Avatar\Exception\InvalidArgumentException;

/**
 * Serializable settings for a factory and its named styles.
 */
final readonly class Configuration
{
    public const DEFAULT_SIZE = 64;

    /**
     * @param array<string, Style> $styles
     */
    private function __construct(
        public string $default,
        public int $size,
        public array $styles,
    ) {
    }

    /**
     * The versioned default: one style, circle, identicon, pastel ground.
     *
     * It declares its own shape list in hard code rather than reading the catalogue, for the
     * reason set out in {@see Style}.
     */
    public static function default(): self
    {
        return new self('default', self::DEFAULT_SIZE, [
            'default' => Style::fromArray('default', ['mark' => 'identicon', 'shape' => 'circle']),
        ]);
    }

    /**
     * @param array<string, mixed> $config
     */
    public static function fromArray(array $config): self
    {
        if ([] === $config) {
            return self::default();
        }

        foreach (array_keys($config) as $key) {
            if (!\in_array($key, ['default', 'size', 'styles'], true)) {
                throw new InvalidArgumentException(sprintf('Unknown configuration key "%s". Known keys: default, size, styles.', $key));
            }
        }

        $styles = self::styles($config['styles'] ?? null);
        $default = $config['default'] ?? array_key_first($styles);

        if (!\is_string($default)) {
            throw new InvalidArgumentException('Configuration key "default" must be a string.');
        }

        if (!isset($styles[$default])) {
            throw new InvalidArgumentException(sprintf('Default style "%s" is not defined. Defined styles: %s.', $default, [] === $styles ? 'none' : implode(', ', array_keys($styles))));
        }

        return new self($default, self::size($config['size'] ?? null), $styles);
    }

    public function style(string $name): Style
    {
        return $this->styles[$name] ?? throw new InvalidArgumentException(sprintf('Unknown style "%s". Defined styles: %s.', $name, implode(', ', array_keys($this->styles))));
    }

    public function has(string $name): bool
    {
        return isset($this->styles[$name]);
    }

    /**
     * @return array<string, Style>
     */
    private static function styles(mixed $styles): array
    {
        if (null === $styles) {
            return self::default()->styles;
        }

        if (!\is_array($styles) || [] === $styles) {
            throw new InvalidArgumentException('Configuration key "styles" must be a non-empty map of style names to definitions.');
        }

        $resolved = [];
        foreach ($styles as $name => $definition) {
            if (!\is_string($name) || '' === $name) {
                throw new InvalidArgumentException('Every style must be keyed by a non-empty name.');
            }
            if (!\is_array($definition)) {
                throw new InvalidArgumentException(sprintf('Style "%s" must be a map of options, %s given.', $name, get_debug_type($definition)));
            }

            $resolved[$name] = Style::fromArray($name, $definition);
        }

        return $resolved;
    }

    /** @internal */
    public static function assertSize(int $size): void
    {
        if ($size < 1) {
            throw new InvalidArgumentException(sprintf('Size must be a positive integer, %d given.', $size));
        }
    }

    private static function size(mixed $size): int
    {
        if (null === $size) {
            return self::DEFAULT_SIZE;
        }

        if (!\is_int($size) || $size < 1) {
            throw new InvalidArgumentException(sprintf('Configuration key "size" must be a positive integer, %s given.', get_debug_type($size)));
        }

        return $size;
    }
}
