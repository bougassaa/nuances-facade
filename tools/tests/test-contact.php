<?php
require __DIR__ . '/assert.php';
require __DIR__ . '/http.php';

echo "formulaire de contact (bout en bout)\n";

/** Requête avec cookie de session conservé dans $jar. */
function req(int $port, string $method, string $path, string $jar, array $data = []): array
{
    $ch = curl_init("http://127.0.0.1:$port$path");
    $opts = [CURLOPT_RETURNTRANSFER => true, CURLOPT_HEADER => true, CURLOPT_FOLLOWLOCATION => false, CURLOPT_TIMEOUT => 10,
        CURLOPT_COOKIEJAR => $jar, CURLOPT_COOKIEFILE => $jar];
    if ($method === 'POST') {
        $opts[CURLOPT_POST] = true;
        $opts[CURLOPT_POSTFIELDS] = http_build_query($data);
    }
    curl_setopt_array($ch, $opts);
    $raw = (string) curl_exec($ch);
    $hsize = (int) curl_getinfo($ch, CURLINFO_HEADER_SIZE);
    $status = (int) curl_getinfo($ch, CURLINFO_RESPONSE_CODE);
    curl_close($ch);
    preg_match('/^Location:\s*(\S+)/mi', substr($raw, 0, $hsize), $loc);
    return ['status' => $status, 'location' => $loc[1] ?? null, 'body' => substr($raw, $hsize)];
}

$tmp = sys_get_temp_dir() . '/nf-contact-' . getmypid();
@mkdir($tmp);
$mailFile = "$tmp/mail.txt";
$jar = "$tmp/jar.txt";
$valid = ['name' => 'Jean <b>Test</b>', 'contact' => 'jean@exemple.fr', 'message' => "Devis façade\nmaison 120 m²"];

// Serveur dont l'envoi d'e-mail réussit (le mail est écrit dans $mailFile)
nf_start_server(8094, null, ['-d', 'sendmail_path=cat >> ' . escapeshellarg($mailFile)]);
$c = req(8094, 'GET', '/contact', $jar);
check(preg_match('#<form[^>]*action="/send-contact\.php"[^>]*method="post"#i', $c['body']) === 1, 'contact : formulaire en POST');

$r = req(8094, 'GET', '/send-contact.php?' . http_build_query($valid), $jar);
check($r['status'] === 303 && $r['location'] === '/contact', 'GET direct → 303 vers /contact');
check(!is_file($mailFile), 'GET direct → aucun e-mail envoyé');

$r = req(8094, 'POST', '/send-contact.php', $jar, ['name' => '', 'contact' => '', 'message' => '']);
check($r['status'] === 303 && $r['location'] === '/contact#formulaire', 'champs vides → retour au formulaire');
check(!is_file($mailFile), 'champs vides → aucun e-mail envoyé');
$c = req(8094, 'GET', '/contact', $jar);
check(str_contains($c['body'], 'alert-danger'), 'champs vides → message d\'erreur affiché');

$r = req(8094, 'POST', '/send-contact.php', $jar, $valid);
check($r['status'] === 303 && $r['location'] === '/', 'envoi réussi → 303 vers l\'accueil');
$mail = is_file($mailFile) ? file_get_contents($mailFile) : '';
check(str_contains($mail, 'To: contact@nuances-facade.fr'), 'e-mail adressé à contact@nuances-facade.fr');
check(preg_match('/^From: .*<contact@nuances-facade\.fr>/m', $mail) === 1, 'e-mail : expéditeur sur le domaine');
check(str_contains($mail, 'Reply-To: jean@exemple.fr'), 'e-mail : Reply-To du client');
check(str_contains($mail, 'Jean &lt;b&gt;Test&lt;/b&gt;'), 'e-mail : contenu échappé');
$h = req(8094, 'GET', '/', $jar);
check(str_contains($h['body'], 'Votre message a bien été envoyé'), 'envoi réussi → confirmation affichée');
$h = req(8094, 'GET', '/', $jar);
check(!str_contains($h['body'], 'Votre message a bien été envoyé'), 'confirmation affichée une seule fois');

// Serveur dont l'envoi d'e-mail échoue
nf_start_server(8093, null, ['-d', 'sendmail_path=/usr/bin/false']);
@unlink($jar);
$r = req(8093, 'POST', '/send-contact.php', $jar, $valid);
check($r['status'] === 303 && $r['location'] === '/contact#formulaire', 'échec d\'envoi → retour au formulaire');
$c = req(8093, 'GET', '/contact', $jar);
check(str_contains($c['body'], 'alert-danger') && str_contains($c['body'], '06 51 38 81 81'), 'échec d\'envoi → erreur avec le numéro de téléphone');
check(!str_contains($c['body'], 'Votre message a bien été envoyé'), 'échec d\'envoi → pas de faux succès');
check(str_contains($c['body'], 'value="Jean &lt;b&gt;Test&lt;/b&gt;"'), 'échec d\'envoi → nom conservé (échappé)');
check(str_contains($c['body'], "Devis façade\nmaison 120 m²</textarea>"), 'échec d\'envoi → message conservé');
$c = req(8093, 'GET', '/contact', $jar);
check(!str_contains($c['body'], 'alert-danger') && !str_contains($c['body'], 'value="Jean'), 'erreur et champs effacés au rechargement suivant');

array_map('unlink', glob("$tmp/*"));
rmdir($tmp);
done();
