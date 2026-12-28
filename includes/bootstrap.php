<?php
/**
 * Yhteinen kerros kaikille manāsvietās.lv:n sivuille: kieli, osoitteet, <head>-palat ja turvaotsakkeet.
 * Käyttö sivun alussa:  require_once __DIR__ . '/includes/bootstrap.php';
 *
 *   site_lang()                    kieli ?lang=-parametrista (lv oletus, en, fi)
 *   h($s)                          HTML-suojaus
 *   asset('tyyli.css')             osoite + ?v=<muokkausaika>
 *   lapa_url('joga', $lang)        kanoninen osoite kieliversiolle ('' = etusivu)
 *   head_alternates($sivu, $lang)  canonical + hreflang (lv, en, fi, x-default)
 *   head_fonts()                   omat fontit + tärkeimmän fontin esilataus
 *   kielivalitsin($sivu, $lang)    LV / EN / FI
 *
 * Verkkotunnus on IDN: manāsvietās.lv = xn--mansviets-7bbf.lv. HTML:n osoitteissa käytetään
 * punycode-muotoa; selain näyttää kävijälle ā-kirjaimet.
 */
if (defined('MV_BOOT')) { return; }
define('MV_BOOT', true);

const SITE_URL          = 'https://xn--mansviets-7bbf.lv/';
const SITE_NAME         = 'Manās vietās';
const SITE_LANGS        = ['lv', 'en', 'fi'];
const SITE_DEFAULT_LANG = 'lv';
/** Ammatillinen sivusto, jolla siirtämättömät sivut vielä ovat. */
const MD_URL            = 'https://manalasdungeon.lv/';
define('SITE_ROOT', dirname(__DIR__));
date_default_timezone_set('Europe/Riga');

function site_lang(): string
{
    $l = $_GET['lang'] ?? '';
    return (is_string($l) && in_array($l, SITE_LANGS, true)) ? $l : SITE_DEFAULT_LANG;
}

function h(?string $s): string { return htmlspecialchars((string) $s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }

function asset(string $polku): string
{
    $v = @filemtime(SITE_ROOT . '/' . ltrim($polku, '/')) ?: 1;
    return $polku . '?v=' . $v;
}

/** lapa_url('', 'en') → https://xn--mansviets-7bbf.lv/?lang=en */
function lapa_url(string $sivu, string $lang): string
{
    return SITE_URL . $sivu . ($lang === SITE_DEFAULT_LANG ? '' : '?lang=' . $lang);
}

/** Osoite manalasdungeon.lv:n sivulle samalla kielellä (siirtämättömät sivut). */
function md_url(string $sivu, string $lang): string
{
    return MD_URL . $sivu . ($lang === SITE_DEFAULT_LANG ? '' : '?lang=' . $lang);
}

/** @param string|callable(string): string $sivu sivun nimi ('' = etusivu) tai osoitefunktio kielelle */
function head_alternates(string|callable $sivu, string $lang): string
{
    $url = !is_string($sivu) ? $sivu : fn(string $l): string => lapa_url($sivu, $l);
    $r = ['<link rel="canonical" href="' . h($url($lang)) . '">'];
    foreach (SITE_LANGS as $l) {
        $r[] = '<link rel="alternate" hreflang="' . $l . '" href="' . h($url($l)) . '">';
    }
    $r[] = '<link rel="alternate" hreflang="x-default" href="' . h($url(SITE_DEFAULT_LANG)) . '">';
    return implode("\n    ", $r);
}

function head_fonts(): string
{
    return '<link rel="preload" href="fonts/young-serif-latin-400-normal.woff2" as="font" type="font/woff2" crossorigin>'
        . "\n    " . '<link rel="stylesheet" href="' . h(asset('fonts/fonts.css')) . '">';
}

/** Kuvakkeet: SVG-favicon (nasta + Auseklis), ICO vanhoille selaimille, puhelimen kuvake ja web-manifest. */
function ikonit(): string
{
    return '<link rel="icon" href="/favicon.svg" type="image/svg+xml">'
        . "\n    " . '<link rel="icon" href="/favicon.ico" sizes="16x16 32x32 48x48">'
        . "\n    " . '<link rel="apple-touch-icon" href="/apple-touch-icon.png">'
        . "\n    " . '<link rel="manifest" href="/site.webmanifest">';
}

/**
 * @param string|callable(string): string $sivu sivun nimi tai osoitefunktio kielelle
 * $muunnelma: '' = kartan päällä (etusivu), 'tumss' = valokuva- ja tummat taustat (pilleri, apaksl.css)
 */
function kielivalitsin(string|callable $sivu, string $lang, string $luokka = '', string $muunnelma = ''): string
{
    $url = !is_string($sivu) ? $sivu : fn(string $l): string => lapa_url($sivu, $l);
    $nimet = ['lv' => 'Latviešu', 'en' => 'English', 'fi' => 'Suomi'];
    $otsikko = ['lv' => 'Valoda', 'en' => 'Language', 'fi' => 'Kieli'][$lang];
    $r = '<nav class="kv' . ($muunnelma !== '' ? ' kv--' . $muunnelma : '') . ($luokka !== '' ? ' ' . $luokka : '') . '" aria-label="' . h($otsikko) . '">';
    foreach (SITE_LANGS as $l) {
        $nyt = $l === $lang ? ' aria-current="true"' : '';
        $r .= '<a href="' . h($url($l)) . '" hreflang="' . $l . '" lang="' . $l . '" title="' . h($nimet[$l]) . '"' . $nyt . '>' . strtoupper($l) . '</a>';
    }
    return $r . '</nav>';
}

/** Turvaotsakkeet PHP-sivuille. Staattisille tiedostoille samat .htaccess:ssa. */
function turvaotsakkeet(): void
{
    if (headers_sent()) { return; }
    /* style-src-attr: kartta (karte.php) ja sääkaaviot sijoittavat merkit style-attribuutin CSS-muuttujilla (--x, --y);
       <style>-elementit ja skriptit vain omista tiedostoista. img-src manalasdungeon.lv: blogikuvat (includes/kanta.php). */
    header("Content-Security-Policy: default-src 'self'; img-src 'self' data: https://manalasdungeon.lv; style-src 'self'; style-src-attr 'unsafe-inline'; script-src 'self'; font-src 'self'; "
        . "connect-src 'self'; frame-ancestors 'self'; base-uri 'self'; form-action 'self'; object-src 'none'; upgrade-insecure-requests");
}
turvaotsakkeet();
