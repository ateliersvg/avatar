<?php

declare(strict_types=1);

/*
 * Rewrites tests/golden/.
 *
 * Running this is a decision, not a fix. Every avatar in every consumer's database is about to
 * look different, so the question to answer first is whether the change deserves a new contract
 * version in Seed::VERSION. See docs/determinism.md.
 *
 *     php tools/regenerate-golden.php
 */

use Atelier\Avatar\Avatar;
use Atelier\Avatar\Palette;
use Atelier\Avatar\Seed;
use Atelier\Avatar\Tests\ContractTest;

require __DIR__.'/../vendor/autoload.php';
require __DIR__.'/../tests/ContractTest.php';

$golden = __DIR__.'/../tests/golden';
$digests = [];
$written = [];

foreach (ContractTest::identities() as $key => [$identity, $config]) {
    $path = $golden.'/'.$key.'.svg';
    file_put_contents($path, Avatar::factory($config)->create($identity, 96)->svg());
    $written[$path] = true;
    $digests[$key] = Seed::of($identity)->digest();
}

// Renommer un jeu de donnees laisse son fichier derriere lui, et ContractTest le signale.
// Le retirer ici plutot qu'a la main garde le repertoire egal a la liste d'identites.
foreach (glob($golden.'/*.svg') ?: [] as $stale) {
    if (!isset($written[$stale])) {
        unlink($stale);
        printf("  retire %s\n", basename($stale));
    }
}

$export = "<?php\n\ndeclare(strict_types=1);\n\n"
    ."// Frozen by tools/regenerate-golden.php. See docs/determinism.md before changing it.\n\n"
    ."return [\n";
foreach ($digests as $key => $digest) {
    $export .= sprintf("    '%s' => '%s',\n", $key, $digest);
}
$export .= "];\n";

file_put_contents($golden.'/digests.php', $export);

$tables = [
    'fold' => hash('sha256', Seed::of(ContractTest::foldProbe())->normalized()),
    'palette' => hash('sha256', json_encode(Palette::all(), \JSON_THROW_ON_ERROR)),
];

$export = "<?php\n\ndeclare(strict_types=1);\n\n"
    ."// Frozen by tools/regenerate-golden.php. See docs/determinism.md before changing it.\n\n"
    ."return [\n";
foreach ($tables as $key => $digest) {
    $export .= sprintf("    '%s' => '%s',\n", $key, $digest);
}
$export .= "];\n";

file_put_contents($golden.'/tables.php', $export);

printf("%d avatars et %d digests figes dans %s\n", \count($digests), \count($digests), realpath($golden));
