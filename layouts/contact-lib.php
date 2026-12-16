<?php
/**
 * Formulaire de contact : fonctions pures (lecture, validation, construction de l'e-mail).
 * L'envoi lui-même (mail()) et les redirections sont dans send-contact.php.
 */

const NF_CONTACT_TO = 'contact@nuances-facade.fr';
const NF_CONTACT_LIMITS = ['name' => 100, 'contact' => 150, 'message' => 5000];

/** Les 3 champs du formulaire, nettoyés (trim) ; absent ou non textuel → ''. */
function contactInput(array $src): array
{
    $in = [];
    foreach (array_keys(NF_CONTACT_LIMITS) as $k) {
        $in[$k] = isset($src[$k]) && is_string($src[$k]) ? trim($src[$k]) : '';
    }
    return $in;
}

/** Messages d'erreur à afficher au visiteur ; tableau vide si le formulaire est valide. */
function contactErrors(array $in): array
{
    $labels = ['name' => 'votre nom', 'contact' => 'votre e-mail ou téléphone', 'message' => 'votre message'];
    $errors = [];
    foreach (NF_CONTACT_LIMITS as $k => $max) {
        $v = $in[$k] ?? '';
        if ($v === '') {
            $errors[] = 'Merci d\'indiquer ' . $labels[$k] . '.';
        } elseif (mb_strlen($v) > $max) {
            $errors[] = ucfirst($labels[$k]) . " est trop long ($max caractères maximum).";
        }
    }
    return $errors;
}

/** Corps HTML de l'e-mail, toutes les saisies échappées. */
function contactBody(array $in): string
{
    $e = static fn(string $s): string => htmlspecialchars($s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    return "<html><body>\r\n"
        . '<p>Le nom : <strong>' . $e($in['name']) . "</strong></p>\r\n"
        . '<p>Le contact : <strong>' . $e($in['contact']) . "</strong></p>\r\n"
        . '<p>Le message :</p><p><strong>' . nl2br($e($in['message'])) . "</strong></p>\r\n"
        . "</body></html>\r\n";
}

/** En-têtes : expéditeur sur le domaine du site, Reply-To vers le client s'il a donné un e-mail valide. */
function contactHeaders(array $in): string
{
    $h = [
        'MIME-Version: 1.0',
        'Content-Type: text/html; charset=UTF-8',
        'From: ' . mb_encode_mimeheader('Site Nuances Façade', 'UTF-8') . ' <' . NF_CONTACT_TO . '>',
    ];
    $contact = $in['contact'] ?? '';
    if (!preg_match('/[\r\n]/', $contact) && filter_var($contact, FILTER_VALIDATE_EMAIL)) {
        $h[] = 'Reply-To: ' . $contact;
    }
    return implode("\r\n", $h);
}

/** Objet encodé MIME, sans caractère de contrôle (pas d'injection d'en-tête). */
function contactSubject(array $in): string
{
    $name = trim(preg_replace('/[\x00-\x1F\x7F]+/u', ' ', $in['name'] ?? ''));
    return mb_encode_mimeheader('Nouveau message de client : ' . $name, 'UTF-8', 'B', "\r\n");
}
