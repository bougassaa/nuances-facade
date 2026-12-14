<?php
// Fixture de rendu (tests uniquement, non déployée) : contenu factice.
$e = static fn (string $nom, string $dep, float $lat, float $lng, string $type = 'commune', array $extra = []) => $extra + [
    'type' => $type, 'nom' => $nom, 'dep' => $dep, 'cp' => '00000', 'lat' => $lat, 'lng' => $lng,
    'meta_description' => "Description de test pour $nom.",
    'intro' => "Intro de test pour $nom.",
    'sections' => [
        ['titre' => "Bâti de $nom", 'html' => "<p>Texte de test sur $nom.</p>", 'sources' => [['titre' => "Source $nom", 'url' => 'https://example.org/' . rawurlencode($nom)]]],
        ['titre' => 'Climat', 'html' => '<p>Mistral.</p>', 'sources' => [['titre' => 'Source climat', 'url' => 'https://example.org/climat']]],
    ],
    'maj' => '2026-12-14',
];
return [
    'vaucluse' => $e('Vaucluse', '84', 44.1264, 4.8031, 'departement', ['autres_communes' => ['Mornas', 'Visan']]),
    'drome' => $e('Drôme', '26', 44.3494, 4.6985, 'departement', ['autres_communes' => ['Donzère']]),
    'gard' => $e('Gard', '30', 44.1600, 4.6200, 'departement', ['autres_communes' => ['Uzès']]),
    'ardeche' => $e('Ardèche', '07', 44.3720, 4.6440, 'departement', ['autres_communes' => ['Viviers'], 'libelle' => 'sud Ardèche']),
    'vedene' => $e('Vedène', '84', 43.9736, 4.9055),
    'avignon' => $e('Avignon', '84', 43.9493, 4.8055),
    'sorgues' => $e('Sorgues', '84', 44.0083, 4.8728),
    'le-pontet' => $e('Le Pontet', '84', 43.9617, 4.8600),
    'orange' => $e('Orange', '84', 44.1264, 4.8031),
    'carpentras' => $e('Carpentras', '84', 44.0556, 5.0489),
    'nyons' => $e('Nyons', '26', 44.3608, 5.1406),
    'laudun-l-ardoise' => $e("Laudun-l'Ardoise", '30', 44.1053, 4.6567),
];
