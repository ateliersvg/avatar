<?php

declare(strict_types=1);

namespace Atelier\Avatar\Mark;

use Atelier\Avatar\Draw;
use Atelier\Avatar\Palette;
use Atelier\Avatar\Seed;
use Atelier\Avatar\Tone;

/**
 * A modular robot portrait with a recessed display and a coloured signal.
 */
final readonly class RobotMark implements MarkInterface
{
    private const GLASS = '#101420';

    public function name(): string
    {
        return 'robot';
    }

    public function draw(string $identifier, Seed $seed, Palette $palette, Tone $tone): string
    {
        $draw = new Draw($seed->stream('mark'));
        $top = $draw->below(4);
        $sides = $draw->below(3);
        $chassis = $draw->below(5);
        $eyes = $draw->below(7);
        $mouth = $draw->below(5);
        $draw->byte(); // Former signal colour slot. Keep the pupil on its original byte.
        $pupil = [40, 50, 60][$draw->below(3)];
        [$shell, $bevel, $signal] = $palette->layers($tone);

        $hardware = Tone::Bright === $tone || Tone::Vibrant === $tone ? $palette->ink : $bevel;
        $collar = '<path d="M41 74h18v13H41z"/>';
        $shoulders = '<path d="M19 100l6-11q3-6 14-6h22q11 0 14 6l6 11z"/>';
        $display = '<rect x="24" y="30" width="52" height="39" rx="8" fill="'.$bevel.'"/>'
            .'<rect x="26" y="32" width="48" height="35" rx="6" fill="'.self::GLASS.'"/>'
            .'<path stroke="#1D2232" d="M27 37h46M26 41h48M26 45h48M26 49h48M26 53h48M26 57h48M26 61h48"/>'
            .'<path fill="#252C3B" d="M26 51V38q0-6 6-6h13z"/>';

        return '<g fill="'.$hardware.'">'.$collar.self::top($top, $signal).self::sides($sides, $signal).'</g>'
            .'<g fill="'.$shell.'">'.$shoulders.self::chassis($chassis, $bevel).'</g>'
            .$display
            .'<g fill="'.$signal.'"><circle cx="50" cy="91" r="3"/>'.self::eyes($eyes, $pupil, $signal).self::mouth($mouth, $signal).'</g>';
    }

    private static function top(int $top, string $signal): string
    {
        return match ($top) {
            0 => '<path d="M48 9h4v16h-4z"/><circle cx="50" cy="9" r="4" fill="'.$signal.'"/>',
            1 => '<path d="M27 12h3l7 14h-3zM73 12h-3l-7 14h3z"/><path fill="'.$signal.'" d="M25 11a4 4 0 1 0 8 0a4 4 0 1 0-8 0M67 11a4 4 0 1 0 8 0a4 4 0 1 0-8 0"/>',
            2 => '<path d="M39 12h22q-1 7-9 8v5h-4v-5q-8-1-9-8"/><circle cx="50" cy="8" r="3" fill="'.$signal.'"/>',
            default => '<path d="M44 25l6-19 6 19z"/><path fill="'.$signal.'" d="M49 13h2v7h-2z"/>',
        };
    }

    private static function sides(int $sides, string $signal): string
    {
        return match ($sides) {
            0 => '<path d="M9 46h4v-4h9v16h-9v-4H9zM91 46h-4v-4h-9v16h9v-4h4z"/>',
            1 => '<path d="M21 36H16q-6 0-6 6v16q0 6 6 6h5zM79 36h5q6 0 6 6v16q0 6-6 6h-5z"/><path fill="'.$signal.'" d="M13 43h2v14h-2zM85 43h2v14h-2z"/>',
            default => '<path d="M12 41l10-5v28l-10-5zM88 41l-10-5v28l10-5z"/>',
        };
    }

    private static function chassis(int $chassis, string $bevel): string
    {
        return match ($chassis) {
            0 => '<rect x="18" y="21" width="64" height="58" rx="14"/>',
            1 => '<path d="M28 21h44l10 10v38L72 79H28L18 69V31z"/>',
            2 => '<rect x="16" y="22" width="68" height="57" rx="7"/><path fill="'.$bevel.'" d="M16 72h68q0 7-7 7H23q-7 0-7-7"/>',
            3 => '<path d="M18 48a32 28 0 0 1 64 0v22q0 9-9 9H27q-9 0-9-9z"/>',
            default => '<path d="M24 21h52l8 51-7 7H23l-7-7z"/>',
        };
    }

    private static function eyes(int $eyes, int $pupil, string $signal): string
    {
        return match ($eyes) {
            0 => '<g fill="none" stroke="'.$signal.'" stroke-width="4"><circle cx="39" cy="44" r="5"/><circle cx="61" cy="44" r="5"/></g>',
            1 => '<rect x="31" y="39" width="38" height="10" rx="5" fill="#40495E"/><circle cx="'.$pupil.'" cy="44" r="4"/>',
            2 => '<path d="M33 39h5v10h-5zM40 39h5v10h-5zM55 39h5v10h-5zM62 39h5v10h-5z"/>',
            3 => '<circle cx="39" cy="44" r="7"/><circle cx="39" cy="44" r="3" fill="'.self::GLASS.'"/><circle cx="61" cy="44" r="4"/>',
            4 => '<path d="M33 46a6 6 0 0 1 12 0m10 0a6 6 0 0 1 12 0" fill="none" stroke="'.$signal.'" stroke-width="3" stroke-linecap="round"/>',
            5 => '<circle cx="50" cy="44" r="8"/><circle cx="53" cy="41" r="2" fill="'.self::GLASS.'"/>',
            default => '<path d="M32 46l7-8 7 8-3 3-4-5-4 5zM54 46l7-8 7 8-3 3-4-5-4 5z"/>',
        };
    }

    private static function mouth(int $mouth, string $signal): string
    {
        return match ($mouth) {
            0 => '<path d="M34 62v-4h3v4zm6 0v-8h3v8zm6 0v-6h3v6zm6 0v-10h3v10zm6 0v-7h3v7zm6 0v-4h3v4z"/>',
            1 => '<path d="M34 55h3v7h-3zm6 0h3v7h-3zm6 0h3v7h-3zm6 0h3v7h-3zm6 0h3v7h-3zm6 0h3v7h-3z"/>',
            2 => '<path d="M33 59h6l4-5 5 9 5-8 5 5 4-1h5" fill="none" stroke="'.$signal.'" stroke-width="2" stroke-linejoin="round"/>',
            3 => '<path d="M36 56h5v3h-5zM41 59h18v3H41zM59 56h5v3h-5z"/>',
            default => '<rect x="38" y="57" width="24" height="3" rx="1"/>',
        };
    }
}
