<?php
/**
 * Raksti man / Write to me / Kirjoita minulle — yksityinen postikortti ylläpitäjälle (30.12.2026).
 * Kiitosnäkymässä arvottu joogasutrien jama/nijama (Manan toive 30.12.): ahiṃsā, satya, aparigraha, santoṣa, tapas,
 * svādhyāya (Patañjali, Joogasutrat II.30–32); arvonta lähetyshetkellä, sama viesti säilyy päivitettäessä.
 * Otsikko lempeämpänä (Manan toive 30.12.): Pāris rindiņas man / A few lines to me / Muutama rivi minulle;
 * linkkien nimi pysyy toimintona (Raksti man). Kortin taustalla himmeä logomerkki (raksti.css).
 *
 * Kortti ei julkaista: se tallentuu kantaan (taulu vestules) ja lähtee sähköpostina (includes/vestules.php).
 * Aihe valitaan napeista; lähtösivu tulee ?no=…-parametrista (alatunnisteiden linkit) ja valitsee aiheen valmiiksi.
 * Paikkavinkkiin voi merkitä paikan Vidzemen kartalle (raksti.js; palvelin laskee lähimmän paikkakunnan itse).
 * Vastaustoive tekee sähköpostista pakollisen. Keskeneräinen teksti säilyy selaimessa (localStorage, raksti.js).
 * Toimii ilman JavaScriptiä (kartta piilossa). Onnistunut lähetys → 303 → kiitosnäkymä postileimalla.
 */
require_once __DIR__ . '/includes/kanta.php';
require_once __DIR__ . '/includes/vestules.php';
require_once __DIR__ . '/includes/zimes.php';

kanta_kayttoon();
katko_suoja();
start_session();
header('Cache-Control: no-store');

$lang = site_lang();
$lapa = vestules_lapa($_POST['no'] ?? $_GET['no'] ?? null);

