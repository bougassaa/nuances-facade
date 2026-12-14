<?php
require __DIR__ . '/assert.php';
require __DIR__ . '/http.php';

echo "maillage interne (vraies pages)\n";
nf_start_server(8096);

$home = get('/');
check($home['status'] === 200, 'accueil 200');
check(str_contains($home['body'], "Zone d'intervention"), 'accueil : section Zone d\'intervention');
foreach (['vaucluse', 'drome', 'gard', 'ardeche', 'orange', 'avignon', 'bollene', 'carpentras', 'pierrelatte', 'bagnols-sur-ceze'] as $s) {
    check(str_contains($home['body'], 'href="/prestation/ravalement-facade-' . $s . '"'), "accueil : lien $s");
}
$zone = sectionById($home['body'], 'zone-intervention');
check($zone !== '' && !preg_match('/\bkm\b|autour d.Orange/u', strip_tags($zone)), 'zone : ni km ni « autour d\'Orange »');
check(str_contains($home['body'], 'spécialisée dans la façade à Valréas'), 'accueil : phrase Valréas inchangée (non-objectif adresse)');

$real = get('/realisations');
check(str_contains($real['body'], 'href="/prestation/ravalement-facade-vedene"') && str_contains($real['body'], 'Ravalement de façade à Vedène'), 'réalisations : lien Vedène');
check(str_contains($real['body'], 'href="/prestation/ravalement-facade-les-angles"') && str_contains($real['body'], 'Ravalement de façade aux Angles'), 'réalisations : lien Les Angles');

$c = get('/contact');
foreach (['Ravalement de façade Vaucluse (84)', 'Ravalement de façade Drôme (26)', 'Ravalement de façade Gard (30)', 'Ravalement de façade sud Ardèche (07)'] as $t) {
    check(str_contains($c['body'], $t), "pied de page : $t");
}
foreach (['orange', 'avignon', 'bollene', 'carpentras'] as $s) {
    check(str_contains($c['body'], 'href="/prestation/ravalement-facade-' . $s . '"'), "pied de page : lien $s");
}

done();
