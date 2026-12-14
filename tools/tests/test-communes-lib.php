<?php
require __DIR__ . '/assert.php';
require __DIR__ . '/../../layouts/communes-lib.php';

echo "communes-lib\n";

// distanceKm : Orange → Vedène ≈ 19 km
check(abs(distanceKm(44.1264, 4.8031, 43.9736, 4.9055) - 19.0) < 1.0, 'distance Orange-Vedène ≈ 19 km');
check(distanceKm(44.0, 4.8, 44.0, 4.8) === 0.0, 'distance nulle');

// nearestCommunes
$pages = [
    'a'   => ['type' => 'commune', 'nom' => 'A', 'dep' => '84', 'lat' => 0.0, 'lng' => 0.0],
    'd'   => ['type' => 'commune', 'nom' => 'D', 'dep' => '84', 'lat' => 0.0, 'lng' => 0.3],
    'c'   => ['type' => 'commune', 'nom' => 'C', 'dep' => '84', 'lat' => 0.0, 'lng' => 0.2],
    'b'   => ['type' => 'commune', 'nom' => 'B', 'dep' => '84', 'lat' => 0.0, 'lng' => 0.1],
    'vaucluse' => ['type' => 'departement', 'nom' => 'Vaucluse', 'dep' => '84', 'lat' => 0.0, 'lng' => 0.05],
];
check(nearestCommunes('a', $pages, 2) === ['b', 'c'], 'voisines triées, sans soi ni département');
check(count(nearestCommunes('a', $pages)) === 3, 'voisines : au plus ce qui existe');

// chantiersNear : borne incluse, au-delà exclu, tri par distance
$loin = ['lat' => 0.0, 'lng' => 0.2698];
$tresLoin = ['lat' => 0.0, 'lng' => 0.2800];
$pres = ['lat' => 0.0, 'lng' => 0.01];
$limite = distanceKm(0.0, 0.0, 0.0, 0.2698);
$res = chantiersNear(0.0, 0.0, ['l' => $loin, 't' => $tresLoin, 'p' => $pres], $limite);
check(array_keys($res) === ['p', 'l'], 'borne incluse, au-delà exclu, tri croissant');
check(abs(distanceKm(0.0, 0.0, 0.0, 0.2698) - 30.0) < 0.1, 'fixture ≈ 30 km');
$a299 = ['lat' => 0.0, 'lng' => 29.9 / 111.19493]; $a301 = ['lat' => 0.0, 'lng' => 30.1 / 111.19493];
check(array_keys(chantiersNear(0.0, 0.0, ['in' => $a299, 'out' => $a301])) === ['in'], 'défaut 30 km (29,9 inclus, 30,1 exclu)');

// communeUrl
check(communeUrl('les-angles') === '/prestation/ravalement-facade-les-angles', 'url commune');

// pageTitle
check(pageTitle(['nom' => 'Orange', 'dep' => '84', 'type' => 'commune']) === 'Façadier Orange (84) – Ravalement de façade | Nuances Façade', 'titre court');
check(pageTitle(['nom' => 'Saint-Paul-Trois-Châteaux', 'dep' => '26', 'type' => 'commune']) === 'Ravalement de façade Saint-Paul-Trois-Châteaux | Nuances Façade', 'titre repli > 65 car.');
check(pageTitle(['nom' => 'Valréas', 'dep' => '84', 'type' => 'commune']) === 'Façadier Valréas (84) – Ravalement de façade | Nuances Façade', 'titre mesuré en caractères (accent)');

// resolveRoute
check(resolveRoute('ravalement-facade-a', $pages, []) === ['status' => 200, 'slug' => 'a'], 'route connue');
check(resolveRoute('ravalement-facade-mornas', $pages, ['mornas' => 'vaucluse']) === ['status' => 301, 'location' => '/prestation/ravalement-facade-vaucluse'], 'redirection 301');
foreach (['ravalement-facade-A', 'a', 'ravalement-facade-', '', 'ravalement-facade-zzz', 'ravalement-facade-a/b'] as $bad) {
    check(resolveRoute($bad, $pages, [])['status'] === 404, "404 pour '$bad'");
}