$TT = [
    'lv' => [
        'title'   => 'Pāris rindiņas man — Manās vietās',
        'desc'    => 'Privāta pastkarte Markam: vietas ieteikums Vidzemē, jautājums par Vitrupi vai ceļu, joga vai kļūda vietnē. Pastkarte netiek publicēta.',
        'h1'      => 'Pāris rindiņas man',
        'lead'    => 'Pastkarte nonāk tikai pie manis un netiek publicēta. Ja vēlies, lai sveiciens būtu redzams visiem, raksti %s.',
        'lead_gb' => 'viesu grāmatā',
        'koti'    => 'Manās vietās',
        'atpakal' => 'Atpakaļ',
        'temats'  => 'Par ko raksti?',
        'teksts'  => 'Ziņa',
        'vards'   => 'Vārds',
        'epasts'  => 'E-pasts',
        'nav_ob'  => 'nav obligāts',
        'atbilde' => 'Vēlos atbildi uz e-pastu',
        'adrese'  => ['Marko Nakari', 'Manās vietās', 'Vidzeme, Latvija'],
        'adr_lbl' => 'Adresāts',
        'marka'   => 'Latvija',
        'sutit'   => 'Nosūtīt pastkarti',
        'pie_h'   => 'Atzīmē vietu kartē',
        'pie_p'   => 'Pieskaries kartei vai izmanto bultiņu taustiņus. Nav obligāti.',
        'k_lbl'   => 'Vidzemes karte vietas atzīmēšanai. Bultiņas pārvieto atzīmi, Delete to noņem.',
        'v_nav'   => 'Vieta nav atzīmēta.',
        'v_ir'    => 'Tuvākā vieta: %s (~%s km)',
        'v_nonemt' => 'Noņemt atzīmi',
        'mel'     => 'Melnraksts tiek glabāts tikai šajā pārlūkā.',
        'mel_dz'  => 'Dzēst melnrakstu',
        'skaits'  => 'rakstzīmes',
        'k_h'     => 'Pastkarti nevarēja nosūtīt:',
        'e' => [
            'sess'         => 'Sesijas kļūda. Lūdzu, mēģini vēlreiz.',
            'vards'        => 'Vārds ir pārāk garš (līdz 60 rakstzīmēm).',
            'epasts'       => 'E-pasta adrese nav derīga.',
            'epasts_vajag' => 'Lai es varētu atbildēt, ieraksti savu e-pastu.',
            'teksts'       => 'Uzraksti ziņu (3–2000 rakstzīmes).',
            'saites'       => 'Ziņā var būt ne vairāk kā divas saites.',
            'vali'         => 'Lūdzu, uzgaidi brīdi pirms nākamās pastkartes.',
            'diena'        => 'Šodienas pastkaršu limits ir sasniegts. Mēģini rīt vai raksti viesu grāmatā.',
        ],
        'p_h'     => 'Paldies, %s!',
        'p_h0'    => 'Paldies!',
        'p_atb'   => 'Pastkarte ir ceļā. Atbildēšu uz tavu e-pastu.',
        'p'       => 'Pastkarte ir ceļā. Paldies, ka uzrakstīji.',
        'zimogs'  => 'Vidzeme',
        'vel'     => 'Rakstīt vēl vienu',
        'loc'     => 'lv_LV',
    ],
    'en' => [
        'title'   => 'A few lines to me — Manās vietās',
        'desc'    => 'A private postcard to Marko: a place tip in Vidzeme, a question about Vitrupe or the route, yoga or a mistake on the site. Postcards are not published.',
        'h1'      => 'A few lines to me',
        'lead'    => 'The postcard reaches only me and is not published. If you would like everyone to see your greeting, write in the %s.',
        'lead_gb' => 'guestbook',
        'koti'    => 'Manās vietās',
        'atpakal' => 'Back',
        'temats'  => 'What are you writing about?',
        'teksts'  => 'Message',
        'vards'   => 'Name',
        'epasts'  => 'Email',
        'nav_ob'  => 'optional',
        'atbilde' => 'I would like a reply by email',
        'adrese'  => ['Marko Nakari', 'Manās vietās', 'Vidzeme, Latvia'],
        'adr_lbl' => 'Recipient',
        'marka'   => 'Latvija',
        'sutit'   => 'Send the postcard',
        'pie_h'   => 'Mark the place on the map',
        'pie_p'   => 'Tap the map or use the arrow keys. Optional.',
        'k_lbl'   => 'Map of Vidzeme for marking a place. Arrow keys move the marker, Delete removes it.',
        'v_nav'   => 'No place marked.',
        'v_ir'    => 'Nearest place: %s (~%s km)',
        'v_nonemt' => 'Remove the marker',
        'mel'     => 'The draft is kept only in this browser.',
        'mel_dz'  => 'Delete the draft',
        'skaits'  => 'characters',
        'k_h'     => 'The postcard could not be sent:',
        'e' => [
            'sess'         => 'Session error. Please try again.',
            'vards'        => 'The name is too long (up to 60 characters).',
            'epasts'       => 'The email address is not valid.',
            'epasts_vajag' => 'To get a reply, enter your email address.',
            'teksts'       => 'Write a message (3–2000 characters).',
            'saites'       => 'The message can contain at most two links.',
            'vali'         => 'Please wait a moment before sending another postcard.',
            'diena'        => 'Today’s postcard limit has been reached. Try again tomorrow or write in the guestbook.',
        ],
        'p_h'     => 'Thank you, %s!',
        'p_h0'    => 'Thank you!',
        'p_atb'   => 'The postcard is on its way. I will reply to your email.',
        'p'       => 'The postcard is on its way. Thank you for writing.',
        'zimogs'  => 'Vidzeme',
        'vel'     => 'Write another one',
        'loc'     => 'en_US',
    ],
    'fi' => [
        'title'   => 'Muutama rivi minulle — Manās vietās',
        'desc'    => 'Yksityinen postikortti Markolle: paikkavinkki Vidzemestä, kysymys Vitrupesta tai reitistä, jooga tai virhe sivulla. Kortteja ei julkaista.',
        'h1'      => 'Muutama rivi minulle',
        'lead'    => 'Postikortti tulee vain minulle eikä sitä julkaista. Jos haluat terveisten näkyvän kaikille, kirjoita %s.',
        'lead_gb' => 'vieraskirjaan',
        'koti'    => 'Manās vietās',
        'atpakal' => 'Takaisin',
        'temats'  => 'Mistä kirjoitat?',
        'teksts'  => 'Viesti',
        'vards'   => 'Nimi',
        'epasts'  => 'Sähköposti',
        'nav_ob'  => 'vapaaehtoinen',
        'atbilde' => 'Toivon vastausta sähköpostiin',
        'adrese'  => ['Marko Nakari', 'Manās vietās', 'Vidzeme, Latvia'],
        'adr_lbl' => 'Vastaanottaja',
        'marka'   => 'Latvija',
        'sutit'   => 'Lähetä postikortti',
        'pie_h'   => 'Merkitse paikka kartalle',
        'pie_p'   => 'Napauta karttaa tai käytä nuolinäppäimiä. Vapaaehtoinen.',
        'k_lbl'   => 'Vidzemen kartta paikan merkitsemiseen. Nuolet siirtävät merkkiä, Delete poistaa sen.',
        'v_nav'   => 'Paikkaa ei ole merkitty.',
        'v_ir'    => 'Lähin paikka: %s (~%s km)',
        'v_nonemt' => 'Poista merkki',
        'mel'     => 'Luonnos säilyy vain tässä selaimessa.',
        'mel_dz'  => 'Poista luonnos',
        'skaits'  => 'merkkiä',
        'k_h'     => 'Korttia ei voitu lähettää:',
        'e' => [
            'sess'         => 'Istuntovirhe. Yritä uudelleen.',
            'vards'        => 'Nimi on liian pitkä (enintään 60 merkkiä).',
            'epasts'       => 'Sähköpostiosoite ei kelpaa.',
            'epasts_vajag' => 'Jotta voin vastata, kirjoita sähköpostiosoitteesi.',
            'teksts'       => 'Kirjoita viesti (3–2000 merkkiä).',
            'saites'       => 'Viestissä voi olla enintään kaksi linkkiä.',
            'vali'         => 'Odota hetki ennen seuraavan kortin lähettämistä.',
            'diena'        => 'Päivän korttiraja on täynnä. Kokeile huomenna uudelleen tai kirjoita vieraskirjaan.',
        ],
        'p_h'     => 'Kiitos, %s!',
        'p_h0'    => 'Kiitos!',
        'p_atb'   => 'Kortti on matkalla. Vastaan sähköpostiisi.',
        'p'       => 'Kortti on matkalla. Kiitos, että kirjoitit.',
        'zimogs'  => 'Vidzeme',
        'vel'     => 'Kirjoita toinen',
        'loc'     => 'fi_FI',
    ],
];
$T = $TT[$lang];
$TEMATI = vestules_temati($lang);

