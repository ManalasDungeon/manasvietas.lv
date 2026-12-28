<?php
/**
 * Tietokantakatko (siirretty manalasdungeon.lv:ltä): tietokantaa käyttävät sivut (blogi, uutissivu, matkablogi, vieraskirja) näyttävät
 * tyhjän 500-vastauksen sijaan kolmikielisen "palaa pian" -sivun, tilakoodina 503 + Retry-After.
 * Hakukone tulkitsee 503:n tilapäiseksi katkoksi (500 voi näyttää pysyvältä viaksi).
 *
 * Käyttö sivun alussa, db_config.php:n jälkeen:  katko_suoja();
 * Sivun tuloste puskuroidaan, joten kesken jäänyt HTML ei päädy kävijälle.
 * Virheen yksityiskohdat menevät vain palvelimen lokiin, eivät sivulle.
 */

const KATKO_UUDELLEEN = 300;   // Retry-After sekunteina

/** Rekisteröi poikkeuskäsittelijän tietokantavirheille ja aloittaa tulosteen puskuroinnin. */
function katko_suoja(): void
{
    $taso = ob_get_level();
    ob_start();
    set_exception_handler(static function (Throwable $e) use ($taso): void {
        if (!($e instanceof PDOException)) {
            while (ob_get_level() > $taso) { ob_end_flush(); }
            throw $e;   // muut virheet tavalliseen tapaan (loki + 500)
        }
        while (ob_get_level() > $taso) { ob_end_clean(); }
        error_log('katko: tietokanta ei vastaa, ' . ($_SERVER['REQUEST_URI'] ?? '') . ' (' . $e->getCode() . ')');
        if (!headers_sent()) {
            http_response_code(503);
            header('Retry-After: ' . KATKO_UUDELLEEN);
            header('Cache-Control: no-store');
            header('Content-Type: text/html; charset=UTF-8');
        }
        echo katko_html(katko_kieli(), katko_polku());
    });
}

/** Kieli osoitteen ?lang=-parametrista kuten sivuilla itsellään (oletus latvia). */
function katko_kieli(): string
{
    $lang = $_GET['lang'] ?? SITE_DEFAULT_LANG;
    return is_string($lang) && in_array($lang, SITE_LANGS, true) ? $lang : SITE_DEFAULT_LANG;
}

/** Pyydetyn sivun polku ilman kyselyosaa (kielivalitsimen ja "Yritä uudelleen" -linkin kohde). */
function katko_polku(): string
{
    $polku = (string) parse_url((string) ($_SERVER['REQUEST_URI'] ?? '/'), PHP_URL_PATH);
    return preg_match('#^/[A-Za-z0-9/_\-.]*$#', $polku) ? $polku : '/';
}

/** @return array<string, array<string, string>> */
function katko_tekstit(): array
{
    return [
        'lv' => ['title' => 'Mirklīti — drīz atgriezīsimies',
                 'lead'  => 'Datubāze šobrīd neatbild, tāpēc ziņas un viesu grāmata uz brīdi nav pieejamas. Pārējā vietne darbojas — mēģini vēlreiz pēc dažām minūtēm.',
                 'retry' => 'Mēģināt vēlreiz', 'home' => 'Uz sākumlapu', 'links' => 'Kamēr gaidi',
                 'vidz' => 'Piedzīvo Vidzemi', 'karte' => 'Vidzeme dzīvajā kartē', 'joga' => 'Joga'],
        'en' => ['title' => 'Back in a moment',
                 'lead'  => 'The database is not responding right now, so the news and the guestbook are briefly unavailable. The rest of the site works — please try again in a few minutes.',
                 'retry' => 'Try again', 'home' => 'To the home page', 'links' => 'While you wait',
                 'vidz' => 'Experience Vidzeme', 'karte' => 'Vidzeme on a living map', 'joga' => 'Yoga'],
        'fi' => ['title' => 'Hetki vain — palaamme pian',
                 'lead'  => 'Tietokanta ei juuri nyt vastaa, joten uutiset ja vieraskirja eivät hetkeen ole saatavilla. Muu sivusto toimii — yritä uudelleen muutaman minuutin päästä.',
                 'retry' => 'Yritä uudelleen', 'home' => 'Etusivulle', 'links' => 'Odotellessa',
                 'vidz' => 'Koe Vidzeme', 'karte' => 'Vidzeme elävällä kartalla', 'joga' => 'Jooga'],
    ];
}

/** Katkosivun HTML (404-sivun ilme: kartan sävyt ja latvju zīme). */
function katko_html(string $lang, string $polku): string
{
    require_once __DIR__ . '/zimes.php';
    $T = katko_tekstit()[$lang] ?? katko_tekstit()[SITE_DEFAULT_LANG];
    $q = $lang === SITE_DEFAULT_LANG ? '' : '?lang=' . $lang;
    $linkit = '';
    foreach (['' => 'home', 'vidzeme' => 'vidz', 'karte' => 'karte', 'joga' => 'joga'] as $sivu => $avain) {
        $linkit .= '<a href="' . h(lapa_url($sivu, $lang)) . '">' . h($T[$avain]) . '</a> ';
    }
    return '<!DOCTYPE html>
<html lang="' . h($lang) . '">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>' . h($T['title']) . ' — ' . h(SITE_NAME) . '</title>
    <link rel="icon" href="/favicon.svg" type="image/svg+xml">
    <link rel="stylesheet" href="/fonts/fonts.css">
    <link rel="stylesheet" href="/' . h(asset('pamats.css')) . '">
    <link rel="stylesheet" href="/' . h(asset('kluda.css')) . '">
</head>
<body class="kluda kluda--katko">
<main id="saturs">
    ' . zime_svg('auseklis', 'zime kluda__z') . '
    <h1>' . h($T['title']) . '</h1>
    <p>' . h($T['lead']) . '</p>
    <p><a href="' . h($polku . $q) . '">' . h($T['retry']) . '</a></p>
    <nav class="kluda__linkit" aria-label="' . h($T['links']) . '">' . $linkit . '</nav>
</main>
</body>
</html>
';
}
