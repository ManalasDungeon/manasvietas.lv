<?php
/**
 * Latvju zīmes — perinteiset latvialaiset merkit.
 *
 * Muodot ja nimet noudattavat zimes.id.lv:n merkkiluetteloa (piirretty uudelleen omin viivoin
 * 1.1.2027). Jokainen merkki on pieni SVG-sisältö (viewBox 0 0 100 100, viiva currentColor,
 * .t = täyte, .s = ohuempi viiva tiheille merkeille). Etusivulla jokaisella osiolla on oma merkki
 * (listassa ja kartan nastassa), ja koristenauhassa näkyvät kaikki.
 */

/** @return list<array{0: string, 1: string}> [tunniste, SVG:n sisältö] */
function latvju_zimes(): array
{
    return [
        // Māras zīme: avoin V (maa, aine)
        ['maras-zime', '<path d="M12,12 L50,88 L88,12"/>'],
        // Saules zīme: kahdeksan sädettä ja kahdeksanlehtinen kehä, lehtien väli säteillä
        ['saule', '<path class="s" d="M50,10 V90 M10,50 H90 M22,22 L78,78 M78,22 L22,78"/>'
            . '<path class="s" d="M50,24 A10.6,10.6 0 0 1 68.4,31.6 A10.6,10.6 0 0 1 76,50 A10.6,10.6 0 0 1 68.4,68.4 A10.6,10.6 0 0 1 50,76'
            . ' A10.6,10.6 0 0 1 31.6,68.4 A10.6,10.6 0 0 1 24,50 A10.6,10.6 0 0 1 31.6,31.6 A10.6,10.6 0 0 1 50,24 Z"/>'],
        // Jumis: kaksi ristikkäistä tähkää, yläpäät taipuvat ulos ja alas
        ['jumis', '<path d="M23,77 L77,23 L90,36 M77,77 L23,23 L10,36"/>'],
        // Auseklis: aamutähti neljästä suorasta ja neljästä vinosta viivasta, yhtenä viivana kärjet terävinä
        ['auseklis', '<path class="s" d="M31,12 L88,69 L12,69 L69,12 L69,88 L12,31 L88,31 L31,88 Z"/>'],
        // Zalktis: kulmikas käärme, koukut molemmissa päissä
        ['zalktis', '<path d="M40,62 L28,74 L10,56 L33,33 L67,67 L90,44 L72,26 L60,38"/>'],
        // Austras koks: runko, latvan haarukka ja kaksi koukkupäistä oksaa
        ['austras-koks', '<path d="M50,84 V16 M40,18 L50,28 L60,18 M50,62 L25,37 L11,51 L21,61 M50,62 L75,37 L89,51 L79,61"/>'],
        // Taisnais Māras krusts: suora risti, jokaisen haaran lähellä poikkiviiva
        ['maras-krusts', '<path d="M50,10 V90 M10,50 H90 M38.5,26.5 H61.5 M38.5,73.5 H61.5 M26.5,38.5 V61.5 M73.5,38.5 V61.5"/>'],
        // Mēness krusts: kaksi paria ristikkäisiä vinoviivoja, kaikissa päissä koukku
        ['meness-krusts', '<path class="s" d="M38,6 L27,17 L83,73 L94,62 M6,38 L17,27 L73,83 L62,94 M62,6 L73,17 L17,73 L6,62 M94,38 L83,27 L27,83 L38,94"/>'],
        // Jānis: kolme rengasta, kaula ja haarautuvat jalat
        ['janis', '<g class="s"><circle cx="50" cy="12" r="5"/><circle cx="38" cy="28" r="5"/><circle cx="62" cy="28" r="5"/>'
            . '<path d="M43,40 V60 L26,90 M57,40 V60 L74,90 M38.5,92 L50,72 L61.5,92"/></g>'],
        // Ūsiņš: kaksi yhdensuuntaista vinoviivaa vastakkaisin koukuin ja kaksi poikkiviivaa
        ['usins', '<path class="s" d="M10,62 L18,70 L70,18 L62,10 M90,38 L82,30 L30,82 L38,90 M40,26 L73,59 M27,41 L60,74"/>'],
        // Pilna Mēness zīme: täysikuu — kaksi selätysten olevaa E:tä ja pystyviiva välissä (Yoga Nidra)
        ['pilna-meness', '<path d="M10,11 H36 V89 H10 M10,50 H36 M50,11 V89 M64,11 V89 H90 M64,11 H90 M64,50 H90"/>'],
        // Dievs: avoin Λ (taivaan katto)
        ['dievs', '<path d="M10,84 L50,16 L90,84"/>'],
        // Žagariņš: varsi ja kuusi ylöspäin aukeavaa kulmaa
        ['zagarins', '<path class="s" d="M50,22 V94 M36,8 L50,22 L64,8 M36,20 L50,34 L64,20 M36,32 L50,46 L64,32 M36,44 L50,58 L64,44 M36,56 L50,70 L64,56 M36,68 L50,82 L64,68"/>'],
    ];
}

/** Yksi merkki SVG:nä. Koristetta: aria-hidden. */
function zime_svg(string $id, string $luokka = 'zime'): string
{
    static $kaikki = null;
    $kaikki ??= array_column(latvju_zimes(), 1, 0);
    return '<svg class="' . $luokka . '" viewBox="0 0 100 100" aria-hidden="true" focusable="false">' . ($kaikki[$id] ?? '') . '</svg>';
}
