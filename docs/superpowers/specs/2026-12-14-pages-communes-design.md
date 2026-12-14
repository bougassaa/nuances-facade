# Pages communes & départements — design

Date : 2026-12-14 · Projet : nuances-facade.fr (PHP sans base de données, OVH mutualisé, déploiement FTP auto sur push `master`)

Ce projet est **autonome**. Les anciens specs et plans (juillet et 2026-10-15, lots A-E) ont été supprimés à la demande d'Amine et ne s'appliquent plus. Les schémas de données sont dimensionnés pour ce projet seulement.

## 1. Intention

Nuances Façade (façadier, auto-entrepreneur) reçoit de moins en moins d'appels. Le diagnostic du 2026-12-14 a établi que le site n'est pas désindexé, mais que ses positions ont reculé depuis mi-octobre 2026 (core update de novembre). Il a aussi montré que **les pages villes sont un seul texte où seul le nom change**. Google en ignore 11 sur 24 (« Détectée, actuellement non indexée »), et l'ensemble n'apportait qu'environ 6 clics sur 3 mois.

Le client habite maintenant **Orange** et accepte des chantiers jusqu'à **~1 h de route autour d'Orange** (Haut-Vaucluse, Gard, Drôme, sud Ardèche).

**But :** que chaque page commune ou département soit indexée et se positionne sur « ravalement / façadier + commune », pour générer des appels et des demandes de devis dans cette zone. Une page n'a de valeur que si elle apporte des informations **vraies et propres à la commune**.

## 2. Objectifs, non-objectifs, anti-objectifs

**Objectifs**
- 32 pages communes et 4 pages départements, chacune avec un contenu unique et sourcé.
- Les 36 pages indexées et présentes dans le sitemap, avec des liens internes entre elles (voisines, départements, accueil).
- Ajouter une commune plus tard = ajouter une entrée de données (+ une image facultative), sans toucher au code.

