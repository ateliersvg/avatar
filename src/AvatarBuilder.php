<?php

declare(strict_types=1);

namespace Atelier\Avatar;

/**
 * A reusable style for a single mark. Each option returns a new builder.
 */
final class AvatarBuilder
{
    private ?AvatarFactory $factory = null;

    public function __construct(
        private readonly string $mark,
        private readonly Shape $shape = Shape::Circle,
        private readonly Tone $tone = Tone::Pastel,
        private readonly Fill $fill = Fill::Solid,
        private readonly int $size = Configuration::DEFAULT_SIZE,
    ) {
        Configuration::assertSize($size);
    }

    public function shape(Shape $shape): self
    {
        return new self($this->mark, $shape, $this->tone, $this->fill, $this->size);
    }

    public function circle(): self
    {
        return $this->shape(Shape::Circle);
    }

    public function squircle(): self
    {
        return $this->shape(Shape::Squircle);
    }

    public function rounded(): self
    {
        return $this->shape(Shape::Rounded);
    }

    public function tone(Tone $tone): self
    {
        return new self($this->mark, $this->shape, $tone, $this->fill, $this->size);
    }

    public function pastel(): self
    {
        return $this->tone(Tone::Pastel);
    }

    public function vibrant(): self
    {
        return $this->tone(Tone::Vibrant);
    }

    public function negative(): self
    {
        return $this->tone(Tone::Negative);
    }

    public function bright(): self
    {
        return $this->tone(Tone::Bright);
    }

    public function fill(Fill $fill): self
    {
        return new self($this->mark, $this->shape, $this->tone, $fill, $this->size);
    }

    public function solid(): self
    {
        return $this->fill(Fill::Solid);
    }

    public function gradient(): self
    {
        return $this->fill(Fill::Gradient);
    }

    public function transparent(): self
    {
        return $this->fill(Fill::None);
    }

    public function size(int $size): self
    {
        return new self($this->mark, $this->shape, $this->tone, $this->fill, $size);
    }

    public function identity(string $identity): Avatar
    {
        return $this->create($identity);
    }

    public function create(string $identity, ?int $size = null, ?string $label = null): Avatar
    {
        $this->factory ??= Avatar::factory([
            'size' => $this->size,
            'styles' => [
                'default' => [
                    'mark' => $this->mark,
                    'shape' => $this->shape->value,
                    'tone' => $this->tone->value,
                    'fill' => $this->fill->value,
                ],
            ],
        ]);

        // Select the style explicitly so even "default:ada" is a literal identity.
        return $this->factory->create('default:'.$identity, $size, $label);
    }
}
