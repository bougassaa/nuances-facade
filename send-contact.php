<?php

session_start();
require __DIR__ . '/layouts/contact-lib.php';

$back = static function (string $error, array $in): never {
    $_SESSION['contact_error'] = $error;
    $_SESSION['contact_old'] = $in;
    header('Location: /contact#formulaire', true, 303);
    exit;
};

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    header('Location: /contact', true, 303);
    exit;
}

$in = contactInput($_POST);
$errors = contactErrors($in);
if ($errors) {
    $back(implode(' ', $errors), $in);
}

$sent = mail(NF_CONTACT_TO, contactSubject($in), contactBody($in), contactHeaders($in));
if (!$sent) {
    error_log('[contact] mail() a échoué pour un message du formulaire');
    $back("Désolé, votre message n'a pas pu être envoyé. Réessayez ou appelez-nous directement au 06 51 38 81 81.", $in);
}

$_SESSION['message_sent'] = true;
header('Location: /', true, 303);
