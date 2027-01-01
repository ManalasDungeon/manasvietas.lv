<?php
/**
 * Privātums / Privacy / Tietosuoja — manāsvietās.lv:n oma tietosuojaseloste (28.12.2026).
 * Sivusto ei kerää kävijätilastoja eikä käytä analytiikkaa tai seurantaevästeitä. Henkilötietoja käsitellään
 * vain vieraskirjassa ja Raksti man -postikorteissa (30.12.); lisäksi Vitrupen Google Maps -kartta ja palvelinlokit. Päivitä PR_PAIVITETTY, kun sisältö muuttuu.
 */
require_once __DIR__ . '/includes/bootstrap.php';
require_once __DIR__ . '/includes/apaksl.php';   // jakokuvan metatiedot
require_once __DIR__ . '/includes/zimes.php';

$lang = site_lang();
const PR_PAIVITETTY = '2026-12-30';
$YHTEYS = 'marko.nakari(at)inbox.lv';

$TT = [
    'lv' => [
        'title' => 'Privātums — Manās vietās',
        'desc'  => 'Kādus datus vietne Manās vietās apstrādā un kāpēc. Bez apmeklējumu statistikas, analītikas un izsekošanas sīkdatnēm.',
        'h1'    => 'Privātums',
        'lead'  => 'Manās vietās ir personīga vietne. Tā neskaita apmeklētājus, neizmanto analītiku, reklāmas vai izsekošanas sīkdatnes, un fonti un skripti tiek ielādēti tikai no pašas vietnes. Personas dati tiek apstrādāti tikai tad, ja rakstāt viesu grāmatā vai sūtāt man pastkarti.',
        'atj'   => 'Atjaunināts',
        'koti'  => 'Manās vietās',
        'osiot' => [
            ['Pārzinis', [
                'Personas datu pārzinis ir Marko Nakari, Heinola, Somija. Saziņa: ' . $YHTEYS . '.',
            ]],
            ['Viesu grāmata', [
                'Viesu grāmatā tiek saglabāts jūsu vārds, ziņa un, ja to norādāt, pakalpojuma veids un saite. Ieraksts tiek publicēts tikai pēc tam, kad esmu to apstiprinājis, un par jaunu ierakstu saņemu e-pastu ar tā saturu. Ieraksti tiek glabāti datubāzē tajā pašā serverī, līdz tos izdzēšu vai jūs lūdzat tos dzēst.',
                'Surogātpasta aizsardzībai kopā ar ierakstu uz 24 stundām tiek saglabāts jūsu IP adreses jaucējkods. Tas tiek aprēķināts ar slepenu atslēgu, tāpēc no tā nevar atjaunot IP adresi, un pēc tam tas tiek dzēsts.',
                'Juridiskais pamats ir jūsu piekrišana (ierakstu nosūtāt brīvprātīgi) un, surogātpasta aizsardzībai, leģitīmās intereses. Ja vēlaties, lai ieraksts tiktu labots vai dzēsts, rakstiet man.',
            ]],
            ['Raksti man (pastkarte)', [
                'Pastkartē tiek saglabāts temats, ziņa, lapa, no kuras to atvērāt, un, ja tos norādāt, jūsu vārds, e-pasts, vēlme saņemt atbildi un kartē atzīmētā vieta (koordinātas un tuvākā apdzīvotā vieta). Pastkarte netiek publicēta: es to saņemu e-pastā, un tā tiek glabāta datubāzē tajā pašā serverī, lai neviena ziņa nepazustu. Pastkartes tiek dzēstas automātiski pēc 12 mēnešiem, agrāk — ja tās izdzēšu es vai to lūdzat jūs.',
                'Surogātpasta aizsardzībai uz 24 stundām tiek saglabāts IP adreses jaucējkods, tāpat kā viesu grāmatā. Nepabeigtu pastkarti (ziņu, vārdu, tematu un vietu, bet ne e-pastu) jūsu pārlūks glabā jūsu ierīcē, līdz to nosūtāt vai izdzēšat; tā netiek sūtīta uz serveri.',
                'Juridiskais pamats ir jūsu piekrišana (pastkarti nosūtāt brīvprātīgi) un, surogātpasta aizsardzībai, leģitīmās intereses.',
            ]],
            ['Attēli no manalasdungeon.lv', [
                'Ziņu attēli tiek ielādēti no manalasdungeon.lv — manas otras vietnes tajā pašā serverī. Tā ir tā pati pārzine persona, un papildus parastajiem servera žurnāliem dati netiek vākti.',
            ]],
            ['Google Maps (Vitrupe)', [
                'Vitrupes sākumlapā un pirmajā galerijā ir iegulta Google Maps karte. Kad karte tiek ielādēta (kad ritināt līdz tai), jūsu pārlūks sazinās ar Google, kas var apstrādāt jūsu IP adresi un iestatīt savas sīkdatnes saskaņā ar Google privātuma politiku (policies.google.com/privacy). Ja to nevēlaties, neritiniet līdz kartei.',
            ]],
            ['Servera žurnāli un drošība', [
                'Hostinga pakalpojumu sniedzējs nano.lv savos servera žurnālos saglabā tehniskus datus (IP adresi, laiku, lapu, pārlūku), lai vietne darbotos un būtu droša. Juridiskais pamats ir leģitīmās intereses — vietnes drošība un darbība.',
            ]],
        ],
        'kraj_h'  => 'Sīkdatnes un pārlūka krātuve',
        'kraj_th' => ['Nosaukums', 'Mērķis', 'Glabāšanas laiks'],
        'kraj'    => [
            ['PHPSESSID', 'Viesu grāmatas un pastkartes veidlapas aizsardzība; tikai šajās lapās, nepieciešama', 'līdz pārlūka aizvēršanai'],
            ['mv-raksti-melnraksts', 'Nepabeigta pastkarte (bez e-pasta); pārlūka krātuve, nav sīkdatne', 'līdz nosūtīšanai vai dzēšanai'],
            ['md-pj-malja, md-pj-aalto', 'Prānājāmas skaņas iestatījumi (dziedošā bļoda, vilnis); pārlūka krātuvē, nevis sīkdatne', 'līdz izdzēšanai'],
            ['Google sīkdatnes', 'Iestata Google, ja Vitrupes karte tiek ielādēta', 'saskaņā ar Google politiku'],
        ],
        'oik_h' => 'Jūsu tiesības',
        'oik'   => 'Jums ir tiesības piekļūt saviem datiem, tos labot vai dzēst, ierobežot to apstrādi un iebilst pret to. Rakstiet man uz ' . $YHTEYS . '. Jums ir arī tiesības iesniegt sūdzību uzraudzības iestādei: Latvijā Datu valsts inspekcija (dvi.gov.lv), Somijā Tietosuojavaltuutetun toimisto (tietosuoja.fi).',
    ],
    'en' => [
        'title' => 'Privacy — Manās vietās',
        'desc'  => 'What data the Manās vietās site processes and why. No visitor statistics, analytics or tracking cookies.',
        'h1'    => 'Privacy',
        'lead'  => 'Manās vietās is a personal website. It does not count visitors and uses no analytics, ads or tracking cookies, and its fonts and scripts load only from the site itself. Personal data is processed only if you write in the guestbook or send me a postcard.',
        'atj'   => 'Updated',
        'koti'  => 'Manās vietās',
        'osiot' => [
            ['Controller', [
                'The data controller is Marko Nakari, Heinola, Finland. Contact: ' . $YHTEYS . '.',
            ]],
            ['Guestbook', [
                'The guestbook stores your name, your message and, if you give them, the type of service and a link. An entry is published only after I approve it, and I receive an email with its content when a new entry arrives. Entries are kept in a database on the same server until I delete them or you ask me to.',
                'For spam protection, a hash of your IP address is stored with the entry for 24 hours. It is calculated with a secret key, so the IP address cannot be recovered from it, and it is deleted afterwards.',
                'The legal basis is your consent (you send the entry voluntarily) and, for spam protection, legitimate interest. If you would like your entry corrected or deleted, write to me.',
            ]],
            ['Write to me (postcard)', [
                'A postcard stores the topic, the message, the page you opened it from and, if you give them, your name, email address, whether you want a reply and the place you marked on the map (coordinates and the nearest town). Postcards are not published: I receive them by email, and they are kept in a database on the same server so that no message gets lost. Postcards are deleted automatically after 12 months, or earlier if I delete them or you ask me to.',
                'To prevent spam, a hash of your IP address is kept for 24 hours, as in the guestbook. An unfinished postcard (message, name, topic and place, but not the email address) is kept by your browser on your device until you send or delete it; it is not sent to the server.',
                'The legal basis is your consent (you send the postcard voluntarily) and, for spam prevention, legitimate interests.',
            ]],
            ['Images from manalasdungeon.lv', [
                'The images in the news posts load from manalasdungeon.lv — my other website on the same server. The controller is the same, and no data is collected beyond the usual server logs.',
            ]],
            ['Google Maps (Vitrupe)', [
                'The Vitrupe home page and the first gallery embed a Google Maps map. When the map loads (when you scroll to it), your browser connects to Google, which may process your IP address and set its own cookies under Google’s privacy policy (policies.google.com/privacy). If you prefer not to, don’t scroll to the map.',
            ]],
            ['Server logs and security', [
                'The hosting provider nano.lv keeps technical data (IP address, time, page, browser) in its server logs to run and secure the site. The legal basis is legitimate interest in the site’s security and operation.',
            ]],
        ],
        'kraj_h'  => 'Cookies and browser storage',
        'kraj_th' => ['Name', 'Purpose', 'Kept for'],
        'kraj'    => [
            ['PHPSESSID', 'Protects the guestbook and postcard forms; only on those pages, necessary', 'until the browser closes'],
            ['mv-raksti-melnraksts', 'Unfinished postcard (without the email address); browser storage, not a cookie', 'until sent or deleted'],
            ['md-pj-malja, md-pj-aalto', 'Pranayama sound settings (singing bowl, wave); browser storage, not a cookie', 'until deleted'],
            ['Google cookies', 'Set by Google if the Vitrupe map loads', 'under Google’s policy'],
        ],
        'oik_h' => 'Your rights',
        'oik'   => 'You have the right to access, correct or delete your data, and to restrict or object to its processing. Write to me at ' . $YHTEYS . '. You may also lodge a complaint with a supervisory authority: in Latvia the Data State Inspectorate (dvi.gov.lv), in Finland the Data Protection Ombudsman (tietosuoja.fi).',
    ],
    'fi' => [
        'title' => 'Tietosuoja — Manās vietās',
        'desc'  => 'Mitä tietoja Manās vietās -sivusto käsittelee ja miksi. Ei kävijätilastoja, analytiikkaa eikä seurantaevästeitä.',
        'h1'    => 'Tietosuoja',
        'lead'  => 'Manās vietās on henkilökohtainen sivusto. Se ei laske kävijöitä eikä käytä analytiikkaa, mainoksia tai seurantaevästeitä, ja fontit ja skriptit ladataan vain sivustolta itseltään. Henkilötietoja käsitellään vain, jos kirjoitat vieraskirjaan tai lähetät minulle postikortin.',
        'atj'   => 'Päivitetty',
        'koti'  => 'Manās vietās',
        'osiot' => [
            ['Rekisterinpitäjä', [
                'Rekisterinpitäjä on Marko Nakari, Heinola. Yhteys: ' . $YHTEYS . '.',
            ]],
            ['Vieraskirja', [
                'Vieraskirjaan tallennetaan nimesi, viestisi ja, jos annat ne, palvelun tyyppi ja linkki. Merkintä julkaistaan vasta, kun olen hyväksynyt sen, ja uudesta merkinnästä tulee minulle sähköposti, jossa on sen sisältö. Merkinnät säilytetään tietokannassa samalla palvelimella, kunnes poistan ne tai pyydät niiden poistamista.',
                'Roskapostin estämiseksi merkinnän yhteyteen tallennetaan 24 tunniksi IP-osoitteesi tiiviste. Se lasketaan salaisella avaimella, joten IP-osoitetta ei voi palauttaa siitä, ja se poistetaan sen jälkeen.',
                'Oikeusperuste on suostumuksesi (lähetät merkinnän vapaaehtoisesti) ja roskapostin estossa oikeutettu etu. Jos haluat merkintäsi korjattavan tai poistettavan, kirjoita minulle.',
            ]],
            ['Kirjoita minulle (postikortti)', [
                'Postikorttiin tallentuu aihe, viesti, sivu, jolta avasit sen, sekä antamasi nimi, sähköposti, vastaustoive ja kartalle merkitsemäsi paikka (koordinaatit ja lähin paikkakunta). Korttia ei julkaista: saan sen sähköpostina, ja se säilytetään tietokannassa samalla palvelimella, ettei yksikään viesti katoa. Kortit poistuvat automaattisesti 12 kuukauden jälkeen, aiemmin jos poistan ne tai pyydät sitä.',
                'Roskapostin estämiseksi IP-osoitteen tiiviste säilytetään 24 tuntia kuten vieraskirjassa. Keskeneräisen kortin (viestin, nimen, aiheen ja paikan, ei sähköpostia) selaimesi säilyttää laitteellasi, kunnes lähetät tai poistat sen; sitä ei lähetetä palvelimelle.',
                'Oikeusperuste on suostumuksesi (lähetät kortin vapaaehtoisesti) ja roskapostin estämisessä oikeutettu etu.',
            ]],
            ['Kuvat manalasdungeon.lv:ltä', [
                'Uutisten kuvat ladataan manalasdungeon.lv:ltä — toiselta sivustoltani samalla palvelimella. Rekisterinpitäjä on sama, eikä tavallisten palvelinlokien lisäksi kerätä tietoja.',
            ]],
            ['Google Maps (Vitrupe)', [
                'Vitrupen etusivulle ja ensimmäiseen galleriaan on upotettu Google Maps -kartta. Kun kartta latautuu (kun vierität sen kohdalle), selaimesi ottaa yhteyden Googleen, joka voi käsitellä IP-osoitettasi ja asettaa omia evästeitään Googlen tietosuojakäytännön mukaisesti (policies.google.com/privacy). Jos et halua tätä, älä vieritä kartan kohdalle.',
            ]],
            ['Palvelinlokit ja tietoturva', [
                'Palveluntarjoaja nano.lv tallentaa palvelinlokeihin teknisiä tietoja (IP-osoite, aika, sivu, selain) sivuston toimintaa ja tietoturvaa varten. Oikeusperuste on oikeutettu etu eli sivuston tietoturva ja toiminta.',
            ]],
        ],
        'kraj_h'  => 'Evästeet ja selaimen tallennustila',
        'kraj_th' => ['Nimi', 'Tarkoitus', 'Säilytysaika'],
        'kraj'    => [
            ['PHPSESSID', 'Vieraskirjan ja postikortin lomakkeiden suojaus; vain niillä sivuilla, välttämätön', 'kunnes selain suljetaan'],
            ['mv-raksti-melnraksts', 'Keskeneräinen postikortti (ilman sähköpostia); selaimen tallennustila, ei eväste', 'kunnes lähetetään tai poistetaan'],
            ['md-pj-malja, md-pj-aalto', 'Pranayaman ääniasetukset (äänimalja, aalto); selaimen tallennustila, ei eväste', 'kunnes poistetaan'],
            ['Googlen evästeet', 'Google asettaa, jos Vitrupen kartta latautuu', 'Googlen käytännön mukaan'],
        ],
        'oik_h' => 'Oikeutesi',
        'oik'   => 'Sinulla on oikeus saada pääsy tietoihisi, korjata tai poistaa ne, rajoittaa niiden käsittelyä ja vastustaa sitä. Kirjoita osoitteeseen ' . $YHTEYS . '. Voit myös tehdä valituksen valvontaviranomaiselle: Latviassa Datu valsts inspekcija (dvi.gov.lv), Suomessa tietosuojavaltuutetun toimisto (tietosuoja.fi).',
    ],
];
$T = $TT[$lang];
$paivitetty = (new DateTimeImmutable(PR_PAIVITETTY))->format('d.m.Y');
$loc = ['lv' => 'lv_LV', 'en' => 'en_US', 'fi' => 'fi_FI'][$lang];
?><!DOCTYPE html>
<html lang="<?= $lang ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= h($T['title']) ?></title>
    <meta name="description" content="<?= h($T['desc']) ?>">
    <meta name="theme-color" content="#c7d5d4">
    <?= head_alternates('privatums', $lang) ?>

    <meta property="og:type" content="website">
    <meta property="og:site_name" content="<?= h(SITE_NAME) ?>">
    <meta property="og:title" content="<?= h($T['title']) ?>">
    <meta property="og:description" content="<?= h($T['desc']) ?>">
    <meta property="og:url" content="<?= h(lapa_url('privatums', $lang)) ?>">
    <?= jakokuva_tagit('images/sakums_og.jpg', SITE_NAME) ?>
    <meta property="og:locale" content="<?= $loc ?>">
    <?= ikonit() ?>
    <?= head_fonts() ?>

    <link rel="stylesheet" href="<?= h(asset('pamats.css')) ?>">
    <link rel="stylesheet" href="<?= h(asset('privatums.css')) ?>">
