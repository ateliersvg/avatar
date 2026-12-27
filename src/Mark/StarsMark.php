<?php

declare(strict_types=1);

namespace Atelier\Avatar\Mark;

use Atelier\Avatar\Draw;
use Atelier\Avatar\Palette;
use Atelier\Avatar\Seed;
use Atelier\Avatar\Tone;

final readonly class StarsMark implements MarkInterface
{
    public function name(): string
    {
        return 'stars';
    }

    public function draw(string $identifier, Seed $seed, Palette $palette, Tone $tone): string
    {
        $rng = new Draw($seed->stream('mark'));
        $bg = $palette->ground($tone)[0];
        $pale = Tone::Pastel === $tone || Tone::Vibrant === $tone;
        $ink = $pale ? $palette->ink : '#FFFAEB';
        $accent = match ($tone) {
            Tone::Pastel => $palette->strong,
            Tone::Vibrant => $palette->ink,
            default => $palette->layers($tone)[2],
        };
        $line = Palette::mix($bg, $accent, 78);
        $metal = Palette::mix($bg, $ink, 42);
        $faint = Palette::mix($bg, $ink, 22);
        $out = '<g fill="none" stroke="'.$metal.'" stroke-width=".65"><circle cx="50" cy="50" r="43"/>'
            .'<circle cx="50" cy="50" r="40" stroke-dasharray=".8 4.44" stroke-width="2.8"/>'
            .'<path d="M50 4v9M50 87v9M4 50h9M87 50h9" stroke="'.$accent.'" stroke-width="1.2"/>'
            .'<circle cx="'.(44 + $rng->below(13)).'" cy="'.(44 + $rng->below(13)).'" r="28" stroke="'.$faint.'" stroke-dasharray="1 2"/>'
            .'</g>';
        $points = self::points($rng, 6 + $rng->below(3));
        $links = '';
        foreach (self::connect($points) as [$a, $b]) {
            $links .= sprintf('M%d %dL%d %d', ...$points[$a], ...$points[$b]);
        }
        $out .= '<path stroke="'.$line.'" stroke-width="1.7" d="'.$links.'"/>';
        $dots = '';
        foreach ($points as $i => [$x, $y]) {
            if ($i < 2) {
                $radius = 0 === $i ? 8 : 6;
                $colour = 0 === $i ? $accent : $ink;
                if (0 === $i) {
                    $out .= '<circle cx="'.$x.'" cy="'.$y.'" r="6.8" stroke="'.$accent.'" stroke-width=".7" fill="'.$bg.'"/>';
                }
                $out .= sprintf('<path fill="%s" d="M%d %dq1 %d %d %dQ%d %d %d %dQ%d %d %d %dQ%d %d %d %d"/>',
                    $colour, $x, $y - $radius, $radius - 1, $radius, $radius,
                    $x + 1, $y + 1, $x, $y + $radius, $x - 1, $y + 1, $x - $radius, $y, $x - 1, $y - 1, $x, $y - $radius);
            } else {
                $dots .= sprintf('<circle cx="%d" cy="%d" r="%s"/>', $x, $y, $rng->below(2) ? '3.4' : '2.8');
            }
        }

        return $out.'<g fill="'.$ink.'" stroke="'.$bg.'">'.$dots.'</g>';
    }

    /**
     * @return list<array{int, int}>
     */
    private static function points(Draw $rng, int $count): array
    {
        $points = [];
        for ($i = 0; $i < 128 && \count($points) < $count; ++$i) {
            $x = $rng->below(61) - 30;
            $y = $rng->below(61) - 30;
            if ($x * $x + $y * $y > ([] === $points ? 484 : 900)) {
                continue;
            }
            foreach ($points as $index => [$px, $py]) {
                $dx = $px - 50 - $x;
                $dy = $py - 50 - $y;
                if ($dx * $dx + $dy * $dy < (0 === $index && 1 === \count($points) ? 900 : 289)) {
                    continue 2;
                }
            }
            $points[] = [50 + $x, 50 + $y];
        }

        // Very crowded random layouts can run out of room for the last star.
        if (\count($points) < $count) {
            $points = [];
            $slots = [[37, 39], [69, 65], [50, 22], [74, 34], [51, 52], [30, 66], [50, 78], [22, 49]];
            foreach (\array_slice($slots, 0, $count) as [$x, $y]) {
                $points[] = [$x + $rng->below(3) - 1, $y + $rng->below(3) - 1];
            }
        }

        return $points;
    }

    /**
     * Connect nearby stars first, then close one loop.
     *
     * @param list<array{int, int}> $points
     *
     * @return list<array{int, int}>
     */
    private static function connect(array $points): array
    {
        $edges = [];
        foreach ($points as $i => [$x, $y]) {
            foreach ($points as $j => [$u, $v]) {
                if ($i < $j) {
                    $edges[] = [($x - $u) ** 2 + ($y - $v) ** 2, $i, $j];
                }
            }
        }
        sort($edges);
        $groups = array_keys($points);
        $loop = false;
        $links = [];
        foreach ($edges as [, $i, $j]) {
            if ($groups[$i] === $groups[$j]) {
                if (!$loop) {
                    $links[] = [$i, $j];
                    $loop = true;
                }
                continue;
            }
            $links[] = [$i, $j];
            $previous = $groups[$j];
            foreach ($groups as $key => $group) {
                if ($group === $previous) {
                    $groups[$key] = $groups[$i];
                }
            }
        }

        return $links;
    }
}
