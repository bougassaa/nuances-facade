<?php
require __DIR__ . '/assert.php';
require __DIR__ . '/http.php';

echo "adresse et identité de l'entreprise (vraies pages)\n";
nf_start_server(8101);

$pages = ['/', '/contact', '/prestations', '/ravalement-facade', '/realisations', '/les-finitions-de-facade',
    '/mentions-legales', '/rgpd', '/prestation/ravalement-facade-orange', '/prestation/ravalement-facade-valreas'];
foreach ($pages as $p) {
    $r = get($p);
    preg_match('#<script type="application/ld\+json">(.*?)</script>#s', $r['body'], $m);
    $ld = json_decode($m[1] ?? '', true);
    check($r['status'] === 200 && ($ld['@type'] ?? '') === 'LocalBusiness', "$p : 200 et JSON-LD valide");
    check(($ld['address']['addressLocality'] ?? '') === 'Orange' && ($ld['address']['postalCode'] ?? '') === '84100', "$p : Orange 84100");
    check(!isset($ld['address']['streetAddress']), "$p : pas de rue dans les données Google");
}

$ml = get('/mentions-legales')['body'];
$rgpd = get('/rgpd')['body'];
foreach (['mentions' => $ml, 'rgpd' => $rgpd] as $nom => $html) {
    $texte = preg_replace('/\s+/u', ' ', html_entity_decode(strip_tags($html), ENT_QUOTES | ENT_HTML5, 'UTF-8'));
    check(str_contains($texte, '12 rue Aristide Maillol, 84100 Orange'), "$nom : nouvelle adresse");
    check(str_contains($texte, 'El Mehdi BOUGASSAA, entrepreneur individuel (EI)'), "$nom : nom et mention EI");
    check(!preg_match('/Leclerc|84600|Valr[ée]as/iu', $texte), "$nom : plus d'ancienne adresse");
    check(!str_contains($texte, '58949872774'), "$nom : plus de numéro de TVA");
}
$texte = preg_replace('/\s+/u', ' ', strip_tags($ml));
check(str_contains($texte, '949 872 774 00029') && !str_contains($ml, '94987277400011'), 'mentions : nouveau SIRET seulement');
check(str_contains($texte, 'Registre national des entreprises (RNE)') && !str_contains($texte, 'Registre du Commerce'), 'mentions : RNE');
check(!str_contains($ml, 'patinoire'), 'mentions : plus de lien patinoire');

done();
