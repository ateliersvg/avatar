<?php

declare(strict_types=1);

use Atelier\Avatar\Avatar;
use Atelier\Avatar\AvatarBuilder;
use Atelier\Avatar\AvatarFactory;
use Atelier\Avatar\Seed;

require __DIR__.'/../vendor/autoload.php';

$people = [
    'Zoé Martin', 'Hélène Rousseau', 'Ada Lovelace', 'Grace Hopper', 'Alan Turing',
    'Иван Петров', '田中 太郎', 'Ørsted Hansen', 'Γιώργος Παπαδόπουλος', 'Nour El Amrani',
    'Jean-Luc Picard', 'Katherine Johnson',
];

$addresses = [
    'ada@analytical.engine', 'ada@analytical.engine', 'grace@navy.mil', 'alan@bletchley.uk',
    'katherine@nasa.gov', 'nour@example.org', 'ivan@example.ru', 'tanaka@example.jp',
];

$projects = ['sun', 'pluto', 'andromeda', 'atlas', 'ceres', 'earth', 'titan', 'moon'];

$identicons = Avatar::identicon();
$initials = Avatar::initials()
    ->squircle();

// Une fabrique qui declare les trois formes et les trois tons sous des noms distincts,
// pour que la page montre chaque axe isolement plutot que tout melange.
$axes = Avatar::factory([
    'default' => 'circle',
    'styles' => [
        'circle' => ['shape' => 'circle'],
        'squircle' => ['shape' => 'squircle'],
        'rounded' => ['shape' => 'rounded'],
        'pastel' => ['tone' => 'pastel'],
        'vibrant' => ['tone' => 'vibrant'],
        'negative' => ['tone' => 'negative'],
        'solid' => ['fill' => 'solid'],
        'gradient' => ['fill' => 'gradient'],
    ],
]);

$faces = Avatar::factory([
    'default' => 'pastel',
    'styles' => [
        'pastel' => ['mark' => 'face', 'shape' => 'squircle'],
        'vibrant' => ['mark' => 'face', 'shape' => 'circle', 'tone' => 'vibrant'],
        'negative' => ['mark' => 'face', 'shape' => 'rounded', 'tone' => 'negative'],
    ],
]);

$gallery = [
    'bauhaus' => Avatar::bauhaus(),
    'robot' => Avatar::robot(),
    'stars' => Avatar::stars(),
    'pixel' => Avatar::pixel(),
    'planet' => Avatar::planet(),
    'plant' => Avatar::plant(),
    'stones' => Avatar::stones(),
    'totem' => Avatar::totem(),
];

/** @param list<string> $variants */
$axis = static function (AvatarFactory $factory, array $variants, string $identity, int $size = 96): string {
    $out = '';
    foreach ($variants as $variant) {
        $out .= '<figure>'.$factory->create($variant.':'.$identity, $size)->svg()
            .'<figcaption>'.$variant.'</figcaption></figure>';
    }

    return $out;
};

/** @param list<string> $items */
$strip = static function (AvatarBuilder|AvatarFactory $factory, array $items, int $size): string {
    $out = '';
    foreach ($items as $item) {
        $out .= '<figure>'.$factory->create($item, $size)->svg().'<figcaption>'.htmlspecialchars($item).'</figcaption></figure>';
    }

    return $out;
};