/* Kiitoksen ajatus: kolme jamaa (II.30) ja kolme nijamaa (II.32). [käsite IAST, käännös, viesti]
   Tapas = kolmas nijama, kirjaimellisesti "poltto, lämpö": kurinalainen into ja itsekuri, joka puhdistaa (Manan tarkennus 30.12.). */
const RK_SUTRAS = [
    'lv' => [
        ['Ahiṃsā', 'nevardarbība', 'Ahiṃsā ir maigums domās, vārdos un darbos — arī pret sevi. Paldies, ka savus vārdus sūtīji ceļā ar labestību.'],
        ['Satya', 'patiesums', 'Satya ir godīgums, kas runā maigi. Atklāts vārds, jautājums vai pamanīta kļūda palīdz man padarīt šo vietu labāku.'],
        ['Aparigraha', 'nepieķeršanās', 'Aparigraha ir prasme atlaist. Pastkarte jau ir ceļā — izelpo un ļauj tai aiziet.'],
        ['Santoṣa', 'apmierinātība', 'Santoṣa ir apmierinātība ar to, kas ir šajā brīdī. Apstājies uz mirkli: šis brīdis ir pietiekams tieši tāds, kāds tas ir.'],
        ['Tapas', 'pašdisciplīna', 'Tapas burtiski nozīmē dedzināšanu, siltumu: apņēmīgu degsmi un pašdisciplīnu, kas attīra ķermeni un prātu. Saliekot domas dažās rindiņās, tu iededzi mazu liesmu.'],
        ['Svādhyāya', 'sevis izzināšana', 'Svādhyāya ir sevis izzināšana un mācīšanās. Rakstot citam, mēs vienlaikus kaut ko uzzinām arī par sevi.'],
    ],
    'en' => [
        ['Ahiṃsā', 'non-violence', 'Ahiṃsā is gentleness in thought, word and deed — towards yourself, too. Thank you for sending your words on their way with kindness.'],
        ['Satya', 'truthfulness', 'Satya is honesty that speaks gently. An open word, a question or a mistake you noticed helps me make this place better.'],
        ['Aparigraha', 'non-attachment', 'Aparigraha is the art of letting go. Your postcard is already on its way — breathe out and let it go.'],
        ['Santoṣa', 'contentment', 'Santoṣa is contentment with what this moment holds. Pause for a moment: it is enough just as it is.'],
        ['Tapas', 'self-discipline', 'Tapas literally means burning, heat: determined zeal and self-discipline that purify body and mind. Gathering your thoughts into a few lines lit a small flame.'],
        ['Svādhyāya', 'self-study', 'Svādhyāya is self-study and learning. When we write to someone else, we also learn something about ourselves.'],
    ],
    'fi' => [
        ['Ahiṃsā', 'väkivallattomuus', 'Ahiṃsā on lempeyttä ajatuksissa, sanoissa ja teoissa – myös itseä kohtaan. Kiitos, että lähetit sanasi ystävällisesti matkaan.'],
        ['Satya', 'totuudellisuus', 'Satya on rehellisyyttä, joka puhuu lempeästi. Avoin sana, kysymys tai huomattu virhe auttaa minua tekemään tästä paikasta paremman.'],
        ['Aparigraha', 'takertumattomuus', 'Aparigraha on taitoa päästää irti. Kortti on jo matkalla – hengitä ulos ja anna sen mennä.'],
        ['Santoṣa', 'tyytyväisyys', 'Santoṣa on tyytyväisyyttä siihen, mitä tässä hetkessä on. Pysähdy hetkeksi: tämä hetki riittää juuri tällaisena.'],
        ['Tapas', 'itsekuri', 'Tapas on kirjaimellisesti polttoa ja lämpöä: päättäväistä intoa ja itsekuria, joka puhdistaa kehoa ja mieltä. Kun kokosit ajatuksesi muutamaksi riviksi, sytytit pienen liekin.'],
        ['Svādhyāya', 'itsetutkiskelu', 'Svādhyāya on itsensä tutkimista ja oppimista. Kun kirjoitamme toiselle, opimme samalla jotain itsestämme.'],
    ],
];
const RK_SUTRA_LAHDE = ['lv' => 'Patañjali, Jogas sūtras II.30–32', 'en' => 'Patañjali, Yoga Sūtras II.30–32', 'fi' => 'Patañjali, Joogasutrat II.30–32'];

