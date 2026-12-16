<?php
require __DIR__ . '/assert.php';
require __DIR__ . '/../../layouts/contact-lib.php';

echo "contact-lib\n";

// contactInput : trim, champs absents ou tableaux → ''
$in = contactInput(['name' => '  Jean  ', 'contact' => ['x'], 'message' => "Bonjour\n"]);
check($in === ['name' => 'Jean', 'contact' => '', 'message' => 'Bonjour'], 'contactInput : trim et tableau → vide');
check(contactInput([]) === ['name' => '', 'contact' => '', 'message' => ''], 'contactInput : champs absents → vides');

// contactErrors
$ok = ['name' => 'Jean', 'contact' => '0601020304', 'message' => 'Devis façade'];
check(contactErrors($ok) === [], 'contactErrors : formulaire complet → aucune erreur');
check(count(contactErrors(['name' => '', 'contact' => '', 'message' => ''])) === 3, 'contactErrors : 3 champs vides → 3 erreurs');
check(count(contactErrors(['name' => str_repeat('a', 101)] + $ok)) === 1, 'contactErrors : nom > 100 caractères refusé');
check(count(contactErrors(['message' => str_repeat('a', 5001)] + $ok)) === 1, 'contactErrors : message > 5000 caractères refusé');

// contactBody : HTML échappé, retours à la ligne conservés
$body = contactBody(['name' => '<b>Jo</b>', 'contact' => 'jo@ex.fr', 'message' => "ligne 1\n<script>x</script>"]);
check(!str_contains($body, '<b>Jo</b>') && str_contains($body, '&lt;b&gt;Jo&lt;/b&gt;'), 'contactBody : nom échappé');
check(!str_contains($body, '<script>') && str_contains($body, '&lt;script&gt;'), 'contactBody : message échappé');
check(str_contains($body, 'ligne 1<br'), 'contactBody : retours à la ligne conservés');

// contactHeaders
$h = contactHeaders(['name' => 'Jean', 'contact' => 'jean@exemple.fr', 'message' => 'x']);
check(preg_match('/^From: .*<contact@nuances-facade\.fr>\r?$/m', $h) === 1, 'contactHeaders : From sur le domaine du site');
check(str_contains($h, "Reply-To: jean@exemple.fr"), 'contactHeaders : Reply-To = e-mail du client');
check(str_contains($h, 'Content-Type: text/html; charset=UTF-8'), 'contactHeaders : HTML UTF-8');
check(!str_contains(contactHeaders(['contact' => '0601020304'] + $ok), 'Reply-To'), 'contactHeaders : pas de Reply-To pour un téléphone');
$inj = contactHeaders(['name' => 'x', 'contact' => "a@b.fr\r\nBcc: spam@x.com", 'message' => 'x']);
check(!str_contains($inj, 'Bcc') && !str_contains($inj, 'Reply-To'), 'contactHeaders : injection d\'en-tête bloquée');
check(!preg_match("/(?<!\r)\n/", $h), 'contactHeaders : lignes séparées par CRLF');

// contactSubject : encodé MIME, sans retour à la ligne
$s = contactSubject(['name' => "Élodie\r\nBcc: x@y.z"] + $ok);
check(!preg_match('/[\r\n]/', $s), 'contactSubject : aucun retour à la ligne');
check(!preg_match('/[\x80-\xFF]/', $s) && str_contains($s, '=?UTF-8?'), 'contactSubject : encodé MIME (aucun octet non ASCII brut)');
check(str_contains(mb_decode_mimeheader($s), 'Élodie'), 'contactSubject : contient le nom du client');

done();
