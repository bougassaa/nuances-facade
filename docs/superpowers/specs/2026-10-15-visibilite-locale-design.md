# Visibilité locale & conversion — design

**Date :** 2026-10-15
**Projet :** nuances-facade.fr (site vitrine PHP vanilla, OVH mutualisé, déploiement GitHub Actions → FTP)
**Remplace :** les jalons 2 à 5 de `2026-07-13-strategie-visibilite-seo-geo-design.md` (le Jalon 1 de ce document reste acquis).

---

## 1. Objectif

Obtenir **plus d'appels et de demandes de devis** de particuliers dans la zone réelle d'intervention, en priorité le triangle **Valréas – Bollène – Orange + nord du Gard**, puis plus tard les villes plus éloignées (Orange élargi, Montélimar, Carpentras, Avignon).

Le client a peu de temps : **tout le travail sur le site est fait par Claude**. Le client n'intervient que pour :
- une configuration unique de la fiche Google (~15 min, textes fournis) ;
- ~2 min par chantier (photos + 3 réponses) ;
- la validation des informations qu'on ne peut pas inventer (prix, SIRET, assurance…).

## 2. Diagnostic (données au 2026-10-15)

Captures conservées en local dans `insight/` (gitignoré, jamais déployé) comme point de référence.

**Fiche Google Business Profile** (mai → oct. 2026) :
- 1 477 vues, 68 interactions, **13 appels**, 55 clics vers le site.
- Seulement **20 recherches « découverte »** ont affiché la fiche. Vues : 88 % Google Search, 11 % Maps.
- 44 avis, note 5,0. Catégorie unique « Façadier ». Fiche en **zone desservie** (adresse masquée, Valréas).

**Search Console** (3 derniers mois) :
- 95 clics, 9 580 impressions, CTR 1 %, **position moyenne 16,7**, tendance −9 % / −13 %.
- Pages : accueil 63 clics, `/les-finitions-de-facade` 23 clics, **les 24 pages villes ≈ 6 clics au total**.
- Requêtes sous-exploitées : « façadier vaucluse » (136 impr.), « ravalement de façade » (63), « facadier drome » (54), « facadier autour de moi » (54), « facade/facadier orange » (73), famille « enduit gratté / taloché / frotassé / écrasé / semi-gratté ».
- Positions très faibles sur les villes proches (Montélimar 41, Carpentras 52, Bédarrides 35) et impressions parasites hors zone (Laval, Valence, Sallanches) : Google ne sait pas où l'entreprise travaille.

