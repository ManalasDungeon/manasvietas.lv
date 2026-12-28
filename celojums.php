<?php
require_once __DIR__ . '/includes/kanta.php';      // tietokanta, blogikuvat ja alasivun osat
require_once __DIR__ . '/includes/zinas.php';      // blogikuva(): WebP-versiot
/* Ceļojums pa Latviju — matkablogi (17.–24.10.2026, Limbažu + Cēsu novads).
   Sama tietokanta ja sama zinas-taulu kuin uutisilla, suodatettu
   kategorialla 'celojums'. Kuvatuki [kuva:tiedosto.jpg] kuten blogissa.
   Merkinnät lisätään manalasdungeon.lv:n ylläpidossa (kategoria "Ceļojums").
   Siirretty manalasdungeon.lv:ltä 28.12.2026, oma ilme säilyy; skriptit celojums.js:ssä. */
kanta_kayttoon();
katko_suoja();   // tietokantakatko → kolmikielinen 503-sivu tyhjän 500:n sijaan

$lang = site_lang();

/* Matkan kiinteät tiedot */
$DATES  = '17.–24.10.2026';
$REGION = 'Limbažu novads · Cēsu novads';

$TT = [
  'lv' => ['title'=>'Ceļojums pa Latviju','lead'=>'Ceļojuma pieraksti un fotoattēli','desc'=>'Ceļojuma dienasgrāmata — %s, %s: dienas pieraksti un fotogrāfijas no Vidzemes piekrastes un Cēsu puses.','back'=>koti_teksti('lv'),'guest'=>'Atstāj šeit savu komentāru','empty'=>'Ceļojums vēl priekšā — pirmie ieraksti drīz.','loc'=>'lv_LV','fmt'=>'d.m.Y'],
  'en' => ['title'=>'A journey through Latvia','lead'=>'Travel notes and photos','desc'=>'A travel diary — %s, %s: daily notes and photos from the Vidzeme coast and the Cēsis area.','back'=>koti_teksti('en'),'guest'=>'Leave your comment here','empty'=>'The trip is still ahead — first entries coming soon.','loc'=>'en_US','fmt'=>'M j, Y'],
  'fi' => ['title'=>'Matka halki Latvian','lead'=>'Matkamerkinnät ja kuvat','desc'=>'Matkapäiväkirja — %s, %s: päivän merkinnät ja kuvat Vidzemen rannikolta ja Cēsisin seudulta.','back'=>koti_teksti('fi'),'guest'=>'Jätä tänne kommenttisi','empty'=>'Matka on vielä edessä — ensimmäiset merkinnät pian.','loc'=>'fi_FI','fmt'=>'d.m.Y'],
];
$T = $TT[$lang];

function home_url(string $lg): string { return page_url('', $lg); }
function trip_url(string $lg): string { return page_url('celojums', $lg); }

/* Renderöi tekstin: suojaa HTML, muuttaa [kuva:tiedosto.jpg] kuvaksi. */
function render_teksts(string $t): string {
    $s = htmlspecialchars($t, ENT_QUOTES, 'UTF-8');
    $s = nl2br($s);
    // Muuta paljaat URL-osoitteet klikattaviksi linkeiksi
    $s = preg_replace_callback('#\bhttps?://[^\s<]+#', function ($m) {
        $url  = rtrim($m[0], '.,);!?');
        $tail = substr($m[0], strlen($url));
        return '<a href="' . $url . '" target="_blank" rel="noopener">' . $url . '</a>' . $tail;
    }, $s);
    $s = preg_replace_callback('/\[kuva:([A-Za-z0-9_\-.]+)\]/', function ($m) {
        $f = $m[1];
        if (strpos($f, '..') !== false) return '';
        return blogikuva($f, 'cel-fig');
    }, $s);
    $s = preg_replace('#(<br\s*/?>\s*)+<figure#', '<figure', $s);
    $s = preg_replace('#</figure>(\s*<br\s*/?>)+#', '</figure>', $s);
    return $s;
}

