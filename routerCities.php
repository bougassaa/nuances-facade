<?php
/**
 * Pages communes et départements : /prestation/ravalement-facade-{slug}
 * Contenu : data/communes.php — spec : docs/superpowers/specs/2026-12-14-pages-communes-design.md
 */
require_once __DIR__ . '/layouts/communes-lib.php';
require_once __DIR__ . '/layouts/helpers.php';

$pages = loadCommunes();
$route = resolveRoute((string) ($_REQUEST['route'] ?? ''), $pages, loadRedirections());

if ($route['status'] === 301) {
    header('Location: ' . NF_SITE_URL . $route['location'], true, 301);
    exit;
}

if ($route['status'] === 404) {
    http_response_code(404);
    $title = "Page introuvable | Nuances Façade";
    include_once 'layouts/header.php';
    ?>
    <div class="container container-min-height navbar-offset py-5 text-center">
        <h1>Page introuvable</h1>
        <p>La page que vous cherchez n'existe pas ou a été déplacée.</p>
        <a href="/" class="btn btn-primary">Retour à l'accueil</a>
    </div>
    <?php
    include_once 'layouts/footer.php';
    return;
}

$h = static fn ($s) => htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8');

$slug = $route['slug'];
$e = $pages[$slug];
$isDep = $e['type'] === 'departement';
$label = $e['libelle'] ?? $e['nom'];
$depSlug = departementSlug($e['dep']);
$dep = $pages[$depSlug] ?? null;

$title = $h(pageTitle($e));
$description = $h($e['meta_description']);
$canonical = communeUrl($slug);
$extraHead = jsonLdFor($slug, $e, $pages);

// Chantiers : à 30 km ou moins pour une commune, ceux du département pour un département.
$chantiers = loadChantiers();
if ($isDep) {
    $chantiers = array_filter($chantiers, static fn ($c) => ($c['dep'] ?? '') === $e['dep']);
} else {
    $chantiers = chantiersNear($e['lat'], $e['lng'], $chantiers);
}
$chantiersParCommune = [];
foreach ($chantiers as $c) {
    $chantiersParCommune[$c['commune']][] = $c;
}

// Sources de la page (dédoublonnées par URL).
$sources = [];
foreach ($e['sections'] as $s) {
    foreach ($s['sources'] as $src) {
        $sources[$src['url']] = $src['titre'];
    }
}

