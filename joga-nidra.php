<?php
require_once __DIR__ . '/includes/apaksl.php';   // manāsvietās.lv: osoitteet, paluulinkki, alatunniste, metatiedot
require_once __DIR__ . '/includes/zimes.php';
/**
 * Joga nidra latviski — oma sivu (2.1.2027, siirretty joogasivun osiosta). Kolmikielinen lv/en/fi, ?lang=en / ?lang=fi.
 * Rakenne: yötaivaan yläosa → prakse: soitin + kahdeksan vaihetta äänitteen kappaleina (napautus hyppää kohtaan,
 * soiva vaihe korostuu; joga-nidra.js) → pirms sāc + turvahuomautus → prakses teksts → kas ir joga nidra → pētījumi →
 * Asana-asema → lähteet ja linkit Joga- ja Prānājāma-sivuille.
 * Ääni audio/joga-nidra-lv.mp3 (Piper Aivars, 20 min; scripts/nidra/koosta.py), teksti includes/nidra_teksts_lv.php.
 * Vaiheiden alut (s) mitattu äänitteestä: äänimaljojen iskut (vaiheet 1–7) ja paluuvaiheen ensimmäinen lause (8).
 * Merkki: Pilna Mēness zīme (täysikuu).
 */

/* ---- Kieli ---- */
$supported = ['lv', 'en', 'fi'];
$lang = $_GET['lang'] ?? 'lv';
if (!in_array($lang, $supported, true)) { $lang = 'lv'; }
$homeUrl = lapa_url('', $lang);
$sivuUrl = page_url('joga-nidra', $lang);
$joogaUrl = page_url('joga', $lang);

const ND_AANI = 'audio/joga-nidra-lv.mp3';
const ND_KESTO = 1202;                                            // s (20:02)
const ND_VAIHEET = [0, 198, 280, 594, 750, 852, 1035, 1084];     // vaiheiden alut sekunteina, järjestys = 'nidra_v'

/* Tutkimuslähteet (DOI) — järjestys sama kuin 'nidra_tutk'-listassa */
$NIDRA_LAHTEET = [
    ['Ghai ym., Annals of the New York Academy of Sciences 2025', 'https://doi.org/10.1111/nyas.70149'],
    ['Systemaattinen katsaus (RCT), 2025', 'https://doi.org/10.1177/27683605251390728'],
    ['Journal of Ayurveda and Integrative Medicine 2024', 'https://doi.org/10.1016/j.jaim.2023.100882'],
    ['Kjaer ym., Cognitive Brain Research 2002', 'https://doi.org/10.1016/s0926-6410(01)00106-9'],
];
$STUDIO_TAPAHTUMAT = 'https://www.asana-asema.fi/tulevattapahtumat';   // pop up -tunnit, myös jooganidra