**Causes retenues :**
1. absence quasi totale du bloc carte hors de Valréas ;
2. pages villes en contenu dupliqué (seul le nom de ville change) ;
3. aucun contenu de preuve (chantiers) ni de prix ;
4. formulaire fragile (GET, pas d'anti-spam, injection HTML possible, `mail()` sans en-têtes).

**Activité réelle :** ~4 chantiers/mois, surtout Orange, Bollène, Gard rhodanien et villages alentour. Pas de publicité payante (abandonnée).

## 3. Contraintes & principes

- PHP vanilla, pas de base de données, pas d'étape de build serveur. Déploiement inchangé.
- **Les URLs existantes indexées sont conservées.** Le `.htaccess` canonique (www + https, sans `.php`, sans slash final) reste la référence.
- Pas de duplication : les pages répétitives (communes, chantiers, finitions) sont **générées depuis des fichiers de données** par un gabarit unique.
- **Aucune information inventée.** Faits locaux vérifiés avant publication ; à défaut, non écrits. Les infos du client sont en placeholders `[À CONFIRMER : …]` jusqu'à validation, et aucun placeholder n'est mis en ligne.
- **Aucune image de tiers présentée comme réalisation.** Illustrations libres de droits ou visuels créés autorisés seulement en illustration, jamais dans les réalisations.
- **Hors périmètre :** outils d'analytics (GA4…), publicité payante, blog générique, pages dédiées nettoyage façade/toiture/joints, Ardèche.

## 4. Architecture des données

Dossier `data/`, interdit d'accès direct via un `.htaccess` (`Require all denied`). Chaque fichier fait un `return [...]`.

### 4.1 `data/communes.php`

Clé = slug d'URL existant (`ravalement-facade-{x}`). Champs :

| Champ | Description |
|---|---|
| `nom` | « Bollène » |
| `type` | `commune` ou `departement` (pages d'entrée) |
| `departement`, `code_departement` | « Vaucluse », « 84 » |
| `niveau` | `coeur`, `proximite` ou `hors_zone` |
| `lat`, `lng` | coordonnées du centre de la commune |
| `voisines[]` | slugs de 4 à 6 communes voisines (liens) |
| `intro` | 2–3 paragraphes rédigés à la main : distance/délai depuis Valréas, bâti local, contraintes (secteurs ABF…), vérifiés |
| `faq[]` | 3–4 paires `q`/`r`, réponse directe en 2–3 phrases |

Répartition :
- **Cœur :** Bollène, Orange, Valréas, Mondragon, Lapalud, Mornas, Piolenc, Pont-Saint-Esprit, **Bagnols-sur-Cèze** *(nouvelle)*, Laudun-l'Ardoise, Pierrelatte, **Saint-Paul-Trois-Châteaux** *(nouvelle)*.
- **Proximité :** Nyons, Visan, Tulette, Suze-la-Rousse, Grignan, Vaison-la-Romaine, Camaret-sur-Aigues (intro plus courte).
- **Hors zone :** Avignon, Carpentras, Montélimar.
- **Départements :** Vaucluse, Drôme, Gard en pages d'entrée indexées ; Ardèche en `hors_zone` (non indexée, retirée du pied de page et des textes).

**Règle d'indexation :** une page est indexable si son niveau est `coeur` ou `proximite`, ou si c'est un `hors_zone` avec au moins 1 chantier publié dans la commune. Sinon : `<meta name="robots" content="noindex, follow">` et absence du sitemap. La page reste accessible (HTTP 200).

### 4.2 `data/chantiers.php`

Liste triée par date décroissante. Champs :

| Champ | Description |
|---|---|
| `slug` | ex. `ravalement-facade-vedene-maison` |
| `date` | `AAAA-MM` |
| `commune`, `code_departement` | commune du chantier |
| `lat`, `lng` | coordonnées de la commune du chantier (pour le tri par distance) |
| `commune_slug` | optionnel : lien vers la page commune si elle existe |
| `prestation` | `ravalement`, `enduit-neuf`, `nettoyage-facade`, `nettoyage-toiture`, `joints-pierre` ou `autre` |
| `finition` | optionnel : slug de `data/finitions.php` |
| `titre`, `description` | description en 3–5 phrases : état initial, travaux, résultat |
| `photos[]` | paires `avant`/`apres` (chemins `/images/chantiers/{slug}/…`) + `alt` |
| `surface`, `duree` | optionnels |

Migration des chantiers existants en ~6 fiches :
- Védène : les 4 façades = 1 maison ;
- Les Angles ;
- Garcasse : `[À CONFIRMER : commune]` ;
- garage ;
- terrasse ;
- nettoyage.

Commune et finition à confirmer par le client pour chacune.

### 4.3 `data/finitions.php`

Clés : `enduit-gratte`, `semi-gratte`, `taloche`, `ecrase`, `brut`, `rustique`. Champs :
- `nom`, `image` (photos existantes de `images/finitions/`) ;
- `resume`, `realisation`, `avantages[]`, `inconvenients[]`, `entretien`, `climat_local` ;
- `prix_relatif`, `faq[]` ;
- critères du tableau comparatif.

### 4.4 Helpers (`layouts/helpers.php`)

Ajouts à côté de `renderImage()` :
- `loadData($name)` : charge un fichier `data/`, avec cache statique.
- `distanceKm($lat1, $lng1, $lat2, $lng2)` : haversine.
- `chantiersProches($lat, $lng, $limit)` : chantiers triés par distance.
- `chantiersParFinition($slug)`.
- `isCommuneIndexable($slug)`.
- `renderBreadcrumb($items)` : HTML visible + JSON-LD `BreadcrumbList`.
- `renderFaq($faq)` : accordéon Bootstrap + JSON-LD `FAQPage`.
- `renderChantierCard($chantier)`.
- `renderCta()` : bloc devis/appel + réassurance.

## 5. Pages & routage

### 5.1 Ajouts `.htaccess`

Les règles sont placées **avant** la règle 6 (URL propre → `.php`), en conservant les règles 1–5.

```
RewriteRule ^realisations/([a-z0-9-]+)$ realisation.php?slug=$1 [L,QSA]
RewriteRule ^finitions/([a-z0-9-]+)$   finition.php?slug=$1  [L,QSA]
RewriteRule ^sitemap\.xml$              sitemap.php           [L]
```

- `realisation`, `finition`, `sitemap` sont ajoutés à la liste d'exclusion de la règle 3.
- Les slugs inconnus renvoient **404**, comme dans `routerCities.php`.

### 5.2 Pages communes : `routerCities.php` (réécrit)

URL inchangée : `/prestation/ravalement-facade-{slug}`. Ordre de la page :
1. Titre `Façadier à {Commune} ({dep}) – Ravalement & enduit | Nuances Façade`, de moins de 60 caractères si possible, sinon variante raccourcie.
2. Description unique, fil d'Ariane (Accueil › Département › Commune).
3. H1, introduction propre à la commune.
4. « Nos chantiers près de chez vous » : chantiers de la commune, sinon les 3–6 plus proches avec leur distance.
5. Prestations et finitions (liens), lien vers Tarifs.
6. FAQ locale (`FAQPage`), extraits d'avis, bloc d'appel à l'action (CTA).
7. Communes voisines (4–6 liens). La liste actuelle des 24 villes est supprimée.

**Pages départements :** introduction du département, liste de ses communes, ses chantiers et une FAQ.

### 5.3 Réalisations

- **`/realisations`** (`realisations.php`) : grille de cartes générée, filtres commune/prestation en JS vanilla (sans dépendance, la page reste utilisable sans JS).
- **`/realisations/{slug}`** (`realisation.php`) :
  - comparateur avant/après à curseur, JS vanilla, souris + tactile + clavier, avec repli sur deux images côte à côte ;
  - infos et description du chantier ;
  - liens vers la commune, la finition et le devis ;
  - fil d'Ariane.
- Photos dans `images/chantiers/{slug}/`. Les photos existantes de `images/facades/` utilisées par l'accueil et le carrousel restent en place.

### 5.4 Finitions

- **`/les-finitions-de-facade`** : URL conservée. Page d'entrée réécrite autour d'un **tableau comparatif** (aspect, résistance aux salissures, prix relatif, style adapté) qui répond aux requêtes « gratté ou taloché », avec un lien vers chaque finition.
- **`/finitions/{slug}`** (`finition.php`, gabarit unique) : contenu de `data/finitions.php`, chantiers réalisés avec cette finition, FAQ, bloc d'appel à l'action.

### 5.5 Tarifs, À propos, Merci

- **`/tarifs`** :
  - fourchettes au m² par prestation et par finition, `[À CONFIRMER]` par le client ;
  - facteurs de prix ;
  - FAQ prix : TVA 10 % en rénovation, aides seulement en cas d'isolation, devis/déplacement gratuits.
  - Page non publiée tant que les prix ne sont pas validés.
- **`/a-propos`** :
  - histoire, artisan/équipe, zone, méthode ;
  - SIRET, assureur décennale, année de création.
  - Placeholders à lever avant publication.
- **`/merci`** : confirmation après envoi (« rappel sous 24–48 h », téléphone), en `noindex`.

### 5.6 Navigation et pied de page

- **Menu :** Ravalement · Prestations · Finitions · Réalisations · Tarifs · Contact, et le téléphone visible sur ordinateur.
- **Pied de page :**
  - « Secteurs » remplacé par les communes cœur et les départements Vaucluse/Drôme/Gard ;
  - liens Tarifs, À propos, Réalisations.
- Les mentions de l'Ardèche sont retirées des textes, titres, descriptions et du schema.

## 6. Conversion

### 6.1 Formulaire (`contact.php` + `send-contact.php`)

**Champs visibles inchangés (3) :** nom, « téléphone ou e-mail », message. Le message porte le placeholder *« Ex. : Bollène, ravalement d'une maison de 120 m², enduit gratté… »*.

**Envoi :** `method="post"`.

**Anti-spam invisible :**
- un champ honeypot masqué (CSS + `tabindex="-1"` + `autocomplete="off"`) ;
- un horodatage signé : rejet si l'envoi arrive moins de 3 s après l'affichage.

**Validation serveur :**
- champs requis ;
- longueur maximale ;
- le contact doit ressembler à un téléphone FR ou à un e-mail valide.

**Sécurité de l'e-mail envoyé :**
- `htmlspecialchars` sur toutes les valeurs ;
- en-têtes `From: Nuances Façade <contact@nuances-facade.fr>` ;
- `Reply-To` sur le contact s'il s'agit d'un e-mail valide ;
- objet « Nouvelle demande de devis – {nom} ».

**Sauvegarde :** chaque demande est ajoutée dans `storage/demandes.log` (JSON par ligne). Le dossier `storage/` est protégé par un `.htaccess` (`Require all denied`), exclu du déploiement FTP et gitignoré, sauf son `.htaccess`.

**Retours :**
- succès : redirection vers `/merci` ;
- échec de validation : retour au formulaire avec les champs pré-remplis et un message clair ;
- robot détecté : redirection silencieuse vers `/merci`, sans e-mail.

`send-contact` reste exclu de la règle 3 du `.htaccess`.

### 6.2 Appel en un geste

- **Mobile (< 768 px) :** barre fixe en bas de l'écran « 📞 Appeler » (`tel:0651388181`) + « Devis gratuit » (`/contact`) sur toutes les pages. `padding-bottom` du body ajusté pour ne masquer aucun contenu.
- **Réassurance** près des CTA : devis & déplacement gratuits · 44 avis 5★ Google · assurance décennale (une fois confirmée).

## 7. Technique & SEO transverse

- **Retraits :**
  - tag Google Ads `AW-954007139` et son événement de conversion ;
  - SDK Facebook et widget `fb-page` de l'accueil, remplacés par un simple lien.
- **Meta par page :**
  - `og:url` = URL canonique de la page ;
  - `og:title` / `twitter:title` = `$title` ;
  - `og:description` = `$description` ;
  - `$ogImage` optionnel (photo du chantier pour les pages réalisation) ;
  - `$robots` optionnel (noindex).
- **Schema :**
  - `LocalBusiness` → `HomeAndConstructionBusiness` ;
  - `areaServed` = liste des communes cœur et proximité ;
  - `geo` de Valréas ;
  - `sameAs` = fiche Google + Facebook (`[À CONFIRMER : URL publique fiche Google]`) ;
  - `priceRange`.
  - Pas d'`AggregateRating` auto-déclaré.
- **Sitemap dynamique** : `sitemap.php` sert le XML (pages statiques + communes indexables + réalisations + finitions, `lastmod` issu des données ou de `filemtime`). L'ancien `sitemap.xml` statique est supprimé.
- **Textes :** corrections orthographiques visibles (facade → façade, Realisations → Réalisations, Nuances Facades → Nuances Façade).

## 8. Routine « publier un chantier »

- **Dossier d'entrée :** `chantiers-a-publier/{commune}-{prestation}/`, gitignoré et exclu du déploiement.
- **Commande :** `.claude/commands/publier-chantier.md`. Étapes :
  1. Lister les dossiers en attente. Demander la commune, les travaux réalisés et la finition (+ surface/durée facultatives).
  2. Identifier les paires avant/après (demander en cas de doute).
  3. Redimensionner à 1600 px max. Générer JPEG + WebP **sans métadonnées** (EXIF/GPS supprimés) dans `images/chantiers/{slug}/`, via `tools/optimize-images.sh` étendu.
  4. Ajouter l'entrée à `data/chantiers.php` et rédiger la description (factuelle, à partir des réponses).
  5. Vérifier en local (`php -S`) la page chantier, la page commune et `/realisations`.
  6. Commit, push (déploiement auto), vérification `curl` en production.
  7. Fournir au client le **texte de publication Google Business** et la photo à poster.
  8. Vider le dossier d'entrée traité.

## 9. Kit fiche Google & hors-site

Dossier `docs/fiche-google/` (exclu du déploiement comme `docs/`) :
- **`checklist.md`** : étapes cochables (~15 min) pour :
  - les catégories secondaires, prises dans la liste officielle Google et vérifiées (pistes : « Entreprise de ravalement de façades », « Peintre en bâtiment », « Entrepreneur en maçonnerie ») ;
  - la description de 750 caractères maximum ;
  - les services avec leurs descriptions ;
  - la zone desservie (20 communes maximum, triangle Valréas–Bollène–Orange + Gard rhodanien) ;
  - le lien vers le site ;
  - les horaires.
- **`publications.md`** : 4 publications prêtes, avec la photo associée.
- **`questions-reponses.md`** : 5 Q/R.
- **`avis.md`** : SMS/e-mail type de demande d'avis. Le QR code `qr-avis.png` pointe vers `https://g.page/r/CapAaNx-0yS-EB0/review`.
- **`citations.md`** : NAP de référence exact, liste d'annuaires à aligner (PagesJaunes, Mappy, etc.), avec l'écart déjà relevé : Mappy affiche « Résidence Saint-Jean ».

## 10. GEO (moteurs IA)

- `llms.txt` à la racine : activité, zone (communes), prestations, finitions, contact, liens clés.
- `robots.txt` : `Allow` explicite pour GPTBot, OAI-SearchBot, ChatGPT-User, PerplexityBot, ClaudeBot, Claude-User, Google-Extended ; ligne `Sitemap:` conservée.
- Les FAQ (communes, finitions, tarifs) commencent toutes par une réponse directe en 2–3 phrases.

## 11. Découpage en lots

Chaque lot est livrable, testable et déployable seul, dans cet ordre :

| Lot | Contenu | Dépend de |
|---|---|---|
| **A** | §6 conversion + §7 technique transverse (sauf sitemap dynamique) | — |
| **B** | §4 données & helpers + §5.1–5.3 routage, communes, réalisations + §5.6 navigation + sitemap dynamique | A |
| **C** | §5.4 finitions + §5.5 tarifs, à propos | B (helpers, chantiers par finition) |
| **D** | §8 routine `/publier-chantier` + §9 kit fiche Google | B |
| **E** | §10 GEO | B (liste des communes) |

Chaque lot fait l'objet d'un plan d'implémentation écrit juste avant son exécution.

## 12. Informations à fournir par le client

| Information | Lot | Bloquant ? |
|---|---|---|
| Commune + finition de chaque chantier existant (dont « Garcasse ») | B | Oui pour la fiche concernée |
| Fourchettes de prix au m² (ou validation de fourchettes proposées) | C | Oui pour publier `/tarifs` |
| SIRET, assureur décennale, année de création, prénom(s), 2–3 phrases de parcours | C | Oui pour publier `/a-propos` |
| URL publique de la fiche Google (pour `sameAs`) | A | Non (ajout ultérieur possible) |

## 13. Vérification

**Avant chaque déploiement** (serveur local `php -S` + script de contrôle) :
- toutes les URLs du sitemap répondent 200 ;
- slugs inconnus en 404 ;
- aucune erreur ni notice PHP ;
- `<title>` et meta description uniques ;
- aucun lien interne cassé ;
- aucun `[À CONFIRMER` dans le HTML servi ;
- `noindex` présent sur les pages non indexables, et ces pages absentes du sitemap.

**Formulaire :**
- un envoi valide redirige vers `/merci` et écrit dans le log ;
- honeypot rempli ou envoi en moins de 3 s : aucun e-mail envoyé ;
- un contact invalide affiche une erreur et conserve la saisie ;
- un HTML injecté est échappé.

**JS :** le comparateur avant/après est testé souris, tactile et clavier ; la page est lisible sans JS.

**Données structurées :** Rich Results Test et validator.schema.org sans erreur sur une page de chaque type (accueil, commune, réalisation, finition, tarifs).

**Après déploiement :**
- `curl` sur les redirections canoniques et les nouvelles routes ;
- sitemap soumis dans la Search Console (le client est guidé).

**Mesure à 3 mois** (≈ mi-janvier 2027), comparée aux captures de `insight/` :
- position moyenne et impressions sur « façadier/ravalement + commune » ;
- recherches « découverte » ;
- appels de la fiche Google ;
- demandes reçues via le formulaire (`storage/demandes.log`).

## 14. Risques

- **Délai :** effets SEO local en 2–4 mois. La fiche Google réagit plus vite.
- **Proximité Maps :** la fiche reste ancrée à Valréas. Orange et le Gard dépendront surtout du site et des chantiers publiés.
- **`mail()` OVH :** délivrabilité limitée, d'où la copie dans `storage/demandes.log`. Un SMTP authentifié reste une amélioration possible, hors périmètre.
- **Déploiement FTP et `storage/` :** vérifier que l'action FTP ne supprime pas les fichiers créés sur le serveur (exclusion explicite de `storage/**` et du log).
- **Rythme des chantiers :** la valeur des pages communes dépend de la publication régulière. La routine est conçue pour coûter ~2 min au client.
