<?php
require __DIR__ . '/assert.php';
require __DIR__ . '/../../layouts/communes-lib.php';
require __DIR__ . '/../check-lib.php';

echo "duplication\n";
$sec = static fn (string $t) => ['titre' => 't', 'html' => "<p>$t</p>", 'sources' => []];
$commun = 'le mistral souffle fort dans la vallée du rhône et encrasse les façades exposées au nord chaque hiver';
$pages = [
    'a' => ['sections' => [$sec("à Alpha la pierre calcaire domine les maisons du centre ancien autour de l'église romane")]],
    'b' => ['sections' => [$sec("Bravo possède des maisons en galets roulés liés au mortier de chaux près de la rivière")]],
    'c' => ['sections' => [$sec($commun . ' à Charlie')]],
    'd' => ['sections' => [$sec('à Delta ' . $commun)]],
];
$dups = duplicatePairs($pages, 0.30);
check(count($dups) === 1, 'une seule paire signalée');
check(isset($dups[0]) && str_contains($dups[0], 'c') && str_contains($dups[0], 'd'), 'la paire c/d');
check(duplicatePairs(['a' => $pages['a'], 'b' => $pages['b']], 0.30) === [], 'textes différents : rien');
check(trigrams('Un deux trois quatre') === ['un deux trois' => true, 'deux trois quatre' => true], 'trigrammes en minuscules');

done();
