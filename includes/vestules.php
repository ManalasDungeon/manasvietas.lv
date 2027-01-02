<?php
/**
 * Raksti man — yksityiset postikortit (30.12.2026).
 *
 * Kortti tallentuu tauluun `vestules` (sama kanta kuin blogi ja vieraskirja) ja lähtee sähköpostina ylläpitäjälle.
 * Kanta on varmistus: joulukuussa 2026 palautteet eivät tulleet perille, kun postin edelleenlähetys katkesi.
 * Ylläpito: manalasdungeon.lv/vestules_admin.php (passkey); sama taulun määrittely siellä.
 * Kortit poistuvat 12 kuukauden jälkeen, IP-tiiviste vuorokauden jälkeen (tietosuojasivu kertoo saman).
 */
require_once __DIR__ . '/osiot.php';

const VESTULES_TEMATI    = ['vieta', 'vitrupe', 'joga', 'kluda', 'cits'];
/** Sivut, joiden linkistä kortti voidaan avata (?no=…); zina myös muodossa zina-ID. */
const VESTULES_LAPAS     = ['sakums', 'vitrupe', 'vidzeme', 'karte', 'celojums', 'joga', 'joga-nidra', 'pranajama', 'blogi', 'zina', 'viesu_gramata', 'privatums'];
/** Lähtösivun mukaan valmiiksi valittu aihe. */
const VESTULES_LAPA_TEMATS = ['vitrupe' => 'vitrupe', 'vidzeme' => 'vieta', 'karte' => 'vieta', 'celojums' => 'vieta',
                              'joga' => 'joga', 'joga-nidra' => 'joga', 'pranajama' => 'joga'];
const VESTULES_MAX_VARDS  = 60;
const VESTULES_MAX_EPASTS = 120;
const VESTULES_MAX_TEKSTS = 2000;
const VESTULES_MAX_SAITES = 2;
const VESTULES_MIN_SEK    = 3;    // lomakkeen avaamisesta lähetykseen vähintään (nopeampi = botti)
const VESTULES_IP_VALI    = 60;   // sama IP: vähintään näin monta sekuntia korttien välillä
const VESTULES_IP_DIENA   = 5;    // sama IP: enintään näin monta korttia vuorokaudessa
const VESTULES_VISI_DIENA = 40;   // koko sivusto: enintään näin monta korttia vuorokaudessa (postilaatikon suoja)
const VESTULES_NO         = 'noreply@manalasdungeon.lv';
/** Kartan alue (kartes_pamatne.svg): paikkavinkin koordinaattien on oltava tällä alueella. */
const VESTULES_ALUE       = ['lat' => [56.9, 58.15], 'lon' => [23.75, 26.75]];

const VESTULES_DDL = "CREATE TABLE IF NOT EXISTS vestules (
    id        INT UNSIGNED NOT NULL AUTO_INCREMENT,
    vards     VARCHAR(60)  NOT NULL DEFAULT '',
    epasts    VARCHAR(120) NOT NULL DEFAULT '',
    temats    VARCHAR(12)  NOT NULL DEFAULT 'cits',
    teksts    TEXT         NOT NULL,
    lapa      VARCHAR(40)  NOT NULL DEFAULT '',
    vieta     VARCHAR(60)  NOT NULL DEFAULT '',
    lat       DECIMAL(7,4) NULL,
    lon       DECIMAL(7,4) NULL,
    atbilde   TINYINT(1)   NOT NULL DEFAULT 0,
    valoda    CHAR(2)      NOT NULL DEFAULT 'lv',
    izveidots DATETIME     NOT NULL,
    ip_hash   CHAR(64)     NOT NULL DEFAULT '',
    statuss   VARCHAR(10)  NOT NULL DEFAULT 'jauns',
    pasts     TINYINT(1)   NOT NULL DEFAULT 0,
    PRIMARY KEY (id),
    INDEX idx_izveidots (izveidots),
    INDEX idx_statuss (statuss)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";

/** Luo taulun ensimmäisellä käyttökerralla (ei erillistä asennusvaihetta palvelimella). */
function vestules_taula(): void
{
    static $valmis = false;
    if (!$valmis) {
        db()->exec(VESTULES_DDL);
        $valmis = true;
    }
}

