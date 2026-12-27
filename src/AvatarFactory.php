<?php

declare(strict_types=1);

namespace Atelier\Avatar;

use Atelier\Avatar\Exception\InvalidArgumentException;
use Atelier\Avatar\Mark\MarkRegistry;

/**
 * Resolves named styles and renders avatars. A known prefix in an identifier
 * such as "team:ada" selects a style before the identity is normalized.
 */
final readonly class AvatarFactory
{
    private Configuration $config;

    private MarkRegistry $marks;

    /**
     * Every style is checked against the registry here, so a misspelt mark fails when the
     * factory is built rather than at the first avatar that uses it.
     *
     * @param Configuration|array<string, mixed> $config
     */
    public function __construct(Configuration|array $config = [], ?MarkRegistry $marks = null)
    {
        $this->config = $config instanceof Configuration ? $config : Configuration::fromArray($config);
        $this->marks = $marks ?? MarkRegistry::default();

        foreach ($this->config->styles as $style) {
            if (!$this->marks->has($style->mark)) {
                throw new InvalidArgumentException(sprintf('Unknown mark "%s" in style "%s". Known marks: %s.', $style->mark, $style->name, implode(', ', $this->marks->names())));
            }
        }
    }

    /**
     * @param string      $identifier a bare identity, or `style:identity` to pick a style
     * @param int|null    $size       overrides the configured size
     * @param string|null $label      accessible name for inline SVG, decorative when omitted
     */
    public function create(string $identifier, ?int $size = null, ?string $label = null): Avatar
    {
        if (null !== $size) {
            Configuration::assertSize($size);
        }

        [$style, $identity] = $this->resolve($identifier);

        $seed = Seed::of($identity);
        $mark = $this->marks->get($style->mark);

        $palette = Palette::at($seed->stream('color')->byte(0) % Palette::ANCHORS);

        return new Avatar(
            $this->compose(
                $style->shape($seed),
                $palette->ground($style->tone),
                $style->fill,
                self::direction($seed),
                $mark->draw($identity, $seed, $palette, $style->tone),
            ),
            $label ?? '',
            $size ?? $this->config->size,
        );
    }

    /**
     * @return array{Style, string}
     */
    private function resolve(string $identifier): array
    {
        $separator = strpos($identifier, ':');

        if (false !== $separator && $separator > 0) {
            $prefix = substr($identifier, 0, $separator);
            if ($this->config->has($prefix)) {
                return [$this->config->style($prefix), substr($identifier, $separator + 1)];
            }
        }

        return [$this->config->style($this->config->default), $identifier];
    }

    /**
     * Four gradient directions, so two identities landing on the same hue anchor still differ.
     * One byte, and the ground stays a single linear gradient.
     *
     * @return array{int, int, int, int}
     */
    private static function direction(Seed $seed): array
    {
        return match ($seed->stream('ground')->byte(1) % 4) {
            0 => [0, 0, 1, 1],
            1 => [1, 0, 0, 1],
            2 => [0, 0, 0, 1],
            default => [0, 0, 1, 0],
        };
    }

    /**
     * The identifier is a hash of what the `<defs>` block names: the outline, the paint and
     * the mark. Hashing the identity instead is not enough, because the same person rendered
     * under two styles produces two different definitions under one name, and the second
     * avatar then references the first one's gradient. Two identical blocks sharing an
     * identifier is correct: they are interchangeable.
     *
     * @param array{string, string}     $ground
     * @param array{int, int, int, int} $direction
     */
    private function compose(Shape $shape, array $ground, Fill $fill, array $direction, string $mark): string
    {
        [$x1, $y1, $x2, $y2] = $direction;

        $gradient = Fill::Gradient === $fill;
        $key = [$shape->value, $fill->value, $ground[0], $mark];
        if ($gradient) {
            $key = [...$key, $ground[1], $x1, $y1, $x2, $y2];
        }

        $fingerprint = substr(hash('sha256', implode('|', $key)), 0, 10);

        $defs = sprintf('<clipPath id="c%s">%s</clipPath>', $fingerprint, $shape->element());
        $paint = $ground[0];

        if ($gradient) {
            $defs .= sprintf(
                '<linearGradient id="g%s" x1="%d" y1="%d" x2="%d" y2="%d"><stop offset="0" stop-color="%s"/><stop offset="1" stop-color="%s"/></linearGradient>',
                $fingerprint,
                $x1,
                $y1,
                $x2,
                $y2,
                $ground[0],
                $ground[1],
            );
            $paint = sprintf('url(#g%s)', $fingerprint);
        }

        $backdrop = Fill::None === $fill ? '' : sprintf('<rect width="100" height="100" fill="%s"/>', $paint);

        return sprintf(
            '<defs>%s</defs><g clip-path="url(#c%s)">%s%s</g>',
            $defs,
            $fingerprint,
            $backdrop,
            $mark,
        );
    }
}
