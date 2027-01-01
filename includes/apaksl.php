<?php
/**
 * Alasivujen yhteiset osat (manalasdungeon.lv:ltä siirretyt sivut: Joga, Prānājāma, Vidzeme, kartta, blogi, vieraskirja).
 * Sivut säilyttävät oman ilmeensä; tämä tiedosto antaa niille manāsvietās.lv:n osoitteet, paluulinkin,
 * alatunnisteen ja metatiedot. Tyylit: apaksl.css.
 */
require_once __DIR__ . '/bootstrap.php';

/** Raakatiedostot GitHubista jakokuviksi (LinkedIn hakee kuvat luotettavimmin sieltä). */
const JK_ULKOINEN = 'https://raw.githubusercontent.com/ManalasDungeon/manasvietas.lv/main/';

/**
 * Sivun osoite kävijän kielellä: tämän sivuston sivu, jos se on täällä (sivu.php), muuten manalasdungeon.lv:n sivu.
 * Nimi säilytetty siirrettyjen sivujen koodia varten.
 */
function page_url(string $sivu, string $lang): string
{
    $sivu = (string) preg_replace('/\.php$/', '', $sivu);
    return ($sivu === '' || is_file(SITE_ROOT . '/' . $sivu . '.php')) ? lapa_url($sivu, $lang) : md_url($sivu, $lang);
}

require_once __DIR__ . '/md_juuri.php';   // md_juuri(): manalasdungeon.lv:n verkkojuuri (säädata, tietokanta-asetukset)

/** Jakokuvan metatiedot (kuva repossa → GitHubin kautta). */
function jakokuva_tagit(string $polku, string $alt, int $w = 1200, int $h = 630): string
{
    $u = h(jakokuva_ulkoinen($polku));
    return '<meta property="og:image" content="' . $u . '">' . "\n    "
         . '<meta property="og:image:width" content="' . $w . '">' . "\n    " . '<meta property="og:image:height" content="' . $h . '">' . "\n    "
         . '<meta property="og:image:alt" content="' . h($alt) . '">' . "\n    " . '<meta name="twitter:card" content="summary_large_image">';
}

/** Jakokuva: GitHubin kautta, jos tiedosto on repossa, muuten sivuston omasta osoitteesta. */
function jakokuva_ulkoinen(string $polku): string
{
    return is_file(SITE_ROOT . '/' . $polku) ? JK_ULKOINEN . $polku : SITE_URL . $polku;
}

/** Etusivulle vievän linkin teksti: lyhyt (yläkulma) tai pitkä (sivun loppu). */
function koti_teksti(string $lang, bool $pitka = false): string
{
    if (!$pitka) { return SITE_NAME; }
    return ['lv' => 'Atpakaļ uz sākumlapu', 'en' => 'Back to the home page', 'fi' => 'Takaisin etusivulle'][$lang] ?? SITE_NAME;
}

function ohituslinkki(string $lang): string
{
    $t = ['lv' => 'Pāriet uz saturu', 'en' => 'Skip to content', 'fi' => 'Siirry sisältöön'][$lang] ?? 'Pāriet uz saturu';
    return '<a class="ohitus" href="#sisalto">' . h($t) . '</a>';
}

/** Selaimen yläpalkin väri. */
function teemavari(string $vari = '#2a1a16'): string
{
    return '<meta name="theme-color" content="' . h($vari) . '">';
}

/** Paluulinkki pillerinä omassa nav-maamerkissään (display: contents). */
function takaisin_linkki(string $url, string $teksti, string $muunnelma = 'tumss', string $luokka = '', bool $nav = true): string
{
    $a = '<a class="paluu paluu--tumss' . ($luokka !== '' ? ' ' . h($luokka) : '') . '" href="' . h($url) . '">'
       . '<span class="paluu__nuoli" aria-hidden="true">&larr;</span> ' . h($teksti) . '</a>';
    return $nav ? '<nav class="paluu-nav" aria-label="' . h($teksti) . '">' . $a . '</nav>' : $a;
}

/**
 * Alatunniste: sivun oma sisältö ja tekijänrivi (pieni Saule-merkki, nimi = etusivulinkki, työsivusto).
 * @param list<array{0: string, 1: string}> $lisa tekijänrivin loppuun lisälinkit [osoite, teksti], esim. RSS
 */
function alatunniste(string $lang, string $muunnelma = 'tumss', string $luokka = '', string $sisalto = '', array $lisa = []): string
{
    require_once __DIR__ . '/zimes.php';
    $vuosi = (int) date('Y');
    $tyo = ['lv' => 'Darbs un portfolio', 'en' => 'Work and portfolio', 'fi' => 'Työ ja portfolio'][$lang] ?? '';
    $pr  = ['lv' => 'Privātums', 'en' => 'Privacy', 'fi' => 'Tietosuoja'][$lang] ?? '';
    $rk  = ['lv' => 'Raksti man', 'en' => 'Write to me', 'fi' => 'Kirjoita minulle'][$lang] ?? '';
    /* Raksti man -linkki kertoo lähtösivun (?no=…): kutsuvan sivun tiedostonimi, uutiselle myös id */
    $kutsuja = basename((string) (debug_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS, 1)[0]['file'] ?? ''), '.php');
    $no = $kutsuja === 'zina' && ctype_digit((string) ($_GET['id'] ?? '')) ? 'zina-' . $_GET['id'] : $kutsuja;
    $rivi = zime_svg('saule', 'mvf__z') . '&copy; 2026' . ($vuosi > 2026 ? '–' . $vuosi : '')
          . ' Marko Nakari · <a href="' . h(lapa_url('', $lang)) . '">' . h(SITE_NAME) . '</a>'
          . ' · ' . h($tyo) . ': <a href="' . h(md_url('', $lang)) . '">manalasdungeon.lv</a>'
          . ' · <a href="' . h(raksti_url($lang, $no)) . '">' . h($rk) . '</a>'
          . ' · <a href="' . h(lapa_url('privatums', $lang)) . '">' . h($pr) . '</a>';
    foreach ($lisa as [$u, $t]) {
        $rivi .= ' · <a href="' . h($u) . '">' . h($t) . '</a>';
    }
    return '<footer class="mvf mvf--tumss' . ($luokka !== '' ? ' ' . h($luokka) : '') . '">'
         . $sisalto . '<p class="mvf__copy">' . $rivi . '</p></footer>';
}

