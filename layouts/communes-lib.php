<?php
/**
 * Fonctions pures des pages communes / départements.
 * Données : data/communes.php, data/chantiers.php, data/redirections.php
 * (voir docs/superpowers/specs/2026-12-14-pages-communes-design.md).
 */

const NF_SITE_URL = 'https://www.nuances-facade.fr';

if (!function_exists('nf_data_dir')) {
    function nf_data_dir(): string
    {
        $env = getenv('NF_DATA_DIR');
        return ($env !== false && $env !== '') ? $env : __DIR__ . '/../data';
    }
}

if (!function_exists('nf_load_data')) {
    function nf_load_data(string $file): array
    {
        static $cache = [];
        $path = nf_data_dir() . '/' . $file;
        if (!isset($cache[$path])) {
            $cache[$path] = is_file($path) ? (require $path) : [];
        }
        return $cache[$path];
    }

    function loadCommunes(): array
    {
        return nf_load_data('communes.php');
    }

    function loadChantiers(): array
    {
        return nf_load_data('chantiers.php');
    }

    function loadRedirections(): array
    {
        return nf_load_data('redirections.php');
    }
}

if (!function_exists('distanceKm')) {
    function distanceKm(float $lat1, float $lng1, float $lat2, float $lng2): float
    {
        $r = 6371.0;
        $dLat = deg2rad($lat2 - $lat1);
        $dLng = deg2rad($lng2 - $lng1);
        $a = sin($dLat / 2) ** 2 + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($dLng / 2) ** 2;
        return 2 * $r * asin(min(1.0, sqrt($a)));
    }
}

if (!function_exists('nearestCommunes')) {
    /** Slugs des $n communes les plus proches (hors $slug et hors départements). */
    function nearestCommunes(string $slug, array $pages, int $n = 5): array
    {
        $ref = $pages[$slug];
        $dist = [];
        foreach ($pages as $s => $p) {
            if ($s === $slug || ($p['type'] ?? '') !== 'commune') {
                continue;
            }
            $dist[$s] = distanceKm($ref['lat'], $ref['lng'], $p['lat'], $p['lng']);
        }
        asort($dist);
        return array_slice(array_keys($dist), 0, $n);
    }
}

if (!function_exists('chantiersNear')) {
    /** Chantiers à $maxKm ou moins, triés par distance croissante (clés conservées). */
    function chantiersNear(float $lat, float $lng, array $chantiers, float $maxKm = 30.0): array
    {
        $dist = [];
        foreach ($chantiers as $id => $c) {
            $d = distanceKm($lat, $lng, $c['lat'], $c['lng']);
            if ($d <= $maxKm) {
                $dist[$id] = $d;
            }
        }
        asort($dist);
        $out = [];
        foreach (array_keys($dist) as $id) {
            $out[$id] = $chantiers[$id];
        }
        return $out;
    }
}

if (!function_exists('communeUrl')) {
    function communeUrl(string $slug): string
    {
        return '/prestation/ravalement-facade-' . $slug;
    }
}

if (!function_exists('departementSlug')) {
    function departementSlug(string $dep): string
    {
        return ['84' => 'vaucluse', '26' => 'drome', '30' => 'gard', '07' => 'ardeche'][$dep] ?? '';
    }
}

if (!function_exists('pageTitle')) {
    function pageTitle(array $entry): string
    {
        $long = 'Façadier ' . $entry['nom'] . ' (' . $entry['dep'] . ') – Ravalement de façade | Nuances Façade';
        if (mb_strlen($long) <= 65) {
            return $long;
        }
        return 'Ravalement de façade ' . $entry['nom'] . ' | Nuances Façade';
    }
}

if (!function_exists('resolveRoute')) {
    /** @return array{status:int, slug?:string, location?:string} */
    function resolveRoute(string $route, array $pages, array $redirections): array
    {
        if (!preg_match('/^ravalement-facade-([a-z0-9-]+)$/', $route, $m)) {
            return ['status' => 404];
        }
        $slug = $m[1];
        if (isset($pages[$slug])) {
            return ['status' => 200, 'slug' => $slug];
        }
        if (isset($redirections[$slug])) {
            return ['status' => 301, 'location' => communeUrl($redirections[$slug])];
        }
        return ['status' => 404];
    }
}

if (!function_exists('aCommune')) {
    /** « à Vedène », « au Pontet », « aux Angles ». */
    function aCommune(string $nom): string
    {
        if (str_starts_with($nom, 'Les ')) {
            return 'aux ' . substr($nom, 4);
        }
        if (str_starts_with($nom, 'Le ')) {
            return 'au ' . substr($nom, 3);
        }
        return 'à ' . $nom;
    }
}

if (!function_exists('jsonLdFor')) {
    /** Bloc <script type="application/ld+json"> : BreadcrumbList + Service. */
    function jsonLdFor(string $slug, array $entry, array $pages): string
    {
        $isDep = ($entry['type'] ?? '') === 'departement';
        $items = [['name' => 'Accueil', 'item' => NF_SITE_URL . '/']];
        $depSlug = departementSlug($entry['dep']);
        if (!$isDep && isset($pages[$depSlug])) {
            $items[] = ['name' => $pages[$depSlug]['nom'], 'item' => NF_SITE_URL . communeUrl($depSlug)];
        }
        $items[] = ['name' => $entry['nom'], 'item' => NF_SITE_URL . communeUrl($slug)];

        $list = [];
        foreach ($items as $i => $it) {
            $list[] = ['@type' => 'ListItem', 'position' => $i + 1, 'name' => $it['name'], 'item' => $it['item']];
        }

        $graph = [
            '@context' => 'https://schema.org',
            '@graph' => [
                ['@type' => 'BreadcrumbList', 'itemListElement' => $list],
                [
                    '@type' => 'Service',
                    'name' => 'Ravalement de façade ' . ($isDep ? $entry['nom'] : aCommune($entry['nom'])),
                    'serviceType' => 'Ravalement de façade',
                    'url' => NF_SITE_URL . communeUrl($slug),
                    'provider' => [
                        '@type' => 'LocalBusiness',
                        'name' => 'Nuances Façade',
                        'url' => NF_SITE_URL . '/',
                    ],
                    'areaServed' => [
                        '@type' => $isDep ? 'AdministrativeArea' : 'City',
                        'name' => $entry['nom'],
                    ],
                ],
            ],
        ];

        $json = json_encode($graph, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG);
        return '<script type="application/ld+json">' . $json . '</script>';
    }
}

if (!function_exists('wordCount')) {
    /** Mots propres à la page : intro + texte des sections (sans balises). */
    function wordCount(array $entry): int
    {
        $text = $entry['intro'] ?? '';
        foreach ($entry['sections'] ?? [] as $s) {
            $text .= ' ' . strip_tags($s['html'] ?? '');
        }
        $text = html_entity_decode($text, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $words = preg_split('/\s+/u', trim($text), -1, PREG_SPLIT_NO_EMPTY);
        return count($words);
    }
}
