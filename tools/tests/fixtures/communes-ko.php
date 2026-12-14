<?php
// Entrée de base valide pour les tests de validatePages() : chaque test en dérive une copie cassée.
$mots = static fn (int $n, string $graine) => implode(' ', array_fill(0, $n, $graine));
return [
    'base_commune' => [
        'type' => 'commune',
        'nom' => 'Testville',
        'dep' => '84',
        'cp' => '84000',
        'lat' => 44.0,
        'lng' => 4.8,
        'meta_description' => str_repeat('a', 140),
        'intro' => 'Nuances Façade réalise ravalement, enduits, nettoyage de façade et joints de pierre à Testville.',
        'sections' => [
            ['titre' => 'Le bâti', 'html' => '<p>' . $mots(200, 'pierre') . '</p>', 'sources' => [['titre' => 'Source A', 'url' => 'https://example.org/a']]],
            ['titre' => 'Climat', 'html' => '<ul><li><strong>' . $mots(200, 'mistral') . '</strong> <a href="https://example.org">lien</a></li></ul>', 'sources' => [['titre' => 'Source B', 'url' => 'https://example.org/b']]],
        ],
        'maj' => '2026-12-14',
    ],
    'base_departement' => [
        'type' => 'departement',
        'nom' => 'Gard',
        'dep' => '30',
        'lat' => 44.16,
        'lng' => 4.62,
        'meta_description' => str_repeat('b', 140),
        'intro' => 'Nuances Façade intervient dans le Gard rhodanien.',
        'sections' => [
            ['titre' => 'Le bâti gardois', 'html' => '<p>' . $mots(200, 'calcaire') . '</p>', 'sources' => [['titre' => 'Source C', 'url' => 'https://example.org/c']]],
            ['titre' => 'Zones', 'html' => '<p>' . $mots(200, 'rhodanien') . '</p>', 'sources' => [['titre' => 'Source D', 'url' => 'https://example.org/d']]],
        ],
        'autres_communes' => ['Uzès'],
        'maj' => '2026-12-14',
    ],
];