/** Aiheiden nimet; ylläpidon posti latviaksi. @return array<string, string> */
function vestules_temati(string $lang): array
{
    return [
        'lv' => ['vieta' => 'Vietas ieteikums', 'vitrupe' => 'Vitrupe vai ceļš', 'joga' => 'Joga un prānājāma', 'kluda' => 'Kļūda vietnē', 'cits' => 'Cits'],
        'en' => ['vieta' => 'Place tip', 'vitrupe' => 'Vitrupe or the route', 'joga' => 'Yoga and pranayama', 'kluda' => 'Mistake on the site', 'cits' => 'Something else'],
        'fi' => ['vieta' => 'Paikkavinkki', 'vitrupe' => 'Vitrupe tai reitti', 'joga' => 'Jooga ja pranayama', 'kluda' => 'Virhe sivulla', 'cits' => 'Muu'],
    ][$lang] ?? [];
}

/** Lähtösivun tunniste (?no=…) tarkistettuna: '' jos tuntematon. */
function vestules_lapa(mixed $no): string
{
    if (!is_string($no) || !preg_match('/^([a-z_]{2,20})(?:-([0-9]{1,7}))?$/', $no, $m) || !in_array($m[1], VESTULES_LAPAS, true)) {
        return '';
    }
    return isset($m[2]) && $m[1] !== 'zina' ? '' : $no;   // numero vain uutiselle
}

/** Lähtösivun osoite (postiin ja paluulinkkiin). */
function vestules_lapa_url(string $lapa, string $lang): string
{
    if ($lapa === '' || $lapa === 'sakums') {
        return lapa_url('', $lang);
    }
    if ($lapa === 'vitrupe') {
        return SITE_URL . 'vitrupe/' . ($lang === SITE_DEFAULT_LANG ? '' : $lang . '/');
    }
    if (preg_match('/^zina-([0-9]+)$/', $lapa, $m)) {
        return SITE_URL . 'blogi/' . $m[1] . ($lang === SITE_DEFAULT_LANG ? '' : '?lang=' . $lang);
    }
    return lapa_url($lapa === 'zina' ? 'blogi' : $lapa, $lang);
}

/**
 * Paikkakunnat, joista lähin kerrotaan paikkavinkin mukana (etusivun kartan paikat + muita Vidzemen kaupunkeja).
 * @return list<array{0: string, 1: float, 2: float}> [nimi, lon, lat]
 */
function vestules_vietas(): array
{
    $v = array_map(static fn(array $p): array => [$p[0], $p[1], $p[2]], mv_paikat());
    return array_merge($v, [
        ['Ainaži', 24.359, 57.864], ['Staicele', 24.748, 57.836], ['Aloja', 24.876, 57.767], ['Mazsalaca', 25.055, 57.862],
        ['Rūjiena', 25.327, 57.897], ['Saulkrasti', 24.414, 57.264], ['Smiltene', 25.902, 57.424], ['Strenči', 25.686, 57.627],
    ]);
}

/** Etäisyys kilometreinä (haversine). */
function vestules_km(float $lat1, float $lon1, float $lat2, float $lon2): float
{
    $r = 6371.0;
    $dLat = deg2rad($lat2 - $lat1);
    $dLon = deg2rad($lon2 - $lon1);
    $a = sin($dLat / 2) ** 2 + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($dLon / 2) ** 2;
    return 2 * $r * asin(min(1.0, sqrt($a)));
}

/** Lähin paikkakunta. @return array{0: string, 1: float} [nimi, km] */
function vestules_tuvaka(float $lat, float $lon): array
{
    $paras = ['', INF];
    foreach (vestules_vietas() as [$nimi, $plon, $plat]) {
        $km = vestules_km($lat, $lon, $plat, $plon);
        if ($km < $paras[1]) {
            $paras = [$nimi, $km];
        }
    }
    return $paras;
}

/** Koordinaatit lomakkeelta: [lat, lon] neljällä desimaalilla tai null, jos puuttuu tai kartan ulkopuolella. @return array{0: float, 1: float}|null */
function vestules_koordinaatit(mixed $lat, mixed $lon): ?array
{
    if (!is_string($lat) || !is_string($lon) || !is_numeric($lat) || !is_numeric($lon)) {
        return null;
    }
    $la = round((float) $lat, 4);
    $lo = round((float) $lon, 4);
    $a = VESTULES_ALUE;
    return ($la >= $a['lat'][0] && $la <= $a['lat'][1] && $lo >= $a['lon'][0] && $lo <= $a['lon'][1]) ? [$la, $lo] : null;
}

