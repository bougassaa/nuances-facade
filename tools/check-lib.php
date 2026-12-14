<?php
/**
 * Règles bloquantes de la spec §8 (contenu des pages communes).
 * Non déployé (tools/** exclu du FTP).
 */

const NF_PLACEHOLDERS = ['/À CONFIRMER/iu', '/\bTODO\b/i', '/\blorem\b/i', '/XXX/'];
const NF_ALLOWED_TAGS = ['p', 'ul', 'li', 'strong', 'em', 'a'];
const NF_DEPS = ['84', '26', '30', '07'];

/** @return string[] erreurs lisibles "{slug}: {problème}" */
function validatePages(array $pages, array $chantiers, string $rootDir): array
{
    $errors = [];
    $metas = [];
    $titles = [];

    foreach ($pages as $slug => $e) {
        $err = static function (string $msg) use (&$errors, $slug) {
            $errors[] = "$slug: $msg";
        };

        foreach (['type', 'nom', 'dep', 'lat', 'lng', 'meta_description', 'intro', 'sections', 'maj'] as $f) {
            if (!isset($e[$f]) || $e[$f] === '' || $e[$f] === []) {
                $err("champ obligatoire manquant : $f");
            }
        }
        $type = $e['type'] ?? '';
        if (!in_array($type, ['commune', 'departement'], true)) {
            $err("type invalide : $type");
        }
        if (!in_array($e['dep'] ?? '', NF_DEPS, true)) {
            $err('dep inconnu : ' . ($e['dep'] ?? ''));
        }
        if ($type === 'commune' && empty($e['cp'])) {
            $err('cp manquant');
        }
        if ($type === 'departement' && empty($e['autres_communes'])) {
            $err('autres_communes manquant');
        }
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', (string) ($e['maj'] ?? ''))) {
            $err('maj doit être au format YYYY-MM-DD');
        }

        // meta_description : longueur et unicité
        $meta = (string) ($e['meta_description'] ?? '');
        $len = mb_strlen($meta);
        if ($len < 120 || $len > 165) {
            $err("meta_description de $len caractères (attendu 120 à 165)");
        }
        if ($meta !== '' && isset($metas[$meta])) {
            $err("meta_description en double avec {$metas[$meta]}");
        }
        $metas[$meta] ??= $slug;

        // titre unique
        if (isset($e['nom'], $e['dep'])) {
            $title = pageTitle($e);
            if (isset($titles[$title])) {
                $err("titre en double avec {$titles[$title]}");
            }
            $titles[$title] ??= $slug;
        }

        // sections
        $sections = $e['sections'] ?? [];
        if (count($sections) < 2) {
            $err('au moins 2 sections attendues (' . count($sections) . ')');
        }
        foreach ($sections as $i => $s) {
            if (empty($s['titre']) || empty($s['html'])) {
                $err("section $i : titre ou html manquant");
            }
            $sources = $s['sources'] ?? [];
            if (count($sources) < 1) {
                $err("section $i : aucune source");
            }
            foreach ($sources as $src) {
                if (empty($src['titre']) || !preg_match('#^https?://#', (string) ($src['url'] ?? ''))) {
                    $err("section $i : source invalide (titre + URL http(s) attendus)");
                }
            }
            if (preg_match_all('#</?\s*([a-z0-9]+)#i', (string) ($s['html'] ?? ''), $m)) {
                foreach (array_unique(array_map('strtolower', $m[1])) as $tag) {
                    if (!in_array($tag, NF_ALLOWED_TAGS, true)) {
                        $err("section $i : balise interdite <$tag>");
                    }
                }
            }
        }

        // longueur
        $words = wordCount($e);
        if ($words < 350) {
            $err("$words mots (minimum 350)");
        }

        // placeholders dans tous les textes
        array_walk_recursive($e, static function ($v) use ($err) {
            if (!is_string($v)) {
                return;
            }
            foreach (NF_PLACEHOLDERS as $re) {
                if (preg_match($re, $v)) {
                    $err('placeholder interdit trouvé : ' . mb_substr($v, 0, 60));
                    return;
                }
            }
        });

        // image facultative
        if (isset($e['image'])) {
            $img = $e['image'];
            foreach (['fichier', 'alt', 'legende', 'auteur', 'licence', 'licence_url', 'source_url'] as $f) {
                if (empty($img[$f])) {
                    $err("image : $f manquant");
                }
            }
            if (!empty($img['fichier'])) {
                $jpg = $rootDir . $img['fichier'];
                $webp = preg_replace('/\.(jpe?g|png)$/i', '.webp', $jpg);
                if (!is_file($jpg)) {
                    $err("image : fichier introuvable {$img['fichier']}");
                }
                if (!is_file($webp)) {
                    $err("image : .webp introuvable pour {$img['fichier']}");
                }
            }
        }
    }

    foreach ($chantiers as $id => $c) {
        foreach (['commune', 'lat', 'lng', 'avant', 'apres', 'alt_avant', 'alt_apres', 'libelle'] as $f) {
            if (!isset($c[$f]) || $c[$f] === '') {
                $errors[] = "chantier $id: champ manquant $f";
            }
        }
        foreach (['avant', 'apres'] as $f) {
            if (!empty($c[$f]) && !is_file($rootDir . $c[$f])) {
                $errors[] = "chantier $id: image introuvable {$c[$f]}";
            }
        }
    }

    return $errors;
}
