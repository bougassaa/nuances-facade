<?php
/**
 * Chantiers réels localisés, publiés sur /realisations (spec §6.5).
 * Coordonnées : centre de la commune (geo.api.gouv.fr). Alt repris de realisations.php.
 * Les chantiers dont la commune est inconnue (Garcasse, garage, terrasse, nettoyage) n'y figurent pas.
 */
$vedene = ['commune' => 'Vedène', 'commune_slug' => 'vedene', 'dep' => '84', 'lat' => 43.9736, 'lng' => 4.9055];
$angles = ['commune' => 'Les Angles', 'commune_slug' => 'les-angles', 'dep' => '30', 'lat' => 43.9414, 'lng' => 4.7563];

return [
    'vedene-pignon' => $vedene + [
        'libelle' => 'Pignon, ravalement de façade',
        'avant' => '/images/facades/vedene-pignon-avant.jpeg', 'alt_avant' => 'Pignon à Vedène avant ravalement de façade',
        'apres' => '/images/facades/vedene-pignon-apres.jpeg', 'alt_apres' => 'Pignon à Vedène après ravalement de façade',
    ],
    'vedene-nord' => $vedene + [
        'libelle' => 'Façade nord',
        'avant' => '/images/facades/vedene-nord-avant.jpeg', 'alt_avant' => 'Façade nord à Vedène avant ravalement',
        'apres' => '/images/facades/vedene-nord-apres.jpeg', 'alt_apres' => 'Façade nord à Vedène après ravalement',
    ],
    'vedene-est' => $vedene + [
        'libelle' => 'Façade est',
        'avant' => '/images/facades/vedene-est-avant.jpeg', 'alt_avant' => 'Façade est à Vedène avant ravalement',
        'apres' => '/images/facades/vedene-est-apres.jpeg', 'alt_apres' => 'Façade est à Vedène après ravalement',
    ],
    'vedene-sud' => $vedene + [
        'libelle' => 'Façade sud',
        'avant' => '/images/facades/vedene-sur-avant.jpeg', 'alt_avant' => 'Façade sud à Vedène avant ravalement',
        'apres' => '/images/facades/vedene-sur-apres.jpeg', 'alt_apres' => 'Façade sud à Vedène après ravalement',
    ],
    'les-angles-1' => $angles + [
        'libelle' => 'Maison, ravalement de façade',
        'avant' => '/images/facades/les-angles-1-avant.jpeg', 'alt_avant' => 'Maison aux Angles avant ravalement',
        'apres' => '/images/facades/les-angles-1-apres.JPG', 'alt_apres' => 'Maison aux Angles après ravalement',
    ],
];
