<?php

declare(strict_types=1);

namespace Atelier\Avatar\Mark;

use Atelier\Avatar\Draw;
use Atelier\Avatar\Palette;
use Atelier\Avatar\Tone;

/**
 * After PlantMark selects a species, the next three bytes set the pattern, pot shape and leaf tint.
 *
 * @internal
 */
final readonly class PlantPot
{
    // Leaf, clay, blossom. The hue key is shared with the other marks in the gallery.
    private const SWATCHES = [
        10 => ['#58BEA8', '#FEAB68', '#FF7291'],
        31 => ['#75BA78', '#6FAADA', '#FFBB44'],
        65 => ['#4DB8A0', '#F1795D', '#F55375'],
        138 => ['#62BABA', '#F5A467', '#FF718D'],
        178 => ['#A2C95E', '#F88972', '#FFCE57'],
        233 => ['#67C280', '#F2A75F', '#F95882'],
        262 => ['#60C9B2', '#F68163', '#FF9977'],
        284 => ['#8BC881', '#EF92A2', '#FFB14B'],
        302 => ['#60BEA0', '#EBAD64', '#FC749A'],
        347 => ['#79C28B', '#8198EE', '#FFB35F'],
    ];

    public string $leaf;
    public string $light;
    public string $shade;
    public string $flower;
    public string $back;
    public string $front;

    public function __construct(Draw $draw, Palette $palette, Tone $tone)
    {
        $motif = $draw->below(5);
        $pot = ($draw->below(5) + $motif) % 5;
        [$leaf, $clay, $flower] = self::SWATCHES[$palette->hue];
        $pale = Tone::Pastel === $tone;
        $leaf = Palette::mix($leaf, $draw->below(2) ? '#26A99A' : '#9DBF46', 20);
        [$leaf, $clay] = match ($tone) {
            Tone::Pastel => [Palette::mix($leaf, '#004F40', 28), Palette::mix($clay, '#6F3349', 18)],
            Tone::Vibrant => [Palette::mix($leaf, '#003A32', 55), Palette::mix($clay, '#512139', 41)],
            Tone::Bright => [Palette::mix($leaf, '#E6FFBD', 44), Palette::mix($clay, '#FFF3D2', 45)],
            Tone::Negative => [$leaf, $clay],
        };
        $this->leaf = $leaf;
        $this->flower = $pale ? Palette::mix($flower, '#DE2455', 24) : $flower;
        $this->light = Palette::mix($leaf, '#F1FFBD', Tone::Vibrant === $tone ? 26 : 43);
        $this->shade = Palette::mix($leaf, '#003534', 49);
        $bg = $palette->ground($tone)[0];
        $floor = Palette::mix($bg, $pale ? $palette->ink : '#040916', $pale ? 18 : 42);
        $this->back = '<ellipse cx="50" cy="86" rx="26" ry="3" fill="'.$floor.'"/>'
            .'<ellipse cx="50" cy="59" rx="17" ry="3" fill="#503438"/>';
        $this->front = self::pot($pot, $motif, $clay);
    }

    private static function pot(int $pot, int $motif, string $clay): string
    {
        $dark = Palette::mix($clay, '#491D37', 24);
        $lip = Palette::mix($clay, '#FFF5D4', 22);
        [$body, $side] = match ($pot) {
            0 => ['M30 61H70L64 86H36Z', 'M54 61H70L64 86H51Z'],
            1 => ['M31 59H69V82Q69 86 65 86H35Q31 86 31 82Z', 'M55 59H69V82Q69 86 65 86H55Z'],
            2 => ['M33 61H67C77 71 71 83 63 86H37C29 83 23 71 33 61', 'M57 61H67C77 71 71 83 63 86H52Q61 75 57 61'],
            3 => ['M29 59H71L67 81H33Z', 'M56 59H71L67 81H54Z'],
            default => ['M32 59H68L73 71L63 86H37L27 71Z', 'M57 59H68L73 71L63 86H54L60 71Z'],
        };
        $out = 3 === $pot ? '<path fill="'.$dark.'" d="M35 79h6v7h-6zM59 79h6v7h-6z"/>' : '';
        $out .= '<path fill="'.$clay.'" d="'.$body.'"/><path fill="'.$dark.'" d="'.$side.'"/>';
        $out .= match ($motif) {
            0 => '',
            1 => '<path d="M37 69H63M37 75H63" stroke="#FFF0CF" stroke-width="2.5" stroke-linecap="round"/>',
            2 => '<path d="M38 72h0m8 0h0m8 0h0m8 0h0" stroke="#FFF0CF" stroke-width="4" stroke-linecap="round"/>',
            3 => '<path d="M35 74l5-5 5 5 5-5 5 5 5-5 5 5" stroke="#FFF0CF" stroke-width="2.5" stroke-linejoin="round" fill="none"/>',
            default => '<path stroke="'.$lip.'" stroke-width="2.5" stroke-linecap="round" d="M38 67v10M44 67v10M50 67v10M56 67v10M62 67v10"/>',
        };
        if (0 === $pot || 2 === $pot) {
            $w = 0 === $pot ? 23 : 21;
            $out .= sprintf('<rect x="%d" y="58" width="%d" height="7" rx="2" fill="%s"/>', 50 - $w, 2 * $w, $lip);
        }

        return $out;
    }
}
