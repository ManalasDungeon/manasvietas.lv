<?php
/**
 * Tietokantaa käyttävien sivujen yhteiset osat (blogi, uutissivu, matkablogi, vieraskirja, RSS, sivukartta).
 *
 * Tietokanta, blogikuvat ja ylläpito (blogi_admin.php, viesu_admin.php, passkey) jäävät manalasdungeon.lv:lle:
 * tämä sivusto lukee saman palvelintilin manalasdungeon.lv:n verkkojuuresta (md_juuri()) tietokanta-asetukset
 * (db_config.php) ja ilmoitusten vastaanottajan (mail_config.php). Kumpaakaan ei ole tässä repossa.
 */
require_once __DIR__ . '/apaksl.php';
require_once __DIR__ . '/ip.php';
require_once __DIR__ . '/katko.php';

/** Lataa manalasdungeon.lv:n tietokanta-asetukset: määrittelee db(): PDO. */
function kanta_kayttoon(): void
{
    require_once md_juuri() . '/db_config.php';
}

/** Blogikuvien kansio palvelimella (manalasdungeon.lv/blogi_kuvat), kauttaviiva lopussa. */
function blogikuvat_kansio(): string
{
    return md_juuri() . '/blogi_kuvat/';
}

/** Blogikuvien osoite selaimelle. Testeissä MV_KUVAT_URL (testipalvelin jakaa kuvat itse, ei oikeaa sivustoa). */
function blogikuvat_url(): string
{
    $env = getenv('MV_KUVAT_URL');
    return is_string($env) && $env !== '' ? $env : MD_URL . 'blogi_kuvat/';
}

/** Ylläpitäjän sähköposti manalasdungeon.lv:n mail_config.php:stä ('' jos ei asetettu). */
function admin_mail(): string
{
    static $to = null;
    if ($to === null) {
        $file = md_juuri() . '/mail_config.php';
        $cfg  = is_file($file) ? (require $file) : [];
        $to   = (is_array($cfg) && filter_var($cfg['to'] ?? '', FILTER_VALIDATE_EMAIL)) ? (string) $cfg['to'] : '';
    }
    return $to;
}

/** Istunto (vieraskirjan CSRF-tunnus): HttpOnly, SameSite=Lax, Secure https:llä. */
function start_session(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }
    $https = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
    session_set_cookie_params(['lifetime' => 0, 'path' => '/', 'secure' => $https,
                               'httponly' => true, 'samesite' => 'Lax']);
    session_start();
}

/** Lyhyt nimi h():lle (siirrettyjen sivujen koodi käyttää molempia). */
function e(?string $s): string { return h($s); }
