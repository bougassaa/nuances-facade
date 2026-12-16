<?php
require __DIR__ . '/assert.php';
require __DIR__ . '/http.php';

echo "bouton « Appeler » fixe sur mobile\n";
nf_start_server(8095);

$pages = ['/', '/ravalement-facade', '/prestations', '/les-finitions-de-facade', '/realisations', '/contact',
    '/mentions-legales', '/rgpd', '/prestation/ravalement-facade-orange', '/prestation/ravalement-facade-vaucluse'];
foreach ($pages as $p) {
    $r = get($p);
    $ok = preg_match('#<a[^>]*id="barre-appel"[^>]*>#', $r['body'], $m);
    check($r['status'] === 200 && $ok === 1, "$p : bouton présent");
    $a = $m[0] ?? '';
    check(str_contains($a, 'href="tel:0651388181"'), "$p : lien tel:0651388181");
    check(str_contains($a, 'd-md-none'), "$p : masqué à partir de md (bureau)");
    check(substr_count($r['body'], 'id="barre-appel"') === 1, "$p : un seul bouton");
}

$css = file_get_contents(__DIR__ . '/../../css/style.css');
check(preg_match('/#barre-appel\s*\{[^}]*position:\s*fixed/s', $css) === 1, 'css : bouton en position fixe');
check(preg_match('/@media\s*\(max-width:\s*767\.98px\)\s*\{[^@]*body\s*\{[^}]*padding-bottom/s', $css) === 1, 'css : marge en bas du body sur mobile pour ne pas masquer le pied de page');

done();
