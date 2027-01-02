<?php
/**
 * Ceļu kameras — linkkikortti virallisen liikennekartan kelikameroihin (map.transportdata.gov.lv).
 * Kuvia ei näytetä omalla sivulla (käyttöoikeus ei selvä, ja sivusto ei lataa kolmansien osapuolten sisältöä):
 * kortti avaa kartan suoraan oikeaan kohtaan. Talvitila näyttää kamerat ja kelin; linkki on aina talvitilassa.
 *
 * Käyttö: echo celu_kameras($lang, 'piekraste', 'lv');   // Vitrupe: A1 Tūja–Ainaži
 *         echo celu_kameras($lang, 'vidzeme', 'vz');      // Koe Vidzeme: A1 ja A2
 * $etuliite = CSS-luokkien etuliite (Vitrupen oma ilme 'lv', pääsivuston 'vz').
 */

function celu_kameras(string $lang, string $alue, string $etuliite): string
{
    $kartta = [
        'piekraste' => 'https://map.transportdata.gov.lv/public?mode=winter#10/57.62/24.40',
        'vidzeme'   => 'https://map.transportdata.gov.lv/public?mode=winter#8/57.30/25.00',
    ];
    $T = [
        'lv' => [
            'title' => 'Ceļu kameras un braukšanas apstākļi',
            'piekraste' => 'Tiešsaistes kameras uz Tallinas šosejas (A1) starp Tūju un Ainažiem — ceļa segums, sniegs un redzamība pirms brauciena.',
            'vidzeme' => 'Tiešsaistes kameras uz Vidzemes galvenajiem autoceļiem — A1 gar jūru un A2 Cēsu virzienā: ceļa segums, sniegs un redzamība pirms brauciena.',
            'open' => 'Atvērt karti', 'src' => 'Avots: Satiksmes ministrijas un VSIA „Latvijas Valsts ceļi” satiksmes karte',
        ],
        'en' => [
            'title' => 'Road cameras and driving conditions',
            'piekraste' => 'Live cameras on the Tallinn highway (A1) between Tūja and Ainaži — road surface, snow and visibility before you set off.',
            'vidzeme' => 'Live cameras on the main roads of Vidzeme — the A1 along the coast and the A2 towards Cēsis: road surface, snow and visibility before you set off.',
            'open' => 'Open the map', 'src' => 'Source: traffic map of the Latvian Ministry of Transport and Latvian State Roads',
        ],
        'fi' => [
            'title' => 'Tiekamerat ja ajokeli',
            'piekraste' => 'Kelikamerat Tallinnan valtatiellä (A1) Tūjan ja Ainažin välillä — tienpinta, lumi ja näkyvyys ennen lähtöä.',
            'vidzeme' => 'Kelikamerat Vidzemen pääteillä — A1 rannikolla ja A2 Cēsisin suuntaan: tienpinta, lumi ja näkyvyys ennen lähtöä.',
            'open' => 'Avaa kartta', 'src' => 'Lähde: Latvian liikenneministeriön ja Latvijas Valsts ceļin liikennekartta',
        ],
    ];
    $t = $T[$lang] ?? $T['lv'];
    $url = $kartta[$alue] ?? $kartta['piekraste'];
    $e = static fn (string $s): string => htmlspecialchars($s, ENT_QUOTES | ENT_HTML5, 'UTF-8');
    $p = $e($etuliite);
    // Videokameran kuvake (SVG, koriste)
    $ikoni = '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><rect x="2.5" y="6.5" width="13" height="11" rx="2"/><path d="M15.5 10.5l6-3.5v10l-6-3.5z"/></svg>';
    return '<aside class="' . $p . '-kameras" aria-labelledby="' . $p . '-kameras-otsikko">'
        . '<span class="' . $p . '-kameras__ikoni">' . $ikoni . '</span>'
        . '<div class="' . $p . '-kameras__teksti">'
        . '<h3 class="' . $p . '-kameras__otsikko" id="' . $p . '-kameras-otsikko">' . $e($t['title']) . '</h3>'
        . '<p>' . $e($t[$alue] ?? $t['piekraste']) . '</p>'
        . '<p class="' . $p . '-kameras__lahde">' . $e($t['src']) . '</p>'
        . '</div>'
        . '<a class="' . $p . '-kameras__linkki" href="' . $e($url) . '" target="_blank" rel="noopener">' . $e($t['open'])
        . ' <span aria-hidden="true">↗</span></a>'
        . '</aside>';
}
