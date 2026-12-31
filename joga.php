<?php
require_once __DIR__ . '/includes/apaksl.php';   // manāsvietās.lv: osoitteet, paluulinkki, alatunniste, metatiedot
/**
 * Joga / Yoga / Jooga — joogan historia, filosofia ja vinyasa (kolmikielinen lv/en/fi).
 * Kieli: ?lang=en / ?lang=fi, oletus lv.
 * Siirretty manalasdungeon.lv:ltä manāsvietās.lv:lle 28.12.2026 (oma ilme säilyy); linkki etusivun Elpa-ryhmästä.
 * Studio: Asana-asema, Torikatu 5, 18100 Heinola — https://www.asana-asema.fi/
 * Yoga Nidra -osio 31.12.2026 (Manan toive): määritelmä (myös tietoinen uni), perinteinen merkitys (Vishnun uni,
 * Devīmāhātmya, samādhi, tantra), nyāsa ja tietoisuuden kierros, Satyananda 1976 + länsimainen rentoutusperinne, iRest, kahdeksan vaihetta,
 * tutkimusnäyttö lähteineen, kotiharjoitus ja turvahuomautus (traumatausta). Lähteet $NIDRA_LAHTEET.
 * Ohjattu harjoitus latviaksi audio/joga-nidra-lv.mp3 (Piper Aivars, 20 min; scripts/nidra/koosta.py), teksti includes/nidra_teksts_lv.php.
 */

/* ---- Kieli ---- */
$supported = ['lv', 'en', 'fi'];
$default   = 'lv';
$lang = $_GET['lang'] ?? $default;
if (!in_array($lang, $supported, true)) { $lang = $default; }
$homeUrl = lapa_url('', $lang);   // paluu manāsvietās.lv:n etusivulle samalla kielellä

function jg_url(string $lg): string { return page_url('joga', $lg); }

/* Yoga Nidran tutkimuslähteet (DOI) — järjestys sama kuin käännösten 'nidra_tutk'-listassa */
$NIDRA_LAHTEET = [
    ['Ghai ym., Annals of the New York Academy of Sciences 2025', 'https://doi.org/10.1111/nyas.70149'],
    ['Systemaattinen katsaus (RCT), 2025', 'https://doi.org/10.1177/27683605251390728'],
    ['Journal of Ayurveda and Integrative Medicine 2024', 'https://doi.org/10.1016/j.jaim.2023.100882'],
    ['Kjaer ym., Cognitive Brain Research 2002', 'https://doi.org/10.1016/s0926-6410(01)00106-9'],
];

$STUDIO = [
    'site'   => 'https://www.asana-asema.fi/',
    'classes'=> 'https://www.asana-asema.fi/studiotunnit',
    'events' => 'https://www.asana-asema.fi/tulevattapahtumat',   // pop up -tunnit, myös jooganidra (31.12.2026)
    'addr'   => 'Torikatu 5, 18100 Heinola',
];