**Non-objectifs (hors périmètre)**
- **L'adresse de l'entreprise** : ne pas toucher aux mentions légales, à la page RGPD, au schema `address` (Valréas) dans `layouts/header.php`, ni au texte « à Valréas » de l'accueil. Décision d'Amine.
- La fiche Google Business, le formulaire de contact, Google Ads.
- La 2ᵉ vague de communes (Uzès, L'Isle-sur-la-Sorgue, Cavaillon, Donzère, Tulette, Visan, Mornas…).
- La refonte des autres pages (accueil, prestations, finitions), sauf l'ajout des liens décrits au §6.6.

**Anti-objectifs (échec même si « ça marche »)**
- Un fait inventé ou non vérifiable : patrimoine, règle d'urbanisme, aide financière, chantier, avis, chiffre.
- Des photos qui ne sont pas les siennes présentées comme ses réalisations, ou des images générées par IA présentées comme des photos.
- Un texte « gabarit » où seul le nom de commune change, ou du bourrage de mots-clés.
- Un placeholder (`[À CONFIRMER]`, `TODO`, lorem) visible en production.
- Casser les URL déjà connues de Google.

## 3. Contraintes

- Stack existante : PHP 8.4, Bootstrap (CSS/JS locaux), `layouts/header.php` / `footer.php` / `helpers.php` (`renderImage()` → `<picture>` WebP + fallback). Pas de build, pas de Composer, pas de base de données.
- URL canonique `https://www.nuances-facade.fr`, sans `.php` ni slash final. Le `.htaccess` route `/prestation/{slug}` → `routerCities.php?route={slug}`.
- Format d'URL conservé : `/prestation/ravalement-facade-{commune}`.
- Les dossiers `docs/` et `.superpowers/` ne sont pas déployés (exclus dans `.github/workflows/deploy.yml`).
- Le client ne fournit rien pour ce projet. Tout le contenu vient de recherches publiques sourcées et des chantiers déjà présents dans `images/facades/`.

## 4. Approches envisagées

| | Approche | Compromis |
|---|---|---|
| **A (retenue)** | Fichier de données `data/communes.php` + un seul gabarit (`routerCities.php` réécrit) qui rend des sections à partir des données. Voisines, chantiers proches et sitemap calculés depuis les données. | Le gabarit demande un peu de conception, mais ajouter une commune = une entrée. Contenu unique, mise en page homogène, aucune dépendance. |
| B | Un fichier PHP écrit à la main par commune (36 fichiers). | Plus libre, mais chaque évolution est à faire 36 fois, les pages divergent, et rien n'est gagné côté SEO. |
| C | Générateur de HTML statique. | Ajoute une étape de build qui n'existe pas, sans bénéfice. |

Amine a choisi **A**.

## 5. Liste des pages (validée par Amine)

Slug = `ravalement-facade-{x}`. ✚ = nouvelle page.

**Départements (type `departement`)** : `vaucluse` (84), `drome` (26), `gard` (30), `ardeche` (07, présentée comme « sud Ardèche »).

**Communes (type `commune`)**

| Dép. | Communes |
|---|---|
| 84 | orange, bollene, valreas, vaison-la-romaine, carpentras, avignon, ✚sorgues, ✚le-pontet, ✚vedene, ✚monteux, ✚courthezon, ✚chateauneuf-du-pape, piolenc, mondragon, lapalud, camaret-sur-aigues, ✚serignan-du-comtat, ✚jonquieres, ✚caderousse |
| 26 | pierrelatte, montelimar, ✚saint-paul-trois-chateaux, nyons, suze-la-rousse, grignan |
| 30 | pont-saint-esprit, ✚bagnols-sur-ceze, laudun-l-ardoise, ✚roquemaure, ✚les-angles, ✚villeneuve-les-avignon |
| 07 | ✚bourg-saint-andeol |

**Pages existantes retirées de cette vague** : 301 permanente vers leur département. `mornas` → vaucluse, `visan` → vaucluse, `tulette` → drome.

Le dictionnaire des redirections vit dans le fichier de données et est appliqué par `routerCities.php`, avant le 404.

## 6. Design

### 6.1 Données : `data/communes.php`

Le fichier retourne un tableau indexé par slug court (`orange`, `les-angles`…). Le slug d'URL est `ravalement-facade-{slug}`. Le dossier `data/` est déployé, mais protégé contre l'accès direct par un `.htaccess` `Require all denied` (il ne contient que du PHP qui retourne un tableau).

Champs d'une entrée :

| Champ | Obligatoire | Contenu |
|---|---|---|
| `type` | oui | `commune` ou `departement` |
| `nom` | oui | Nom affiché, avec accents (« Saint-Paul-Trois-Châteaux ») |
| `dep` | oui | Code département (`84`, `26`, `30`, `07`) |
| `cp` | communes | Code postal principal |
| `lat`, `lng` | oui | Centre de la commune (ou chef-lieu / centre de la zone desservie pour un département), source : geo.api.gouv.fr |
| `meta_description` | oui | 140–160 caractères, unique |
| `intro` | oui | 2–4 phrases propres à la commune, avec la réponse directe : « Nuances Façade réalise ravalement, enduits, nettoyage de façade et joints de pierre à {Commune}. » Aucune distance ni temps de trajet affiché (décision d'Amine : le visiteur ne s'y intéresse pas). |
| `sections` | oui (≥ 2) | Liste de blocs `{titre, html, sources[]}` (voir 6.2) |
| `image` | non | `{fichier, alt, legende, auteur, licence, licence_url, source_url}` (voir 6.4) |
| `autres_communes` | départements | Communes de la zone sans page, citées en texte (2ᵉ vague) |
| `maj` | oui | Date `YYYY-MM-DD` de la dernière mise à jour du contenu (sert au `lastmod` du sitemap) |

**Règle de vérité :** chaque affirmation factuelle d'une section (patrimoine, protection, règle, aide, climat) a au moins une source dans `sources[]` : `{titre, url}`, de préférence officielle (mairie, préfecture, Atlas des patrimoines / POP Culture, Géoportail de l'urbanisme, service-public.fr, ANAH, Météo-France, Wikipédia en dernier recours). Un fait qu'on ne peut pas sourcer **n'est pas écrit**. Chaque commune doit atteindre **2 sections sourcées et 350 mots** : c'est bloquant (§8). Une commune à court de matière n'est pas publiée maigre : on creuse davantage (histoire du bâti, monuments, cours d'eau, crues, carrières locales, PLU). *(Choix de Claude : toutes les communes de la liste ont au moins un monument, un cours d'eau ou un document d'urbanisme public, donc l'objectif est atteignable. Si une commune bloque malgré tout, on demande à Amine plutôt que de la publier maigre ou de la retirer en silence.)*

### 6.2 Sections de contenu (par commune)

Le gabarit affiche les sections présentes, dans l'ordre des données. Thèmes visés, **seulement s'ils sont réels pour la commune** :