// jsonLdFor : JSON valide avec apostrophe, pas de </script> injecté
$pagesGard = [
    'laudun-l-ardoise' => ['type' => 'commune', 'nom' => "Laudun-l'Ardoise", 'dep' => '30', 'lat' => 44.1, 'lng' => 4.66],
    'gard' => ['type' => 'departement', 'nom' => 'Gard', 'dep' => '30', 'lat' => 44.16, 'lng' => 4.62],
];
$ld = jsonLdFor('laudun-l-ardoise', $pagesGard['laudun-l-ardoise'], $pagesGard);
$json = json_decode(preg_replace('#^<script[^>]*>|</script>$#', '', trim($ld)), true);
check($json !== null && ($json['@graph'][1]['areaServed']['name'] ?? null) === "Laudun-l'Ardoise", 'JSON-LD valide avec apostrophe');
check(($json['@graph'][0]['@type'] ?? null) === 'BreadcrumbList' && count($json['@graph'][0]['itemListElement'] ?? []) === 3, 'fil d\'Ariane à 3 niveaux');
check(($json['@graph'][1]['areaServed']['@type'] ?? null) === 'City', 'areaServed City');
check(substr_count($ld, '</script>') === 1, 'pas de </script> injecté');
$ldInj = jsonLdFor('x', ['type' => 'commune', 'nom' => '</script><b>', 'dep' => '30', 'lat' => 0, 'lng' => 0], $pagesGard);
check(substr_count($ldInj, '</script>') === 1, 'nom malveillant neutralisé');
$ldDep = jsonLdFor('gard', $pagesGard['gard'], $pagesGard);
$jd = json_decode(preg_replace('#^<script[^>]*>|</script>$#', '', trim($ldDep)), true);
check(($jd['@graph'][1]['areaServed']['@type'] ?? null) === 'AdministrativeArea' && count($jd['@graph'][0]['itemListElement']) === 2, 'département : AdministrativeArea, Ariane à 2 niveaux');

// departementSlug
check(departementSlug('07') === 'ardeche' && departementSlug('84') === 'vaucluse' && departementSlug('26') === 'drome' && departementSlug('30') === 'gard', 'slugs départements');

// aCommune : préposition correcte devant le nom
check(aCommune('Vedène') === 'à Vedène', 'à Vedène');
check(aCommune('Les Angles') === 'aux Angles', 'aux Angles');
check(aCommune('Le Pontet') === 'au Pontet', 'au Pontet');
check(aCommune("Laudun-l'Ardoise") === "à Laudun-l'Ardoise", "à Laudun-l'Ardoise");
$svc = json_decode(preg_replace('#^<script[^>]*>|</script>$#', '', trim(jsonLdFor('le-pontet', ['type' => 'commune', 'nom' => 'Le Pontet', 'dep' => '84', 'lat' => 0, 'lng' => 0], []))), true);
check(($svc['@graph'][1]['name'] ?? '') === 'Ravalement de façade au Pontet', 'Service : préposition correcte');

// wordCount
check(wordCount(['intro' => 'un deux', 'sections' => [['html' => '<p>trois <strong>quatre</strong></p>']]]) === 4, 'comptage de mots');
check(wordCount(['intro' => "l'enduit à la chaux", 'sections' => []]) === 4, 'comptage avec apostrophe');

// nf_data_dir
putenv('NF_DATA_DIR=/tmp/x');
check(nf_data_dir() === '/tmp/x', 'NF_DATA_DIR respecté');
putenv('NF_DATA_DIR');
check(str_ends_with(nf_data_dir(), '/data'), 'data/ par défaut');

done();
