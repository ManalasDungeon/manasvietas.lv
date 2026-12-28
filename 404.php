<?php
/** Sivua ei löydy: kartan sävyinen ilmoitus ja linkki etusivulle kävijän kielellä. */
require_once __DIR__ . '/includes/bootstrap.php';
require_once __DIR__ . '/includes/zimes.php';
http_response_code(404);
$lang = site_lang();
$T = [
    'lv' => ['t' => 'Šī vieta nav kartē', 'p' => 'Lapa, ko meklē, nav atrodama. Varbūt tā ir pārvietota.', 'a' => 'Uz sākumlapu'],
    'en' => ['t' => 'This place is not on the map', 'p' => 'The page you are looking for cannot be found. It may have moved.', 'a' => 'To the home page'],
    'fi' => ['t' => 'Tätä paikkaa ei ole kartalla', 'p' => 'Etsimääsi sivua ei löydy. Se on ehkä siirretty.', 'a' => 'Etusivulle'],
][$lang];
?><!DOCTYPE html>
<html lang="<?= $lang ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title><?= h($T['t']) ?> — <?= h(SITE_NAME) ?></title>
    <link rel="icon" href="/favicon.svg" type="image/svg+xml">
    <link rel="stylesheet" href="/fonts/fonts.css">
    <link rel="stylesheet" href="/<?= h(asset('pamats.css')) ?>">
    <link rel="stylesheet" href="/<?= h(asset('kluda.css')) ?>">
</head>
<body class="kluda">
<main id="saturs">
    <?= zime_svg('krustu-krusts', 'zime kluda__z') ?>
    <h1><?= h($T['t']) ?></h1>
    <p><?= h($T['p']) ?></p>
    <p><a href="<?= h(lapa_url('', $lang)) ?>"><?= h($T['a']) ?></a></p>
</main>
</body>
</html>