include_once 'layouts/header.php';
?>
<div class="container container-min-height navbar-offset py-3">
    <nav aria-label="Fil d'Ariane">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="/">Accueil</a></li>
            <?php if (!$isDep && $dep !== null): ?>
                <li class="breadcrumb-item"><a href="<?= communeUrl($depSlug) ?>"><?= $h($dep['nom']) ?></a></li>
            <?php endif; ?>
            <li class="breadcrumb-item active" aria-current="page"><?= $h($label) ?></li>
        </ol>
    </nav>

    <?php if ($isDep): ?>
        <h1>Ravalement de façade : <?= $h($label) ?> (<?= $h($e['dep']) ?>)</h1>
    <?php else: ?>
        <h1>Ravalement de façade <?= $h(aCommune($e['nom'])) ?></h1>
    <?php endif; ?>

    <p class="lead"><?= $h($e['intro']) ?></p>
    <div class="d-flex flex-wrap gap-2 mb-4">
        <a href="/contact" class="btn btn-primary">Demander un devis gratuit</a>
        <a href="tel:0651388181" class="btn btn-outline-primary">Appeler le 06 51 38 81 81</a>
    </div>

    <?php if (!empty($e['image'])): $img = $e['image']; ?>
        <figure class="figure w-100 mb-4">
            <?= renderImage($img['fichier'], $img['alt'], ['class' => 'figure-img img-fluid rounded-4 w-100 commune-photo']) ?>
            <figcaption class="figure-caption">
                <?= $h($img['legende']) ?>. Photo : <?= $h($img['auteur']) ?>,
                <a href="<?= $h($img['licence_url']) ?>" rel="nofollow noopener" target="_blank"><?= $h($img['licence']) ?></a>,
                <a href="<?= $h($img['source_url']) ?>" rel="nofollow noopener" target="_blank">source</a>.
            </figcaption>
        </figure>
    <?php endif; ?>

    <?php foreach ($e['sections'] as $s): ?>
        <h2 class="h3 mt-4"><?= $h($s['titre']) ?></h2>
        <?= $s['html'] /* HTML de confiance, balises limitées (contrôlé par tools/check-communes.php) */ ?>
    <?php endforeach; ?>

    <?php if ($isDep): ?>
        <section id="communes" class="mt-5">
            <h2 class="h3">Nos communes <?= $h($label === $e['nom'] ? 'du département' : 'du secteur') ?></h2>
            <ul class="row list-unstyled g-2">
                <?php foreach ($pages as $s2 => $p): if ($p['type'] !== 'commune' || $p['dep'] !== $e['dep']) continue; ?>
                    <li class="col-sm-6 col-lg-4"><a href="<?= communeUrl($s2) ?>">Ravalement de façade <?= $h(aCommune($p['nom'])) ?></a></li>
                <?php endforeach; ?>
            </ul>
            <?php if (!empty($e['autres_communes'])): ?>
                <p>Nous intervenons aussi à <?= $h(implode(', ', $e['autres_communes'])) ?>.</p>
            <?php endif; ?>
        </section>
    <?php endif; ?>

    <section id="nos-prestations" class="card bg-light mt-5">
        <div class="card-body">
            <h2 class="h4">Nos prestations</h2>
            <p class="mb-0">
                Nuances Façade réalise le <a href="/ravalement-facade">ravalement de façade</a> (enduits, crépis, reprise des fissures),
                le <a href="/prestations#nettoyage-facade">nettoyage de façade</a> et de <a href="/prestations#nettoyage-toiture">toiture</a>,
                ainsi que les <a href="/prestations#joint-pierre">joints de pierre</a>.
                Découvrez aussi <a href="/les-finitions-de-facade">nos finitions de crépi</a>. Le devis est gratuit.
            </p>
        </div>
    </section>

    <?php if ($chantiersParCommune): ?>
        <section id="chantiers" class="mt-5">
            <h2 class="h3"><?= $isDep ? 'Nos chantiers dans le secteur' : 'Nos chantiers à proximité' ?></h2>
            <?php foreach ($chantiersParCommune as $commune => $liste): ?>
                <h3 class="h5 mt-4">Chantier <?= $h(aCommune($commune)) ?></h3>
                <div class="row g-4">
                    <?php foreach ($liste as $c): ?>
                        <div class="col-lg-6">
                            <p class="mb-2 text-muted"><?= $h($c['libelle']) ?> (avant / après)</p>
                            <div class="row g-2">
                                <div class="col-6"><?= renderImage($c['avant'], $c['alt_avant'], ['class' => 'chantier-photo rounded-4']) ?></div>
                                <div class="col-6"><?= renderImage($c['apres'], $c['alt_apres'], ['class' => 'chantier-photo rounded-4']) ?></div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endforeach; ?>
        </section>
    <?php endif; ?>
    <p class="mt-3"><a href="/realisations">Voir toutes nos réalisations</a></p>

    <?php if (!$isDep): ?>
        <section id="voisines" class="mt-5">
            <h2 class="h3">Nous intervenons aussi près de chez vous</h2>
            <ul class="list-unstyled">
                <?php foreach (nearestCommunes($slug, $pages) as $v): ?>
                    <li><a href="<?= communeUrl($v) ?>">Ravalement de façade <?= $h(aCommune($pages[$v]['nom'])) ?></a></li>
                <?php endforeach; ?>
                <?php if ($dep !== null): ?>
                    <li class="mt-2"><a href="<?= communeUrl($depSlug) ?>">Toutes nos communes : <?= $h($dep['libelle'] ?? $dep['nom']) ?></a></li>
                <?php endif; ?>
            </ul>
        </section>
    <?php endif; ?>

    <section class="text-center bg-dark text-light rounded-4 p-4 mt-5">
        <h2 class="h4">Un projet de façade <?= $isDep ? '' : $h(aCommune($e['nom'])) ?> ?</h2>
        <p>Devis gratuit, déplacement offert pour évaluer votre façade.</p>
        <a href="/contact" class="btn btn-light">Demander un devis</a>
        <a href="tel:0651388181" class="btn btn-outline-light">06 51 38 81 81</a>
    </section>

    <section id="sources" class="mt-5 small text-muted">
        <h2 class="h6">Sources</h2>
        <ul>
            <?php foreach ($sources as $url => $t): ?>
                <li><a href="<?= $h($url) ?>" rel="nofollow noopener" target="_blank" class="link-secondary"><?= $h($t) ?></a></li>
            <?php endforeach; ?>
        </ul>
    </section>
</div>
<?php include_once 'layouts/footer.php'; ?>
