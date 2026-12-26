<?php
require __DIR__ . '/assert.php';
require __DIR__ . '/http.php';

echo "suivi Google Ads et consentement\n";
nf_start_server(8092, null, ['-d', 'sendmail_path=cat > /dev/null']);

foreach (['/', '/contact', '/prestations', '/rgpd', '/prestation/ravalement-facade-orange'] as $p) {
    $b = get($p)['body'];
    check(!str_contains($b, 'AW-954007139'), "$p : ancien tag retiré");
    check(!str_contains($b, 'googletagmanager.com'), "$p : rien de Google chargé avant le consentement");
    check(substr_count($b, 'src="/js/suivi.js') === 1, "$p : suivi.js chargé une fois");
    check(preg_match('#<div[^>]*id="bandeau-cookies"[^>]*hidden#', $b) === 1, "$p : bandeau présent, masqué par défaut");
    check(str_contains($b, 'data-consentement="oui"') && str_contains($b, 'data-consentement="non"'), "$p : accepter et refuser");
    check(str_contains($b, 'id="gerer-cookies"'), "$p : lien pour changer d'avis");
    check(!str_contains($b, 'data-conversion='), "$p : pas de conversion sur une simple visite");
}

$ch = curl_init('http://127.0.0.1:8092/send-contact.php');
curl_setopt_array($ch, [CURLOPT_RETURNTRANSFER => true, CURLOPT_COOKIEFILE => '', CURLOPT_POST => true,
    CURLOPT_POSTFIELDS => ['name' => 'Test', 'contact' => '0600000000', 'message' => 'Test'], CURLOPT_FOLLOWLOCATION => true]);
check(str_contains((string) curl_exec($ch), 'data-conversion="formulaire"'), 'formulaire envoyé → conversion signalée');
curl_setopt_array($ch, [CURLOPT_HTTPGET => true, CURLOPT_URL => 'http://127.0.0.1:8092/']);
check(!str_contains((string) curl_exec($ch), 'data-conversion='), 'conversion signalée une seule fois');
curl_close($ch);

$js = file_get_contents(__DIR__ . '/../../js/suivi.js');
foreach (['AW-18658311987', '3UqvCOS7v9UdELP-_MBF', 'vVA4CJnQv9UdELP-_MBF'] as $id) {
    check(str_contains($js, $id), "suivi.js : $id");
}
done();