/* ---- Lomakkeen käsittely ---- */
if (empty($_SESSION['raksti_csrf'])) {
    $_SESSION['raksti_csrf'] = bin2hex(random_bytes(32));
}
$kludas = [];
$v = ['vards' => '', 'epasts' => '', 'temats' => VESTULES_LAPA_TEMATS[preg_replace('/-[0-9]+$/', '', $lapa)] ?? '', 'teksts' => '',
      'atbilde' => false, 'lat' => null, 'lon' => null, 'vieta' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tunnus = $_POST['csrf'] ?? '';
    if (!is_string($tunnus) || !hash_equals($_SESSION['raksti_csrf'], $tunnus)) {
        $kludas[] = 'sess';
        [$v] = vestules_parbaude($_POST);
    } elseif (!empty($_POST['website']) || time() - (int) ($_SESSION['raksti_t'] ?? 0) < VESTULES_MIN_SEK) {
        $_SESSION['raksti_kiitos'] = ['vards' => '', 'atbilde' => false, 'sutra' => random_int(0, 5)];   // botti: kiitos, mutta mitään ei tallennu
    } else {
        [$v, $kludas] = vestules_parbaude($_POST);
        if (!$kludas) {
            vestules_taula();
            $ipHash = ip_tiiviste('vestule');
            $raja = vestules_robeza($ipHash);
            if ($raja !== 'ok') {
                $kludas[] = $raja;
            } else {
                vestules_saglabat($v, $lapa, $lang, $ipHash);
                $_SESSION['raksti_kiitos'] = ['vards' => $v['vards'], 'atbilde' => $v['atbilde'], 'sutra' => random_int(0, 5)];
                $_SESSION['raksti_csrf'] = bin2hex(random_bytes(32));
            }
        }
    }
    if (!$kludas) {
        $q = array_filter(['lang' => $lang === SITE_DEFAULT_LANG ? '' : $lang, 'no' => $lapa, 'nosutits' => '1'], static fn($x) => $x !== '');
        header('Location: raksti?' . http_build_query($q) . '#saturs', true, 303);
        exit;
    }
}
$_SESSION['raksti_t'] = time();   // aikaansa alkaa lomakkeen näyttämisestä