/* ---- Käännökset: sivun omat avaimet + joogasivulta siirretyt tekstit ---- */
$TT = [
  'lv' => [
    'loc' => 'lv_LV',
    'title' => 'Joga nidra latviski – 20 minūšu vadīta prakse — Manās vietās',
    'desc' => 'Joga nidra latviešu valodā: 20 minūšu vadīta dziļas atpūtas prakse ar garām klusuma pauzēm, astoņi posmi, prakses teksts un ko saka pētījumi.',
    'back' => koti_teksti('lv'), 'home_btn' => koti_teksti('lv', true),
    'eyebrow' => 'Joga · dziļa atpūta', 'h1' => 'Joga nidra latviski', 'joga' => 'Joga', 'pj' => 'Prānājāma',
    'lead' => 'Ceļojums dziļā atpūtā — 20 minūšu vadīta prakse guļus, lēnā tempā un ar garām klusuma pauzēm.',
    'nav' => ['prakse' => 'Prakse', 'pirms' => 'Pirms sāc', 'kas' => 'Kas ir joga nidra', 'petijumi' => 'Pētījumi'],
    'h_prakse' => 'Vadīta prakse', 'posmi_hint' => 'Pieskaries posmam, lai ierakstā pārietu uz tā sākumu.',
    'h_pirms' => 'Pirms sāc', 'h_kas' => 'Kas ir joga nidra', 'h_studio' => 'Asana-asema, Heinola',
    'lisaa' => 'Vēl par jogu un elpu', 'og_alt' => 'Joga nidra latviski — nakts debesis ar pilnmēness zīmi',
  ],
  'en' => [
    'loc' => 'en_GB',
    'title' => 'Yoga Nidra in Latvian – a 20-minute guided practice — Manās vietās',
    'desc' => 'Yoga nidra in Latvian: a 20-minute guided deep-rest practice with long silent pauses, the eight stages, the full transcript and what research says.',
    'back' => koti_teksti('en'), 'home_btn' => koti_teksti('en', true),
    'eyebrow' => 'Yoga · deep rest', 'h1' => 'Yoga Nidra in Latvian', 'joga' => 'Yoga', 'pj' => 'Pranayama',
    'lead' => 'A journey into deep rest — a 20-minute guided practice lying down, at a slow pace with long silent pauses. The voice speaks Latvian; the stages and the transcript help you follow.',
    'nav' => ['prakse' => 'Practice', 'pirms' => 'Before you begin', 'kas' => 'What is yoga nidra', 'petijumi' => 'Research'],
    'h_prakse' => 'Guided practice', 'posmi_hint' => 'Tap a stage to jump to its start in the recording.',
    'h_pirms' => 'Before you begin', 'h_kas' => 'What is yoga nidra', 'h_studio' => 'Asana-asema, Heinola',
    'lisaa' => 'More on yoga and breath', 'og_alt' => 'Yoga Nidra in Latvian — a night sky with the full-moon sign',
  ],
  'fi' => [
    'loc' => 'fi_FI',
    'title' => 'Yoga Nidra latviaksi – 20 minuutin ohjattu harjoitus — Manās vietās',
    'desc' => 'Yoga Nidra latviaksi: 20 minuutin ohjattu syvän levon harjoitus pitkin hiljaisin tauoin, kahdeksan vaihetta, harjoituksen teksti ja mitä tutkimus kertoo.',
    'back' => koti_teksti('fi'), 'home_btn' => koti_teksti('fi', true),
    'eyebrow' => 'Jooga · syvä lepo', 'h1' => 'Yoga Nidra latviaksi', 'joga' => 'Jooga', 'pj' => 'Pranayama',
    'lead' => 'Matka syvään lepoon — 20 minuutin ohjattu harjoitus makuullaan, hitaasti ja pitkin hiljaisin tauoin. Ääni puhuu latviaa; vaiheet ja teksti auttavat seuraamaan.',
    'nav' => ['prakse' => 'Harjoitus', 'pirms' => 'Ennen kuin aloitat', 'kas' => 'Mitä Yoga Nidra on', 'petijumi' => 'Tutkimus'],
    'h_prakse' => 'Ohjattu harjoitus', 'posmi_hint' => 'Napauta vaihetta, niin äänite siirtyy sen alkuun.',
    'h_pirms' => 'Ennen kuin aloitat', 'h_kas' => 'Mitä Yoga Nidra on', 'h_studio' => 'Asana-asema, Heinola',
    'lisaa' => 'Lisää joogasta ja hengityksestä', 'og_alt' => 'Yoga Nidra latviaksi — yötaivas ja täysikuun merkki',
  ],
];
$T = array_merge((require __DIR__ . '/includes/nidra_tekstit.php')[$lang], $TT[$lang]);
$teksts = require __DIR__ . '/includes/nidra_teksts_lv.php';
$ogKuva = 'images/joga_nidra_og.jpg';

/** mm:ss */
function nd_aika(int $s): string { return intdiv($s, 60) . ':' . str_pad((string) ($s % 60), 2, '0', STR_PAD_LEFT); }
/** Sanskritin sanat kielimerkinnällä (ruudunlukija ääntää oikein). */
function nd_sa(string $teksti): string
{
    $sanat = ['śavāsana', 'nyāsa', 'pratyāhāra', 'samādhi', 'Yoganidrā', 'saṅkalpas', 'saṅkalpu', 'saṅkalpa', 'Saṅkalpa'];
    return strtr(h($teksti), array_combine($sanat, array_map(static fn ($w) => '<span lang="sa-Latn">' . $w . '</span>', $sanat)));   // strtr: yksi läpikäynti, ei sisäkkäisiä
}

$aaniLd = ['@type' => 'AudioObject', 'name' => $T['h1'], 'description' => $T['nidra_audio'][1],
           'contentUrl' => SITE_URL . ND_AANI, 'encodingFormat' => 'audio/mpeg', 'duration' => 'PT20M2S',
           'inLanguage' => 'lv', 'transcript' => implode("\n\n", $teksts)];
