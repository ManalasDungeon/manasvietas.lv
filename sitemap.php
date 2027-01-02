<?php
/**
 * Sivukartta: kaikki sivut ja blogin päivitykset kolmella kielellä hreflang-linkein
 * (uusi sivu → lisää listaan SIVUT). Tietokannan katko ei kaada sivukarttaa: sivut tulevat silti.
 */
require_once __DIR__ . '/includes/kanta.php';
require_once __DIR__ . '/includes/zinas.php';
const SIVUT = ['', 'vidzeme', 'karte', 'joga', 'joga-nidra', 'pranajama', 'blogi', 'celojums', 'viesu_gramata', 'raksti', 'privatums'];

/** @param callable(string): string $url */
function sivukartta_rivit(callable $url, ?string $lastmod = null): string
{
    $out = '';
    foreach (SITE_LANGS as $lang) {
        $out .= "  <url>\n    <loc>" . h($url($lang)) . "</loc>\n";
        foreach (SITE_LANGS as $l) {
            $out .= '    <xhtml:link rel="alternate" hreflang="' . $l . '" href="' . h($url($l)) . '"/>' . "\n";
        }
        $out .= ($lastmod !== null ? "    <lastmod>{$lastmod}</lastmod>\n" : '') . "  </url>\n";
    }
    return $out;
}

try {
    kanta_kayttoon();
    $zinat = db()->query(
        "SELECT id, virsraksts, izveidots FROM zinas
         WHERE publicets = 1 AND kategorija = 'zina' ORDER BY izveidots DESC, id DESC"
    )->fetchAll();
} catch (Throwable $e) {
    error_log('sitemap: ' . $e->getMessage());
    $zinat = [];
}

header('Content-Type: application/xml; charset=utf-8');
echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:xhtml="http://www.w3.org/1999/xhtml">' . "\n";
foreach (SIVUT as $sivu) {
    echo sivukartta_rivit(static fn(string $lg): string => lapa_url($sivu, $lg));
}
foreach ($zinat as $z) {
    echo sivukartta_rivit(static fn(string $lg): string => zina_url($z, $lg), substr((string) $z['izveidots'], 0, 10));
}
echo "</urlset>\n";
