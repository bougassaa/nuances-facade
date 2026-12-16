<?php
/**
 * Contrôle bloquant avant mise en ligne des pages communes (spec §8).
 * Usage : php tools/check-communes.php   → code 0 si tout est OK, 1 sinon.
 */
$root = dirname(__DIR__);
require $root . '/layouts/communes-lib.php';
require __DIR__ . '/check-lib.php';

$fail = 0;
$say = static function (bool $ok, string $msg) use (&$fail) {
    echo ($ok ? '  ✓ ' : '  ✗ ') . $msg . "\n";
    if (!$ok) {
        $fail++;
    }
};

// 1. Tests unitaires
echo "Tests unitaires\n";
foreach (['test-communes-lib.php', 'test-check-lib.php', 'test-dup.php', 'test-render.php', 'test-links.php', 'test-call-bar.php', 'test-contact-lib.php', 'test-contact.php'] as $t) {
    exec('php ' . escapeshellarg(__DIR__ . "/tests/$t") . ' 2>&1', $out, $code);
    $say($code === 0, $t);
    $out = [];
}

// 2. Données
echo "Données\n";
// Pages de la 1re vague (minimum requis ; une commune ajoutée dans data/ ne bloque pas le contrôle).
const NF_EXPECTED = [
    'departement' => ['vaucluse', 'drome', 'gard', 'ardeche'],
    'commune' => [
        'orange', 'bollene', 'valreas', 'vaison-la-romaine', 'carpentras', 'avignon', 'sorgues', 'le-pontet', 'vedene',
        'monteux', 'courthezon', 'chateauneuf-du-pape', 'piolenc', 'mondragon', 'lapalud', 'camaret-sur-aigues',
        'serignan-du-comtat', 'jonquieres', 'caderousse',
        'pierrelatte', 'montelimar', 'saint-paul-trois-chateaux', 'nyons', 'suze-la-rousse', 'grignan',
        'pont-saint-esprit', 'bagnols-sur-ceze', 'laudun-l-ardoise', 'roquemaure', 'les-angles', 'villeneuve-les-avignon',
        'bourg-saint-andeol',
    ],
];
$pages = loadCommunes();
$chantiers = loadChantiers();
$redirs = loadRedirections();
$missing = missingRequired($pages, NF_EXPECTED);
$say($missing === [], count(array_filter($pages, fn ($p) => ($p['type'] ?? '') === 'commune')) . ' communes, '
    . count(array_filter($pages, fn ($p) => ($p['type'] ?? '') === 'departement')) . ' départements'
    . ($missing ? ' — manquantes : ' . implode(', ', $missing) : ' (les 36 pages de la 1re vague sont présentes)'));
$errors = validatePages($pages, $chantiers, $root);
$say($errors === [], count($errors) . ' erreur(s) de contenu');
foreach (array_slice($errors, 0, 40) as $e) {
    echo "      - $e\n";
}
$dups = duplicatePairs($pages, 0.30);
$say($dups === [], count($dups) . ' paire(s) de sections trop proches (> 30 % de trigrammes)');
foreach (array_slice($dups, 0, 20) as $d) {
    echo "      - $d\n";
}
$redirErrors = validateRedirections($redirs, $pages);
$say($redirErrors === [], count($redirs) . ' redirection(s), ' . count($redirErrors) . ' erreur(s)');
foreach ($redirErrors as $e) {
    echo "      - $e\n";
}

// 3. Rendu HTTP via le serveur de dev
echo "Rendu HTTP (serveur de dev)\n";
$port = 8099;
$proc = proc_open(
    ['php', '-S', "127.0.0.1:$port", 'tools/dev-router.php'],
    [0 => ['pipe', 'r'], 1 => ['file', '/dev/null', 'w'], 2 => ['file', '/dev/null', 'w']],
    $pipes,
    $root
);
usleep(700000);

$get = static function (string $path) use ($port): array {
    $ch = curl_init("http://127.0.0.1:$port$path");
    curl_setopt_array($ch, [CURLOPT_RETURNTRANSFER => true, CURLOPT_FOLLOWLOCATION => false, CURLOPT_HEADER => true, CURLOPT_TIMEOUT => 10]);
    $raw = (string) curl_exec($ch);
    $status = (int) curl_getinfo($ch, CURLINFO_RESPONSE_CODE);
    $hsize = (int) curl_getinfo($ch, CURLINFO_HEADER_SIZE);
    curl_close($ch);
    $headers = substr($raw, 0, $hsize);
    preg_match('/^Location:\s*(\S+)/mi', $headers, $loc);
    return ['status' => $status, 'body' => substr($raw, $hsize), 'location' => $loc[1] ?? null, 'headers' => $headers];
};

$okPages = 0;
foreach ($pages as $slug => $p) {
    $url = communeUrl($slug);
    $r = $get($url);
    $canon = '<link rel="canonical" href="' . NF_SITE_URL . $url . '" />';
    $clean = !preg_match('/(Warning|Notice|Fatal error|Deprecated)/', $r['body']);
    if ($r['status'] === 200 && $clean && str_contains($r['body'], $canon)) {
        $okPages++;
    } else {
        $say(false, "$url : statut {$r['status']}" . ($clean ? '' : ', erreur PHP') . (str_contains($r['body'], $canon) ? '' : ', canonical absente'));
    }
}
$say($okPages === count($pages) && count($pages) > 0, "$okPages/" . count($pages) . ' pages en 200, sans erreur PHP, canonical correcte');

foreach ($redirs as $from => $to) {
    $r = $get(communeUrl($from));
    $say($r['status'] === 301 && $r['location'] === NF_SITE_URL . communeUrl($to), communeUrl($from) . " → 301 $to");
}
$r = $get('/prestation/ravalement-facade-inconnue');
$say($r['status'] === 404, 'slug inconnu → 404');

$r = $get('/sitemap.xml');
$xml = @simplexml_load_string($r['body']);
$locs = [];
if ($xml) {
    foreach ($xml->url as $u) {
        $locs[] = (string) $u->loc;
    }
}
$want = array_map(fn ($s) => NF_SITE_URL . communeUrl($s), array_keys($pages));
$say($xml !== false && $r['status'] === 200, 'sitemap.xml : XML valide');
$say(!array_diff($want, $locs), 'sitemap.xml : contient les ' . count($want) . ' pages de données');
$say(!array_intersect(array_map(fn ($s) => NF_SITE_URL . communeUrl($s), array_keys($redirs)), $locs), 'sitemap.xml : aucune page redirigée');

proc_terminate($proc);
proc_close($proc);

echo $fail === 0 ? "\nOK : prêt pour la mise en ligne.\n" : "\n$fail contrôle(s) en échec : NE PAS mettre en ligne.\n";
exit($fail === 0 ? 0 : 1);