?>
<!DOCTYPE html>
<html lang="<?= $lang ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= h($T['title']) ?></title>
    <meta name="description" content="<?= h($T['desc']) ?>">
    <meta name="author" content="Marko Nakari">
    <meta name="robots" content="index, follow">
    <?= teemavari('#1b2238') ?>
    <?= head_alternates('joga-nidra', $lang) ?>
    <meta property="og:type" content="article">
    <meta property="og:site_name" content="<?= h(SITE_NAME) ?>">
    <meta name="title" property="og:title" content="<?= h($T['title']) ?>">
    <meta name="description" property="og:description" content="<?= h($T['desc']) ?>">
    <meta property="og:url" content="<?= h($sivuUrl) ?>">
    <meta property="og:locale" content="<?= h($T['loc']) ?>">
    <?= jakokuva_tagit($ogKuva, $T['og_alt']) ?>
    <?= sivu_ld('WebPage', $T['h1'], $T['desc'], $sivuUrl, $lang, [[$T['joga'], $joogaUrl]],
        ['about' => ['@type' => 'Thing', 'name' => 'Yoga nidra'], 'mainEntity' => $aaniLd]) ?>

    <?= apaksl_head() ?>

    <link rel="stylesheet" href="/<?= h(asset('joga.css')) ?>">
    <link rel="stylesheet" href="/<?= h(asset('joga-nidra.css')) ?>">