/* ---- Käännökset ---- */
$TT = [
  'lv' => [
    'loc'     => 'lv_LV',
    'title'   => 'Joga: vēsture, filozofija, Core joga un vinyasa — Manās vietās',
    'desc'    => 'Jogas vēsture un filozofija — un galvenokārt Core joga, mana pašreizējā mīļākā, kā arī dinamiskā vinyasa, ko praktizēju Heinolas jogas studijā Asana-asema.',
    'back'    => koti_teksti('lv'),
    'eyebrow' => 'Elpa · kustība · klātbūtne',
    'h1'      => 'Joga',
    'lead'    => 'Jogas vēsture un filozofija — un galvenokārt Core joga, mana pašreizējā mīļākā, kā arī dinamiskā vinyasa, ko praktizēju Heinolas jogas studijā Asana-asema.',
    'pj'      => ['Prānājāma', 'Prānājāma praksē', 'Pieci elpošanas vingrinājumi ar norādījumiem – dīrgha, sama vritti, udžaji, bhrāmarī un čandra bhedana. Lotoss rāda ritmu.', 'Sākt elpot'],
    'nav'     => ['history' => 'Vēsture', 'philosophy' => 'Filozofija', 'vinyasa' => 'Vinyasa', 'core' => 'Core', 'nidra' => 'Nidra', 'studio' => 'Asana-asema'],
    'photo_alt' => 'Marko gaisa jogas nodarbībā studijā Asana-asema, Heinolā',
    'credit'  => 'Uzņemts studijā Asana-asema, Heinolā',

    'h_history' => 'Vēsture',
    'history_intro' => 'Jogas saknes meklējamas senajā Indijā. Gadu tūkstošu laikā no meditatīva prāta disciplīnas tā izauga par praksi, ko šodien pazīst visā pasaulē.',
    'timeline' => [
      ['Senā Indija', 'No Vēdām līdz Upanišadām', 'Vārds „joga” cēlies no sanskrita saknes yuj — „savienot, iejūgt”. Upanišadās, piemēram, Kathas upanišadā, joga jau aprakstīta kā maņu un prāta savaldīšanas ceļš.'],
      ['Ap mūsu ēras sākumu', 'Bhagavadgīta', 'Bhagavadgīta iepazīstina ar jogas ceļiem: karma joga (nesavtīga darbība), bhakti joga (nodošanās) un džņana joga (zināšanas).'],
      ['Pirmie gadsimti m. ē.', 'Patandžali Jogas sūtras', 'Patandžali Jogas sūtras apkopo jogas filozofiju 196 īsos izteikumos. Pētnieku vērtējumi atšķiras, bet daudzi tekstu datē ap 400. gadu.'],
      ['15. gadsimts', 'Hatha joga', 'Hatha jogā centrā ir ķermenis. Svātmārāmas darbā „Hatha Yoga Pradīpika” aprakstītas āsanas, elpošanas vingrinājumi (prānājāma) un attīrīšanas tehnikas.'],
      ['1893', 'Joga sasniedz Rietumus', 'Svami Vivekananda uzstājas Pasaules reliģiju parlamentā Čikāgā un iepazīstina Rietumu auditoriju ar jogas filozofiju.'],
      ['1930. gadi', 'Krišnamačarja Maisūrā', 'T. Krišnamačarja māca Maisūras pilī. Viņa plūstošais, ar elpu saistītais veids, kā savienot āsanas, ir daudzu mūsdienu stilu — arī vinyasa — pirmsākums. Viņa skolēni bija B. K. S. Ajengars, K. Patabhi Džoiss un Indra Devi.'],
      ['1948', 'Aštanga', 'K. Patabhi Džoiss izveido savu Aštangas sistēmu, kurā saules sveiciena kustības savieno noteiktu āsanu secību.'],
      ['2014–2016', 'Pasaules mantojums', 'ANO pasludina 21. jūniju par Starptautisko jogas dienu (atzīmē kopš 2015. gada), un 2016. gadā UNESCO iekļauj jogu nemateriālā kultūras mantojuma sarakstā.'],
    ],

    'h_philosophy' => 'Filozofija',
    'philosophy_intro' => 'Sākotnēji joga nebija vingrošana, bet garīgs ceļš — veids, kā nomierināt prātu un redzēt skaidri. Āsanas, ko mūsdienās praktizējam zālē, ir tikai viena daļa no plašāka veseluma.',
    'quote_tr'  => 'Joga ir prāta svārstību norimšana.',
    'quote_src' => 'Jogas sūtras 1.2',
    'h_limbs'   => 'Patandžali astoņi posmi (aštānga)',
    'limbs' => [
      ['Jama', 'Attiecības ar citiem: nevardarbība, patiesīgums'],
      ['Nijama', 'Attiecības ar sevi: tīrība, apmierinātība, pašizziņa'],
      ['Āsana', 'Pozīcija — stabila un ērta'],
      ['Prānājāma', 'Elpas vadīšana'],
      ['Pratjāhāra', 'Maņu vēršana uz iekšu'],
      ['Dhārana', 'Koncentrēšanās'],
      ['Dhjāna', 'Meditācija'],
      ['Samādhi', 'Iegrimšana, vienotība'],
    ],

    'h_vinyasa' => 'Vinyasa — plūstošā prakse',
    'vinyasa_p' => [
      'Līdzās Core jogai praktizēju dinamisko jogu — vinyasa jogu. Sanskrita vārds vinyāsa nozīmē „novietot īpašā veidā”: katra pozīcija apzināti seko iepriekšējai, un elpa vada kustību. Ieelpa atver un paceļ, izelpa noliec un nolaiž.',
      'Dinamiskajā jogā pozās ilgi neuzkavējas — tās savieno vienā plūstošā kustībā. Prakse sasilda ķermeni, veido spēku, kustīgumu un līdzsvaru, un, kad uzmanība paliek pie elpas, prāts nomierinās pat kustībā.',
      'Vinyasa cēlusies no Krišnamačarjas un Patabhi Džoisa Aštangas, taču atšķirībā no Aštangas noteiktās secības vinyasa flow nodarbībā kārtība mainās. Tāpēc katra nodarbība ir mazliet citāda.',
    ],
    'elements' => [
      ['Surja namaskāra', 'Saules sveiciens — nodarbības mugurkauls'],
      ['Udžaji elpa', 'Dzirdama, nomierinoša elpa caur degunu'],
      ['Drišti', 'Skatiena punkts, kas palīdz līdzsvaram'],
      ['Flow', 'Kustības saplūst vienā plūsmā'],
    ],
    'aerial_note' => 'Esmu izmēģinājis arī gaisa jogu — lapas augšdaļā redzamais fotoattēls uzņemts studijas Asana-asema gaisa jogas nodarbībā. Tomēr mans stils ir dinamiskā joga uz paklājiņa.',
    'h_surya'     => 'Saules sveiciens A — elpa ar katru kustību',
    'surya_intro' => 'Saules sveiciens ir vinyasa pamats: katrai kustībai ir sava ieelpa vai izelpa.',
    'b_in' => 'ieelpa', 'b_out' => 'izelpa',
    'surya' => [
      ['in', 'Ūrdhva hastāsana', 'Rokas augšup'],
      ['out', 'Uttānāsana', 'Saliekums uz priekšu'],
      ['in', 'Ardha uttānāsana', 'Pusceļā augšup, mugura taisna'],
      ['out', 'Chaturaṅga daṇḍāsana', 'Kāpiens atpakaļ un nolaišanās'],
      ['in', 'Ūrdhva mukha śvānāsana', 'Suns ar purnu uz augšu'],
      ['out', 'Adho mukha śvānāsana', 'Suns ar purnu uz leju — piecas elpas'],
      ['in', 'Ardha uttānāsana', 'Kāpiens uz priekšu, pusceļā augšup'],
      ['out', 'Uttānāsana', 'Saliekums uz priekšu'],
      ['in', 'Ūrdhva hastāsana', 'Piecelšanās, rokas augšup'],
      ['out', 'Samasthiti', 'Atpakaļ stāvus'],
    ],
    'h_styles' => 'Vinyasa citu stilu vidū',
    'styles' => [
      ['Hatha', 'Mierīgāks temps, pozās uzkavējas ilgāk.', false],
      ['Aštanga', 'Katru reizi viena un tā pati noteikta secība un stingrs elpas ritms.', false],
      ['Vinyasa', 'Plūstoša, saistīta ar elpu un mainīga — mans stils.', true],
      ['Power', 'Uz spēku vērsta dinamiskā joga, kas smeļas iedvesmu Aštangā.', false],
      ['Jin', 'Pasīva un lēna, pozas notur 3–5 minūtes.', false],
    ],
    'h_arc' => 'Nodarbības loks',
    'arc'   => ['Iezemēšanās', 'Iesildīšanās', 'Dinamiskā plūsma', 'Jin pozas', 'Atslābināšanās (šavāsana)'],

    'h_core' => 'Core joga — iekšējā uguns',
    'core_p' => [
      'Core joga stiprina ķermeņa centra dziļos atbalsta muskuļus — vēderu, muguru un iegurņa pamatni — ar jogas āsanām, bez neviena tradicionāla vēdera preses vingrinājuma. Spēcīgs centrs balsta katru pāreju — no plankas uz čaturangu, lēcienos un līdzsvara pozās.',
      'Studijas Asana-asema Core jogas nodarbību aprakstā solīta spēcīga, dedzinoša sajūta visā ķermeņa centrā — un tieši tur jogas filozofija nonāk uz paklājiņa. Jogas tradīcijā šai sajūtai ir vārds: tapas.',
    ],
    'niyama' => [
      ['icon' => 'flame', 'name' => 'Tapas', 'tag' => 'Iekšējā uguns', 'root' => 'No sanskrita saknes tap — karsēt, dedzināt.', 'text' => 'Tapas ir viena no nijamām: apņēmīga, kvēlojoša piepūle, kas pārveido praktizētāju. Kā uguns attīra metālu, tā karsta un pacietīga prakse izdedzina to, kas vairs nekalpo.', 'skt' => 'kāya-indriya-siddhir aśuddhi-kṣayāt tapasaḥ', 'tr' => 'Ar tapas palīdzību izzūd nešķīstības, un ķermenis un maņas sasniedz pilnību.', 'src' => 'Jogas sūtras 2.43', 'mat' => 'Uz paklājiņa: paliec plankā vai laivas pozā vēl vienu elpu, kad centrs deg — mierīgi, ar vienmērīgu elpu. Dedzināšana ir pārmaiņas, nevis sods.'],
      ['icon' => 'eye', 'name' => 'Svādhyāya', 'tag' => 'Pašizziņa', 'root' => 'sva — sevis, adhjāja — pētīšana, lasīšana.', 'text' => 'Svādhjāja ir vēl viena nijama: godīga sevis vērošana. Sākotnēji tā nozīmēja arī svēto tekstu studēšanu — izpratni, kas atspoguļo paša pieredzi.', 'skt' => 'svādhyāyād iṣṭa-devatā-samprayogaḥ', 'tr' => 'Ar pašizziņu rodas saikne ar izvēlēto dievību.', 'src' => 'Jogas sūtras 2.44', 'mat' => 'Uz paklājiņa: vēro, kas notiek šodien. Vai vēders trīc, vai aizturi elpu, vai ego spiež uz priekšu? Godīga sevis vērošana palīdz saprast, kad pielikt uguni un kad atlaist.'],
    ],
    'h_kriya' => 'Krija joga — darbības joga',
    'kriya_intro' => 'Patandžali savieno tapas un svādhjāju ar trešo daļu. Kopā tās veido krija jogu — prakses jogu.',
    'kriya' => [['Tapas', 'piepūle'], ['Svādhyāya', 'apzinātība'], ['Īśvara-praṇidhāna', 'nodošanās, atlaišana']],
    'kriya_sum' => 'Krija joga', 'kriya_skt' => 'tapaḥ-svādhyāyeśvara-praṇidhānāni kriyā-yogaḥ', 'kriya_src' => 'Jogas sūtras 2.1',
    'h_fire' => 'Uguns idejas',
    'fire_intro' => 'Tapas un svādhjāja nav vienīgās uguns idejas. Arī šie jogas jēdzieni pieder tai pašai ugunīgajai praksei.',
    'fire' => [
      ['Agni', 'Pārmaiņu uguns', 'Vēdiskajā domāšanā uguns nogādā upuri dieviem un to pārveido. Ajūrvēdā džatharāgni ir gremošanas uguns — līdzība tam, kā mēs „sagremojam” arī pieredzi.'],
      ['Maṇipūra', 'Nabas čakra', 'Trešā čakra, „dārgakmeņu pilsēta”, atrodas nabas apvidū, un tās elements ir uguns. Tradīcijā to saista ar gribu un iekšējo spēku — tieši uz to vērsta Core joga.'],
      ['Uḍḍīyāna bandha', 'Augšup lidojošā slēdzene', '„Hatha Yoga Pradīpikā” aprakstītā vēdera ievilkšana. Core jogas nodarbībās tās vieglā forma — nabas ievilkšana mugurkaula virzienā — atbalsta pozas un pārejas.'],
      ['Kapālabhāti', 'Attīrošā elpa', 'Attīrīšanas tehnika, kurā izelpu veic asi ar vēderu. To dēvē par ugunīgo elpu, un to praktizē skolotāja vadībā.'],
      ['Sthira sukham āsanam', 'Stabila un ērta', 'Jogas sūtras 2.46: pozai jābūt stabilai un ērtai. Ugunij vajag līdzsvaru — spēku bez sasprindzinājuma.'],
      ['Abhyāsa & vairāgya', 'Prakse un atlaišana', 'Jogas sūtras 1.12: prāts nomierinās ar neatlaidīgu praksi un nepieķeršanos. Uguns deg vienmērīgi, ja to baro katru dienu un netvarstās pēc rezultātiem.'],
      ['Ahiṃsā', 'Nevardarbība', 'Pirmā jama nosaka tapas robežu: uguns drīkst sildīt, bet ne apdedzināt. Ieklausies ķermenī — īpaši plaukstu locītavās un muguras lejasdaļā.'],
    ],
    'h_poses' => 'Ugunīgas āsanas',
    'poses' => [['Phalakāsana', 'Planka'], ['Chaturaṅga daṇḍāsana', 'Zemā planka'], ['Vasiṣṭhāsana', 'Sānu planka'], ['Nāvāsana', 'Laiva'], ['Utkaṭāsana', '„Spēcīgā poza” jeb krēsls']],
    'flame' => 'Tapas aizdedz liesmu, svādhjāja ielūkojas tajā.',


    'h_nidra' => 'Joga nidra – ceļojums dziļā atpūtā',
    'nidra_p' => [
      'Joga nidra jeb “jogas miegs”, arī “apzinātais miegs”, ir vadīta dziļa atslābināšanās, kurā ķermenis atpūšas kā dziļā miegā, bet apziņa paliek nomodā un vērojoša. Prakse notiek guļus uz muguras (śavāsana), sekojot vadītāja balsij. Tas ir stāvoklis starp miegu un nomodu — un no tā var atgriezties jebkurā brīdī.',
      'Vārds nāk no sanskrita: yoga — “savienība” un nidrā — “miegs”. Senajos tekstos tas nenozīmēja praksi, bet stāvokli: Mahābhāratā Višnu atpūšas joga nidrā uz kosmiskā okeāna starp pasaules laikmetiem, bet tekstā “Devīmāhātmya” Yoganidrā ir dieviete. Daži viduslaiku hatha jogas teksti lieto šo vārdu dziļas meditācijas, samādhi, nozīmē, bet tantriskajā tradīcijā tas saistījās ar apziņu, kas saglabājas cauri nomodam, sapņiem un dziļam miegam.',
      'Prakses svarīgākā sakne ir tantriskā nyāsa — “novietošana”: mantras un apziņu novietoja dažādās ķermeņa vietās, un uzmanība no ārējās pasaules pārgāja uz iekšējām sajūtām. Mūsdienu joga nidrā tas dzīvo kā apziņas ceļojums: vadītājs nosauc ķermeņa daļas vienu pēc otras — labās rokas īkšķis, rādītājpirksts, plaukstas locītava —, un uzmanība uz brīdi apstājas tur, nekustinot muskuļus.',
      'Mūsdienu metodi izveidoja un padarīja pazīstamu Svami Satjananda Sarasvati Bihāras jogas skolā, sākot ar 1960. gadiem (grāmata “Yoga Nidra”, 1976). Viņš atbrīvoja nyāsu no rituālajām mantrām un izveidoja skaidru struktūru, kurai var sekot ikviens. Pētnieki norāda, ka mūsdienu forma smeļas arī Rietumu atslābināšanās tradīcijā — piemēram, pozitīvā nodoma, saṅkalpas, lietojums vairāk atgādina Rietumu relaksācijas terapijas nekā viduslaiku jogas tekstus. Rietumos pazīstamākā versija ir psihologa Ričarda Millera iRest.',
      'No astoņām jogas daļām joga nidra pieder pratyāhārai: maņas pievēršas iekšup, un prāts atpūšas kā vērotājs.',
    ],
    'nidra_ogles' => 'Core jogā mēs iededzam uguni — joga nidrā ļaujam oglēm kvēlot.',
    'h_nidra_v' => 'Astoņi posmi',
    'nidra_v_sub' => 'Svami Satjanandas modelī prakse norit astoņos posmos — no ķermeņa uz prātu un atpakaļ.',
    'nidra_v' => [
      ['Sagatavošanās', 'Apgulies uz muguras, apsedzies un ļauj ķermenim iegrimt pamatā. Vispirms klausies apkārtnes skaņās.'],
      ['Saṅkalpa', 'Nodoms: īss, skaidrs un pozitīvs teikums, ko prātā atkārto trīs reizes.'],
      ['Apziņas ceļojums', 'Uzmanība pārvietojas no vienas ķermeņa daļas uz nākamo vadītāja nosauktajā secībā — ātri un bez piepūles.'],
      ['Elpas vērošana', 'Seko elpai tādai, kāda tā ir, to nemainot. Bieži elpas skaita atpakaļgaitā.'],
      ['Pretstati', 'Pārmaiņus izjūti pretējas sajūtas: smagumu un vieglumu, siltumu un vēsumu.'],
      ['Tēli', 'Ātri mainīgi tēli — jūra, sveces liesma vai meža taka; tu tos vēro kā liecinieks.'],
      ['Atkal saṅkalpa', 'Atkārto savu nodomu, kad prāts ir kluss un uztverošs.'],
      ['Atgriešanās', 'Apziņa lēnām atgriežas elpā, ķermenī un telpā. Pakustini pirkstus, izstaipies un piecelies caur sānu.'],
    ],
    'h_nidra_t' => 'Ko saka pētījumi',
    'nidra_t_sub' => 'Pētījumu kļūst arvien vairāk, taču daudzi no tiem ir nelieli. Rezultāti ir daudzsološi — tie nav ārstēšanas solījumi.',
    'nidra_tutk' => [
      ['Stress, trauksme, depresija', '2025. gada metaanalīzē joga nidra mazināja stresu, trauksmi un depresiju, salīdzinot gan ar aktīvām kontrolgrupām, gan ar grupām bez prakses.'],
      ['Miegs', 'Randomizētu pētījumu pārskatā lielākā daļa pētījumu ziņoja par ātrāku iemigšanu, ilgāku miegu un labāku miega efektivitāti.'],
      ['Asinsspiediens', 'Metaanalīze atbalsta joga nidru kā papildinājumu hipertensijas ārstēšanai.'],
      ['Smadzenes un dopamīns', 'Kopenhāgenas PET pētījumā dopamīna izdalīšanās smadzeņu atlīdzības sistēmā joga nidras laikā pieauga par aptuveni 65 %. Pētījumā piedalījās tikai astoņi pieredzējuši jogas skolotāji.'],
    ],
    'h_nidra_k' => 'Izmēģini pats',
    'nidra_k' => [
      'Atvēli 20–40 minūtes mierīga laika. Vakars ir piemērots, taču prakse nav tas pats, kas gulēšana — mērķis ir palikt nomodā.',
      'Apgulies uz muguras, apsedzies ar segu un vajadzības gadījumā paliec spilvenu zem ceļiem. Atpūtā ķermenis atdziest.',
      'Pirms sākuma izvēlies saṅkalpu, piemēram, “Es esmu mierā un šajā brīdī”.',
      'Izmanto vadītu ierakstu vai apmeklē vadītu nodarbību. Ja aizmiedz, tā ir ķermeņa ziņa par vajadzību pēc atpūtas.',
    ],
    'nidra_huom' => 'Praksi var pārtraukt jebkurā brīdī, atverot acis un pakustinot ķermeni. Dziļa atslābināšanās var izcelt virspusē spēcīgas emocijas vai atmiņas. Ja tev ir traumas pieredze vai tu saņem garīgās veselības aprūpi, praktizē kopā ar vadītāju un pastāsti viņam par savu situāciju.',
    'nidra_audio' => ['Vadīta prakse (20 min)', 'Klausies joga nidru latviski — lēnā tempā, ar garām klusuma pauzēm un dziedošās bļodas skaņām. Balss ir sintezēta (Piper, Aivars). Vislabāk ar austiņām, guļus zem segas.', 'Lejupielādēt MP3 (14 MB)', 'Prakses teksts', 'Tavs pārlūks neatskaņo audio. Lejupielādē MP3 failu.'],
    'nidra_studio' => ['Asana-asemā Heinolā joga nidra ir pieejama pop-up nodarbībās, piemēram, kā gara, iezemējoša noslēguma atslābināšanās. Datumi atrodami studijas pasākumu kalendārā.', 'Gaidāmie pasākumi'],
    'nidra_lahde' => 'Avoti: Swami Satyananda Saraswati, “Yoga Nidra” (Bihar School of Yoga, 1976); Jason Birch, Jacqueline Hargreaves, “Yoganidrā: An Understanding of the History and Context” (2015); pētījumi — skat. saites.',

    'h_studio' => 'Asana-asema, Heinola',
    'studio_p' => 'Dinamisko jogu praktizēju Heinolas jogas studijā Asana-asema, kas atrodas Torikatu ielā. Studijas mācību pamatā ir vinyasa stils: kustība plūst elpas ritmā, bieži mūzikas pavadībā, un tēmas mainās — no līdzsvara līdz pagriezieniem un ķermeņa centram. Studijā ir arī joga iesācējiem, Core joga, jin un power joga, kā arī gaisa joga.',
    'welcome' => 'Nāc izmēģināt bez bažām — iepriekšēja pieredze nav vajadzīga, un iesācējiem ir atsevišķas nodarbības.',
    'addr_label' => 'Adrese',
    'btn_site'    => 'Studijas mājaslapa',
    'btn_classes' => 'Nodarbību apraksti',

    'note' => 'Vēstures datējumi ir aptuveni un balstīti uz pētnieku vērtējumiem.',
    'home_btn' => koti_teksti('lv', true),
  ],

  'en' => [
    'loc'     => 'en_US',
    'title'   => 'Yoga: history, philosophy, Core yoga and Vinyasa — Manās vietās',
    'desc'    => 'The history and philosophy of yoga — and above all Core yoga, my current favourite, along with dynamic Vinyasa, both of which I practice at the Asana-asema studio in Heinola.',
    'back'    => koti_teksti('en'),
    'eyebrow' => 'Breath · movement · presence',
    'h1'      => 'Yoga',
    'lead'    => 'The history and philosophy of yoga — and above all Core yoga, my current favourite, along with dynamic Vinyasa, both of which I practice at the Asana-asema studio in Heinola.',
    'pj'      => ['Pranayama', 'Pranayama in practice', 'Five breathing exercises with instructions – dirgha, sama vritti, ujjayi, bhramari and chandra bhedana. The lotus keeps the rhythm.', 'Start breathing'],
    'nav'     => ['history' => 'History', 'philosophy' => 'Philosophy', 'vinyasa' => 'Vinyasa', 'core' => 'Core', 'nidra' => 'Nidra', 'studio' => 'Asana-asema'],
    'photo_alt' => 'Marko in an aerial yoga class at Asana-asema, Heinola',
    'credit'  => 'Taken at Asana-asema, Heinola',

    'h_history' => 'History',
    'history_intro' => 'Yoga has its roots in ancient India. Over thousands of years it grew from a meditative discipline of the mind into a practice known all over the world.',
    'timeline' => [
      ['Ancient India', 'From the Vedas to the Upanishads', 'The word yoga comes from the Sanskrit root yuj, “to join, to yoke”. In the Upanishads, such as the Katha Upanishad, yoga is already described as a path to mastering the senses and the mind.'],
      ['Around the turn of the era', 'Bhagavad Gita', 'The Bhagavad Gita presents paths of yoga: karma yoga (selfless action), bhakti yoga (devotion) and jnana yoga (knowledge).'],
      ['First centuries CE', 'Patanjali’s Yoga Sutras', 'Patanjali’s Yoga Sutras distill the philosophy of yoga into 196 short aphorisms. Scholarly estimates vary, but many date the text to around 400 CE.'],
      ['15th century', 'Hatha yoga', 'Hatha yoga puts the body at the center. Svatmarama’s Hatha Yoga Pradipika describes asanas, breathing practices (pranayama) and cleansing techniques.'],
      ['1893', 'Yoga reaches the West', 'Swami Vivekananda speaks at the Parliament of the World’s Religions in Chicago, introducing yoga philosophy to Western audiences.'],
      ['1930s', 'Krishnamacharya in Mysore', 'T. Krishnamacharya teaches at the Mysore Palace. His flowing, breath-linked way of joining asanas is the source of many modern styles — Vinyasa included. His students included B. K. S. Iyengar, K. Pattabhi Jois and Indra Devi.'],
      ['1948', 'Ashtanga', 'K. Pattabhi Jois creates his Ashtanga system, in which the movements of the sun salutation link a fixed sequence of asanas.'],
      ['2014–2016', 'World heritage', 'The UN declares June 21 the International Day of Yoga (celebrated since 2015), and in 2016 UNESCO adds yoga to its list of Intangible Cultural Heritage.'],
    ],

    'h_philosophy' => 'Philosophy',
    'philosophy_intro' => 'Yoga was not originally exercise but a spiritual path — a way to quiet the mind and see clearly. The asanas practiced in studios today are only one part of a wider whole.',
    'quote_tr'  => 'Yoga is the stilling of the fluctuations of the mind.',
    'quote_src' => 'Yoga Sutras 1.2',
    'h_limbs'   => 'Patanjali’s eight limbs (ashtanga)',
    'limbs' => [
      ['Yama', 'How we treat others: non-violence, truthfulness'],
      ['Niyama', 'How we treat ourselves: purity, contentment, self-study'],
      ['Asana', 'Posture — steady and comfortable'],
      ['Pranayama', 'Guiding the breath'],
      ['Pratyahara', 'Turning the senses inward'],
      ['Dharana', 'Concentration'],
      ['Dhyana', 'Meditation'],
      ['Samadhi', 'Absorption, oneness'],
    ],

    'h_vinyasa' => 'Vinyasa — the flowing practice',
    'vinyasa_p' => [
      'Alongside Core yoga I practice dynamic yoga — Vinyasa. The Sanskrit word vinyāsa means “to place in a special way”: each pose follows the last with intention, and the breath carries the movement. The inhale opens and lifts; the exhale folds and lowers.',
      'In dynamic yoga you don’t linger in the poses; they are linked into one smooth flow. The practice warms the body and builds strength, mobility and balance — and when your attention stays on the breath, the mind settles even in motion.',
      'Vinyasa grew out of the Ashtanga of Krishnamacharya and Pattabhi Jois, but unlike Ashtanga’s fixed sequence, the order changes from one Vinyasa flow class to the next — so every class is a little different.',
    ],
    'elements' => [
      ['Surya namaskar', 'The sun salutation — backbone of the class'],
      ['Ujjayi breath', 'An audible, calming breath through the nose'],
      ['Drishti', 'A gaze point that steadies balance'],
      ['Flow', 'Movements merge into one stream'],
    ],
    'aerial_note' => 'I have tried aerial yoga too — the photo at the top of this page was taken in an aerial yoga class at Asana-asema. But my own practice is dynamic yoga on the mat.',
    'h_surya'     => 'Sun salutation A — one breath per movement',
    'surya_intro' => 'The sun salutation is the foundation of Vinyasa: every movement has its own inhale or exhale.',
    'b_in' => 'inhale', 'b_out' => 'exhale',
    'surya' => [
      ['in', 'Ūrdhva hastāsana', 'Arms up'],
      ['out', 'Uttānāsana', 'Forward fold'],
      ['in', 'Ardha uttānāsana', 'Half lift, long spine'],
      ['out', 'Chaturaṅga daṇḍāsana', 'Step back and lower'],
      ['in', 'Ūrdhva mukha śvānāsana', 'Upward-facing dog'],
      ['out', 'Adho mukha śvānāsana', 'Downward-facing dog — five breaths'],
      ['in', 'Ardha uttānāsana', 'Step forward, half lift'],
      ['out', 'Uttānāsana', 'Forward fold'],
      ['in', 'Ūrdhva hastāsana', 'Rise, arms up'],
      ['out', 'Samasthiti', 'Back to standing'],
    ],
    'h_styles' => 'Vinyasa among other styles',
    'styles' => [
      ['Hatha', 'A calmer pace, with poses held longer.', false],
      ['Ashtanga', 'The same fixed series every time, with a strict breath count.', false],
      ['Vinyasa', 'Flowing, breath-linked and ever-changing — my style.', true],
      ['Power', 'Strength-focused dynamic yoga that draws on Ashtanga.', false],
      ['Yin', 'Passive and slow, with poses held for 3–5 minutes.', false],
    ],
    'h_arc' => 'The arc of a class',
    'arc'   => ['Grounding', 'Warm-up', 'Dynamic flow', 'Yin poses', 'Relaxation (savasana)'],

    'h_core' => 'Core yoga — the inner fire',
    'core_p' => [
      'Core yoga strengthens the deep supporting muscles of the body’s center — abdomen, back and pelvic floor — through yoga asanas, without a single traditional crunch. A strong center carries every transition — from plank to chaturanga, through jumps and balancing poses.',
      'Asana-asema’s Core yoga classes promise a sharp burn through the whole core — and that is exactly where yoga philosophy steps onto the mat. In the yoga tradition, that burn has a name: tapas.',
    ],
    'niyama' => [
      ['icon' => 'flame', 'name' => 'Tapas', 'tag' => 'Inner fire', 'root' => 'From the Sanskrit root tap — to heat, to burn.', 'text' => 'Tapas is one of the niyamas: committed, glowing effort that transforms the practitioner. As fire refines metal, hot and patient practice burns away what no longer serves.', 'skt' => 'kāya-indriya-siddhir aśuddhi-kṣayāt tapasaḥ', 'tr' => 'Through tapas, impurities are destroyed and the body and senses reach perfection.', 'src' => 'Yoga Sutras 2.43', 'mat' => 'On the mat: you stay in plank or boat for one more breath while your core burns — calmly, breath steady. The burn is transformation, not punishment.'],
      ['icon' => 'eye', 'name' => 'Svādhyāya', 'tag' => 'Self-study', 'root' => 'sva = self, adhyāya = study, reading.', 'text' => 'Svadhyaya is also one of the niyamas: honest self-observation. Originally it also meant studying sacred texts — understanding that mirrors your own experience.', 'skt' => 'svādhyāyād iṣṭa-devatā-samprayogaḥ', 'tr' => 'Through self-study comes union with one’s chosen deity.', 'src' => 'Yoga Sutras 2.44', 'mat' => 'On the mat: notice what is happening today. Are your abs shaking, are you holding your breath, is your ego pushing ahead? Self-assessment tells you when to add fire and when to ease off.'],
    ],
    'h_kriya' => 'Kriya yoga — the yoga of action',
    'kriya_intro' => 'Patanjali joins tapas and svadhyaya with a third part. Together they form kriya yoga — the yoga of practice.',
    'kriya' => [['Tapas', 'effort'], ['Svādhyāya', 'awareness'], ['Īśvara-praṇidhāna', 'surrender, letting go']],
    'kriya_sum' => 'Kriya yoga', 'kriya_skt' => 'tapaḥ-svādhyāyeśvara-praṇidhānāni kriyā-yogaḥ', 'kriya_src' => 'Yoga Sutras 2.1',
    'h_fire' => 'Ideas of fire',
    'fire_intro' => 'Tapas and svadhyaya are not the only ideas of fire. These yoga concepts belong to the same fiery practice.',
    'fire' => [
      ['Agni', 'The fire of change', 'In Vedic thought, fire carries the offering to the gods and transforms it. In Ayurveda, jāṭharāgni is the digestive fire — an image of how we also “digest” experience.'],
      ['Maṇipūra', 'The navel chakra', 'The third chakra, the “city of jewels”, sits at the navel and its element is fire. Tradition links it to will and inner strength — exactly where Core yoga is aimed.'],
      ['Uḍḍīyāna bandha', 'The upward-flying lock', 'The abdominal lift described in the Hatha Yoga Pradipika. In Core yoga classes its gentle form — drawing the navel towards the spine — supports poses and transitions.'],
      ['Kapālabhāti', 'The shining breath', 'A cleansing technique with sharp exhalations driven by the belly. It is called the fiery breath and is practiced under a teacher’s guidance.'],
      ['Sthira sukham āsanam', 'Steady and comfortable', 'Yoga Sutra 2.46: a posture should be steady and comfortable. Fire needs balance — strength without strain.'],
      ['Abhyāsa & vairāgya', 'Practice and letting go', 'Yoga Sutra 1.12: the mind is stilled through persistent practice and non-attachment. The fire burns evenly when it is fed every day without grasping at results.'],
      ['Ahiṃsā', 'Non-harming', 'The first yama sets the limit for tapas: fire may warm but must not burn. Listen to your body — especially your wrists and lower back.'],
    ],
    'h_poses' => 'Fiery asanas',
    'poses' => [['Phalakāsana', 'Plank'], ['Chaturaṅga daṇḍāsana', 'Low plank'], ['Vasiṣṭhāsana', 'Side plank'], ['Nāvāsana', 'Boat'], ['Utkaṭāsana', '“Fierce pose”, or chair']],
    'flame' => 'Tapas lights the flame; svadhyaya looks into it.',


    'h_nidra' => 'Yoga Nidra – a journey into deep rest',
    'nidra_p' => [
      'Yoga nidra, “yogic sleep” or “conscious sleep”, is a guided deep relaxation in which the body rests as if in deep sleep while awareness stays awake and observant. It is practised lying on your back in śavāsana, guided by a teacher’s voice. The state lies between sleep and waking — and you can come back from it at any moment.',
      'The word comes from Sanskrit: yoga, “union”, and nidrā, “sleep”. In the old texts it meant a state rather than a practice: in the Mahābhārata, Vishnu rests in yoga nidra on the cosmic ocean between the ages of the world, and in the Devīmāhātmya Yoganidrā is a goddess. Some medieval hatha yoga texts use the word for the deep meditative state of samādhi, and in the tantric tradition it was linked to awareness that persists through waking, dreaming and deep sleep.',
      'The most important root of the practice is the tantric nyāsa, “placing”: mantras and awareness were placed on different points of the body, turning attention from the outer world to inner sensations. In modern yoga nidra this lives on as the rotation of awareness: the teacher names one body part at a time — right thumb, index finger, wrist — and attention rests there for a moment without moving the muscles.',
      'The modern method was developed and made known by Swami Satyananda Saraswati at the Bihar School of Yoga from the 1960s onwards (the book Yoga Nidra, 1976). He stripped nyāsa of its ritual mantras and built a clear structure that anyone can follow. Scholars note that the modern form also draws on the Western relaxation tradition — the use of a positive intention, the saṅkalpa, resembles Western relaxation therapies more than medieval yoga texts. The best-known Western variant is psychologist Richard Miller’s iRest.',
      'Among the eight limbs of yoga, yoga nidra belongs to pratyāhāra: the senses turn inward and the mind rests as a witness.',
    ],
    'nidra_ogles' => 'Core yoga lights the fire — yoga nidra lets the embers glow.',
    'h_nidra_v' => 'Eight stages',
    'nidra_v_sub' => 'In Swami Satyananda’s model the practice moves through eight stages — from the body to the mind and back.',
    'nidra_v' => [
      ['Preparation', 'Lie on your back, cover yourself and let the body sink into the floor. Listen to the sounds around you first.'],
      ['Saṅkalpa', 'An intention: a short, clear and positive sentence you repeat silently three times.'],
      ['Rotation of awareness', 'Attention moves from one body part to the next in the order the teacher names — quickly and without effort.'],
      ['Breath awareness', 'You follow the breath as it is, without changing it. Breaths are often counted backwards.'],
      ['Opposites', 'You feel opposite sensations in turn: heavy and light, warm and cool.'],
      ['Images', 'Quickly changing images — the sea, a candle flame, a forest path — watched as a witness.'],
      ['Saṅkalpa again', 'You repeat your intention while the mind is quiet and receptive.'],
      ['Return', 'Awareness slowly returns to the breath, the body and the room. Move your fingers and toes, stretch and get up by rolling onto your side.'],
    ],
    'h_nidra_t' => 'What research says',
    'nidra_t_sub' => 'Research is growing, but many studies are small. The results are promising — not promises of treatment.',
    'nidra_tutk' => [
      ['Stress, anxiety, depression', 'In a 2025 meta-analysis, yoga nidra reduced stress, anxiety and depression compared with both active comparison groups and groups without practice.'],
      ['Sleep', 'In a review of randomised trials, most studies reported falling asleep faster, longer sleep and better sleep efficiency.'],
      ['Blood pressure', 'A meta-analysis supports yoga nidra as a complement to the treatment of hypertension.'],
      ['Brain and dopamine', 'In a Copenhagen PET study, dopamine release in the brain’s reward system rose by about 65% during yoga nidra. Only eight experienced yoga teachers took part.'],
    ],
    'h_nidra_k' => 'Try it yourself',
    'nidra_k' => [
      'Set aside 20–40 quiet minutes. Evening suits well, but the practice is not the same as sleeping — the aim is to stay awake.',
      'Lie on your back, cover yourself with a blanket and, if needed, support your knees with a cushion. The body cools down as it rests.',
      'Choose a saṅkalpa before you begin, for example “I am calm and present”.',
      'Use a guided recording or join a guided class. If you fall asleep, it is your body telling you it needs rest.',
    ],
    'nidra_huom' => 'You can stop the practice at any moment by opening your eyes and moving your body. Deep relaxation can bring strong emotions or memories to the surface. If you have a history of trauma or are receiving mental health care, practise with a teacher and tell them about your situation.',
    'nidra_audio' => ['Guided practice (20 min)', 'Listen to yoga nidra in Latvian — at a slow pace, with long silent pauses and singing-bowl sounds. The voice is synthetic (Piper, Aivars). Best with headphones, lying down under a blanket.', 'Download MP3 (14 MB)', 'Practice text (Latvian)', 'Your browser does not play audio. Download the MP3 file.'],
    'nidra_studio' => ['At Asana-asema in Heinola, yoga nidra is offered in pop-up classes, for example as a long, grounding final relaxation. Dates are in the studio’s event calendar.', 'Upcoming events'],
    'nidra_lahde' => 'Sources: Swami Satyananda Saraswati, Yoga Nidra (Bihar School of Yoga, 1976); Jason Birch and Jacqueline Hargreaves, “Yoganidrā: An Understanding of the History and Context” (2015); studies — see the links.',

    'h_studio' => 'Asana-asema, Heinola',
    'studio_p' => 'I practice dynamic yoga at Asana-asema, a yoga studio on Torikatu in Heinola. Its teaching is built on the Vinyasa style: movement flows with the breath, often to music, and the themes change from balance to twists and core work. The studio also offers yoga for beginners, Core yoga, yin and power yoga, and aerial yoga.',
    'welcome' => 'You’re welcome to come and give it a try — no experience needed, and there are classes just for beginners.',
    'addr_label' => 'Address',
    'btn_site'    => 'Studio website',
    'btn_classes' => 'Class descriptions',

    'note' => 'Historical dates are approximate and based on scholarly estimates.',
    'home_btn' => koti_teksti('en', true),
  ],

  'fi' => [
    'loc'     => 'fi_FI',
    'title'   => 'Jooga: historia, filosofia, Core-jooga ja vinyasa — Manās vietās',
    'desc'    => 'Joogan historia ja filosofia – ja ennen kaikkea Core-jooga, tämänhetkinen suosikkini, sekä dynaaminen vinyasa, joita harrastan heinolalaisella Asana-asemalla.',
    'back'    => koti_teksti('fi'),
    'eyebrow' => 'Hengitys · liike · läsnäolo',
    'h1'      => 'Jooga',
    'lead'    => 'Joogan historiaa ja filosofiaa – ja ennen kaikkea Core-jooga, tämänhetkinen suosikkini, sekä dynaaminen vinyasa, joita harrastan heinolalaisella Asana-asemalla.',
    'pj'      => ['Pranayama', 'Pranayama käytännössä', 'Viisi hengitysharjoitusta ohjeineen – dirgha, sama vritti, ujjayi, bhramari ja chandra bhedana. Lootus näyttää tahdin.', 'Aloita hengitys'],
    'nav'     => ['history' => 'Historia', 'philosophy' => 'Filosofia', 'vinyasa' => 'Vinyasa', 'core' => 'Core', 'nidra' => 'Nidra', 'studio' => 'Asana-asema'],
    'photo_alt' => 'Marko ilmajoogatunnilla Asana-asemalla Heinolassa',
    'credit'  => 'Kuvattu Asana-asemalla Heinolassa',

    'h_history' => 'Historia',
    'history_intro' => 'Joogan juuret ovat muinaisessa Intiassa. Vuosituhansien aikana se kasvoi mielen meditatiivisesta harjoituksesta käytännöksi, jonka koko maailma tuntee.',
    'timeline' => [
      ['Muinainen Intia', 'Vedoista Upanishadeihin', 'Sana jooga juontuu sanskritin juuresta yuj, ”yhdistää, valjastaa”. Upanishadeissa, kuten Katha-upanishadissa, jooga kuvataan jo aistien ja mielen hallinnan tienä.'],
      ['Ajanlaskun taite', 'Bhagavad Gītā', 'Bhagavad Gītā esittelee joogan polkuja: karmajooga (epäitsekäs toiminta), bhaktijooga (antautuminen) ja jñānajooga (tieto).'],
      ['Ensimmäiset vuosisadat jaa.', 'Patañjalin Joogasutrat', 'Patañjalin Joogasutrat tiivistävät joogan filosofian 196 lyhyeen mietelauseeseen. Tutkijoiden arviot vaihtelevat, mutta moni ajoittaa tekstin noin vuoteen 400.'],
      ['1400-luku', 'Hathajooga', 'Hathajooga nostaa kehon keskiöön. Svātmārāman Hatha Yoga Pradīpikā kuvaa asanoita, hengitysharjoituksia (prāṇāyāma) ja puhdistustekniikoita.'],
      ['1893', 'Jooga saapuu länteen', 'Swami Vivekananda puhuu maailman uskontojen parlamentissa Chicagossa ja tuo joogan filosofian länsimaisen yleisön tietoisuuteen.'],
      ['1930-luku', 'Krishnamacharya Mysoressa', 'T. Krishnamacharya opettaa Mysoren palatsissa. Hänen virtaava, hengitykseen sidottu tapansa liittää asanat yhteen on monen modernin tyylin – myös vinyasan – lähde. Hänen oppilaitaan olivat B. K. S. Iyengar, K. Pattabhi Jois ja Indra Devi.'],
      ['1948', 'Ashtanga', 'K. Pattabhi Jois luo Ashtanga-järjestelmänsä, jossa aurinkotervehdyksen liikkeet sitovat kiinteän asanasarjan yhteen.'],
      ['2014–2016', 'Maailmanperintö', 'YK julistaa 21. kesäkuun kansainväliseksi joogapäiväksi (vietetty vuodesta 2015), ja vuonna 2016 UNESCO lisää joogan aineettoman kulttuuriperinnön luetteloon.'],
    ],

    'h_philosophy' => 'Filosofia',
    'philosophy_intro' => 'Jooga ei alun perin ollut liikuntaa vaan henkinen polku – tapa hiljentää mieli ja nähdä selkeästi. Asanat, joita nykyään harjoitellaan joogasaleilla, ovat vain yksi osa laajempaa kokonaisuutta.',
    'quote_tr'  => 'Jooga on mielen liikkeiden tyyntymistä.',
    'quote_src' => 'Joogasutrat 1.2',
    'h_limbs'   => 'Patañjalin kahdeksan osaa (aṣṭāṅga)',
    'limbs' => [
      ['Yama', 'Suhde muihin: väkivallattomuus, totuudellisuus'],
      ['Niyama', 'Suhde itseen: puhtaus, tyytyväisyys, itsetutkiskelu'],
      ['Āsana', 'Asento – vakaa ja mukava'],
      ['Prāṇāyāma', 'Hengityksen ohjaus'],
      ['Pratyāhāra', 'Aistien kääntäminen sisäänpäin'],
      ['Dhāraṇā', 'Keskittyminen'],
      ['Dhyāna', 'Meditaatio'],
      ['Samādhi', 'Uppoutuminen, ykseys'],
    ],

    'h_vinyasa' => 'Vinyasa – virtaava harjoitus',
    'vinyasa_p' => [
      'Core-joogan rinnalla harjoittelen dynaamista joogaa, vinyasaa. Sanskritin vinyāsa tarkoittaa ”asettamista erityisellä tavalla”: jokainen asento seuraa edellistä tietoisesti, ja hengitys kuljettaa liikettä. Sisäänhengitys avaa ja nostaa, uloshengitys taivuttaa ja laskee.',
      'Dynaamisessa joogassa asentoihin ei jäädä pitkäksi aikaa, vaan ne liitetään toisiinsa sujuvaksi virraksi. Harjoitus lämmittää kehon ja rakentaa voimaa, liikkuvuutta ja tasapainoa – ja kun huomio pysyy hengityksessä, mieli rauhoittuu liikkeen keskellä.',
      'Vinyasa juontuu Krishnamacharyan ja Pattabhi Joisin Ashtangasta, mutta toisin kuin Ashtangan kiinteässä sarjassa, vinyasa flow -tunnilla järjestys vaihtelee. Siksi jokainen tunti on vähän erilainen.',
    ],
    'elements' => [
      ['Surya namaskar', 'Aurinkotervehdys – tunnin selkäranka'],
      ['Ujjayi-hengitys', 'Kuuluva, rauhoittava hengitys nenän kautta'],
      ['Drishti', 'Katseen kiintopiste tasapainon tueksi'],
      ['Flow', 'Liikkeet sulautuvat yhdeksi virraksi'],
    ],
    'aerial_note' => 'Ilmajoogaakin olen kokeillut – sivun yläosan kuva on otettu Asana-asemalla ilmajoogatunnilla. Oma lajini on kuitenkin dynaaminen jooga matolla.',
    'h_surya'     => 'Aurinkotervehdys A – hengitys liike liikkeeltä',
    'surya_intro' => 'Aurinkotervehdys on vinyasan perusta: jokaisella liikkeellä on oma sisään- tai uloshengityksensä.',
    'b_in' => 'sisään', 'b_out' => 'ulos',
    'surya' => [
      ['in', 'Ūrdhva hastāsana', 'Kädet ylös'],
      ['out', 'Uttānāsana', 'Eteentaivutus'],
      ['in', 'Ardha uttānāsana', 'Puolinousu, selkä pitkäksi'],
      ['out', 'Chaturaṅga daṇḍāsana', 'Astu taakse ja laskeudu'],
      ['in', 'Ūrdhva mukha śvānāsana', 'Ylöspäin katsova koira'],
      ['out', 'Adho mukha śvānāsana', 'Alaspäin katsova koira – viisi hengitystä'],
      ['in', 'Ardha uttānāsana', 'Astu eteen, puolinousu'],
      ['out', 'Uttānāsana', 'Eteentaivutus'],
      ['in', 'Ūrdhva hastāsana', 'Nouse, kädet ylös'],
      ['out', 'Samasthiti', 'Takaisin seisomaan'],
    ],
    'h_styles' => 'Vinyasa muiden tyylien joukossa',
    'styles' => [
      ['Hatha', 'Rauhallisempi tahti, asennoissa viivytään pidempään.', false],
      ['Ashtanga', 'Sama kiinteä sarja joka kerta ja tarkka hengitysrytmi.', false],
      ['Vinyasa', 'Virtaava, hengitykseen sidottu ja vaihteleva – minun tyylini.', true],
      ['Power', 'Voimapainotteinen dynaaminen jooga, joka ammentaa Ashtangasta.', false],
      ['Yin', 'Passiivinen ja hidas, asentoja pidetään 3–5 minuuttia.', false],
    ],
    'h_arc' => 'Tunnin kaari',
    'arc'   => ['Maadoitus', 'Lämmittely', 'Dynaaminen flow', 'Yin-asennot', 'Rentoutus (śavāsana)'],

    'h_core' => 'Core-jooga – sisäinen tuli',
    'core_p' => [
      'Core-jooga vahvistaa keskivartalon syviä tukilihaksia – vatsaa, selkää ja lantionpohjaa – joogan asanoilla, ilman yhtäkään perinteistä vatsarutistusta. Vahva keskivartalo kantaa jokaisen siirtymän – lankusta chaturangaan, hypyistä tasapainoasentoihin.',
      'Asana-aseman Core-joogatunneilla luvataan kipakka polte koko keskivartaloon – ja juuri siinä joogan filosofia astuu matolle. Joogan perinteessä tuolla poltteella on nimi: tapas.',
    ],
    'niyama' => [
      ['icon' => 'flame', 'name' => 'Tapas', 'tag' => 'Sisäinen tuli', 'root' => 'Sanskritin juuresta tap – kuumentaa, polttaa.', 'text' => 'Tapas on yksi niyamoista: sitoutunut, hehkuva ponnistelu, joka muuttaa harjoittelijaa. Niin kuin tuli puhdistaa metallin, kuuma ja kärsivällinen harjoitus polttaa pois sen, mikä ei enää palvele.', 'skt' => 'kāya-indriya-siddhir aśuddhi-kṣayāt tapasaḥ', 'tr' => 'Tapaksen myötä epäpuhtaudet tuhoutuvat, ja keho ja aistit saavuttavat täyteytensä.', 'src' => 'Joogasutrat 2.43', 'mat' => 'Matolla: pysyt lankussa tai veneasennossa vielä yhden hengityksen, kun keskivartalo polttaa – rauhallisesti, hengitys tasaisena. Polte on muutosta, ei rangaistusta.'],
      ['icon' => 'eye', 'name' => 'Svādhyāya', 'tag' => 'Itsetutkiskelu', 'root' => 'sva = itse, adhyāya = tutkiminen, lukeminen.', 'text' => 'Myös svadhyaya kuuluu niyamoihin: se on itsensä rehellistä tarkastelua. Alun perin se tarkoitti myös pyhien tekstien opiskelua – ymmärrystä, joka peilaa omaa kokemusta.', 'skt' => 'svādhyāyād iṣṭa-devatā-samprayogaḥ', 'tr' => 'Itsetutkiskelun kautta syntyy yhteys valittuun jumaluuteen.', 'src' => 'Joogasutrat 2.44', 'mat' => 'Matolla: havainnoit, mitä tänään tapahtuu. Tärisevätkö vatsalihakset, pidätätkö hengitystä, puskeeko ego eteenpäin? Itsearviointi kertoo, milloin lisätä tulta ja milloin hellittää.'],
    ],
    'h_kriya' => 'Kriyājooga – toiminnan jooga',
    'kriya_intro' => 'Patañjali liittää tapaksen ja svadhyayan yhteen kolmannen osan kanssa. Yhdessä ne muodostavat kriyājoogan eli harjoituksen joogan.',
    'kriya' => [['Tapas', 'ponnistus'], ['Svādhyāya', 'tietoisuus'], ['Īśvara-praṇidhāna', 'antautuminen, irtipäästäminen']],
    'kriya_sum' => 'Kriyājooga', 'kriya_skt' => 'tapaḥ-svādhyāyeśvara-praṇidhānāni kriyā-yogaḥ', 'kriya_src' => 'Joogasutrat 2.1',
    'h_fire' => 'Tulen ajatelmat',
    'fire_intro' => 'Tapas ja svadhyaya eivät ole ainoat tuleen liittyvät ajatukset. Myös nämä joogan käsitteet kuuluvat samaan tuliseen harjoitukseen.',
    'fire' => [
      ['Agni', 'Muutoksen tuli', 'Vedalaisessa ajattelussa tuli vie uhrilahjan jumalille ja muuttaa sen. Ayurvedassa jāṭharāgni on ruoansulatuksen tuli – vertauskuva sille, miten ”sulatamme” myös kokemuksia.'],
      ['Maṇipūra', 'Napachakra', 'Kolmas chakra, ”jalokivien kaupunki”, sijaitsee navan seudulla, ja sen elementti on tuli. Perinteessä siihen liitetään tahto ja oma voima – juuri siihen Core-jooga keskittyy.'],
      ['Uḍḍīyāna bandha', 'Ylöspäin lentävä lukko', 'Hatha Yoga Pradīpikān kuvaama vatsan sisäänveto. Core-joogatunneilla sen kevyt muoto – navan veto kohti selkärankaa – tukee asentoja ja siirtymiä.'],
      ['Kapālabhāti', 'Kirkastava hengitys', 'Puhdistustekniikka, jossa uloshengitys tehdään terävästi vatsalla. Sitä kutsutaan tuliseksi hengitykseksi, ja sitä harjoitellaan opettajan ohjauksessa.'],
      ['Sthira sukham āsanam', 'Vakaa ja mukava', 'Joogasutra 2.46: asennon tulee olla vakaa ja mukava. Tuli tarvitsee tasapainon – voimaa ilman jännitystä.'],
      ['Abhyāsa & vairāgya', 'Harjoitus ja irtipäästäminen', 'Joogasutra 1.12: mieli tyyntyy sinnikkäällä harjoituksella ja kiinnittymättömyydellä. Tuli palaa tasaisesti, kun sitä ruokitaan päivittäin eikä tuloksia kahmita.'],
      ['Ahiṃsā', 'Väkivallattomuus', 'Ensimmäinen yama asettaa tapakselle rajan: tuli saa lämmittää mutta ei polttaa. Kuuntele kehoa – erityisesti ranteita ja alaselkää.'],
    ],
    'h_poses' => 'Tulisia asanoita',
    'poses' => [['Phalakāsana', 'Lankku'], ['Chaturaṅga daṇḍāsana', 'Matala lankku'], ['Vasiṣṭhāsana', 'Sivulankku'], ['Nāvāsana', 'Vene'], ['Utkaṭāsana', '”voimakas asento” eli tuoli']],
    'flame' => 'Tapas sytyttää liekin, svadhyaya katsoo siihen.',


    'h_nidra' => 'Yoga Nidra – matka syvään lepoon',
    'nidra_p' => [
      'Yoga nidra eli ”joogauni” tai ”tietoinen uni” on ohjattu syvärentoutus, jossa keho lepää kuin syvässä unessa, mutta tietoisuus pysyy hereillä ja havainnoivana. Harjoitus tehdään selinmakuulla, śavāsanassa, ohjaajan äänen johdattamana. Tila on unen ja valveen välissä – ja siitä voi palata milloin tahansa.',
      'Sana tulee sanskritista: yoga, ”yhteys”, ja nidrā, ”uni”. Vanhoissa teksteissä se ei tarkoittanut harjoitusta vaan tilaa: Mahābhāratassa Vishnu lepää jooga nidrassa kosmisen meren päällä maailmankausien välissä, ja Devīmāhātmyassa Yoganidrā on jumalatar. Osa keskiaikaisista hathajoogan teksteistä käyttää sanaa syvän meditaation, samādhin, nimenä, ja tantrisessa perinteessä se liittyi tietoisuuteen, joka säilyy valveen, unen ja syvän unen yli.',
      'Harjoituksen tärkein juuri on tantrinen nyāsa, ”asettaminen”: mantroja ja tietoisuutta asetettiin kehon eri kohtiin, jolloin huomio siirtyi ulkomaailmasta sisäisiin tuntemuksiin. Modernissa jooga nidrassa tämä elää tietoisuuden kierroksena: ohjaaja nimeää kehon osan kerrallaan – oikean käden peukalo, etusormi, ranne – ja huomio käy siellä hetken ilman, että lihaksia liikutetaan.',
      'Nykymenetelmän kehitti ja teki tunnetuksi Swami Satyananda Saraswati Bihar School of Yogassa 1960-luvulta alkaen (kirja Yoga Nidra, 1976). Hän riisui nyāsasta rituaaliset mantrat ja rakensi tilalle selkeän rakenteen, jota kuka tahansa voi seurata. Tutkijoiden mukaan moderni muoto ammentaa myös länsimaisesta rentoutusperinteestä – esimerkiksi myönteisen aikeen, sankalpan, käyttö muistuttaa enemmän länsimaisia rentoutusterapioita kuin keskiaikaisia joogatekstejä. Länsimaissa tunnetuin muunnelma on psykologi Richard Millerin iRest.',
      'Joogan kahdeksasta osasta jooga nidra kuuluu pratyāhāraan: aistit kääntyvät sisäänpäin, ja mieli lepää todistajana.',
    ],
    'nidra_ogles' => 'Core-jooga sytyttää tulen – jooga nidra antaa hiilloksen hehkua.',
    'h_nidra_v' => 'Kahdeksan vaihetta',
    'nidra_v_sub' => 'Swami Satyanandan mallissa harjoitus etenee kahdeksassa vaiheessa – kehosta mieleen ja takaisin.',
    'nidra_v' => [
      ['Valmistautuminen', 'Asetu selinmakuulle, peitä itsesi ja anna kehon painua alustaa vasten. Kuuntele ensin ympäristön ääniä.'],
      ['Saṅkalpa', 'Aie: lyhyt, selkeä ja myönteinen lause, jonka toistat mielessäsi kolme kertaa.'],
      ['Tietoisuuden kierros', 'Huomio kulkee kehon osasta toiseen ohjaajan nimeämässä järjestyksessä – nopeasti ja ponnistelematta.'],
      ['Hengityksen tarkkailu', 'Seuraat hengitystä sellaisenaan, muuttamatta sitä. Usein hengityksiä lasketaan taaksepäin.'],
      ['Vastakohdat', 'Koet vuorotellen vastakkaisia tuntemuksia: raskasta ja kevyttä, lämmintä ja viileää.'],
      ['Mielikuvat', 'Nopeasti vaihtuvia mielikuvia – meri, kynttilän liekki tai metsäpolku – joita katsot todistajana.'],
      ['Saṅkalpa uudelleen', 'Toistat aikeesi, kun mieli on hiljainen ja vastaanottavainen.'],
      ['Paluu', 'Tietoisuus palaa hitaasti hengitykseen, kehoon ja huoneeseen. Liikuttele sormia ja varpaita, venyttele ja nouse kyljen kautta.'],
    ],
    'h_nidra_t' => 'Mitä tutkimus kertoo',
    'nidra_t_sub' => 'Tutkimusta on yhä enemmän, mutta monet tutkimukset ovat pieniä. Tulokset ovat lupaavia – eivät hoitolupauksia.',
    'nidra_tutk' => [
      ['Stressi, ahdistus, masennus', 'Vuoden 2025 meta-analyysissa jooga nidra lievitti stressiä, ahdistusta ja masennusta sekä aktiivisiin vertailuryhmiin että ryhmiin ilman harjoitusta verrattuna.'],
      ['Uni', 'Satunnaistettujen tutkimusten katsauksessa useimmat tutkimukset raportoivat nopeampaa nukahtamista, pidempää unta ja parempaa unen tehokkuutta.'],
      ['Verenpaine', 'Meta-analyysi tukee jooga nidraa verenpainetaudin hoidon täydentäjänä.'],
      ['Aivot ja dopamiini', 'Kööpenhaminalaisessa PET-tutkimuksessa dopamiinin vapautuminen aivojen palkitsemisjärjestelmässä lisääntyi jooga nidran aikana noin 65 %. Tutkittavia oli vain kahdeksan kokenutta joogaopettajaa.'],
    ],
    'h_nidra_k' => 'Kokeile itse',
    'nidra_k' => [
      'Varaa 20–40 minuuttia rauhallista aikaa. Ilta sopii hyvin, mutta harjoitus ei ole sama kuin nukkuminen – tavoitteena on pysyä hereillä.',
      'Asetu selinmakuulle, peitä itsesi peitolla ja tue tarvittaessa polvet tyynyllä. Keho viilenee levossa.',
      'Valitse saṅkalpa ennen aloitusta, esimerkiksi ”Olen rauhallinen ja läsnä”.',
      'Käytä ohjattua äänitettä tai osallistu ohjatulle tunnille. Jos nukahdat, se on kehon viesti levon tarpeesta.',
    ],
    'nidra_huom' => 'Harjoituksen voi lopettaa milloin tahansa avaamalla silmät ja liikuttamalla kehoa. Syvä rentoutus voi nostaa pintaan voimakkaita tunteita tai muistoja. Jos taustallasi on trauma tai olet mielenterveyshoidossa, harjoittele ohjaajan kanssa ja kerro hänelle tilanteestasi.',
    'nidra_audio' => ['Ohjattu harjoitus (20 min)', 'Kuuntele jooga nidra latviaksi – hitaasti, pitkin hiljaisin tauoin ja äänimaljan kera. Ääni on puhesynteesiä (Piper, Aivars). Kuuntele mieluiten kuulokkeilla, makuulla peiton alla.', 'Lataa MP3 (14 Mt)', 'Harjoituksen teksti (latviaksi)', 'Selaimesi ei toista ääntä. Lataa MP3-tiedosto.'],
    'nidra_studio' => ['Asana-asemalla Heinolassa jooga nidraa on tarjolla pop up -tunneilla, esimerkiksi pitkänä ja maadoittavana loppurentoutuksena. Ajankohdat löytyvät studion tapahtumakalenterista.', 'Tulevat tapahtumat'],
    'nidra_lahde' => 'Lähteet: Swami Satyananda Saraswati, Yoga Nidra (Bihar School of Yoga, 1976); Jason Birch ja Jacqueline Hargreaves, ”Yoganidrā: An Understanding of the History and Context” (2015); tutkimukset – katso linkit.',

    'h_studio' => 'Asana-asema, Heinola',
    'studio_p' => 'Harjoittelen dynaamista joogaa Asana-asemalla, heinolalaisessa joogastudiossa Torikadulla. Studion opetus perustuu vinyasa-tyyliin: liike virtaa hengityksen tahdissa, usein musiikin kanssa, ja teemat vaihtelevat tasapainosta kiertoihin ja keskivartaloon. Tarjolla on myös joogaa aloittelijoille, Core-joogaa, yin- ja power-joogaa sekä ilmajoogaa.',
    'welcome' => 'Tervetuloa kokeilemaan matalalla kynnyksellä – aiempaa kokemusta ei tarvita, ja aloittelijoille on omat tuntinsa.',
    'addr_label' => 'Osoite',
    'btn_site'    => 'Studion sivut',
    'btn_classes' => 'Tuntikuvaukset',

    'note' => 'Historian ajoitukset ovat likimääräisiä ja perustuvat tutkijoiden arvioihin.',
    'home_btn' => koti_teksti('fi', true),
  ],
];
$T = $TT[$lang];
$ogImage = jakokuva_ulkoinen('images/joga_og.jpg');   // GitHubin kautta (LinkedIn)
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
    <?= teemavari('#2a1a16') ?>
    <?= head_alternates('joga', $lang) ?>
    <!-- Open Graph -->
    <meta property="og:type" content="article">
    <meta property="og:site_name" content="<?= h(SITE_NAME) ?>">
    <meta name="title" property="og:title" content="<?= h($T['title']) ?>">
    <meta name="description" property="og:description" content="<?= h($T['desc']) ?>">
    <meta property="og:url" content="<?= h(jg_url($lang)) ?>">
    <meta name="image" property="og:image" content="<?= h($ogImage) ?>">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:locale" content="<?= h($T['loc']) ?>">
    <meta name="twitter:card" content="summary_large_image">
    <?= sivu_ld('WebPage', explode(' — ', $T['title'])[0], $T['desc'], jg_url($lang), $lang, [], ['about' => ['@type' => 'Thing', 'name' => $T['h1']]]) ?>
    <meta name="twitter:image" content="<?= h($ogImage) ?>">

    <?= apaksl_head() ?>

    <link rel="stylesheet" href="/<?= h(asset('joga.css')) ?>">
