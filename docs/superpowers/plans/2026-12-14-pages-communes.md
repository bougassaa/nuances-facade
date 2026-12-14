# Pages communes & départements — plan d'implémentation

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Remplacer les 24 pages villes « gabarit » par 32 pages communes et 4 pages départements, chacune avec un contenu vrai, sourcé et unique, rendu depuis un fichier de données par un seul gabarit.

**Architecture :**
- Données dans `data/` : tableaux PHP retournés par `communes.php`, `chantiers.php` et `redirections.php`.
- Une bibliothèque de fonctions pures `layouts/communes-lib.php` : chargement, distances, voisines, chantiers proches, titres, routage, JSON-LD.
- `routerCities.php` réécrit pour rendre la page.
- Un `sitemap.php` dynamique.
- Un script de contrôle local `tools/check-communes.php` qui bloque la mise en ligne si une règle de la spec n'est pas tenue.

**Tech Stack :** PHP 8.2+ (local 8.2, prod 8.4, ne rien utiliser au-delà de 8.2), Bootstrap 5 local, Apache `.htaccess` (OVH), aucun outil de build. Les tests sont de simples scripts PHP CLI avec une mini-fonction d'assertion (pas de Composer).

**Spec :** `docs/superpowers/specs/2026-12-14-pages-communes-design.md`. À lire en entier avant toute tâche.

## Global Constraints

