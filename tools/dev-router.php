<?php
/**
 * Routeur de développement pour `php -S 127.0.0.1:8099 tools/dev-router.php` (lancé depuis la racine).
 * Reproduit les règles utiles du .htaccess : /prestation/{x}, /sitemap.xml, URL propres → .php.
 */
$root = dirname(__DIR__);
chdir($root);
$path = rawurldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?? '/');

if (preg_match('#^/prestation/([A-Za-z0-9-]+)/?$#', $path, $m)) {
    $_GET['route'] = $_REQUEST['route'] = $m[1];
    require $root . '/routerCities.php';
    return true;
}
if ($path === '/sitemap.xml') {
    require $root . '/sitemap.php';
    return true;
}
if ($path === '/') {
    require $root . '/index.php';
    return true;
}
if (is_file($root . $path)) {
    if (str_ends_with($path, '.php')) {
        require $root . $path;
        return true;
    }
    return false; // fichier statique servi par php -S
}
$php = $root . rtrim($path, '/') . '.php';
if (is_file($php)) {
    require $php;
    return true;
}
http_response_code(404);
echo 'Not found (dev-router)';
return true;