ob_start(); ?>
<!doctype html>
<html lang="fr">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Atelier Avatar</title>
<style>
  :root { color-scheme: light dark;
    --surface: light-dark(#faf6f2, #14141c);
    --raised: light-dark(#fff, #1c1c26);
    --ink: light-dark(#14141c, #ececef);
    --ink-2: light-dark(#6a6a78, #9a9aa8);
    --line: light-dark(#e8dfd7, #2a2a36);
  }
  * { box-sizing: border-box; }
  body { margin: 0; padding: clamp(1rem, 4vw, 3rem); background: var(--surface); color: var(--ink);
         font: 15px/1.6 system-ui, sans-serif; }
  main { max-width: 68rem; margin-inline: auto; }
  h1 { margin: 0 0 .25rem; font-size: 1.5rem; font-weight: 600; letter-spacing: -.01em; }
  .lede { margin: 0 0 3rem; color: var(--ink-2); max-width: 58ch; }
  h2 { margin: 3rem 0 .35rem; font-size: .75rem; text-transform: uppercase;
       letter-spacing: .14em; color: var(--ink-2); font-weight: 600; }
  h2 + p { margin: 0 0 1.25rem; color: var(--ink-2); max-width: 62ch; font-size: .9rem; }
  .strip { display: flex; flex-wrap: wrap; gap: 1.25rem; }
  .strip figure { margin: 0; width: 6.5rem; text-align: center; }
  .strip svg { display: block; margin-inline: auto; }
  .strip figcaption { margin-top: .5rem; font-size: .7rem; color: var(--ink-2);
                      overflow-wrap: anywhere; }
  .sizes { display: flex; align-items: flex-end; gap: 1.5rem; }
  .sizes figure { margin: 0; text-align: center; }
  .sizes figcaption { margin-top: .5rem; font: .7rem ui-monospace, monospace; color: var(--ink-2); }
  .list { max-width: 26rem; background: var(--raised); border: 1px solid var(--line);
          border-radius: 12px; overflow: hidden; }
  .list div { display: flex; align-items: center; gap: .8rem; padding: .6rem .9rem;
              border-top: 1px solid var(--line); }
  .list div:first-child { border-top: 0; }
  .list svg { flex: none; border-radius: 50%; }
  .list b { font-weight: 500; font-size: .9rem; }
  .list span { margin-left: auto; font: .75rem ui-monospace, monospace; color: var(--ink-2); }
  code { font: .85em ui-monospace, monospace; background: var(--raised);
         border: 1px solid var(--line); border-radius: 4px; padding: .1em .35em; }
  pre { background: var(--raised); border: 1px solid var(--line); border-radius: 10px;
        padding: 1rem; overflow-x: auto; font-size: .82rem; }
</style>
</head>
<body>
<main>
<h1>Atelier Avatar</h1>
<p class="lede">Un même identifiant et un même style donnent toujours le même avatar SVG.</p>

<pre><code>use Atelier\Avatar\Avatar;

echo Avatar::robot()
    ->circle()
    ->bright()
    ->identity('worker-2824')
    ->svg();</code></pre>

<h2>Bauhaus</h2>
<p>Carrés, disques, quarts de disque et triangles rectangles sur une grille de trois sur trois,
en deux couleurs. Les coordonnées sont entières : aucune rotation n'est écrite en
<code>transform</code>, elle est cuite dans le coin d'où la forme part.</p>
<div class="strip"><?php echo $strip($gallery['bauhaus'], $addresses, 88); ?></div>

<h2>Face</h2>
<p>Cinq yeux, trois écartements, six bouches, quatre sourcils, trois détails : chaque partie
vient de son propre octet, ce qui fait 1080 combinaisons avant la teinte et le contour.</p>
<div class="strip"><?php echo $strip($faces, $people, 88); ?></div>
<div class="strip" style="margin-top:1.25rem"><?php echo $strip($faces, array_map(fn ($a) => 'vibrant:'.$a, array_slice($addresses, 0, 4)), 88); ?><?php echo $strip($faces, array_map(fn ($a) => 'negative:'.$a, array_slice($addresses, 4, 4)), 88); ?></div>

<h2>Identicon</h2>
<p>Grille de cinq sur cinq, miroir sur l'axe vertical : quinze octets décident vingt-cinq
cellules. Carrés francs et jointifs, pour que deux cellules voisines lisent comme une seule
forme plutôt que comme deux points. La grille est rentrée à 15 plutôt qu'au douzième de
GitHub, parce qu'un cercle coupe les angles là où un carré ne le fait pas.</p>
<div class="strip"><?php echo $strip($identicons, $addresses, 88); ?></div>

<h2>Initials</h2>
<p>Les lettres viennent de la chaîne d'origine, le digest de la chaîne repliée. Le cyrillique,
le grec et les idéogrammes gardent leur écriture. Les dix teintes ne sont pas
inventées : ce sont les accents des dix paquets Atelier livrés. Le fond vif d'un avatar est
donc littéralement une couleur de la famille, et le reste de la ligne en est dérivé en OKLCH.</p>
<div class="strip"><?php echo $strip($initials, $people, 88); ?></div>

<h2>Pixel</h2>
<p>Sprite de huit sur huit, miroir sur l'axe vertical, une couleur dominante et un accent. Les
cellules voisines d'une même couleur fusionnent en un seul tracé.</p>
<div class="strip"><?php echo $strip($gallery['pixel'], $addresses, 88); ?></div>

<h2>Planet</h2>
<p>Des planètes avec des cratères, des bandes, des anneaux et jusqu’à deux lunes.</p>
<div class="strip"><?php echo $strip($gallery['planet'], $projects, 88); ?></div>

<h2>Plant</h2>
<div class="strip"><?php echo $strip($gallery['plant'], $projects, 88); ?></div>

<h2>Robot</h2>
<p>Chaque service a son robot, avec son châssis, ses antennes et son écran.</p>
<div class="strip"><?php echo $strip($gallery['robot'], $projects, 88); ?></div>

<h2>Stars</h2>
<div class="strip"><?php echo $strip($gallery['stars'], $projects, 88); ?></div>

<h2>Stones</h2>
<div class="strip"><?php echo $strip($gallery['stones'], $projects, 88); ?></div>

<h2>Totem</h2>
<p>Quatre bandes symétriques : barre, disque, triangle, chevron ou deux points. Un masque plutôt
qu'un visage, pour ne pas tomber dans la vallée de l'étrange.</p>
<div class="strip"><?php echo $strip($gallery['totem'], $addresses, 88); ?></div>

<h2>Formes</h2>
<p>Le même identifiant, les trois contours. Le squircle se place entre le cercle et le carré
arrondi, donc le carré arrondi doit rester franchement carré : à un rayon plus doux les deux
devenaient indiscernables et le choix ne servait plus à rien.</p>
<div class="strip"><?php echo $axis($axes, ['circle', 'squircle', 'rounded'], 'ada@analytical.engine'); ?></div>

<h2>Tons</h2>
<p>Le ton nomme le fond, pas la marque, parce que c'est le fond qui change. Une marque claire
posée sur un fond vif donnerait 2,2:1, et aucune couleur de marque ne rattrape ça. Planchers
mesurés sur toute la table : 3,06:1, 3,06:1 et 13,39:1.</p>
<div class="strip"><?php echo $axis($axes, ['pastel', 'vibrant', 'negative'], 'ada@analytical.engine'); ?></div>

<h2>Remplissage</h2>
<p>L'aplat est le défaut. Il laisse la marque seule à bouger, ce qui rend un identicon lisible
d'un coup d'oeil et une liste calme à parcourir. Il émet aussi un élément de moins : 896
octets contre 1062.</p>
<div class="strip"><?php echo $axis($axes, ['solid', 'gradient'], 'ada@analytical.engine'); ?></div>

<h2>Aux petites tailles</h2>
<p>Le dessin ne change pas avec la taille, seuls <code>width</code> et <code>height</code>
bougent. Le même identifiant, rendu à quatre échelles.</p>
<div class="sizes">
<?php foreach ([24, 40, 64, 96] as $size) { ?>
  <figure><?php echo $identicons->create('ada@analytical.engine', $size)->svg(); ?><figcaption><?php echo $size; ?></figcaption></figure>
<?php } ?>
</div>

<h2>En liste</h2>
<p>Le cas qui compte : dix teintes ancrées plutôt qu'une teinte continue, pour que deux
lignes se distinguent au lieu d'être deux bleus voisins.</p>
<div class="list">
<?php foreach (array_slice($people, 0, 8) as $person) { ?>
  <div><?php echo $initials->create($person, 34)->svg(); ?><b><?php echo htmlspecialchars($person); ?></b><span><?php echo substr(Seed::of($person)->digest(), 0, 8); ?></span></div>
<?php } ?>
</div>

<h2>Le même identifiant, écrit autrement</h2>
<p>Casse, espaces, accents précomposés ou décomposés : une seule identité, un seul avatar.</p>
<div class="strip"><?php echo $strip($initials, ['Zoé Martin', 'zoe martin', '  ZOÉ MARTIN  ', "ZOE\u{0301} MARTIN"], 88); ?></div>

</main>
</body>
</html>
<?php

$html = (string) ob_get_clean();

@mkdir(__DIR__.'/output', 0o775, true);
file_put_contents(__DIR__.'/output/gallery.html', $html);

fwrite(\STDOUT, __DIR__."/output/gallery.html\n");
