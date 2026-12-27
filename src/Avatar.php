<?php

declare(strict_types=1);

namespace Atelier\Avatar;

use Atelier\Avatar\Mark\MarkRegistry;

/**
 * One rendered avatar and the entry point for built-in marks and named styles.
 *
 * The factory derives internal identifiers from the drawing and its paint. Changing the
 * accessible label or the display size leaves these identifiers untouched.
 */
final readonly class Avatar
{
    public function __construct(
        private string $body,
        private string $title,
        private int $size,
    ) {
    }

    public static function bauhaus(): AvatarBuilder
    {
        return new AvatarBuilder('bauhaus');
    }

    public static function face(): AvatarBuilder
    {
        return new AvatarBuilder('face');
    }

    public static function identicon(): AvatarBuilder
    {
        return new AvatarBuilder('identicon');
    }

    public static function initials(): AvatarBuilder
    {
        return new AvatarBuilder('initials');
    }

    public static function pixel(): AvatarBuilder
    {
        return new AvatarBuilder('pixel');
    }

    public static function planet(): AvatarBuilder
    {
        return new AvatarBuilder('planet');
    }

    public static function plant(): AvatarBuilder
    {
        return new AvatarBuilder('plant');
    }

    public static function robot(): AvatarBuilder
    {
        return new AvatarBuilder('robot');
    }

    public static function stars(): AvatarBuilder
    {
        return new AvatarBuilder('stars');
    }

    public static function stones(): AvatarBuilder
    {
        return new AvatarBuilder('stones');
    }

    public static function totem(): AvatarBuilder
    {
        return new AvatarBuilder('totem');
    }

    /**
     * @param Configuration|array<string, mixed> $config
     */
    public static function factory(Configuration|array $config = [], ?MarkRegistry $marks = null): AvatarFactory
    {
        return new AvatarFactory($config, $marks);
    }

    public function size(int $size): self
    {
        Configuration::assertSize($size);

        return new self($this->body, $this->title, $size);
    }

    public function label(string $label): self
    {
        return new self($this->body, $label, $this->size);
    }

    public function svg(): string
    {
        $accessibility = '' === trim($this->title)
            ? 'aria-hidden="true"'
            : sprintf('role="img" aria-label="%s"', htmlspecialchars($this->title, \ENT_XML1 | \ENT_QUOTES | \ENT_SUBSTITUTE | \ENT_DISALLOWED, 'UTF-8'));

        return sprintf(
            '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100" width="%d" height="%d" %s>%s</svg>',
            $this->size,
            $this->size,
            $accessibility,
            $this->body,
        );
    }

    public function dataUri(): string
    {
        return 'data:image/svg+xml;base64,'.base64_encode($this->svg());
    }

    public function __toString(): string
    {
        return $this->svg();
    }
}
