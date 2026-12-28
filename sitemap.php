<?php
/** Sivukartta: kaikki sivut kolmella kielellä hreflang-linkein (uusi sivu → lisää listaan SIVUT). */
require_once __DIR__ . '/includes/bootstrap.php';
const SIVUT = ['', 'vidzeme', 'karte', 'joga', 'pranajama'];
header('Content-Type: application/xml; charset=utf-8');
echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:xhtml="http://www.w3.org/1999/xhtml">' . "\n";
foreach (SIVUT as $sivu) {
    foreach (SITE_LANGS as $lang) {
        echo "  <url>\n    <loc>" . h(lapa_url($sivu, $lang)) . "</loc>\n";
        foreach (SITE_LANGS as $l) {
            echo '    <xhtml:link rel="alternate" hreflang="' . $l . '" href="' . h(lapa_url($sivu, $l)) . '"/>' . "\n";
        }
        echo "  </url>\n";
    }
}
echo "</urlset>\n";