$nosutits = isset($_GET['nosutits']) && $_SERVER['REQUEST_METHOD'] === 'GET';
$kiitos = $_SESSION['raksti_kiitos'] ?? ['vards' => '', 'atbilde' => false];
/* Arvottu lähetyshetkellä ja pidetään istunnossa, joten päivitys näyttää saman ajatuksen */
$kiitos['sutra'] = (int) ($kiitos['sutra'] ?? random_int(0, 5)) % 6;
if ($nosutits) {
    $_SESSION['raksti_kiitos'] = ['vards' => $kiitos['vards'], 'atbilde' => $kiitos['atbilde'], 'sutra' => $kiitos['sutra']];
}
$sutra = RK_SUTRAS[$lang][$kiitos['sutra']];

$sivuUrl = static fn(string $l): string => lapa_url('raksti', $l) . ($lapa !== '' ? ($l === SITE_DEFAULT_LANG ? '?' : '&') . 'no=' . rawurlencode($lapa) : '');
$paluu = $lapa !== '' && $lapa !== 'sakums' ? [vestules_lapa_url($lapa, $lang), $T['atpakal']] : [lapa_url('', $lang), $T['koti']];
/* Lomake lähetetään suhteellisena (testipalvelin ei koskaan lähetä tuotantoon); kieli ?lang=-parametrina kuten muualla */
$toiminta = 'raksti' . ($lang === SITE_DEFAULT_LANG ? '' : '?lang=' . $lang);
$gb = '<a href="' . h(lapa_url('viesu_gramata', $lang)) . '">' . h($T['lead_gb']) . '</a>';

/* Kartta: Natural Earth -pohja (sama kuin etusivulla) + paikkakunnat lähimmän paikan laskuun (raksti.js) */
$pohja = (string) preg_replace('/<!--.*?-->\s*/s', '', (string) file_get_contents(__DIR__ . '/includes/kartes_pamatne.svg'));
$paikat = '';
foreach (mv_paikat() as [$nimi, $lon, $lat]) {
    [$x, $y] = mv_xy($lon, $lat);
    $paikat .= '<g class="rk-k__p"><circle cx="' . $x . '" cy="' . $y . '" r="5.5"/><text x="' . ($x + 10) . '" y="' . ($y + 5) . '">' . h($nimi) . '</text></g>';
}
$vietasJson = json_encode(array_map(static fn(array $p): array => [$p[0], $p[1], $p[2]], vestules_vietas()), JSON_UNESCAPED_UNICODE);
$tagad = new DateTimeImmutable('now', new DateTimeZone('Europe/Riga'));
?><!DOCTYPE html>
<html lang="<?= $lang ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= h($T['title']) ?></title>
    <meta name="description" content="<?= h($T['desc']) ?>">
    <meta name="theme-color" content="#c7d5d4">
    <?php if ($lapa !== '' || $nosutits): ?><meta name="robots" content="noindex"><?php endif; ?>
    <?= head_alternates('raksti', $lang) ?>

    <meta property="og:type" content="website">
    <meta property="og:site_name" content="<?= h(SITE_NAME) ?>">
    <meta property="og:title" content="<?= h($T['title']) ?>">
    <meta property="og:description" content="<?= h($T['desc']) ?>">
    <meta property="og:url" content="<?= h(lapa_url('raksti', $lang)) ?>">
    <?= jakokuva_tagit('images/raksti_og.jpg', $T['title']) ?>
    <meta property="og:locale" content="<?= $T['loc'] ?>">
    <?= ikonit() ?>
    <?= head_fonts() ?>

    <link rel="stylesheet" href="<?= h(asset('pamats.css')) ?>">
    <link rel="stylesheet" href="<?= h(asset('raksti.css')) ?>">
    <script src="<?= h(asset('raksti.js')) ?>" defer></script>
