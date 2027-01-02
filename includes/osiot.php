<?php
/**
 * Etusivun osiot ja kartan paikat.
 *
 * 'url' => [sivu, sivusto]: 'md' = vielä manalasdungeon.lv:llä, 'mv' = siirretty tänne.
 * Kun sivu siirretään, vaihda 'md' → 'mv' (ja lisää 301-ohjaus manalasdungeon.lv:n .htaccessiin).
 * 'zime' = osion latvju zīme (includes/zimes.php); sama merkki kartan nastoissa.
 */

/** @return list<array{id: string, ryhma: string, zime: string, url: array{0: string, 1: string}, nimi: array<string, string>, kuvaus: array<string, string>}> */
function mv_osiot(): array
{
    return [
        ['id' => 'vitrupe', 'ryhma' => 'piekraste', 'zime' => 'saule', 'url' => ['vitrupe/', 'mv'],
         'nimi' => ['lv' => 'Vitrupes pludmale', 'en' => 'Vitrupe beach', 'fi' => 'Vitrupen ranta'],
         'kuvaus' => ['lv' => 'Divpadsmit kilometri akmeņainas jūrmalas starp Tūju un Vitrupi.',
                      'en' => 'Twelve kilometres of stony seashore between Tūja and Vitrupe.',
                      'fi' => 'Kaksitoista kilometriä kivikkoista rantaa Tūjan ja Vitrupen välillä.']],
        ['id' => 'vidzeme', 'ryhma' => 'piekraste', 'zime' => 'maras-zime', 'url' => ['vidzeme', 'mv'],
         'nimi' => ['lv' => 'Piedzīvo Vidzemi', 'en' => 'Experience Vidzeme', 'fi' => 'Koe Vidzeme'],
         'kuvaus' => ['lv' => 'Kur paēst, ko apskatīt un kur pastaigāt piekrastē un Cēsu pusē.',
                      'en' => 'Where to eat, what to see and where to walk on the coast and around Cēsis.',
                      'fi' => 'Missä syödä, mitä nähdä ja missä kävellä rannikolla ja Cēsisin seudulla.']],
        ['id' => 'karte', 'ryhma' => 'piekraste', 'zime' => 'maras-krusts', 'url' => ['karte', 'mv'],
         'nimi' => ['lv' => 'Vidzeme dzīvajā kartē', 'en' => 'Vidzeme on a live map', 'fi' => 'Vidzeme elävällä kartalla'],
         'kuvaus' => ['lv' => 'Laikapstākļi, jūra un upes kartē — divdesmit četras stundas atpakaļ un uz priekšu.',
                      'en' => 'Weather, sea and rivers on a map — twenty-four hours back and ahead.',
                      'fi' => 'Sää, meri ja joet kartalla — vuorokausi taaksepäin ja eteenpäin.']],
        ['id' => 'celojums', 'ryhma' => 'piekraste', 'zime' => 'usins', 'url' => ['celojums', 'mv'],
         'nimi' => ['lv' => 'Ceļojums pa Latviju', 'en' => 'A journey through Latvia', 'fi' => 'Matka halki Latvian'],
         'kuvaus' => ['lv' => 'Ceļojuma pieraksti un fotoattēli.', 'en' => 'Travel notes and photos.', 'fi' => 'Matkamerkinnät ja kuvat.']],
        ['id' => 'joga', 'ryhma' => 'elpa', 'zime' => 'austras-koks', 'url' => ['joga', 'mv'],
         'nimi' => ['lv' => 'Joga', 'en' => 'Yoga', 'fi' => 'Jooga'],
         'kuvaus' => ['lv' => 'Core joga un vinyasa, jogas vēsture un filozofija.',
                      'en' => 'Core yoga and Vinyasa, the history and philosophy of yoga.',
                      'fi' => 'Core-jooga ja vinyasa, joogan historia ja filosofia.']],
        ['id' => 'pranajama', 'ryhma' => 'elpa', 'zime' => 'meness-krusts', 'url' => ['pranajama', 'mv'],
         'nimi' => ['lv' => 'Prānājāma', 'en' => 'Pranayama', 'fi' => 'Pranayama'],
         'kuvaus' => ['lv' => 'Pieci elpošanas vingrinājumi un desmit minūšu vakara programma.',
                      'en' => 'Five breathing exercises and a ten-minute evening programme.',
                      'fi' => 'Viisi hengitysharjoitusta ja kymmenen minuutin iltaohjelma.']],
        ['id' => 'nidra', 'ryhma' => 'elpa', 'zime' => 'pilna-meness', 'url' => ['joga-nidra', 'mv'],
         'nimi' => ['lv' => 'Joga nidra', 'en' => 'Yoga Nidra', 'fi' => 'Yoga Nidra'],
         'kuvaus' => ['lv' => '20 minūšu vadīta dziļas atpūtas prakse latviski.',
                      'en' => 'A 20-minute guided deep-rest practice in Latvian.',
                      'fi' => '20 minuutin ohjattu syvän levon harjoitus latviaksi.']],
        ['id' => 'zinas', 'ryhma' => 'zinas', 'zime' => 'auseklis', 'url' => ['blogi', 'mv'],
         'nimi' => ['lv' => 'Manas ziņas', 'en' => 'My news', 'fi' => 'Omat uutiset'],
         'kuvaus' => ['lv' => 'Jaunumi un pieraksti.', 'en' => 'Updates and notes.', 'fi' => 'Päivitykset ja merkinnät.']],
        ['id' => 'viesi', 'ryhma' => 'zinas', 'zime' => 'dievs', 'url' => ['viesu_gramata', 'mv'],
         'nimi' => ['lv' => 'Viesu grāmata', 'en' => 'Guestbook', 'fi' => 'Vieraskirja'],
         'kuvaus' => ['lv' => 'Atstāj sveicienu vai iesaki vietu Vidzemē.',
                      'en' => 'Leave a greeting or suggest a place in Vidzeme.',
                      'fi' => 'Jätä terveiset tai ehdota paikkaa Vidzemessä.']],
        ['id' => 'raksti', 'ryhma' => 'zinas', 'zime' => 'zalktis', 'url' => ['raksti', 'mv'],
         'nimi' => ['lv' => 'Raksti man', 'en' => 'Write to me', 'fi' => 'Kirjoita minulle'],
         'kuvaus' => ['lv' => 'Privāta pastkarte: vietas ieteikums, jautājums vai kļūda vietnē.',
                      'en' => 'A private postcard: a place tip, a question or a mistake on the site.',
                      'fi' => 'Yksityinen postikortti: paikkavinkki, kysymys tai virhe sivulla.']],
    ];
}

