<?php
/**
 * manalasdungeon.lv:n verkkojuuri samalla palvelintilillä. Sieltä luetaan säädata (vitrupe/data/*.json, jonka
 * manalasdungeon.lv:n scripts/laika_dati.py kirjoittaa cronilla), tietokanta-asetukset ja blogikuvat.
 * Testeissä MV_MD_JUURI tai tests/fixtures/md. Oma tiedosto, koska Vitrupen sivut (oma lang.php, omat
 * apufunktiot) eivät lataa bootstrap.php:tä.
 */
if (!function_exists('md_juuri')) {
    function md_juuri(): string
    {
        $env = getenv('MV_MD_JUURI');
        if (is_string($env) && $env !== '') { return rtrim($env, '/'); }
        return is_dir('/home3/manalasd/public_html') ? '/home3/manalasd/public_html' : dirname(__DIR__) . '/tests/fixtures/md';
    }
}