</head>
<body class="rk"<?= $nosutits ? ' data-nosutits' : '' ?>>
<header class="rk__yla">
    <a class="rk__koti" href="<?= h($paluu[0]) ?>"><span aria-hidden="true">←</span> <?= h($paluu[1]) ?></a>
    <?= kielivalitsin($sivuUrl, $lang) ?>
</header>
<main class="rk__galds" id="saturs">
<?php if ($nosutits): ?>
    <section class="rk-nos" aria-labelledby="rk-nos-h">
        <div class="rk-nos__kartite" aria-hidden="true">
            <span class="rk-marka"><span class="rk-marka__iek"><?= zime_svg('zalktis', 'zime rk-marka__z') ?><span class="rk-marka__t"><?= h($T['marka']) ?></span></span></span>
            <span class="rk-zimogs"><span class="rk-zimogs__d"><?= h($tagad->format('d.m.Y')) ?></span><span class="rk-zimogs__v"><?= h($T['zimogs']) ?></span></span>
            <span class="rk-nos__rindas"><span></span><span></span><span></span></span>
        </div>
        <h1 id="rk-nos-h"><?= h($kiitos['vards'] !== '' ? sprintf($T['p_h'], $kiitos['vards']) : $T['p_h0']) ?></h1>
        <p><?= h($kiitos['atbilde'] ? $T['p_atb'] : $T['p']) ?></p>
        <figure class="rk-sutra" data-sutra="<?= $kiitos['sutra'] ?>">
            <p class="rk-sutra__vards"><span lang="sa-Latn"><?= h($sutra[0]) ?></span> <span class="rk-sutra__tulk">· <?= h($sutra[1]) ?></span></p>
            <blockquote><p><?= h($sutra[2]) ?></p></blockquote>
            <figcaption><?= h(RK_SUTRA_LAHDE[$lang]) ?></figcaption>
        </figure>
        <p class="rk-nos__saites"><a href="<?= h($sivuUrl($lang)) ?>"><?= h($T['vel']) ?></a> · <a href="<?= h($paluu[0]) ?>"><?= h($paluu[1]) ?></a></p>
    </section>
<?php else: ?>
    <h1 class="rk__h1"><?= h($T['h1']) ?></h1>
    <p class="rk__ievads"><?= sprintf(h($T['lead']), $gb) ?></p>

    <form class="rk-kartite" method="post" action="<?= h($toiminta) ?>" id="kartite">
<?php if ($kludas): ?>
        <div class="rk-kludas" role="alert">
            <p><?= h($T['k_h']) ?></p>
            <ul><?php foreach ($kludas as $k): ?><li><?= h($T['e'][$k] ?? $k) ?></li><?php endforeach; ?></ul>
        </div>
<?php endif; ?>
        <div class="rk-kartite__teksts">
            <fieldset class="rk-temati">
                <legend><?= h($T['temats']) ?></legend>
<?php foreach ($TEMATI as $avain => $nimi): ?>
                <label class="rk-temats"><input type="radio" name="temats" value="<?= h($avain) ?>"<?= $v['temats'] === $avain ? ' checked' : '' ?>><span><?= h($nimi) ?></span></label>