- Tout se fait sur la branche `feat/pages-communes`. **Aucun push sur `master` avant la Task 9** : un push sur `master` déploie en production.
- URL des pages : `/prestation/ravalement-facade-{slug}`. Canonique `https://www.nuances-facade.fr/prestation/ravalement-facade-{slug}`, sans slash final.
- 32 communes + 4 départements, exactement la liste de la spec §5. Redirections 301 : `mornas`→`vaucluse`, `visan`→`vaucluse`, `tulette`→`drome`.
- **Aucune distance, aucun temps de trajet, aucune carte affichés.** Les distances servent seulement en interne (voisines = 5 plus proches ; chantiers ≤ 30 km).
- **Ne pas toucher à l'adresse** : mentions légales, RGPD, bloc `LocalBusiness`/`address` de `layouts/header.php`, phrase « à Valréas » de `index.php`.
- Pas de fait non sourcé. Pas de placeholder (`À CONFIRMER`, `TODO`, `lorem`, `XXX`) dans `data/`. Pas de photo de tiers présentée comme réalisation. Pas d'image IA.
- Titre de page : `Façadier {Nom} ({dep}) – Ravalement de façade | Nuances Façade`. Si `mb_strlen` > 65 : `Ravalement de façade {Nom} | Nuances Façade`.
- `meta_description` : 120 à 165 caractères, unique. Chaque commune : ≥ 2 sections, ≥ 1 source par section, ≥ 350 mots propres (intro + sections, texte sans balises).
- Échappement : tout champ de données affiché passe par `htmlspecialchars(…, ENT_QUOTES)`, sauf `sections[].html` (balises autorisées : `p ul li strong em a`). JSON-LD encodé avec `json_encode(…, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG)`.
- Validation du contenu par Claude seul (option A d'Amine). Chaque fait est vérifié **en ouvrant la source**. Les rendus sont testés dans Chrome via Claude in Chrome.
- Téléchargement de photos Wikimedia : **demander l'accord d'Amine** (liste fichier / source / taille) avant de télécharger.
- Messages de commit en français, terminés par la ligne `Co-Authored-By` de la session.

## Review Focus

1. **Noms avec apostrophe ou accents** (Laudun-l'Ardoise, Châteauneuf-du-Pape, Saint-Paul-Trois-Châteaux). Le titre, le H1, le fil d'Ariane et le JSON-LD doivent rester valides, sans HTML ni JSON cassé → test dans la Task 1 (`jsonLdFor`) et la Task 3 (rendu Laudun).
2. **Slug mal formé** (`ravalement-facade-Orange`, `orange` sans préfixe, `ravalement-facade-`). Doit répondre 404, pas une page vide ni une erreur PHP → tests de la Task 1 (`resolveRoute`).
3. **Accès direct à `/routerCities.php?route=…`**. La balise canonique doit pointer vers l'URL propre, pas vers `/routerCities.php` → test de la Task 3.
4. **Commune ou département sans chantier à 30 km ou moins** (Nyons, Ardèche). La section chantiers est omise proprement → test de la Task 3. Un chantier à exactement 30,0 km est inclus (test de la Task 1).
5. **Titre trop long** (Saint-Paul-Trois-Châteaux, Villeneuve-lès-Avignon). Le titre de repli s'applique, mesuré en caractères et non en octets → test de la Task 1 (`pageTitle`).

---

## Structure des fichiers

| Fichier | Rôle |
|---|---|
| `data/communes.php` (créer) | `return [slug => entry]` pour les 36 pages (spec §6.1). Rempli à la Task 6. Créé à la Task 3 avec 2 entrées de développement. |
| `data/chantiers.php` (créer) | Chantiers réels localisés (spec §6.5). |
| `data/redirections.php` (créer) | `return ['mornas' => 'vaucluse', 'visan' => 'vaucluse', 'tulette' => 'drome'];` (le « dictionnaire des redirections » de la spec §5, dans `data/`). |
| `data/.htaccess` (créer) | `Require all denied` |
| `layouts/communes-lib.php` (créer) | Fonctions pures, sans sortie HTML (sauf `renderSourcesList`). |
| `routerCities.php` (réécrire) | Routage + rendu commune/département. |
| `layouts/header.php` (modifier) | Lit `$canonical` et `$extraHead` s'ils sont définis. |
| `sitemap.php` (créer), `sitemap.xml` (supprimer), `.htaccess` (modifier) | Sitemap dynamique. |
| `layouts/footer.php`, `index.php`, `realisations.php` (modifier) | Liens internes (spec §6.6). |
| `css/style.css` (modifier), `header.php` (`?v=3`) | Styles des nouveaux blocs. |
| `tools/tests/assert.php`, `tools/tests/test-communes-lib.php`, `tools/tests/fixtures/` (créer) | Tests unitaires. |
| `tools/dev-router.php` (créer) | Routeur `php -S` qui imite le `.htaccess`. |
| `tools/check-communes.php`, `tools/check-lib.php` (créer) | Contrôle bloquant avant mise en ligne. |
| `.github/workflows/deploy.yml` (modifier) | Exclut `tools/**`. |

---

### Task 1 : Bibliothèque `communes-lib.php` + harnais de test

**Files :**
- Create: `layouts/communes-lib.php`, `tools/tests/assert.php`, `tools/tests/test-communes-lib.php`, `data/redirections.php`, `data/.htaccess`
- Test: `tools/tests/test-communes-lib.php`

**Interfaces — Produces :**
- `nf_data_dir(): string` : `getenv('NF_DATA_DIR')` si défini, sinon `__DIR__ . '/../data'`.
- `loadCommunes(): array`, `loadChantiers(): array`, `loadRedirections(): array` : `require` du fichier de `nf_data_dir()`, mis en cache statique.
- `distanceKm(float $lat1, float $lng1, float $lat2, float $lng2): float` : haversine, R = 6371.
- `nearestCommunes(string $slug, array $pages, int $n = 5): array` : liste des slugs de type `commune`, hors `$slug`, triés par distance croissante.
- `chantiersNear(float $lat, float $lng, array $chantiers, float $maxKm = 30.0): array` : chantiers à `≤ $maxKm`, triés par distance.
- `communeUrl(string $slug): string` → `/prestation/ravalement-facade-{slug}`.
- `pageTitle(array $entry): string` : règle de titre des Global Constraints.
- `resolveRoute(string $route, array $pages, array $redirections): array` → `['status' => 200, 'slug' => s]`, `['status' => 301, 'location' => communeUrl(cible)]` ou `['status' => 404]`.
- `jsonLdFor(string $slug, array $entry, array $pages): string` : `<script type="application/ld+json">` contenant un `@graph` avec `BreadcrumbList` et `Service` (spec §6.3).
- `departementSlug(string $dep): string` : `84→vaucluse`, `26→drome`, `30→gard`, `07→ardeche`.
- `wordCount(array $entry): int` : mots de `intro` + `strip_tags` de toutes les `sections[].html`.

- [ ] **Step 1 : Créer la branche**

```bash
git checkout -b feat/pages-communes
```

Elle embarque les suppressions des anciens specs et la nouvelle spec et le plan déjà dans le working tree. Commit : `docs: nouvelle spec et plan pages communes, suppression des anciens specs`.

- [ ] **Step 2 : Écrire `tools/tests/assert.php` et les tests qui échouent**

`assert.php` définit `check(bool $cond, string $label): void`, qui affiche `✓`/`✗` et compte les échecs, et `done(): never`, qui sort avec le code 1 s'il y a au moins un échec. Tests dans `test-communes-lib.php`, sur des tableaux en ligne (pas les vraies données) :

```php
// distance Orange (44.1264,4.8031) → Vedène (43.9736,4.9055) ≈ 19 km
check(abs(distanceKm(44.1264, 4.8031, 43.9736, 4.9055) - 19.0) < 1.0, 'distance Orange-Vedène');
// nearestCommunes : exclut soi-même et les départements, ordre croissant, limite n
check(nearestCommunes('a', $pages, 2) === ['b', 'c'], 'voisines triées, sans soi ni département');
// chantiersNear : borne 30 km incluse, au-delà exclu
check(count(chantiersNear($lat, $lng, [$chantierA30km, $chantierA31km])) === 1, 'borne 30 km incluse');
// pageTitle
check(pageTitle(['nom' => 'Orange', 'dep' => '84', 'type' => 'commune']) === 'Façadier Orange (84) – Ravalement de façade | Nuances Façade', 'titre court');
check(pageTitle(['nom' => 'Saint-Paul-Trois-Châteaux', 'dep' => '26', 'type' => 'commune']) === 'Ravalement de façade Saint-Paul-Trois-Châteaux | Nuances Façade', 'titre repli > 65 car.');
// resolveRoute
check(resolveRoute('ravalement-facade-a', $pages, []) === ['status' => 200, 'slug' => 'a'], 'route connue');
check(resolveRoute('ravalement-facade-mornas', $pages, ['mornas' => 'vaucluse']) === ['status' => 301, 'location' => '/prestation/ravalement-facade-vaucluse'], 'redirection');
foreach (['ravalement-facade-A', 'a', 'ravalement-facade-', ''] as $bad) check(resolveRoute($bad, $pages, [])['status'] === 404, "404 pour '$bad'");
// jsonLdFor : JSON valide malgré l'apostrophe, aucune balise </script> injectée
$ld = jsonLdFor('laudun-l-ardoise', ['type'=>'commune','nom'=>"Laudun-l'Ardoise",'dep'=>'30'], $pagesAvecGard);
$json = json_decode(preg_replace('#^<script[^>]*>|</script>$#', '', trim($ld)), true);
check($json !== null && $json['@graph'][1]['areaServed']['name'] === "Laudun-l'Ardoise", 'JSON-LD valide avec apostrophe');
check(substr_count($ld, '</script>') === 1, 'pas de </script> injecté');
// wordCount
check(wordCount(['intro' => 'un deux', 'sections' => [['html' => '<p>trois <strong>quatre</strong></p>']]]) === 4, 'comptage de mots');
```

- [ ] **Step 3 : Vérifier que les tests échouent**

Run : `php tools/tests/test-communes-lib.php`. Expected : erreur fatale (fonctions non définies).

- [ ] **Step 4 : Implémenter `layouts/communes-lib.php`**

Garde-fou `if (!function_exists(...))` comme `helpers.php`. Pour `resolveRoute`, n'accepter que `^ravalement-facade-([a-z0-9-]+)$`, et un suffixe non vide. Fichier de redirections : `data/redirections.php`. `data/.htaccess` : `Require all denied`.

- [ ] **Step 5 : Vérifier que les tests passent**

Run : `php tools/tests/test-communes-lib.php`. Expected : que des `✓`, code retour 0.

- [ ] **Step 6 : Commit** : `feat(communes): bibliothèque de données, distances, routage et JSON-LD`

---

### Task 2 : Routeur de dev et script de contrôle

**Files :**
- Create: `tools/dev-router.php`, `tools/check-lib.php`, `tools/check-communes.php`, `tools/tests/test-check-lib.php`, `tools/tests/fixtures/communes-ko.php`
- Modify: `.github/workflows/deploy.yml` (ajouter `tools/**` à `exclude`)

**Interfaces :**
- Consumes : tout le contenu de la Task 1.
- Produces :
  - `validatePages(array $pages, array $chantiers, string $rootDir): array<string>` (liste d'erreurs lisibles `"{slug}: {problème}"`) ;
  - `tools/dev-router.php` utilisable par `php -S 127.0.0.1:8099 tools/dev-router.php` depuis la racine ;
  - `php tools/check-communes.php` : code 0 si tout est OK, 1 sinon.

- [ ] **Step 1 : Tests qui échouent pour `validatePages`**

La fixture `communes-ko.php` contient une entrée par défaut. `test-check-lib.php` vérifie qu'une erreur est retournée pour chacun de ces cas :
- section sans source ;
- 1 seule section ;
- moins de 350 mots ;
- `meta_description` de 100 caractères ;
- `meta_description` en double ;
- `TODO` dans l'intro ;
- `[À CONFIRMER]` dans une section ;
- image sans `licence` ;
- image dont le `.webp` manque ;
- département sans `autres_communes` ;
- titre en double ;
- balise interdite (`<script>`, `<img>`) dans `sections[].html`.

Une entrée valide ne produit aucune erreur. Les règles exactes sont dans les Global Constraints et la spec §8.

- [ ] **Step 2 : Lancer**

Run : `php tools/tests/test-check-lib.php`. Expected : échec.

- [ ] **Step 3 : Implémenter `validatePages` dans `tools/check-lib.php`**

- [ ] **Step 4 : Lancer**

Run : `php tools/tests/test-check-lib.php`. Expected : tout passe.

- [ ] **Step 5 : Écrire `tools/dev-router.php`**

Il reproduit le `.htaccess` :
- `/prestation/{x}` → `$_GET['route']=$x; $_REQUEST['route']=$x; require 'routerCities.php'` ;
- `/sitemap.xml` → `sitemap.php` ;
- `/{page}` → `{page}.php` s'il existe ;
- un fichier existant → `return false`.

- [ ] **Step 6 : Écrire `tools/check-communes.php`**

1. Lance les tests unitaires (Tasks 1 et 2).
2. Exécute `validatePages(loadCommunes(), loadChantiers(), racine)` et vérifie qu'il y a exactement 32 communes et 4 départements, avec les slugs de la spec §5.
3. Démarre `php -S 127.0.0.1:8099 tools/dev-router.php` en arrière-plan (`proc_open`), puis, avec `curl` PHP sans suivre les redirections :
   - les 36 URL en 200, sans `Warning`/`Notice`/`Fatal` dans le corps, et avec un `<link rel="canonical"` égal à l'URL de prod ;
   - les 3 redirections en 301 vers la bonne cible ;
   - `/prestation/ravalement-facade-inconnue` en 404 ;
   - `/sitemap.xml` en XML valide (`simplexml_load_string`), contenant les 36 URL de données et aucune des 3 redirigées.
4. Arrête le serveur et affiche un résumé.

- [ ] **Step 7 : Lancer**

Run : `php tools/check-communes.php`. Expected : échec, sur le nombre de pages et sur les routes, puisque les données et le gabarit n'existent pas encore. Ça confirme que le contrôle est bloquant.

- [ ] **Step 8 : Commit** : `test(communes): routeur de dev et contrôle bloquant avant mise en ligne`

---

### Task 3 : Gabarit `routerCities.php`, en-tête, chantiers, styles

**Files :**
- Rewrite: `routerCities.php`
- Modify: `layouts/header.php` (lignes 36-37 : canonical ; avant `</head>` : `$extraHead`), `css/style.css`, `header.php` (`style.css?v=3`)
- Create: `data/chantiers.php`, `data/communes.php` (2 entrées de dev : `vedene`, `gard`), `tools/tests/test-render.php`

**Interfaces :**
- Consumes : Task 1 (toutes les fonctions) et Task 2 (`dev-router.php`).
- Produces :
  - `layouts/header.php` utilise `$canonical` (chemin absolu, ex. `/prestation/ravalement-facade-orange`) s'il est défini, sinon le comportement actuel ;
  - il affiche `$extraHead` tel quel s'il est défini.

`data/chantiers.php` : `return [id => ['commune' => 'Vedène', 'commune_slug' => 'vedene', 'dep' => '84', 'lat' => 43.9736, 'lng' => 4.9055, 'libelle' => …, 'avant' => '/images/facades/…', 'apres' => …, 'alt_avant' => …, 'alt_apres' => …]]`. Il contient les 5 entrées de la spec §6.5, avec les alt repris mot pour mot de `realisations.php`. Les Angles : lat 43.9414, lng 4.7563.

Les 2 entrées de dev de `data/communes.php` respectent déjà la spec (vrais faits sourcés). Elles seront complétées à la Task 6.

- [ ] **Step 1 : Test de rendu qui échoue (`tools/tests/test-render.php`)**

Il démarre le serveur de dev avec `NF_DATA_DIR=tools/tests/fixtures/render` (une fixture avec `vedene`, `nyons`, `laudun-l-ardoise`, `gard`, `ardeche`) et vérifie :

```php
$v = get('/prestation/ravalement-facade-vedene');
check($v['status'] === 200, 'vedene 200');
check(str_contains($v['body'], '<h1>Ravalement de façade à Vedène</h1>'), 'H1');
check(str_contains($v['body'], 'Chantier à Vedène'), 'chantiers proches affichés');
check(!preg_match('/\d+\s?km/u', strip_tags($v['body'])), 'aucune distance affichée');
check(substr_count($v['body'], 'href="/prestation/ravalement-facade-') >= 6, '5 voisines + département');
check(str_contains($v['body'], 'rel="nofollow noopener"'), 'sources affichées');
check(str_contains($v['body'], '"BreadcrumbList"'), 'JSON-LD présent');
$n = get('/prestation/ravalement-facade-nyons');
check(!str_contains($n['body'], 'Chantier à'), 'pas de section chantiers si rien à 30 km ou moins');
$l = get('/prestation/ravalement-facade-laudun-l-ardoise');
check(str_contains($l['body'], 'Laudun-l&#039;Ardoise') && $l['status'] === 200, 'apostrophe échappée');
$d = get('/routerCities.php?route=ravalement-facade-vedene');
check(str_contains($d['body'], '<link rel="canonical" href="https://www.nuances-facade.fr/prestation/ravalement-facade-vedene" />'), 'canonical sur accès direct');
$g = get('/prestation/ravalement-facade-gard');
check(str_contains($g['body'], 'Nous intervenons aussi'), 'département : autres communes');
$a = get('/prestation/ravalement-facade-ardeche');
check(str_contains($a['body'], 'sud Ardèche'), 'Ardèche = sud Ardèche');
```

- [ ] **Step 2 : Lancer**

Run : `php tools/tests/test-render.php`. Expected : échec.

- [ ] **Step 3 : Implémenter**

`routerCities.php` suit l'ordre exact de la spec §6.3 (11 blocs commune ; bloc département). Le HTML du bloc « Nos prestations » fait ≤ 80 mots et est identique sur toutes les pages. 301 : `header('Location: https://www.nuances-facade.fr' . $location, true, 301); exit;`. Le 404 conserve le HTML actuel. Les 4 façades de Vedène sont rendues en une seule carte « Chantier à Vedène » avec 4 paires avant/après dans un carrousel ou une grille (au choix). Le CSS reste en classes Bootstrap ; n'ajouter que le strict nécessaire dans `style.css`.

- [ ] **Step 4 : Lancer**

Run : `php tools/tests/test-render.php && php tools/tests/test-communes-lib.php`. Expected : tout passe.

- [ ] **Step 5 : Vérification visuelle dans Chrome**

Lancer `php -S 127.0.0.1:8099 tools/dev-router.php` et ouvrir dans un nouvel onglet Claude in Chrome :
- `/prestation/ravalement-facade-vedene` et `/prestation/ravalement-facade-gard`, en desktop puis mobile (`resize_window` 390×844) ;
- les 2 pages : aucun débordement, photos chargées, fil d'Ariane, boutons devis et téléphone visibles ;
- la console : aucune erreur.

- [ ] **Step 6 : Commit** : `feat(communes): nouveau gabarit des pages communes et départements`

---

### Task 4 : Sitemap dynamique

**Files :**
- Create: `sitemap.php`
- Delete: `sitemap.xml`
- Modify: `.htaccess` (ajouter avant la section 5 : `RewriteRule ^sitemap\.xml$ sitemap.php [L]`) ; `tools/dev-router.php` le gère déjà (Task 2).

**Interfaces :**
- Consumes : `loadCommunes()`, `communeUrl()` (Task 1).

`sitemap.php` envoie `Content-Type: application/xml; charset=UTF-8` et contient :
- les 8 pages statiques de l'ancien `sitemap.xml` (`/`, `/contact`, `/ravalement-facade`, `/prestations`, `/les-finitions-de-facade`, `/realisations`, `/mentions-legales`, `/rgpd`), avec `lastmod` = `date('Y-m-d', filemtime(fichier.php))` ;
- toutes les entrées de `loadCommunes()`, avec `lastmod` = `maj`.

Les anciennes `priority`/`changefreq` sont retirées : Google les ignore.

- [ ] **Step 1 : Test qui échoue**

Ajouter à `test-render.php` : `/sitemap.xml` répond 200, `content-type` contient `application/xml`, `simplexml_load_string` réussit, il y a 8 URL statiques plus toutes les entrées de la fixture, et aucune URL `mornas`/`visan`/`tulette`.

- [ ] **Step 2 : Lancer** → échec.

- [ ] **Step 3 : Implémenter**

`sitemap.php`, règle `.htaccess`, `git rm sitemap.xml`. Vérifier que la règle 3 du `.htaccess` (`.php` → URL propre) ne redirige pas `sitemap.php` appelé en interne. C'est le cas, car la règle ne s'applique qu'à `THE_REQUEST`.

- [ ] **Step 4 : Lancer**

Run : `php tools/tests/test-render.php`. Expected : tout passe.

- [ ] **Step 5 : Commit** : `feat(seo): sitemap dynamique généré depuis les données`

---

### Task 5 : Liens internes (pied de page, accueil, réalisations)

**Files :**
- Modify: `layouts/footer.php:32-47` (colonne « Secteurs »), `index.php` (nouvelle section juste avant `<div class="bg-dark text-light">`, bloc « Nous contacter », ligne 185), `realisations.php` (sous les blocs Vedène et Les Angles)

Contenu exact :
- **Pied de page** : `Ravalement de façade Vaucluse (84)`, `Ravalement de façade Drôme (26)`, `Ravalement de façade Gard (30)`, `Ravalement de façade sud Ardèche (07)`, puis `Orange`, `Avignon`, `Bollène`, `Carpentras` (liens `communeUrl`).
- **Accueil** : `<section>` avec un H2 « Zone d'intervention ». Une phrase : « Nous intervenons dans le Haut-Vaucluse, le Gard rhodanien, la Drôme provençale et le sud de l'Ardèche. » Ensuite les liens des 4 départements et d'Orange, Avignon, Bollène, Carpentras, Pierrelatte, Bagnols-sur-Cèze. Ne pas mentionner de km ni « autour d'Orange ». Ne pas toucher au reste de `index.php`.
- **Réalisations** : sous le dernier bloc Vedène, un lien « Ravalement de façade à Vedène » ; sous Les Angles, « Ravalement de façade aux Angles ».

- [ ] **Step 1 : Test qui échoue**

Ajouter à `test-render.php` (sur les vraies pages, sans `NF_DATA_DIR`) :
- `/` contient `Zone d'intervention` et `href="/prestation/ravalement-facade-bagnols-sur-ceze"` ;
- `/` contient toujours `spécialisée dans la façade à Valréas` (non-objectif respecté) ;
- `/realisations` contient `href="/prestation/ravalement-facade-les-angles"` ;
- le pied de page contient `sud Ardèche (07)`.

- [ ] **Step 2 : Lancer** → échec.

- [ ] **Step 3 : Implémenter.**

- [ ] **Step 4 : Lancer** → passe.

Les liens vers les communes qui n'ont pas encore de données seront en 404 tant que la Task 6 n'est pas faite. C'est attendu sur la branche, et `check-communes.php` le détectera.

- [ ] **Step 5 : Commit** : `feat(seo): maillage interne vers les pages communes`

---

### Task 6 : Production du contenu des 36 pages

**Files :**
- Modify: `data/communes.php` (36 entrées)
- Create: `tools/dup-check.php` (contrôle de duplication)

C'est la tâche la plus longue : elle occupe l'essentiel du temps. Le code est fini à ce stade.

- [ ] **Step 1 : Coordonnées et codes postaux**

Pour les 32 communes : `https://geo.api.gouv.fr/communes?nom={nom}&codeDepartement={dep}&fields=centre,codesPostaux` (attention, `centre.coordinates` est au format `[lng, lat]`). Pour les départements, utiliser le centre de la zone desservie :
- Vaucluse : Orange (44.1264, 4.8031) ;
- Drôme : Pierrelatte ;
- Gard : Bagnols-sur-Cèze ;
- Ardèche : Bourg-Saint-Andéol.

- [ ] **Step 2 : Recherche par lots en parallèle**

6 agents, chacun avec environ 6 pages. Chaque agent reçoit la spec §6.1-6.2 et les Global Constraints, et rend des entrées PHP complètes. Règles qui lui sont imposées :
- chaque phrase factuelle provient d'une source qu'il a ouverte ;
- sources de préférence officielles : mairie, PLU sur le Géoportail de l'urbanisme, POP / Mérimée et Atlas des patrimoines, préfecture, service-public.fr ;
- pas de règle d'urbanisme affirmée sans source, et la section « Démarches » renvoie vers la mairie ;
- section « Aides » seulement si une aide locale existe et est en cours (date plus source) ;
- 350 à 700 mots ;
- ton simple ;
- aucune phrase reprise d'une autre commune ;
- `maj` = date du jour.

- [ ] **Step 3 : Relecture par Claude, entrée par entrée**

Pour chaque entrée, ouvrir chaque source citée, avec WebFetch ou Chrome, et vérifier que le fait y figure. Corriger ou retirer tout fait non confirmé. Une commune qui tombe sous 2 sections ou 350 mots : chercher davantage. Si elle bloque malgré tout, **s'arrêter et demander à Amine** (spec §6.1).

- [ ] **Step 4 : Contrôle de duplication**

`tools/dup-check.php` compare les trigrammes de mots de chaque section aux sections des autres pages et signale toute paire au-dessus de 30 % de trigrammes communs. Run : `php tools/dup-check.php`. Expected : aucune paire signalée. Le bloc commun « Nos prestations » n'est pas dans les données, donc pas comparé.

- [ ] **Step 5 : Contrôle global**

Run : `php tools/check-communes.php`. Expected : code 0, avec « 32 communes, 4 départements, 36×200, 3×301, 404 OK, sitemap OK ».

- [ ] **Step 6 : Commit** : `content(communes): contenu sourcé des 32 communes et 4 départements`

Un commit par lot est possible.

---

### Task 7 : Photos des communes (facultatif, avec accord)

**Files :**
- Create: `images/communes/{slug}.jpg` + `.webp`
- Modify: `data/communes.php` (champ `image`)

- [ ] **Step 1 : Sélection**

Pour chaque commune, chercher sur Wikimedia Commons une photo d'un lieu reconnaissable, sous licence CC0, CC BY, CC BY-SA ou domaine public. Noter fichier, auteur, licence, URL et taille.

- [ ] **Step 2 : Accord d'Amine**

Présenter la liste (commune, fichier, licence, taille) et **attendre son accord** avant tout téléchargement. S'il refuse, sauter la tâche : le champ `image` est facultatif.

- [ ] **Step 3 : Téléchargement et conversion**

Télécharger dans un dossier temporaire du scratchpad. Redimensionner à 1200 px de large au maximum avec `sips`, puis créer le `.webp` avec `cwebp -q 80`. Copier dans `images/communes/`. Remplir `image` : `fichier` `/images/communes/{slug}.jpg`, `alt`, `legende`, `auteur`, `licence`, `licence_url`, `source_url`.

- [ ] **Step 4 : Contrôle**

Run : `php tools/check-communes.php`. Expected : code 0 (les images sont vérifiées).

- [ ] **Step 5 : Commit** : `content(communes): photos libres de droits des communes (crédits affichés)`

---

### Task 8 : Recette complète dans Chrome

- [ ] **Step 1 : Contrôle bloquant**

Run : `php tools/check-communes.php && php tools/dup-check.php`. Expected : code 0.

- [ ] **Step 2 : Parcours des 36 pages**

Serveur de dev lancé. Avec Claude in Chrome, ouvrir les 36 pages, faire une capture de chacune et lire la console. En détail, en desktop et en mobile 390×844 : Vedène, Nyons, Gard, l'accueil, `/realisations` et `/sitemap.xml`.

Points à vérifier :
- aucun débordement ;
- images chargées ;
- aucun « km » affiché ;
- les liens voisins mènent à des pages qui répondent 200.

- [ ] **Step 3 : JSON-LD**

Copier le JSON-LD de Vedène et de Gard dans `https://validator.schema.org/` (onglet « code ») : aucune erreur.

- [ ] **Step 4 : Corrections**

Corriger ce qui doit l'être, relancer le Step 1, puis commit `fix(communes): corrections de recette`.

---

### Task 9 : Mise en ligne et suivi

- [ ] **Step 1 : Fusion et mise en ligne**

Fusionner `feat/pages-communes` dans `master` et pousser. Le déploiement FTP part tout seul. Suivre l'exécution avec `gh run watch --repo bougassaa/nuances-facade`. Expected : success.

- [ ] **Step 2 : Contrôles en production (curl + Chrome)**

- 10 pages en 200 ;
- `/prestation/ravalement-facade-mornas` en 301 vers `…-vaucluse` ;
- `…-inconnue` en 404 ;
- `/sitemap.xml` en XML valide ;
- `/data/communes.php` en 403 ;
- `/tools/check-communes.php` en 404, car non déployé.

Captures Chrome d'Orange et de Vedène.

- [ ] **Step 3 : Search Console**

**Avec l'accord d'Amine**, dans Search Console via Chrome :
- soumettre `https://www.nuances-facade.fr/sitemap.xml` ;
- demander l'indexation de l'accueil, des 4 départements et de Orange, Bollène, Avignon, Carpentras, Pierrelatte, Bagnols-sur-Cèze, Pont-Saint-Esprit, Vedène, Les Angles, Sorgues.

- [ ] **Step 4 : Mémoire et suivi**

Mettre à jour la mémoire du projet : déploiement fait, avec la date. Points de mesure à J+30 et J+60 : pages indexées (objectif 36/36), impressions et position sur « façadier / ravalement + commune ».
