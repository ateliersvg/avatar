<?php

declare(strict_types=1);

namespace Atelier\Avatar\Mark;

use Atelier\Avatar\Exception\InvalidArgumentException;

/**
 * The marks a factory can draw, by the name a style gives in its `mark` key.
 *
 * A mark name is public API, as a shape name is: it is written in configuration and stored by
 * consumers, so renaming one changes every avatar that names it.
 */
final readonly class MarkRegistry
{
    /** @var array<string, MarkInterface> */
    private array $marks;

    /**
     * @param iterable<MarkInterface> $marks
     */
    public function __construct(iterable $marks)
    {
        $indexed = [];
        foreach ($marks as $mark) {
            if (isset($indexed[$mark->name()])) {
                throw new InvalidArgumentException(sprintf('Mark "%s" is registered twice.', $mark->name()));
            }
            $indexed[$mark->name()] = $mark;
        }

        $this->marks = $indexed;
    }

    /**
     * Every mark the package ships.
     */
    public static function default(): self
    {
        return new self([
            new BauhausMark(),
            new FaceMark(),
            new IdenticonMark(),
            new InitialsMark(),
            new PixelMark(),
            new PlanetMark(),
            new PlantMark(),
            new RobotMark(),
            new StarsMark(),
            new StonesMark(),
            new TotemMark(),
        ]);
    }

    public function has(string $name): bool
    {
        return isset($this->marks[$name]);
    }

    public function get(string $name): MarkInterface
    {
        return $this->marks[$name] ?? throw new InvalidArgumentException(sprintf('Unknown mark "%s". Known marks: %s.', $name, implode(', ', $this->names())));
    }

    /**
     * @return list<string>
     */
    public function names(): array
    {
        return array_keys($this->marks);
    }
}