<?php endforeach; ?>
            </fieldset>
            <label class="rk-l" for="rk-teksts"><?= h($T['teksts']) ?></label>
            <textarea id="rk-teksts" name="teksts" rows="8" maxlength="<?= VESTULES_MAX_TEKSTS ?>" required aria-describedby="rk-skaits"><?= h($v['teksts']) ?></textarea>
            <p class="rk-skaits" id="rk-skaits"><span data-skaits><?= mb_strlen($v['teksts']) ?></span> / <?= VESTULES_MAX_TEKSTS ?> <?= h($T['skaits']) ?></p>
        </div>

        <div class="rk-kartite__adrese">
            <span class="rk-marka" aria-hidden="true"><span class="rk-marka__iek"><?= zime_svg('zalktis', 'zime rk-marka__z') ?><span class="rk-marka__t"><?= h($T['marka']) ?></span></span></span>
            <p class="rk-adresats" aria-label="<?= h($T['adr_lbl']) ?>"><?php foreach ($T['adrese'] as $r): ?><span><?= h($r) ?></span><?php endforeach; ?></p>

            <label class="rk-l" for="rk-vards"><?= h($T['vards']) ?> <span class="rk-l__ob">(<?= h($T['nav_ob']) ?>)</span></label>
            <input class="rk-i" id="rk-vards" name="vards" type="text" maxlength="<?= VESTULES_MAX_VARDS ?>" autocomplete="name" value="<?= h($v['vards']) ?>">
            <label class="rk-l" for="rk-epasts"><?= h($T['epasts']) ?> <span class="rk-l__ob" data-ob>(<?= h($T['nav_ob']) ?>)</span></label>
            <input class="rk-i" id="rk-epasts" name="epasts" type="email" maxlength="<?= VESTULES_MAX_EPASTS ?>" autocomplete="email" value="<?= h($v['epasts']) ?>"<?= $v['atbilde'] ? ' required' : '' ?>>
            <label class="rk-atb"><input type="checkbox" name="atbilde" value="1"<?= $v['atbilde'] ? ' checked' : '' ?>> <span><?= h($T['atbilde']) ?></span></label>

            <div class="rk-slazds" aria-hidden="true"><label>Website <input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>
            <input type="hidden" name="csrf" value="<?= h($_SESSION['raksti_csrf']) ?>">
            <input type="hidden" name="lang" value="<?= h($lang) ?>">
            <input type="hidden" name="no" value="<?= h($lapa) ?>">
            <input type="hidden" name="lat" value="<?= $v['lat'] !== null ? h((string) $v['lat']) : '' ?>">
            <input type="hidden" name="lon" value="<?= $v['lon'] !== null ? h((string) $v['lon']) : '' ?>">
        </div>

        <div class="rk-pielikums" data-pielikums hidden>
            <h2 class="rk-pielikums__h" id="rk-pie-h"><?= h($T['pie_h']) ?></h2>
            <p class="rk-pielikums__p"><?= h($T['pie_p']) ?></p>
            <div class="rk-k" tabindex="0" role="application" aria-label="<?= h($T['k_lbl']) ?>" aria-describedby="rk-vieta"
                 data-vietas="<?= h((string) $vietasJson) ?>" data-v-ir="<?= h($T['v_ir']) ?>" data-v-nav="<?= h($T['v_nav']) ?>">
                <svg viewBox="140 180 700 450" preserveAspectRatio="xMidYMid slice" aria-hidden="true" focusable="false">
                    <rect class="kt-meri" x="-200" y="-200" width="1400" height="1100"/>
                    <?= $pohja ?>
                    <?= $paikat ?>
                    <g class="rk-k__atz" hidden><g class="rk-k__atz-i"><path d="M0,0 L-9,-13 A11,11 0 1 1 9,-13 Z"/><circle cx="0" cy="-20" r="4"/></g></g>
                </svg>
            </div>
            <p class="rk-vieta" id="rk-vieta" aria-live="polite"><?= h($v['vieta'] !== '' ? sprintf($T['v_ir'], $v['vieta'], '…') : $T['v_nav']) ?></p>
            <button class="rk-poga" type="button" data-nonemt hidden><?= h($T['v_nonemt']) ?></button>
        </div>
        <div class="rk-kartite__ala">
            <p class="rk-mel" data-mel hidden><span><?= h($T['mel']) ?></span> <button class="rk-poga" type="button" data-mel-dz><?= h($T['mel_dz']) ?></button></p>
            <button class="rk-sutit" type="submit"><?= h($T['sutit']) ?></button>
        </div>
    </form>
<?php endif; ?>
</main>
<footer class="rk__ala">
    <p>© <?= date('Y') ?> Marko Nakari · <a href="<?= h(lapa_url('', $lang)) ?>"><?= h(SITE_NAME) ?></a> · <a href="<?= h(lapa_url('privatums', $lang)) ?>"><?= h(['lv' => 'Privātums', 'en' => 'Privacy', 'fi' => 'Tietosuoja'][$lang]) ?></a></p>
</footer>
</body>
</html>
