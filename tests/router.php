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
const SIISTIT = ['joga', 'pranajama', 'vidzeme', 'karte', 'blogi', 'celojums', 'viesu_gramata', 'rss'];   // sama lista kuin .htaccessissa
if (in_array(ltrim($polku, '/'), SIISTIT, true)) { require $juuri . $polku . '.php'; return true; }
if (preg_match('#^/blogi/([0-9]+)(-[a-z0-9-]*)?/?$#', $polku, $m)) { $_GET['id'] = $m[1]; require $juuri . '/zina.php'; return true; }
/* Blogikuvat: tuotannossa manalasdungeon.lv:ltä, testeissä (MV_KUVAT_URL=/blogi_kuvat/) testikopion md-kansiosta */
if (preg_match('#^/blogi_kuvat/([A-Za-z0-9_\-.]+)$#', $polku, $m) && !str_contains($m[1], '..')) {
    $f = (getenv('MV_MD_JUURI') ?: $juuri . '/tests/fixtures/md') . '/blogi_kuvat/' . $m[1];
    if (is_file($f)) {
        header('Content-Type: ' . (mime_content_type($f) ?: 'application/octet-stream'));
        readfile($f);
        return true;
    }
}
$tiedosto = $juuri . $polku;
if (is_file($tiedosto)) {
    if (str_ends_with($polku, '.php')) { require $tiedosto; return true; }
    return false;   // staattinen tiedosto: php -S palvelee sen itse
}
require $juuri . '/404.php';
return true;
