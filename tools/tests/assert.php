<?php
// Mini harnais d'assertions pour les tests CLI (pas de Composer).
$GLOBALS['__nf_fail'] = 0;
$GLOBALS['__nf_pass'] = 0;

function check(bool $cond, string $label): void
{
    if ($cond) {
        $GLOBALS['__nf_pass']++;
        echo "  ✓ $label\n";
    } else {
        $GLOBALS['__nf_fail']++;
        echo "  ✗ $label\n";
    }
}

function done(): never
{
    $p = $GLOBALS['__nf_pass'];
    $f = $GLOBALS['__nf_fail'];
    echo "\n$p passé(s), $f échec(s)\n";
    exit($f > 0 ? 1 : 0);
}
