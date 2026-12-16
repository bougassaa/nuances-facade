<?php
// Démarre le serveur de dev (avec un NF_DATA_DIR optionnel) et fournit get().
function nf_start_server(int $port, ?string $dataDir = null, array $phpArgs = [])
{
    $root = realpath(__DIR__ . '/../..');
    $env = getenv();
    if ($dataDir !== null) {
        $env['NF_DATA_DIR'] = $dataDir;
    } else {
        unset($env['NF_DATA_DIR']);
    }
    $proc = proc_open(['php', ...$phpArgs, '-S', "127.0.0.1:$port", 'tools/dev-router.php'],
        [0 => ['pipe', 'r'], 1 => ['file', '/dev/null', 'w'], 2 => ['file', '/dev/null', 'w']], $pipes, $root, $env);
    usleep(700000);
    register_shutdown_function(static function () use ($proc) { proc_terminate($proc); });
    $GLOBALS['__nf_port'] = $port;
    return $proc;
}

function get(string $path): array
{
    $ch = curl_init('http://127.0.0.1:' . $GLOBALS['__nf_port'] . $path);
    curl_setopt_array($ch, [CURLOPT_RETURNTRANSFER => true, CURLOPT_FOLLOWLOCATION => false, CURLOPT_HEADER => true, CURLOPT_TIMEOUT => 10]);
    $raw = (string) curl_exec($ch);
    $status = (int) curl_getinfo($ch, CURLINFO_RESPONSE_CODE);
    $hsize = (int) curl_getinfo($ch, CURLINFO_HEADER_SIZE);
    curl_close($ch);
    $headers = substr($raw, 0, $hsize);
    preg_match('/^Location:\s*(\S+)/mi', $headers, $loc);
    return ['status' => $status, 'body' => substr($raw, $hsize), 'headers' => $headers, 'location' => $loc[1] ?? null];
}

/** Contenu HTML de l'élément d'id $id (approximation : jusqu'à la balise </section> suivante). */
function sectionById(string $html, string $id): string
{
    return preg_match('#id="' . preg_quote($id, '#') . '".*?</section>#s', $html, $m) ? $m[0] : '';
}
