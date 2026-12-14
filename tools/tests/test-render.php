<?php
require __DIR__ . '/assert.php';
require __DIR__ . '/http.php';

echo "rendu (fixture)\n";
nf_start_server(8098, __DIR__ . '/fixtures/render');

$v = get('/prestation/ravalement-facade-vedene');
check($v['status'] === 200, 'vedene 200');
check(str_contains($v['body'], '<h1>Ravalement de façade à Vedène</h1>'), 'H1');
check(str_contains($v['body'], '<title>Façadier Vedène (84) – Ravalement de façade | Nuances Façade</title>'), 'title');
check(str_contains($v['body'], '<meta name="description" content="Description de test pour Vedène.">'), 'meta description');
check(str_contains($v['body'], 'Chantier à Vedène'), 'chantiers proches affichés');
check(str_contains($v['body'], 'Chantier aux Angles'), 'chantier des Angles (≤ 30 km) affiché, préposition correcte');
check(!preg_match('/\d+([,.]\d+)?\s?km\b/u', strip_tags($v['body'])), 'aucune distance affichée');
$vois = sectionById($v['body'], 'voisines');
check(substr_count($vois, 'href="/prestation/ravalement-facade-') === 6, '5 voisines + département');
check(str_contains($vois, 'href="/prestation/ravalement-facade-vaucluse"'), 'lien département');
check(str_contains($v['body'], 'rel="nofollow noopener"') && str_contains($v['body'], 'https://example.org/Ved%C3%A8ne'), 'sources affichées');
check(str_contains($v['body'], '"BreadcrumbList"') && str_contains($v['body'], '"Service"'), 'JSON-LD présent');
check(str_contains($v['body'], '"addressLocality": "Valréas"'), 'LocalBusiness global inchangé');
check(str_contains($v['body'], 'aria-label="Fil d\'Ariane"') && str_contains($v['body'], '>Vaucluse</a>'), 'fil d\'Ariane visible');
check(str_contains($v['body'], 'href="/contact"') && str_contains($v['body'], 'href="tel:0651388181"'), 'devis + téléphone');
check(substr_count($v['body'], 'id="nos-prestations"') === 1, 'bloc Nos prestations');

$n = get('/prestation/ravalement-facade-nyons');
check($n['status'] === 200, 'nyons 200');
check(!str_contains($n['body'], 'Chantier à') && !str_contains($n['body'], 'Chantier aux'), 'pas de section chantiers si rien à 30 km ou moins');
check(str_contains($n['body'], 'href="/realisations"'), 'lien réalisations toujours présent');

$l = get('/prestation/ravalement-facade-laudun-l-ardoise');
check($l['status'] === 200 && str_contains($l['body'], '<h1>Ravalement de façade à Laudun-l&#039;Ardoise</h1>'), 'apostrophe échappée');

$d = get('/routerCities.php?route=ravalement-facade-vedene');
check(str_contains($d['body'], '<link rel="canonical" href="https://www.nuances-facade.fr/prestation/ravalement-facade-vedene" />'), 'canonical sur accès direct');

$g = get('/prestation/ravalement-facade-gard');
check($g['status'] === 200, 'gard 200');
check(str_contains($g['body'], 'Nous intervenons aussi') && str_contains($g['body'], 'Uzès'), 'département : autres communes');
check(str_contains($g['body'], 'href="/prestation/ravalement-facade-laudun-l-ardoise"'), 'département : liste ses communes');
check(str_contains($g['body'], 'Chantier aux Angles'), 'département : chantiers du département');
check(str_contains($g['body'], '<title>Façadier Gard (30) – Ravalement de façade | Nuances Façade</title>'), 'titre département');

$a = get('/prestation/ravalement-facade-ardeche');
check(str_contains($a['body'], 'sud Ardèche'), 'Ardèche = sud Ardèche');
check(!str_contains($a['body'], 'Chantier à') && !str_contains($a['body'], 'Chantier aux'), 'Ardèche sans chantier : section omise');

$r = get('/prestation/ravalement-facade-mornas');
check($r['status'] === 301 && $r['location'] === 'https://www.nuances-facade.fr/prestation/ravalement-facade-vaucluse', '301 mornas → vaucluse');
$x = get('/prestation/ravalement-facade-inconnue');
check($x['status'] === 404 && str_contains($x['body'], 'Page introuvable'), '404 avec page introuvable');

$sm = get('/sitemap.xml');
check($sm['status'] === 200 && stripos($sm['headers'], 'content-type: application/xml') !== false, 'sitemap 200 application/xml');
$xml = @simplexml_load_string($sm['body']);
check($xml !== false, 'sitemap XML valide');
$locs = [];
if ($xml) { foreach ($xml->url as $u) { $locs[] = (string) $u->loc; } }
$static = ['/', '/contact', '/ravalement-facade', '/prestations', '/les-finitions-de-facade', '/realisations', '/mentions-legales', '/rgpd'];
check(!array_diff(array_map(fn ($p) => 'https://www.nuances-facade.fr' . $p, $static), $locs), 'sitemap : 8 pages statiques');
$fx = require __DIR__ . '/fixtures/render/communes.php';
check(count($locs) === 8 + count($fx), 'sitemap : 8 + toutes les entrées de données');
check(in_array('https://www.nuances-facade.fr/prestation/ravalement-facade-laudun-l-ardoise', $locs, true), 'sitemap : page commune');
check(!preg_grep('/mornas|visan|tulette/', $locs), 'sitemap : aucune page redirigée');
check($xml && (string) $xml->url[8]->lastmod === '2026-12-14', 'sitemap : lastmod = maj');

done();
