<?php
/**
 * manāsvietās.lv — etusivu.
 * Koko sivu on Vidzemen kartta: tekstit Riianlahden puolella, maa oikealla. Jokaisella osiolla on
 * oma latvju zīme listassa ja kartan nastassa; osion päällä (hiiri tai fokus) sen paikat korostuvat.
 */
require_once __DIR__ . '/includes/bootstrap.php';
require_once __DIR__ . '/includes/apaksl.php';   // jakokuvan metatiedot
require_once __DIR__ . '/includes/zimes.php';
require_once __DIR__ . '/includes/osiot.php';

$lang = site_lang();
$TT = [
    'lv' => [
        'title' => 'Manās vietās — Vidzemes jūrmala, Cēsu puse un joga',
        'desc'  => 'Marko Nakari (Mana) vietas Latvijā: Vitrupes pludmale, Vidzemes piekraste un Cēsu puse, dzīvā karte, ceļojuma pieraksti, joga un prānājāma.',
        'intro' => 'Vidzemes jūrmala, Cēsu puse un joga. Šeit krāju vietas, kurās jūtos kā mājās.',
        'ryhmat' => ['piekraste' => 'Piekraste', 'elpa' => 'Elpa', 'zinas' => 'Ziņas un sveicieni'],
        'kartta' => 'Vidzemes piekrastes karte: Salacgrīva, Vitrupe, Tūja, Limbaži, Valmiera, Cēsis, Līgatne un Sigulda',
        'tyo'   => 'Darbs, portfolio un CV', 'privatums' => 'Privātums',
        'loc'   => 'lv_LV',
    ],
    'en' => [
        'title' => 'Manās vietās — the Vidzeme coast, Cēsis and yoga',
        'desc'  => 'Places in Latvia close to Marko Nakari (Mana): Vitrupe beach, the Vidzeme coast and Cēsis, a live map, travel notes, yoga and pranayama.',
        'intro' => 'The Vidzeme coast, the Cēsis area and yoga. Here I gather the places where I feel at home.',
        'ryhmat' => ['piekraste' => 'Coast', 'elpa' => 'Breath', 'zinas' => 'News and greetings'],
        'kartta' => 'Map of the Vidzeme coast: Salacgrīva, Vitrupe, Tūja, Limbaži, Valmiera, Cēsis, Līgatne and Sigulda',
        'tyo'   => 'Work, portfolio and CV', 'privatums' => 'Privacy',
        'loc'   => 'en_GB',
    ],
    'fi' => [
        'title' => 'Manās vietās — Vidzemen rannikko, Cēsis ja jooga',
        'desc'  => 'Marko Nakarin (Mana) paikat Latviassa: Vitrupen ranta, Vidzemen rannikko ja Cēsisin seutu, elävä kartta, matkamerkinnät, jooga ja pranayama.',
        'intro' => 'Vidzemen rannikko, Cēsisin seutu ja jooga. Tänne kokoan paikat, joissa tunnen olevani kotona.',
        'ryhmat' => ['piekraste' => 'Rannikko', 'elpa' => 'Hengitys', 'zinas' => 'Uutiset ja terveiset'],
        'kartta' => 'Vidzemen rannikon kartta: Salacgrīva, Vitrupe, Tūja, Limbaži, Valmiera, Cēsis, Līgatne ja Sigulda',
        'tyo'   => 'Työ, portfolio ja CV', 'privatums' => 'Tietosuoja',
        'loc'   => 'fi_FI',
    ],
];
$T = $TT[$lang];

$osiot = mv_osiot();
$zimeOsiolle = array_column($osiot, 'zime', 'id');
$ryhmat = [];
foreach ($osiot as $o) { $ryhmat[$o['ryhma']][] = $o; }