</head>
<body class="jg-body">
<?= ohituslinkki($lang) ?>

    <!-- Paluu ja kielivalitsin — sama tyyli kuin Ziņas-, Ceļojums- ja Vidzeme-sivuilla -->
    <?= takaisin_linkki($homeUrl, $T['back'], 'tumma', 'jg-back') ?>
    <?= kielivalitsin('joga', $lang, 'jg-lang', 'tumss') ?>

    <!-- ===== Hero ===== -->
    <!-- Tyylitelty taustakuva (ilmajooga, kultainen duotone) — teksti alareunassa -->
    <header class="jg-hero">
        <img class="jg-hero__img" src="<?= h(asset('images/joga_hero.webp')) ?>" alt="<?= h($T['photo_alt']) ?>" width="1820" height="2041" fetchpriority="high">
        <div class="jg-hero__text">
            <p class="jg-eyebrow"><?= h($T['eyebrow']) ?></p>
            <h1 class="jg-title"><?= h($T['h1']) ?></h1>
            <p class="jg-lead"><?= str_replace('Asana-asema', '<span class="jg-nowrap">Asana-asema</span>', h($T['lead'])) ?></p>
            <nav class="jg-toc" aria-label="<?= h($T['h1']) ?>">
                <?php foreach ($T['nav'] as $id => $label): ?>
                <a href="#<?= $id ?>"><?= h($label) ?></a>
                <?php endforeach; ?>
                <a class="jg-toc__pj" href="<?= h(page_url('pranajama', $lang)) ?>"><?= h($T['pj'][0]) ?> <span aria-hidden="true">&rarr;</span></a>
            </nav>
        </div>
        <span class="jg-hero__credit"><?= h($T['credit']) ?></span>
        <a class="jg-scroll" href="#history" aria-label="<?= h($T['nav']['history']) ?>">&#8964;</a>
    </header>

    <main id="sisalto" tabindex="-1" class="jg-main">

        <!-- ===== Historia ===== -->
        <section class="jg-section" id="history">
            <h2 class="jg-h2"><?= h($T['h_history']) ?></h2>
            <p class="jg-intro"><?= h($T['history_intro']) ?></p>
            <ol class="jg-timeline">
                <?php foreach ($T['timeline'] as [$era, $head, $text]): ?>
                <li class="jg-tl">
                    <span class="jg-tl__era"><?= h($era) ?></span>
                    <h3 class="jg-tl__title"><?= h($head) ?></h3>
                    <p class="jg-tl__text"><?= h($text) ?></p>
                </li>
                <?php endforeach; ?>
            </ol>
        </section>

        <!-- ===== Filosofia ===== -->
        <section class="jg-section" id="philosophy">
            <h2 class="jg-h2"><?= h($T['h_philosophy']) ?></h2>
            <p class="jg-intro"><?= h($T['philosophy_intro']) ?></p>

            <blockquote class="jg-quote">
                <p class="jg-quote__skt" lang="sa-Latn">Yogaś citta-vṛtti-nirodhaḥ</p>
                <p class="jg-quote__tr"><?= h($T['quote_tr']) ?></p>
                <cite class="jg-quote__src"><?= h($T['quote_src']) ?></cite>
            </blockquote>

            <h3 class="jg-h3"><?= h($T['h_limbs']) ?></h3>
            <ol class="jg-limbs">
                <?php foreach ($T['limbs'] as $i => [$name, $text]): ?>
                <li class="jg-limb">
                    <span class="jg-limb__num"><?= $i + 1 ?></span>
                    <span class="jg-limb__name"><?= h($name) ?></span>
                    <span class="jg-limb__text"><?= h($text) ?></span>
                </li>
                <?php endforeach; ?>
            </ol>

            <!-- Prānājāma (neljäs osa) käytännössä: oma sivu lootusohjaimella -->
            <a class="jg-pj" href="<?= h(page_url('pranajama', $lang)) ?>">
                <svg class="jg-pj__lootus" viewBox="-50 -50 100 100" aria-hidden="true" focusable="false"><path d="M0,18 C-22,19 -39,8 -43,-7 C-27,-9 -10,1 0,18 Z M0,18 C22,19 39,8 43,-7 C27,-9 10,1 0,18 Z M0,18 C-16,10 -26,-7 -24,-23 C-12,-15 -3,-2 0,18 Z M0,18 C16,10 26,-7 24,-23 C12,-15 3,-2 0,18 Z M0,18 C-11,5 -11,-14 0,-31 C11,-14 11,5 0,18 Z"/><path class="jg-pj__vesi" d="M-34,27 Q-17,23 0,27 T34,27"/></svg>
                <span class="jg-pj__teksti"><span class="jg-pj__otsikko"><?= h($T['pj'][1]) ?></span> <span class="jg-pj__kuvaus"><?= h($T['pj'][2]) ?></span></span>
                <span class="jg-pj__nappi"><?= h($T['pj'][3]) ?> <span aria-hidden="true">&rarr;</span></span>
            </a>
        </section>

        <!-- ===== Vinyasa ===== -->
        <section class="jg-section jg-vinyasa" id="vinyasa">
            <h2 class="jg-h2"><?= h($T['h_vinyasa']) ?></h2>
            <div class="jg-vinyasa__grid">
                <div class="jg-vinyasa__text">
                    <?php foreach ($T['vinyasa_p'] as $p): ?>
                    <p><?= h($p) ?></p>
                    <?php endforeach; ?>
                </div>
                <ul class="jg-elements">
                    <?php foreach ($T['elements'] as [$name, $text]): ?>
                    <li class="jg-el">
                        <span class="jg-el__name"><?= h($name) ?></span>
                        <span class="jg-el__text"><?= h($text) ?></span>
                    </li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <p class="jg-aside"><?= h($T['aerial_note']) ?></p>

            <h3 class="jg-h3"><?= h($T['h_surya']) ?></h3>
            <p class="jg-sub"><?= h($T['surya_intro']) ?></p>
            <ol class="jg-surya">
                <?php foreach ($T['surya'] as $i => [$b, $skt, $tr]): ?>
                <li class="jg-sp jg-sp--<?= $b ?>">
                    <span class="jg-sp__breath"><span aria-hidden="true"><?= $b === 'in' ? '↑' : '↓' ?></span> <?= h($T['b_' . $b]) ?></span>
                    <span class="jg-sp__skt" lang="sa-Latn"><?= h($skt) ?></span>
                    <span class="jg-sp__tr"><?= h($tr) ?></span>
                </li>
                <?php endforeach; ?>
            </ol>

            <h3 class="jg-h3"><?= h($T['h_styles']) ?></h3>
            <ul class="jg-styles">
                <?php foreach ($T['styles'] as [$name, $text, $mine]): ?>
                <li class="jg-style<?= $mine ? ' jg-style--mine' : '' ?>">
                    <span class="jg-style__name"><?= h($name) ?></span>
                    <span class="jg-style__text"><?= h($text) ?></span>
                </li>
                <?php endforeach; ?>
            </ul>

            <h3 class="jg-h3"><?= h($T['h_arc']) ?></h3>
            <ol class="jg-arc">
                <?php foreach ($T['arc'] as $i => $step): ?>
                <li class="jg-arc__step"><span class="jg-arc__n"><?= $i + 1 ?></span><?= h($step) ?></li>
                <?php endforeach; ?>
            </ol>

            <p class="jg-chill">Chill. It’s just yoga.</p>
        </section>

        <!-- ===== Core-jooga: tapas, svadhyaya ja tulen ajatelmat ===== -->
        <section class="jg-section jg-core" id="core">
            <h2 class="jg-h2"><?= h($T['h_core']) ?></h2>
            <div class="jg-core__intro">
                <?php foreach ($T['core_p'] as $p): ?>
                <p><?= h($p) ?></p>
                <?php endforeach; ?>
            </div>

            <div class="jg-niyama">
                <?php foreach ($T['niyama'] as $c): ?>
                <article class="jg-ny jg-ny--<?= h($c['icon']) ?>">
                    <span class="jg-ny__icon" aria-hidden="true">
                        <?php if ($c['icon'] === 'flame'): ?>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22c4 0 7-2.8 7-6.8 0-3.4-2.2-5.6-3.6-7.6-.5 2-1.6 3.2-2.8 3.6.4-3.2-.8-6.4-3.6-9.2.2 3.6-1.6 5.8-3.2 7.8C4.6 11.4 5 13.6 5 15.2 5 19.2 8 22 12 22z"/><path d="M12 22c-1.8 0-3-1.3-3-3.1 0-1.8 1.6-3 3-5 1.4 2 3 3.2 3 5 0 1.8-1.2 3.1-3 3.1z"/></svg>
                        <?php else: ?>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3.2"/></svg>
                        <?php endif; ?>
                    </span>
                    <p class="jg-ny__tag"><?= h($c['tag']) ?></p>
                    <h3 class="jg-ny__name" lang="sa-Latn"><?= h($c['name']) ?></h3>
                    <p class="jg-ny__root"><?= h($c['root']) ?></p>
                    <p class="jg-ny__text"><?= h($c['text']) ?></p>
                    <blockquote class="jg-ny__sutra">
                        <p class="jg-ny__skt" lang="sa-Latn"><?= h($c['skt']) ?></p>
                        <p class="jg-ny__tr"><?= h($c['tr']) ?></p>
                        <cite><?= h($c['src']) ?></cite>
                    </blockquote>
                    <p class="jg-ny__mat"><?= h($c['mat']) ?></p>
                </article>
                <?php endforeach; ?>
            </div>

            <div class="jg-kriya">
                <h3 class="jg-h3"><?= h($T['h_kriya']) ?></h3>
                <p class="jg-kriya__intro"><?= h($T['kriya_intro']) ?></p>
                <ol class="jg-kriya__eq">
                    <?php foreach ($T['kriya'] as $i => [$name, $mean]): ?>
                    <?php if ($i > 0): ?><li class="jg-kriya__op" aria-hidden="true">+</li><?php endif; ?>
                    <li class="jg-kriya__part"><span lang="sa-Latn"><?= h($name) ?></span><small><?= h($mean) ?></small></li>
                    <?php endforeach; ?>
                    <li class="jg-kriya__op" aria-hidden="true">=</li>
                    <li class="jg-kriya__part jg-kriya__part--sum"><span><?= h($T['kriya_sum']) ?></span></li>
                </ol>
                <p class="jg-kriya__sutra"><span lang="sa-Latn"><?= h($T['kriya_skt']) ?></span> — <?= h($T['kriya_src']) ?></p>
            </div>

            <h3 class="jg-h3"><?= h($T['h_fire']) ?></h3>
            <p class="jg-sub"><?= h($T['fire_intro']) ?></p>
            <ul class="jg-fire">
                <?php foreach ($T['fire'] as [$name, $tag, $text]): ?>
                <li class="jg-fi">
                    <span class="jg-fi__name" lang="sa-Latn"><?= h($name) ?></span>
                    <span class="jg-fi__tag"><?= h($tag) ?></span>
                    <span class="jg-fi__text"><?= h($text) ?></span>
                </li>
                <?php endforeach; ?>
            </ul>

            <h3 class="jg-h3"><?= h($T['h_poses']) ?></h3>
            <ul class="jg-poses">
                <?php foreach ($T['poses'] as [$skt, $tr]): ?>
                <li><span lang="sa-Latn"><?= h($skt) ?></span> <?= h($tr) ?></li>
                <?php endforeach; ?>
            </ul>

            <p class="jg-flame"><?= h($T['flame']) ?></p>
        </section>

        <!-- ===== Yoga Nidra: syvä lepo (31.12.2026) ===== -->
        <section class="jg-section jg-nidra" id="nidra" aria-labelledby="nidra-h">
            <h2 class="jg-h2" id="nidra-h"><?= h($T['h_nidra']) ?></h2>
            <div class="jg-nidra__intro">
                <?php foreach ($T['nidra_p'] as $p): ?>
                <p><?= str_replace(['śavāsana', 'nyāsa', 'pratyāhāra', 'samādhi', 'Yoganidrā'], ['<span lang="sa-Latn">śavāsana</span>', '<span lang="sa-Latn">nyāsa</span>', '<span lang="sa-Latn">pratyāhāra</span>', '<span lang="sa-Latn">samādhi</span>', '<span lang="sa-Latn">Yoganidrā</span>'], h($p)) ?></p>
                <?php endforeach; ?>
            </div>
            <p class="jg-nidra__hiillos"><?= h($T['nidra_ogles']) ?></p>

            <h3 class="jg-h3"><?= h($T['h_nidra_v']) ?></h3>
            <p class="jg-sub"><?= h($T['nidra_v_sub']) ?></p>
            <ol class="jg-nv">
                <?php foreach ($T['nidra_v'] as [$nimi, $teksti]): ?>
                <li class="jg-nv__v"><span class="jg-nv__nimi"><?= h($nimi) ?></span> <span class="jg-nv__teksti"><?= h($teksti) ?></span></li>
                <?php endforeach; ?>
            </ol>

            <figure class="jg-nidra__aani" aria-labelledby="nidra-aani-h">
                <h3 class="jg-nidra__aani-h" id="nidra-aani-h"><?= h($T['nidra_audio'][0]) ?></h3>
                <p class="jg-nidra__aani-p"><?= h($T['nidra_audio'][1]) ?></p>
                <audio controls preload="none" src="<?= h(asset('audio/joga-nidra-lv.mp3')) ?>"><?= h($T['nidra_audio'][4]) ?></audio>
                <p class="jg-nidra__aani-lataa"><a href="<?= h(asset('audio/joga-nidra-lv.mp3')) ?>" download="joga-nidra-latviski.mp3"><?= h($T['nidra_audio'][2]) ?></a></p>
                <details class="jg-nidra__teksts">
                    <summary><?= h($T['nidra_audio'][3]) ?></summary>
                    <div lang="lv" tabindex="0" role="region" aria-label="<?= h($T['nidra_audio'][3]) ?>">
                        <?php foreach ((require __DIR__ . '/includes/nidra_teksts_lv.php') as $kappale): ?>
                        <p><?= str_replace('saṅkalpas', '<span lang="sa-Latn">saṅkalpas</span>', h($kappale)) ?></p>
                        <?php endforeach; ?>
                    </div>
                </details>
            </figure>

            <h3 class="jg-h3"><?= h($T['h_nidra_t']) ?></h3>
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

            <div class="jg-nidra__ala">
                <div class="jg-nidra__kokeile">
                    <h3 class="jg-h3"><?= h($T['h_nidra_k']) ?></h3>
                    <ul>
                        <?php foreach ($T['nidra_k'] as $k): ?>
                        <li><?= h($k) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                <p class="jg-nidra__huom" role="note"><?= h($T['nidra_huom']) ?></p>
            </div>
            <div class="jg-nidra__studio">
                <p><?= str_replace(['Asana-asemalla', 'Asana-asemā', 'Asana-asema'], ['<span class="jg-nowrap">Asana-asemalla</span>', '<span class="jg-nowrap">Asana-asemā</span>', '<span class="jg-nowrap">Asana-asema</span>'], h($T['nidra_studio'][0])) ?></p>
                <a class="jg-nidra__nappi" href="<?= h($STUDIO['events']) ?>" target="_blank" rel="noopener"><?= h($T['nidra_studio'][1]) ?> <span aria-hidden="true">↗&#xFE0E;</span></a>
            </div>
            <p class="jg-nidra__lahde"><?= h($T['nidra_lahde']) ?></p>
        </section>

        <!-- ===== Asana-asema ===== -->
        <section class="jg-section" id="studio">
            <div class="jg-studio">
                <h2 class="jg-studio__title"><?= h($T['h_studio']) ?></h2>
                <p class="jg-studio__text"><?= h($T['studio_p']) ?></p>
                <p class="jg-studio__welcome"><?= h($T['welcome']) ?></p>
                <p class="jg-studio__addr"><span><?= h($T['addr_label']) ?></span> <?= h($STUDIO['addr']) ?></p>
                <div class="jg-studio__btns">
                    <a class="jg-btn jg-btn--primary" href="<?= h($STUDIO['site']) ?>" target="_blank" rel="noopener"><?= h($T['btn_site']) ?> <span aria-hidden="true">↗&#xFE0E;</span></a>
                    <a class="jg-btn" href="<?= h($STUDIO['classes']) ?>" target="_blank" rel="noopener"><?= h($T['btn_classes']) ?> <span aria-hidden="true">↗&#xFE0E;</span></a>
                </div>
            </div>
        </section>

    </main>

    <?= alatunniste($lang, 'tumma', 'jg-footer',
        '<p class="jg-footer__note">' . h($T['note']) . '</p>'
      . '<a class="jg-footer-link" href="' . h($homeUrl) . '"><span class="jg-arrow" aria-hidden="true">&larr;</span> ' . h($T['home_btn']) . '</a>') ?>

</body>
</html>
