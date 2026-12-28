<?php
/**
 * Testipalvelimen reititin (php -S ei lue .htaccessia):
 *   php -S 127.0.0.1:8125 -t . tests/router.php
 * sitemap.xml → sitemap.php, tuntemattomat polut → 404.php, includes/ → 403.
 */
$polku = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/';
$juuri = dirname(__DIR__);
if (str_starts_with($polku, '/includes/') || str_starts_with($polku, '/tests/') || str_starts_with($polku, '/.')) {
    http_response_code(403);
    return true;
}
if ($polku === '/sitemap.xml') { require $juuri . '/sitemap.php'; return true; }
if ($polku === '/') { require $juuri . '/index.php'; return true; }
const SIISTIT = ['joga', 'pranajama', 'vidzeme', 'karte'];   // sama lista kuin .htaccessissa
if (in_array(ltrim($polku, '/'), SIISTIT, true)) { require $juuri . $polku . '.php'; return true; }
$tiedosto = $juuri . $polku;
if (is_file($tiedosto)) {
    if (str_ends_with($polku, '.php')) { require $tiedosto; return true; }
    return false;   // staattinen tiedosto: php -S palvelee sen itse
}
require $juuri . '/404.php';
return true;