</head>
<body class="jg-body nd-body">
<?= ohituslinkki($lang) ?>

    <?= takaisin_linkki($homeUrl, $T['back'], 'tumma', 'jg-back') ?>
    <?= kielivalitsin('joga-nidra', $lang, 'jg-lang', 'tumss') ?>

    <!-- ===== Yötaivas ===== -->
    <header class="nd-hero">
        <div class="nd-hero__text">
            <span class="nd-kuu" aria-hidden="true"><?= zime_svg('pilna-meness', 'nd-kuu__zime') ?></span>
            <p class="jg-eyebrow nd-eyebrow"><?= h($T['eyebrow']) ?></p>
            <h1 class="nd-title"><?= h($T['h1']) ?></h1>
            <p class="nd-lead"><?= h($T['lead']) ?></p>
            <nav class="nd-toc" aria-label="<?= h($T['h1']) ?>">
                <?php foreach ($T['nav'] as $id => $label): ?>
                <a href="#<?= $id ?>"><?= h($label) ?></a>
                <?php endforeach; ?>
            </nav>
        </div>
    </header>

    <main id="sisalto" tabindex="-1" class="jg-main nd-main">

        <!-- ===== Prakse: soitin + kahdeksan vaihetta kappaleina ===== -->
        <section class="nd-prakse" id="prakse" aria-labelledby="prakse-h">
            <figure class="nd-aani" aria-labelledby="prakse-h">
                <h2 class="nd-aani__h" id="prakse-h"><?= h($T['h_prakse']) ?> <span class="nd-aani__kesto">· <?= h(nd_aika(ND_KESTO)) ?></span></h2>
                <p class="nd-aani__p"><?= h($T['nidra_audio'][1]) ?></p>
                <audio controls preload="none" src="<?= h(asset(ND_AANI)) ?>"><?= h($T['nidra_audio'][4]) ?></audio>
                <p class="nd-aani__lataa"><a href="<?= h(asset(ND_AANI)) ?>" download="joga-nidra-latviski.mp3"><?= h($T['nidra_audio'][2]) ?></a></p>
            </figure>

            <div class="nd-posmi-kehys">
                <h2 class="jg-h3 nd-h3"><?= h($T['h_nidra_v']) ?></h2>
                <p class="jg-sub"><?= h($T['nidra_v_sub']) ?> <span class="nd-vihje"><?= h($T['posmi_hint']) ?></span></p>
                <ol class="nd-posmi">
                    <?php foreach ($T['nidra_v'] as $i => [$nimi, $teksti]): $t = ND_VAIHEET[$i] ?? 0; ?>
                    <li>
                        <a class="nd-posms" href="<?= h(asset(ND_AANI)) ?>#t=<?= $t ?>" data-t="<?= $t ?>">
                            <span class="nd-posms__nr" aria-hidden="true"><?= $i + 1 ?></span>
                            <span class="nd-posms__nimi"><?= nd_sa($nimi) ?></span>
                            <span class="nd-posms__laiks"><time datetime="PT<?= intdiv($t, 60) ?>M<?= $t % 60 ?>S"><?= h(nd_aika($t)) ?></time></span>
                            <span class="nd-posms__teksti"><?= nd_sa($teksti) ?></span>
                        </a>
                    </li>
                    <?php endforeach; ?>
                </ol>
            </div>
        </section>

        <!-- ===== Pirms sāc + turvahuomautus ===== -->
        <section class="jg-section nd-osio" id="pirms" aria-labelledby="pirms-h">
            <h2 class="jg-h2" id="pirms-h"><?= h($T['h_pirms']) ?></h2>
            <div class="jg-nidra__ala">
                <div class="jg-nidra__kokeile">
                    <ul>
                        <?php foreach ($T['nidra_k'] as $k): ?>
                        <li><?= nd_sa($k) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                <p class="jg-nidra__huom" role="note"><?= h($T['nidra_huom']) ?></p>
            </div>
            <details class="jg-nidra__teksts nd-teksts">
                <summary><?= h($T['nidra_audio'][3]) ?></summary>
                <div lang="lv" tabindex="0" role="region" aria-label="<?= h($T['nidra_audio'][3]) ?>">
                    <?php foreach ($teksts as $kappale): ?>
                    <p><?= nd_sa($kappale) ?></p>
                    <?php endforeach; ?>
                </div>
            </details>
        </section>

        <!-- ===== Kas ir joga nidra ===== -->
        <section class="jg-section jg-nidra nd-osio" id="kas" aria-labelledby="kas-h">
            <h2 class="jg-h2" id="kas-h"><?= h($T['h_kas']) ?></h2>
            <div class="jg-nidra__intro">
                <?php foreach ($T['nidra_p'] as $p): ?>
                <p><?= nd_sa($p) ?></p>
                <?php endforeach; ?>
            </div>
            <p class="jg-nidra__hiillos"><a href="<?= h($joogaUrl) ?>#core"><?= h($T['nidra_ogles']) ?></a></p>
        </section>

        <!-- ===== Pētījumi ===== -->
        <section class="jg-section nd-osio" id="petijumi" aria-labelledby="petijumi-h">
            <h2 class="jg-h2" id="petijumi-h"><?= h($T['h_nidra_t']) ?></h2>
            <p class="jg-sub"><?= h($T['nidra_t_sub']) ?></p>
            <ul class="jg-tutk">
                <?php foreach ($T['nidra_tutk'] as $i => [$aihe, $teksti]): ?>
                <li class="jg-tutk__k">
                    <span class="jg-tutk__aihe"><?= h($aihe) ?></span>
                    <span class="jg-tutk__teksti"><?= h($teksti) ?></span>
                    <a class="jg-tutk__lahde" href="<?= h($NIDRA_LAHTEET[$i][1]) ?>" target="_blank" rel="noopener"><?= h($NIDRA_LAHTEET[$i][0]) ?> <span aria-hidden="true">↗&#xFE0E;</span></a>
                </li>
                <?php endforeach; ?>
            </ul>
        </section>

        <!-- ===== Asana-asema, lähteet ja linkit ===== -->
        <section class="jg-section nd-osio" aria-labelledby="studio-h">
            <div class="jg-nidra__studio">
                <h2 class="nd-studio__h" id="studio-h"><?= h($T['h_studio']) ?></h2>
                <p><?= str_replace(['Asana-asemalla', 'Asana-asemā', 'Asana-asema'], ['<span class="jg-nowrap">Asana-asemalla</span>', '<span class="jg-nowrap">Asana-asemā</span>', '<span class="jg-nowrap">Asana-asema</span>'], h($T['nidra_studio'][0])) ?></p>
                <a class="jg-nidra__nappi" href="<?= h($STUDIO_TAPAHTUMAT) ?>" target="_blank" rel="noopener"><?= h($T['nidra_studio'][1]) ?> <span aria-hidden="true">↗&#xFE0E;</span></a>
            </div>
            <p class="jg-nidra__lahde"><?= h($T['nidra_lahde']) ?></p>
            <nav class="nd-silta" aria-label="<?= h($T['lisaa']) ?>">
                <span class="nd-silta__h"><?= h($T['lisaa']) ?>:</span>
                <a href="<?= h($joogaUrl) ?>"><?= zime_svg('austras-koks', 'nd-silta__z') ?><?= h($T['joga']) ?></a>
                <a href="<?= h(page_url('pranajama', $lang)) ?>"><?= zime_svg('meness-krusts', 'nd-silta__z') ?><?= h($T['pj']) ?></a>
            </nav>
        </section>

    </main>

    <?= alatunniste($lang, 'tumma', 'jg-footer',
        '<a class="jg-footer-link" href="' . h($homeUrl) . '"><span class="jg-arrow" aria-hidden="true">&larr;</span> ' . h($T['home_btn']) . '</a>') ?>

<script src="/<?= h(asset('joga-nidra.js')) ?>" defer></script>
</body>
</html>