/** Raksti man -sivun osoite lähtösivun tunnisteella (includes/vestules.php VESTULES_LAPAS; tuntematon jätetään pois). */
function raksti_url(string $lang, string $no = ''): string
{
    $url = lapa_url('raksti', $lang);
    if ($no === '' || !preg_match('/^[a-z_]{2,20}(-[0-9]{1,7})?$/', $no)) {
        return $url;
    }
    return $url . (str_contains($url, '?') ? '&' : '?') . 'no=' . rawurlencode($no);
}

/**
 * Rakenteinen data: sivu + murupolku (Manās vietās → väliportaat → sivu) + sivusto.
 * @param list<array{0: string, 1: string}> $polku väliportaat [nimi, osoite]
 * @param array<string, mixed> $lisat
 */
function sivu_ld(string $tyyppi, string $nimi, string $kuvaus, string $url, string $lang, array $polku = [], array $lisat = []): string
{
    $portaat = array_merge([[SITE_NAME, lapa_url('', $lang)]], $polku, [[$nimi, $url]]);
    $lista = [];
    foreach ($portaat as $i => [$n, $u]) {
        $lista[] = ['@type' => 'ListItem', 'position' => $i + 1, 'name' => $n, 'item' => $u];
    }
    $data = ['@context' => 'https://schema.org', '@graph' => [
        array_merge(['@type' => $tyyppi, '@id' => $url . '#sivu', 'url' => $url, 'name' => $nimi, 'description' => $kuvaus,
                     'inLanguage' => $lang, 'isPartOf' => ['@id' => SITE_URL . '#sivusto'],
                     'author' => ['@type' => 'Person', 'name' => 'Marko Nakari', 'url' => MD_URL]], $lisat),
        ['@type' => 'BreadcrumbList', 'itemListElement' => $lista],
        ['@type' => 'WebSite', '@id' => SITE_URL . '#sivusto', 'url' => SITE_URL, 'name' => SITE_NAME],
    ]];
    return '<script type="application/ld+json">' . json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) . '</script>';
}

/**
 * Etusivun rakenteinen data: sivusto (#sivusto, johon alasivut viittaavat) ja tekijä.
 * sameAs yhdistää sivuston tekijän muihin julkisiin profiileihin.
 */
function sakums_ld(string $kuvaus, string $lang): string
{
    $tekija = ['@type' => 'Person', '@id' => SITE_URL . '#mana', 'name' => 'Marko Nakari', 'alternateName' => 'Mana',
               'url' => SITE_URL, 'sameAs' => [MD_URL, 'https://www.linkedin.com/in/manalainen', 'https://github.com/ManalasDungeon']];
    $data = ['@context' => 'https://schema.org', '@graph' => [
        ['@type' => 'WebSite', '@id' => SITE_URL . '#sivusto', 'url' => SITE_URL, 'name' => SITE_NAME, 'alternateName' => 'manāsvietās.lv',
         'description' => $kuvaus, 'inLanguage' => SITE_LANGS, 'author' => ['@id' => SITE_URL . '#mana'], 'publisher' => ['@id' => SITE_URL . '#mana']],
        $tekija,
        ['@type' => 'WebPage', '@id' => lapa_url('', $lang) . '#sivu', 'url' => lapa_url('', $lang), 'name' => SITE_NAME, 'description' => $kuvaus,
         'inLanguage' => $lang, 'isPartOf' => ['@id' => SITE_URL . '#sivusto'], 'about' => ['@id' => SITE_URL . '#mana'],
         'primaryImageOfPage' => jakokuva_ulkoinen('images/sakums_og.jpg')],
    ]];
    return '<script type="application/ld+json">' . json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) . '</script>';
}

/** Alasivun fontit ja yhteiset tyylit <head>iin. */
function apaksl_head(): string
{
    return '<link rel="preload" href="/fonts/playfair-display-latin-wght-normal.woff2" as="font" type="font/woff2" crossorigin>'
        . "\n    " . '<link rel="stylesheet" href="/' . h(asset('fonts/fonts.css')) . '">'
        . "\n    " . '<link rel="stylesheet" href="/' . h(asset('fonts/klasiskie.css')) . '">'
        . "\n    " . '<link rel="stylesheet" href="/' . h(asset('apaksl.css')) . '">'
        . "\n    " . ikonit();
}
