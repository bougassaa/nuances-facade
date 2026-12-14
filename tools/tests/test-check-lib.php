<?php
require __DIR__ . '/assert.php';
require __DIR__ . '/../../layouts/communes-lib.php';
require __DIR__ . '/../check-lib.php';

echo "check-lib\n";
$fx = require __DIR__ . '/fixtures/communes-ko.php';
$root = realpath(__DIR__ . '/../..');
$ok = ['testville' => $fx['base_commune'], 'gard' => $fx['base_departement']];

/** Vrai si validatePages signale au moins une erreur contenant $needle pour $slug. */
function hasError(array $pages, string $slug, string $needle, array $chantiers = []): bool
{
    global $root;
    foreach (validatePages($pages, $chantiers, $root) as $e) {
        if (str_starts_with($e, "$slug:") && stripos($e, $needle) !== false) {
            return true;
        }
    }
    return false;
}
function mutate(array $ok, callable $f): array { $p = $ok; $f($p); return $p; }

check(validatePages($ok, [], $root) === [], 'entrées valides : aucune erreur');

check(hasError(mutate($ok, fn (&$p) => $p['testville']['sections'][0]['sources'] = []), 'testville', 'source'), 'section sans source');
check(hasError(mutate($ok, fn (&$p) => array_pop($p['testville']['sections'])), 'testville', 'sections'), '1 seule section');
check(hasError(mutate($ok, function (&$p) { $p['testville']['sections'][0]['html'] = '<p>court</p>'; $p['testville']['sections'][1]['html'] = '<p>court</p>'; }), 'testville', 'mots'), 'moins de 350 mots');
check(hasError(mutate($ok, fn (&$p) => $p['testville']['meta_description'] = str_repeat('x', 100)), 'testville', 'meta_description'), 'meta_description trop courte');
check(hasError(mutate($ok, fn (&$p) => $p['testville']['meta_description'] = str_repeat('x', 170)), 'testville', 'meta_description'), 'meta_description trop longue');
check(hasError(mutate($ok, fn (&$p) => $p['gard']['meta_description'] = $p['testville']['meta_description']), 'gard', 'double'), 'meta_description en double');
check(hasError(mutate($ok, fn (&$p) => $p['testville']['intro'] .= ' TODO'), 'testville', 'placeholder'), 'TODO dans l\'intro');
check(hasError(mutate($ok, fn (&$p) => $p['testville']['sections'][1]['html'] .= '<p>[À CONFIRMER : date]</p>'), 'testville', 'placeholder'), '[À CONFIRMER] dans une section');
check(hasError(mutate($ok, fn (&$p) => $p['testville']['sections'][1]['titre'] = 'Lorem ipsum'), 'testville', 'placeholder'), 'lorem dans un titre');
$img = ['fichier' => '/images/facades/home-1.jpg', 'alt' => 'a', 'legende' => 'l', 'auteur' => 'A', 'licence' => 'CC BY-SA 4.0', 'licence_url' => 'https://creativecommons.org/licenses/by-sa/4.0/', 'source_url' => 'https://commons.wikimedia.org/x'];
check(!hasError(mutate($ok, fn (&$p) => $p['testville']['image'] = $img), 'testville', 'image'), 'image valide acceptée');
check(hasError(mutate($ok, function (&$p) use ($img) { $i = $img; unset($i['licence']); $p['testville']['image'] = $i; }), 'testville', 'licence'), 'image sans licence');
check(hasError(mutate($ok, fn (&$p) => $p['testville']['image'] = ['fichier' => '/images/facades/chantier-inexistant.jpg'] + $img), 'testville', 'webp'), 'image dont le .webp manque');
check(hasError(mutate($ok, fn (&$p) => $p['gard']['autres_communes'] = []), 'gard', 'autres_communes'), 'département sans autres_communes');
check(hasError(mutate($ok, function (&$p) { $p['bis'] = $p['testville']; $p['bis']['meta_description'] = str_repeat('z', 140); }), 'bis', 'titre'), 'titre en double');
check(hasError(mutate($ok, fn (&$p) => $p['testville']['sections'][0]['html'] .= '<script>x</script>'), 'testville', 'balise'), 'balise <script> interdite');
check(hasError(mutate($ok, fn (&$p) => $p['testville']['sections'][0]['html'] .= '<img src="x">'), 'testville', 'balise'), 'balise <img> interdite');
check(hasError(mutate($ok, fn (&$p) => $p['testville']['sections'][0]['sources'][0]['url'] = 'example.org'), 'testville', 'source'), 'source sans URL http(s)');
check(hasError(mutate($ok, fn (&$p) => $p['testville']['maj'] = '14/12/2026'), 'testville', 'maj'), 'maj mal formatée');
check(hasError(mutate($ok, fn (&$p) => $p['testville']['dep'] = '13'), 'testville', 'dep'), 'département inconnu');
check(hasError(mutate($ok, fn (&$p) => $p['testville']['cp'] = ''), 'testville', 'cp'), 'commune sans code postal');
$chantierKo = ['c1' => ['commune' => 'X', 'lat' => 0, 'lng' => 0, 'avant' => '/images/facades/inexistant.jpeg', 'apres' => '/images/facades/garage-apres.jpeg', 'alt_avant' => 'a', 'alt_apres' => 'b', 'libelle' => 'l']];
check(hasError($ok, 'chantier c1', 'image', $chantierKo), 'chantier avec photo manquante');

// validateRedirections : cibles existantes, clés qui ne sont pas des pages
check(validateRedirections(['mornas' => 'gard'], $ok) === [], 'redirection vers une page existante : OK');
check(count(validateRedirections(['mornas' => 'inexistante'], $ok)) === 1, 'redirection vers une page absente : erreur');
check(count(validateRedirections(['testville' => 'gard'], $ok)) === 1, 'clé de redirection qui est aussi une page : erreur');

// missingRequired : la liste attendue est un minimum, les ajouts sont permis
$req = ['departement' => ['gard'], 'commune' => ['testville']];
check(missingRequired($ok, $req) === [], 'toutes les pages requises présentes');
check(missingRequired($ok + ['nouvelle' => $fx['base_commune']], $req) === [], 'une commune ajoutée n\'est pas une erreur');
check(missingRequired(['gard' => $fx['base_departement']], $req) === ['commune: testville'], 'page requise manquante signalée');

done();
