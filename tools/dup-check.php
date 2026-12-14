<?php
// Contrôle de duplication entre pages communes (spec §7). Usage : php tools/dup-check.php
$root = dirname(__DIR__);
require $root . '/layouts/communes-lib.php';
require __DIR__ . '/check-lib.php';
$dups = duplicatePairs(loadCommunes(), 0.30);
foreach ($dups as $d) {
    echo "  ✗ $d\n";
}
echo count($dups) === 0 ? "Aucune duplication au-dessus de 30 %.\n" : count($dups) . " paire(s) trop proches.\n";
exit(count($dups) === 0 ? 0 : 1);