</head>
<body class="pr">
<header class="pr__yla">
    <a class="pr__koti" href="<?= h(lapa_url('', $lang)) ?>"><span aria-hidden="true">←</span> <?= h($T['koti']) ?></a>
    <?= kielivalitsin('privatums', $lang) ?>
</header>
<main class="pr__lapa" id="saturs">
    <?= zime_svg('dievs', 'zime pr__z') ?>
    <h1><?= h($T['h1']) ?></h1>
    <p class="pr__ievads"><?= h($T['lead']) ?></p>
    <p class="pr__atj"><?= h($T['atj']) ?> <time datetime="<?= PR_PAIVITETTY ?>"><?= h($paivitetty) ?></time></p>
<?php foreach ($T['osiot'] as [$otsikko, $kappaleet]): ?>
    <section>
        <h2><?= h($otsikko) ?></h2>
<?php foreach ($kappaleet as $k): ?>
        <p><?= h($k) ?></p>
<?php endforeach; ?>
    </section>
<?php endforeach; ?>
    <section>
        <h2 id="pr-kraj"><?= h($T['kraj_h']) ?></h2>
        <div class="pr__tabula" tabindex="0" role="region" aria-labelledby="pr-kraj">
            <table>
                <thead><tr><?php foreach ($T['kraj_th'] as $th): ?><th scope="col"><?= h($th) ?></th><?php endforeach; ?></tr></thead>
                <tbody>
<?php foreach ($T['kraj'] as [$n, $miksi, $kauanko]): ?>
                    <tr><td><code><?= h($n) ?></code></td><td><?= h($miksi) ?></td><td><?= h($kauanko) ?></td></tr>
<?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>
    <section>
        <h2><?= h($T['oik_h']) ?></h2>
        <p><?= h($T['oik']) ?></p>
    </section>
</main>
<footer class="pr__ala">
    <p>© <?= date('Y') ?> Marko Nakari · <a href="<?= h(lapa_url('', $lang)) ?>"><?= h(SITE_NAME) ?></a> · <a href="<?= h(md_url('', $lang)) ?>">manalasdungeon.lv</a></p>
</footer>
</body>
</html>