1. **Le bâti à {Commune}** : matériaux et styles dominants (pierre calcaire, galets roulés, enduits à la chaux, façades colorées, mas, centre ancien…), ce que ça implique pour un ravalement.
2. **Démarches avant un ravalement à {Commune}** : site patrimonial remarquable, abords de monument historique (avis de l'Architecte des Bâtiments de France), déclaration préalable exigée ou non, nuanciers ou chartes de couleurs connus. Formulé en question/réponse directe (« Faut-il une autorisation pour ravaler sa façade à {Commune} ? »), sans jamais affirmer une règle non sourcée. On renvoie vers la mairie pour confirmation.
3. **Aides et dispositifs locaux** : uniquement s'il existe une aide locale réelle et en cours (ex. Orange : campagne de ravalement subventionnée), avec date et source. Pas de section générique sur MaPrimeRénov'.
4. **Climat et exposition** : mistral, crues et humidité (Rhône, Ouvèze, Aygues…), ensoleillement, et leurs effets sur les façades (encrassement, mousses, fissures). Seulement des faits sourcés.

Longueur cible : **350 à 700 mots** de texte propre à la commune (hors blocs communs). Ton : clair, utile, phrases courtes, sans superlatifs creux.

Les pages départements ont leurs propres sections (bâti typique du département, zones desservies, liens), et listent leurs communes (§6.3).

### 6.3 Gabarit : `routerCities.php` (réécrit)

Ordre de la page commune :

1. `$title` = `Façadier {Commune} ({dep}) – Ravalement de façade | Nuances Façade`. Si plus de 65 caractères : `Ravalement de façade {Commune} | Nuances Façade`. `$description` = `meta_description`.
2. Fil d'Ariane visible : Accueil › {Département} › {Commune}.
3. H1 : `Ravalement de façade à {Commune}`.
4. `intro` + bouton « Demander un devis gratuit » (`/contact`) + lien `tel:0651388181`.
5. Image de la commune si présente (§6.4), sinon rien.
6. Sections (§6.2).
7. **Nos prestations** : bloc commun court (ravalement, enduits, nettoyage façade et toiture, joints de pierre), avec liens vers `/ravalement-facade`, `/prestations`, `/les-finitions-de-facade`. C'est le seul texte répété d'une page à l'autre, il doit rester court (≤ 80 mots).
8. **Chantiers réalisés à proximité** : chantiers du fichier `data/chantiers.php` (§6.5) situés à **30 km ou moins** de la commune, triés par distance, avec photos avant/après et le nom de la commune du chantier (« Chantier à Vedène »), sans afficher la distance. S'il n'y en a aucun, la section est omise, puis lien vers `/realisations`.
9. **Communes voisines** : les 5 communes de type `commune` les plus proches (haversine sur `lat`/`lng`), en liens, sans distance affichée. Plus un lien vers la page du département.
10. **Sources** : liste discrète de toutes les sources de la page (titre + lien `rel="nofollow noopener"`, cible `_blank`), plus le crédit de l'image.
11. CTA final devis / téléphone.

Les distances (haversine sur `lat`/`lng`) servent **uniquement en interne** : choisir les voisines et les chantiers à 30 km ou moins. Aucune distance, aucun temps de trajet et aucune carte n'apparaissent sur les pages.

**Page département** : même en-tête, puis intro, sections propres, grille des communes du département qui ont une page (liens), `autres_communes` en texte (« Nous intervenons aussi à … »), chantiers du département. Titre : `Façadier {Département} ({dep}) – Ravalement de façade | Nuances Façade`. La page Ardèche s'intitule « sud Ardèche » dans le H1 et l'intro.

**Routage :** slug inconnu → redirection si présent dans `$redirections` (301 vers `/prestation/ravalement-facade-{cible}`), sinon 404 comme aujourd'hui. Tout ce qui est affiché depuis les données passe par `htmlspecialchars`, sauf les champs `html` des sections, qui sont du HTML de confiance écrit par nous (balises autorisées : `p`, `ul`, `li`, `strong`, `em`, `a`).

**Données structurées :** JSON-LD propre à la page, injecté via une nouvelle variable `$extraHead` lue par `layouts/header.php` (affichée telle quelle si définie) :
- `BreadcrumbList` (Accueil › Département › Commune) ;
- `Service` : `serviceType` « Ravalement de façade », `provider` → `{"@type":"LocalBusiness","name":"Nuances Façade","url":"https://www.nuances-facade.fr/"}`, `areaServed` → `{"@type":"City","name":"{Commune}"}` (ou `AdministrativeArea` pour un département).

Le bloc `LocalBusiness` global de `header.php` n'est pas modifié. Pas de schema `FAQPage`.

### 6.4 Visuels

**Photo de commune (facultative)** : photo sous licence libre (Wikimedia Commons : CC BY, CC BY-SA, CC0 ou domaine public) d'un lieu reconnaissable de la commune.
- Stockée dans `images/communes/{slug}.jpg` + `.webp` (largeur 1200 px max, générée avec `tools/optimize-images.sh` ou équivalent).
- Légende factuelle (« Le château de Grignan »), crédit visible sous l'image : auteur, licence avec lien, lien vers la source.
- Jamais présentée comme une réalisation.
- Pas de photo plutôt qu'une photo douteuse.
- Le téléchargement des fichiers est validé par Amine avant d'être fait (liste fichier / source / taille).

**Pas de carte SVG** : écartée par Amine le 2026-12-14. Aucun intérêt pour Google, et le visiteur ne s'intéresse pas à la distance.

**Interdit :** images générées par IA présentées comme des photos, photos de chantiers d'autres entreprises, photos sans licence claire.

### 6.5 Chantiers : `data/chantiers.php`

Il recense les chantiers **réels** déjà publiés sur `/realisations`, avec leur commune quand elle est connue :

| id | Commune | lat/lng | Photos (avant / après) | Libellé |
|---|---|---|---|---|
| vedene-pignon | Vedène (84) | centre de Vedène | `vedene-pignon-avant.jpeg` / `-apres.jpeg` | Pignon, ravalement |
| vedene-nord | Vedène | idem | `vedene-nord-*` | Façade nord |
| vedene-est | Vedène | idem | `vedene-est-*` | Façade est |
| vedene-sud | Vedène | idem | `vedene-sur-*` | Façade sud |
| les-angles-1 | Les Angles (30) | centre des Angles | `les-angles-1-avant.jpeg` / `les-angles-1-apres.JPG` | Maison, ravalement |

Les chantiers sans commune connue (Garcasse, garage, terrasse, nettoyage) **ne sont pas** dans ce fichier : ils restent uniquement sur `/realisations`. Les alt et libellés reprennent ceux de `realisations.php`, sans rien inventer (pas de type d'enduit, surface ni date s'ils ne sont pas connus).

Les 4 façades de Vedène peuvent être regroupées en un seul « chantier » (même maison probable) : c'est au constructeur de choisir le rendu le plus lisible.

### 6.6 Maillage interne

- **Pied de page, colonne « Secteurs »** : les 4 départements (libellés corrigés : « Ravalement de façade Vaucluse (84) », « … sud Ardèche (07) ») + liens vers Orange, Avignon, Bollène et Carpentras.
- **Accueil** (`index.php`) : nouvelle section « Zone d'intervention » placée avant « Nous contacter ». Une phrase sur les secteurs couverts (Haut-Vaucluse, Gard rhodanien, Drôme provençale, sud Ardèche) **sans mentionner Orange ni de rayon kilométrique**, puis les liens des 4 départements et des communes principales (Orange, Avignon, Bollène, Carpentras, Pierrelatte, Bagnols-sur-Cèze). Le reste de l'accueil n'est pas modifié, y compris la phrase « à Valréas » (non-objectif adresse).
- **`/realisations`** : sous les chantiers de Vedène et des Angles, un lien « Ravalement de façade à Vedène / aux Angles » vers la page commune.
- La liste des 23 « autres secteurs » en bas des pages actuelles disparaît, remplacée par les voisines (§6.3).

### 6.7 Sitemap

`sitemap.xml` devient dynamique. Une règle `.htaccess` réécrit `^sitemap\.xml$` → `sitemap.php` (avant la règle 6). `sitemap.php` sert `application/xml` et produit :
- les pages statiques actuelles (mêmes URL que l'actuel `sitemap.xml`), avec `lastmod` = `filemtime` du fichier PHP ;
- les 36 pages des données, avec `lastmod` = `maj`.

Les slugs redirigés n'y figurent pas. L'ancien `sitemap.xml` statique est supprimé. `robots.txt` est inchangé (il pointe déjà vers `/sitemap.xml`).

## 7. Production du contenu

- Pour chaque commune, une recherche web ciblée : mairie / PLU, Atlas des patrimoines / monuments historiques, aides locales, géographie et climat. Elle produit l'entrée de données avec ses sources. Les recherches peuvent être parallélisées (une commune par agent), puis **relues une par une** : vérifier que chaque fait est dans la source citée et qu'aucune phrase n'est un modèle recopié.
- Coordonnées et codes postaux : geo.api.gouv.fr (`/communes?nom=…&fields=centre,codesPostaux,codeDepartement`).
- Contrôle anti-duplication : aucun paragraphe de section ne doit avoir plus de ~30 % de phrases en commun avec une autre commune (vérifiable par un petit script de comparaison de trigrammes, optionnel mais recommandé).

## 8. Vérification avant mise en ligne

Un script de test local `tools/check-communes.php` (non déployé : ajouter `tools/**` aux exclusions du workflow FTP) lancé avec `php tools/check-communes.php` vérifie :
- chaque entrée a les champs obligatoires, au moins 2 sections, au moins 1 source par section, une `meta_description` de 120 à 165 caractères et unique, un titre unique ;
- aucun texte ne contient `À CONFIRMER`, `TODO`, `lorem`, `XXX` ;
- chaque `image.fichier` existe en `.jpg` et `.webp`, et a `auteur` + `licence` ;
- chaque rendu de page (inclusion de `routerCities.php` avec `$_REQUEST['route']`) produit du HTML sans warning PHP ;
- `sitemap.php` produit un XML valide contenant 36 URL de données ;
- les 3 redirections renvoient une 301 vers la bonne cible, et un slug inconnu renvoie 404.

**Validation du contenu :** Claude valide seul, à la demande d'Amine (option A, 2026-12-14). Pas de relecture d'Amine avant la mise en ligne. Claude vérifie donc lui-même chaque fait dans sa source (en ouvrant la source, pas de mémoire), contrôle la duplication et teste le rendu dans le vrai navigateur avec Claude in Chrome.

Plus une vérification visuelle en local (`php -S`, avec un routeur de dev qui imite le `.htaccess`) dans Chrome (Claude in Chrome). Toutes les pages sont parcourues au moins une fois, et en détail : une page commune avec chantiers (Vedène), une sans chantier (Nyons), une page département (Gard), l'accueil et le sitemap, sur mobile et desktop. Après le déploiement, même contrôle en production sur un échantillon, plus les 3 redirections et un 404. Le JSON-LD est validé via validator.schema.org sur une page commune et une page département.

## 9. Après la mise en ligne

- Search Console : soumettre `https://www.nuances-facade.fr/sitemap.xml`, et demander l'indexation de l'accueil, des 4 départements et d'une dizaine de communes prioritaires (Orange, Bollène, Avignon, Carpentras, Pierrelatte, Bagnols-sur-Cèze, Pont-Saint-Esprit, Vedène, Les Angles, Sorgues). Fait par Amine ou par Claude via Chrome avec son accord.
- Point de mesure à J+30 et J+60 : pages indexées (objectif : 36/36 des pages de données), impressions et position sur « façadier / ravalement + commune ».

## 10. Laissé au constructeur

- Le découpage en tâches et commits, le nom exact des fonctions helpers, le style CSS des nouveaux blocs (cohérent avec Bootstrap et l'existant).
- La présentation des 4 façades de Vedène (§6.5).
- Le choix des photos Wikimedia (dans les règles du §6.4) et des communes sans photo.
- Le routeur de dev local pour `php -S`.

## 11. Points tranchés par Claude (à vérifier par Amine en lisant)

- Seuil « chantiers à proximité » = 30 km (distance calculée en interne, jamais affichée).
- Les sources sont affichées sur la page (crédibilité, transparence).
- Mornas, Visan et Tulette sont redirigés (301) vers leur département le temps de la 2ᵉ vague.
- Pas de schema `FAQPage` (rich results FAQ quasi supprimés par Google). La section démarches est quand même rédigée en question/réponse.
- `data/` protégé par `.htaccess`, `tools/` exclu du déploiement.
- Le seuil de 2 sections sourcées et 350 mots est bloquant. Une commune à court de matière remonte à Amine, elle n'est pas publiée maigre.
- Tout le travail se fait sur une branche. Les 36 pages partent **en une seule fois** (merge sur `master`), parce que la réécriture de `routerCities.php` bascule toutes les pages existantes d'un coup. Pas de mise en ligne progressive avec l'ancien gabarit.