/** Poistaa ohjausmerkit (myös rivinvaihdot) — otsakkeisiin ja yhden rivin kenttiin. */
function vestules_rinda(string $s): string
{
    return trim(preg_replace('/[\x00-\x1F\x7F]+/u', ' ', $s) ?? '');
}

/**
 * Lomakkeen tarkistus. Palauttaa [puhdistetut arvot, virheavaimet].
 * @param array<string, mixed> $post
 * @return array{0: array{vards: string, epasts: string, temats: string, teksts: string, atbilde: bool, lat: ?float, lon: ?float, vieta: string}, 1: list<string>}
 */
function vestules_parbaude(array $post): array
{
    $s = static fn(string $k): string => is_string($post[$k] ?? null) ? $post[$k] : '';
    $vards  = trim(str_replace(['<', '>', '"'], '', vestules_rinda($s('vards'))));
    $epasts = vestules_rinda($s('epasts'));
    $temats = in_array($s('temats'), VESTULES_TEMATI, true) ? $s('temats') : 'cits';
    $teksts = str_replace(["\r\n", "\r"], "\n", $s('teksts'));
    $teksts = trim(preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/u', '', $teksts) ?? '');
    $atbilde = $s('atbilde') === '1';
    $v = ['vards' => $vards, 'epasts' => $epasts, 'temats' => $temats, 'teksts' => $teksts, 'atbilde' => $atbilde,
          'lat' => null, 'lon' => null, 'vieta' => ''];
    $kludas = [];
    if (mb_strlen($vards) > VESTULES_MAX_VARDS) {
        $kludas[] = 'vards';
    }
    if ($epasts !== '' && (mb_strlen($epasts) > VESTULES_MAX_EPASTS || !filter_var($epasts, FILTER_VALIDATE_EMAIL))) {
        $kludas[] = 'epasts';
    } elseif ($atbilde && $epasts === '') {
        $kludas[] = 'epasts_vajag';
    }
    $garums = mb_strlen($teksts);
    if ($garums < 3 || $garums > VESTULES_MAX_TEKSTS) {
        $kludas[] = 'teksts';
    } elseif (preg_match_all('~https?://|www\.~i', $teksts) > VESTULES_MAX_SAITES) {
        $kludas[] = 'saites';
    }
    if ($temats === 'vieta' && ($k = vestules_koordinaatit($post['lat'] ?? null, $post['lon'] ?? null)) !== null) {
        [$v['lat'], $v['lon']] = $k;
        $v['vieta'] = vestules_tuvaka($k[0], $k[1])[0];
    }
    return [$v, $kludas];
}

/**
 * Pyyntöraja kannasta: 'ok' | 'vali' (liian pian edellisestä) | 'diena' (vuorokauden raja täynnä).
 * Vanhoista korteista IP-tiiviste tyhjennetään ensin (tarvitaan vain vuorokauden rajoihin).
 */
function vestules_robeza(string $ipHash): string
{
    db()->exec("UPDATE vestules SET ip_hash = '' WHERE ip_hash <> '' AND izveidots < (NOW() - INTERVAL 1 DAY)");
    $st = db()->prepare('SELECT COALESCE(SUM(izveidots > (NOW() - INTERVAL ' . VESTULES_IP_VALI . ' SECOND)), 0) AS tuore, COUNT(*) AS vrk
                         FROM vestules WHERE ip_hash = ? AND izveidots > (NOW() - INTERVAL 1 DAY)');
    $st->execute([$ipHash]);
    $oma = $st->fetch(PDO::FETCH_ASSOC) ?: ['tuore' => 0, 'vrk' => 0];
    $visi = (int) db()->query('SELECT COUNT(*) FROM vestules WHERE izveidots > (NOW() - INTERVAL 1 DAY)')->fetchColumn();
    if ((int) $oma['tuore'] > 0) {
        return 'vali';
    }
    return ((int) $oma['vrk'] >= VESTULES_IP_DIENA || $visi >= VESTULES_VISI_DIENA) ? 'diena' : 'ok';
}

/** RFC 2047 -koodaus UTF-8:lle, pilkottuna alle 75 merkin osiin merkkirajoja rikkomatta. */
function vestules_galvene(string $s): string
{
    $osat = [];
    $puskuri = '';
    foreach (mb_str_split($s, 1, 'UTF-8') as $m) {
        if (strlen($puskuri . $m) > 45) {
            $osat[] = $puskuri;
            $puskuri = '';
        }
        $puskuri .= $m;
    }
    if ($puskuri !== '') {
        $osat[] = $puskuri;
    }
    return implode("\r\n ", array_map(static fn(string $o): string => '=?UTF-8?B?' . base64_encode($o) . '?=', $osat));
}

/**
 * Tallentaa kortin ja lähettää sen ylläpitäjälle. Palauttaa kortin id:n.
 * @param array{vards: string, epasts: string, temats: string, teksts: string, atbilde: bool, lat: ?float, lon: ?float, vieta: string} $v
 */
function vestules_saglabat(array $v, string $lapa, string $lang, string $ipHash): int
{
    db()->exec('DELETE FROM vestules WHERE izveidots < (NOW() - INTERVAL 12 MONTH)');   // säilytysaika (tietosuojasivu)
    $st = db()->prepare('INSERT INTO vestules (vards, epasts, temats, teksts, lapa, vieta, lat, lon, atbilde, valoda, izveidots, ip_hash)
                         VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW(), ?)');
    $st->execute([$v['vards'], $v['epasts'], $v['temats'], $v['teksts'], $lapa, $v['vieta'], $v['lat'], $v['lon'],
                  $v['atbilde'] ? 1 : 0, $lang, $ipHash]);
    $id = (int) db()->lastInsertId();

    $kam = admin_mail();
    if ($kam !== '') {
        $tem = vestules_temati('lv')[$v['temats']] ?? $v['temats'];
        $kas = $v['vards'] !== '' ? $v['vards'] : 'bez vārda';
        $teksts  = "Jauna pastkarte no vietnes manāsvietās.lv\n\n";
        $teksts .= "Temats: {$tem}\n";
        $teksts .= "Vārds: {$kas}\n";
        $teksts .= 'E-pasts: ' . ($v['epasts'] !== '' ? $v['epasts'] : '—') . "\n";
        $teksts .= 'Vēlas atbildi: ' . ($v['atbilde'] ? 'jā' : 'nē') . "\n";
        $teksts .= 'Valoda: ' . $lang . "\n";
        if ($lapa !== '') {
            $teksts .= 'Atvērts no lapas: ' . vestules_lapa_url($lapa, 'lv') . "\n";
        }
        if ($v['lat'] !== null && $v['lon'] !== null) {
            $teksts .= sprintf("Vieta kartē: %s (%.4f, %.4f)\nhttps://www.openstreetmap.org/?mlat=%.4f&mlon=%.4f#map=13/%.4f/%.4f\n",
                $v['vieta'], $v['lat'], $v['lon'], $v['lat'], $v['lon'], $v['lat'], $v['lon']);
        }
        $teksts .= "\n{$v['teksts']}\n\n—\nVisas pastkartes: " . MD_URL . "vestules_admin.php\n";
        /* Lähettäjän nimi RFC 2047 -koodattuna: raakana UTF-8:na ā näkyi postiohjelmissa muodossa "ManÄ s" (30.12.) */
        $galvenes  = 'From: ' . vestules_galvene(SITE_NAME) . ' <' . VESTULES_NO . ">\r\n";
        if ($v['epasts'] !== '') {
            $galvenes .= 'Reply-To: ' . ($v['vards'] !== '' ? vestules_galvene($v['vards']) . ' ' : '') . '<' . $v['epasts'] . ">\r\n";
        }
        $galvenes .= "Content-Type: text/plain; charset=UTF-8\r\nContent-Transfer-Encoding: 8bit\r\nX-Mailer: PHP";
        $ok = @mail($kam, vestules_galvene("Pastkarte: {$tem} — {$kas}"), $teksts, $galvenes, '-f' . VESTULES_NO);
        if ($ok) {
            db()->prepare('UPDATE vestules SET pasts = 1 WHERE id = ?')->execute([$id]);
        }
    }
    return $id;
}
