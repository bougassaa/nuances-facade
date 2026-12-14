<?php
/**
 * Sitemap dynamique (servi sur /sitemap.xml via .htaccess) : pages statiques + pages communes/départements.
 */
require_once __DIR__ . '/layouts/communes-lib.php';

header('Content-Type: application/xml; charset=UTF-8');

$static = [
    '/' => 'index.php',
    '/contact' => 'contact.php',
    '/ravalement-facade' => 'ravalement-facade.php',
    '/prestations' => 'prestations.php',
    '/les-finitions-de-facade' => 'les-finitions-de-facade.php',
    '/realisations' => 'realisations.php',
    '/mentions-legales' => 'mentions-legales.php',
    '/rgpd' => 'rgpd.php',
];

$urls = [];
foreach ($static as $path => $file) {
    $urls[] = [NF_SITE_URL . $path, date('Y-m-d', filemtime(__DIR__ . '/' . $file))];
}
foreach (loadCommunes() as $slug => $p) {
    $urls[] = [NF_SITE_URL . communeUrl($slug), $p['maj']];
}

echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
foreach ($urls as [$loc, $lastmod]) {
    echo '  <url><loc>' . htmlspecialchars($loc, ENT_XML1) . '</loc><lastmod>' . htmlspecialchars($lastmod, ENT_XML1) . "</lastmod></url>\n";
}
echo "</urlset>\n";