/** Osion osoite kävijän kielellä. */
function mv_osio_url(array $osio, string $lang): string
{
    [$sivu, $missa] = $osio['url'];
    if ($sivu === 'vitrupe/') {   // Vitrupen kieliversiot polkuna: /vitrupe/en/
        return SITE_URL . 'vitrupe/' . ($lang === SITE_DEFAULT_LANG ? '' : $lang . '/');
    }
    return $missa === 'mv' ? lapa_url($sivu, $lang) : md_url($sivu, $lang);
}

/** @return list<array{0: string, 1: float, 2: float, 3: string}> [nimi, lon, lat, osio] */
function mv_paikat(): array
{
    return [
        ['Salacgrīva', 24.355, 57.752, 'celojums'],
        ['Vitrupe', 24.395, 57.612, 'vitrupe'],
        ['Tūja', 24.42, 57.495, 'vitrupe'],
        ['Limbaži', 24.713, 57.513, 'vidzeme'],
        ['Valmiera', 25.427, 57.538, 'vidzeme'],
        ['Cēsis', 25.271, 57.313, 'vidzeme'],
        ['Līgatne', 25.04, 57.234, 'vidzeme'],
        ['Sigulda', 24.86, 57.153, 'vidzeme'],
    ];
}

/** Kartan projektio (sama kuin manalasdungeon.lv:n karte.php ja kartes_pamatne.svg). @return array{0: float, 1: float} */
function mv_xy(float $lon, float $lat): array
{
    $k = cos(deg2rad(57.45));
    $s = 1000.0 / ((26.75 - 23.75) * $k);
    return [round(($lon - 23.75) * $k * $s, 1), round((58.12 - $lat) * $s, 1)];
}