/* Matkamerkinnät: uusin ylinnä. Vaihda ASC jos haluat kronologisen (päivä 1 -> N). */
$rows = db()->query(
  "SELECT virsraksts, teksts, izveidots
   FROM zinas WHERE publicets = 1 AND kategorija = 'celojums'
   ORDER BY izveidots DESC, id DESC LIMIT 200"
)->fetchAll();
$kuvaus = sprintf($T['desc'], $REGION, $DATES);   // hakukoneet ja jakaminen: mistä matkassa on kyse
?>
<!DOCTYPE html>
<html lang="<?= $lang ?>">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title><?= e($T['title']) ?> — Manās vietās</title>
<meta name="description" content="<?= e($kuvaus) ?>">
<meta name="author" content="Marko Nakari">
<meta name="robots" content="index, follow">
<?= teemavari() ?>
<?= head_alternates('celojums', $lang) ?><meta property="og:type" content="website">
<meta property="og:site_name" content="<?= e(SITE_NAME) ?>">
<meta property="og:title" content="<?= e($T['title']) ?> — <?= e(SITE_NAME) ?>">
<meta property="og:description" content="<?= e($kuvaus) ?>">
<meta property="og:url" content="<?= e(trip_url($lang)) ?>">
<meta property="og:image" content="<?= e(jakokuva_ulkoinen('images/celojums_bg.jpg')) ?>">
<meta property="og:locale" content="<?= e($T['loc']) ?>">
<meta name="twitter:card" content="summary_large_image">
<?= sivu_ld('Blog', $T['title'], $kuvaus, trip_url($lang), $lang) ?>
<?= apaksl_head() ?>
<link rel="stylesheet" href="/<?= e(asset('celojums.css')) ?>">
</head>
<body>
<?= ohituslinkki($lang) ?>

  <?= takaisin_linkki(home_url($lang), $T['back'], 'tumma', 'cel-back') ?>

  <!-- Kielivalitsin -->
  <?= kielivalitsin('celojums', $lang, 'cel-lang', 'tumss') ?>

  <header class="cel-hero">
    <p class="cel-eyebrow"><?= e($DATES) ?></p>
    <h1><?= e($T['title']) ?></h1>
    <p class="cel-lead"><?= e($T['lead']) ?></p>
    <p class="cel-region"><span class="cel-pin"></span><?= e($REGION) ?></p>
    <div class="cel-vaakunat">
      <a class="cel-vaakuna" href="https://www.limbazunovads.lv/lv" target="_blank" rel="noopener">
        <img src="/<?= e(asset('images/limbazi.webp')) ?>" alt="Limbažu novada ģerbonis" loading="lazy">
        <span class="cel-vaakuna-name">Limbažu novads</span>
      </a>
      <a class="cel-vaakuna" href="https://www.cesis.lv/lv/" target="_blank" rel="noopener">
        <img src="/<?= e(asset('images/cesis.webp')) ?>" alt="Cēsu novada ģerbonis" loading="lazy">
        <span class="cel-vaakuna-name">Cēsu novads</span>
      </a>
    </div>
  </header>

  <main id="sisalto" tabindex="-1" class="cel-wrap">
    <?php if (!$rows): ?>
      <p class="cel-empty"><?= e($T['empty']) ?></p>
    <?php else: foreach ($rows as $r): ?>
      <article class="cel-zina reveal">
        <time class="cel-date"><?= e(date($T['fmt'], strtotime($r['izveidots']))) ?></time>
        <h2 class="cel-title"><?= e($r['virsraksts']) ?></h2>
        <div class="cel-text"><?= render_teksts($r['teksts']) ?></div>
      </article>
    <?php endforeach; endif; ?>
  </main>

  <nav class="cel-bottom" aria-label="<?= e($T['guest']) ?>">
    <a class="cel-btn" href="<?= e(page_url('viesu_gramata', $lang)) ?>"><span class="cel-btn__arrow" aria-hidden="true">&#9998;</span> <?= e($T['guest']) ?></a>
  </nav>

  <?= alatunniste($lang, 'tumss', 'cel-footer') ?>

  <script src="/<?= e(asset('celojums.js')) ?>" defer></script>
</body>
</html>