/* Kartan pohja: Natural Earth -rannikko (sama kuin manalasdungeon.lv/karte), ilman alkukommenttia */
$pohja = (string) preg_replace('/<!--.*?-->\s*/s', '', (string) file_get_contents(__DIR__ . '/includes/kartes_pamatne.svg'));
$kaikkiZimes = array_column(latvju_zimes(), 1, 0);
$nastat = '';
foreach (mv_paikat() as [$nimi, $lon, $lat, $osio]) {
    [$x, $y] = mv_xy($lon, $lat);
    $nastat .= '<g class="pin" data-osio="' . h($osio) . '"><circle class="pin__p" cx="' . $x . '" cy="' . $y . '" r="11"/>'
        . '<svg class="pin__z" x="' . ($x - 8) . '" y="' . ($y - 8) . '" width="16" height="16" viewBox="0 0 100 100">' . $kaikkiZimes[$zimeOsiolle[$osio]] . '</svg>'
        . '<text x="' . ($x + 17) . '" y="' . ($y + 6) . '">' . h($nimi) . '</text></g>';
}
$josta = ['maras-zime', 'saule', 'jumis', 'auseklis', 'zalktis', 'austras-koks', 'maras-krusts', 'meness-krusts', 'janis', 'usins', 'dievs', 'zagarins'];
?><!DOCTYPE html>
<html lang="<?= $lang ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= h($T['title']) ?></title>
    <meta name="description" content="<?= h($T['desc']) ?>">
    <meta name="theme-color" content="#c7d5d4">
    <?= head_alternates('', $lang) ?>

    <meta property="og:type" content="website">
    <meta property="og:site_name" content="<?= h(SITE_NAME) ?>">
    <meta property="og:title" content="<?= h($T['title']) ?>">
    <meta property="og:description" content="<?= h($T['desc']) ?>">
    <meta property="og:url" content="<?= h(lapa_url('', $lang)) ?>">
    <meta property="og:locale" content="<?= $T['loc'] ?>">
    <?= jakokuva_tagit('images/sakums_og.jpg', $T['title']) ?>
    <?= sakums_ld($T['desc'], $lang) ?>
    <?= ikonit() ?>
    <?= head_fonts() ?>

    <link rel="stylesheet" href="<?= h(asset('pamats.css')) ?>">
    <link rel="stylesheet" href="<?= h(asset('sakums.css')) ?>">
    <script src="<?= h(asset('sakums.js')) ?>" defer></script>
</head>
<body class="sakums">
<div class="karte">
    <svg viewBox="-251 20 993 620" preserveAspectRatio="xMinYMid slice" role="img" aria-label="<?= h($T['kartta']) ?>">
        <rect class="kt-meri" x="-600" y="-300" width="2200" height="1400"/>
        <?= $pohja ?>
        <?= $nastat ?>
    </svg>
</div>
<main class="sakums__sisus" id="saturs">
    <div class="sakums__yla">
        <span class="sakums__tekija">Marko Nakari (Mana)</span>
        <?= kielivalitsin('', $lang) ?>
    </div>
    <h1 class="sakums__logo"><?= str_replace('<svg ', '<svg aria-label="' . h(SITE_NAME) . '" ', trim((string) file_get_contents(__DIR__ . '/images/logo/logo.svg'))) ?></h1>
    <p class="sakums__intro"><?= h($T['intro']) ?></p>
<?php foreach ($ryhmat as $ryhma => $lista): ?>
    <section class="ryhma" aria-labelledby="r-<?= $ryhma ?>">
        <h2 id="r-<?= $ryhma ?>"><?= h($T['ryhmat'][$ryhma]) ?></h2>
        <ul>
<?php foreach ($lista as $o): ?>
            <li><a href="<?= h(mv_osio_url($o, $lang)) ?>" data-osio="<?= h($o['id']) ?>"><?= zime_svg($o['zime'], 'ryhma__z') ?><span class="ryhma__t"><?= h($o['nimi'][$lang]) ?></span><span class="ryhma__k"><?= h($o['kuvaus'][$lang]) ?></span></a></li>
<?php endforeach; ?>
        </ul>
    </section>
<?php endforeach; ?>
    <footer class="sakums__ala">
        <div class="josta" aria-hidden="true"><?php foreach ($josta as $z) { echo zime_svg($z, 'josta__z'); } ?></div>
        <p><?= h($T['tyo']) ?>: <a href="<?= h(md_url('', $lang)) ?>">manalasdungeon.lv</a></p>
        <p class="sakums__copy">© <?= date('Y') ?> Marko Nakari · <a href="<?= h(lapa_url('privatums', $lang)) ?>"><?= h($T['privatums']) ?></a></p>
    </footer>
</main>
</body>
</html>
