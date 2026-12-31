"""Yoga Nidra – matka syvään lepoon (n. 20 min). Pohjana Manan käsikirjoitus 31.12.2026;
lisätty sankalpa (alussa ja lopussa), vastakohdat ja jalat yksitellen (Satyanandan kahdeksan vaihetta).

Jokainen rivi: (teksti, tauko sekunteina tekstin jälkeen). 'MALJA' = äänimalja (1 tai 2 iskua).
Tauot ovat lähtöarvoja: koosta.py venyttää 'pitkät' tauot (>= 8 s) niin, että kokonaiskesto on tavoite.
"""

OSAT = [
    ("MALJA", 2),
    ("Tervetuloa jooga nidraan. Matka syvään lepoon.", 4),
    ("Asetu selällesi mukavasti. Laita tyyny polvien alle, jos se tuntuu hyvältä, ja peittele itsesi kevyesti.", 6),
    ("Anna käsien levätä vartalon vierellä. Kämmenet voivat kääntyä ylöspäin.", 5),
    ("Älä tee tätä harjoitusta ajaessasi, tai tilanteessa, jossa sinun pitää pysyä valppaana.", 6),

    # 1. Saapuminen
    ("Sulje silmäsi.", 6),
    ("Tunne alusta allasi.", 4),
    ("Sinun ei tarvitse kannatella itseäsi. Alusta ottaa vastaan kehosi painon.", 8),
    ("Anna hartioiden laskeutua.", 5),
    ("Rentouta leuka.", 5),
    ("Anna otsan pehmetä.", 8),
    ("Sinun ei tarvitse tehdä mitään.", 5),
    ("Tämä hetki kuuluu sinulle.", 5),
    ("Kaikki keskeneräiset asiat saavat odottaa.", 10),
    ("Hengitä aivan luonnollisesti.", 5),
    ("Sisäänhengitys tulee itsestään.", 5),
    ("Uloshengitys lähtee itsestään.", 18),
    ("Kuuntele hetki ääniä ympärilläsi. Kaukaisia ääniä. Lähempiä ääniä.", 14),
    ("Ja anna niiden olla, niin kuin ne ovat.", 14),

    # 2. Sankalpa
    ("MALJA", 1),
    ("Nyt on aikeen, sankalpan, hetki.", 5),
    ("Valitse lyhyt, myönteinen lause, joka tuntuu sinulle tärkeältä juuri nyt.", 6),
    ("Se voi olla esimerkiksi: Olen rauhallinen ja läsnä.", 6),
    ("Toista aikeesi mielessäsi kolme kertaa. Rauhallisesti. Ilman kiirettä.", 24),
    ("Anna aikeen laskeutua syvälle sisimpääsi, kuin siemen maahan.", 14),

    # 3. Kehon kierros
    ("MALJA", 1),
    ("Seuraavaksi huomio kulkee kehon läpi. Kun kuulet kehon osan nimen, vie huomiosi siihen hetkeksi. Kehoa ei tarvitse liikuttaa.", 7),
    ("Siirrä huomiosi oikeaan käteen.", 4),
    ("Peukalo.", 3), ("Etusormi.", 3), ("Keskisormi.", 3), ("Nimetön.", 3), ("Pikkusormi.", 3),
    ("Kämmen.", 3), ("Käden selkä.", 3), ("Ranne.", 3), ("Kyynärvarsi.", 3), ("Kyynärpää.", 3),
    ("Olkavarsi.", 3), ("Oikea olkapää.", 4),
    ("Anna koko oikean käden levätä.", 8),
    ("Siirrä huomio vasempaan käteen.", 4),
    ("Peukalo.", 3), ("Etusormi.", 3), ("Keskisormi.", 3), ("Nimetön.", 3), ("Pikkusormi.", 3),
    ("Kämmen.", 3), ("Käden selkä.", 3), ("Ranne.", 3), ("Kyynärvarsi.", 3), ("Kyynärpää.", 3),
    ("Olkavarsi.", 3), ("Vasen olkapää.", 4),
    ("Anna molempien käsien levätä.", 8),
    ("Oikea jalka.", 3), ("Oikea lonkka.", 3), ("Reisi.", 3), ("Polvi.", 3), ("Pohje.", 3),
    ("Nilkka.", 3), ("Kantapää.", 3), ("Jalkapohja.", 3), ("Varpaat.", 4),
    ("Vasen jalka.", 3), ("Vasen lonkka.", 3), ("Reisi.", 3), ("Polvi.", 3), ("Pohje.", 3),
    ("Nilkka.", 3), ("Kantapää.", 3), ("Jalkapohja.", 3), ("Varpaat.", 6),
    ("Siirrä huomio kasvoihin.", 4),
    ("Silmien ympäristö.", 4), ("Posket.", 3), ("Leuka.", 3), ("Kieli.", 3), ("Kaula.", 4),
    ("Rintakehä.", 3), ("Vatsa.", 3), ("Lantio.", 3), ("Selkä, joka lepää alustaa vasten.", 6),
    ("Koko keho.", 4),
    ("Koko kehosi lepää nyt.", 20),

    # 4. Hengityksen havainnointi
    ("MALJA", 1),
    ("Huomaa hengityksesi.", 5),
    ("Älä muuta sitä.", 6),
    ("Tunne, kuinka vatsa liikkuu hienovaraisesti hengityksen mukana.", 8),
    ("Sisään.", 6),
    ("Ulos.", 10),
    ("Jokainen uloshengitys voi olla pieni muistutus siitä, ettei sinun tarvitse pitää kiinni kaikesta.", 12),
    ("Voit halutessasi laskea hengityksiä taaksepäin, kymmenestä yhteen. Jos kadotat laskun, aloita alusta, lempeästi.", 40),
    ("Jos ajatuksia tulee, huomaa ne, ja anna niiden mennä. Sinun ei tarvitse seurata niitä.", 12),
    ("Palaa rauhallisesti hengitykseen.", 22),

    # 5. Vastakohdat
    ("MALJA", 1),
    ("Tunne nyt keho raskaana.", 4),
    ("Niin raskaana, kuin se painuisi alustan läpi.", 12),
    ("Ja tunne keho nyt kevyenä.", 4),
    ("Niin kevyenä, kuin se kelluisi.", 12),
    ("Tunne lämpöä. Kuin istuisit kesäpäivänä auringossa.", 12),
    ("Ja tunne viileyttä. Kuin raikas tuuli koskettaisi ihoa.", 12),
    ("Päästä irti molemmista. Keho on juuri sellainen kuin se on.", 16),

    # 6. Mielikuvat
    ("MALJA", 1),
    ("Kuvittele olevasi rauhallisessa paikassa.", 6),
    ("Ehkä kesäisessä metsässä.", 6),
    ("Vanha tammi seisoo vieressäsi.", 7),
    ("Ilma on lämmin.", 6),
    ("Lehdet liikkuvat hiljaa tuulessa.", 7),
    ("Kuulet luonnon äänet.", 10),
    ("Sinulla ei ole kiirettä mihinkään.", 7),
    ("Tunnet olosi turvalliseksi ja rauhalliseksi.", 12),
    ("Kuvittele, että jokainen kehon osa muuttuu hieman painavammaksi.", 6),
    ("Jalat lepäävät.", 5),
    ("Kädet lepäävät.", 5),
    ("Selkä lepää.", 5),
    ("Pää lepää.", 8),
    ("Mieli saa hiljentyä.", 8),
    ("Sinun ei tarvitse ratkaista mitään juuri nyt.", 8),
    ("Ole vain tässä.", 40),

    # 7. Sankalpa uudelleen
    ("MALJA", 1),
    ("Palaa nyt aikeeseesi. Samaan lauseeseen kuin alussa.", 5),
    ("Toista se mielessäsi kolme kertaa. Tunne, että se on jo totta.", 24),

    # 8. Paluu
    ("Tuo huomiosi takaisin hengitykseen.", 8),
    ("Tunne kehosi paino alustaa vasten.", 8),
    ("Huomaa huone ympärilläsi. Äänet. Valo silmäluomien takana.", 10),
    ("Liikuta varovasti sormiasi.", 6),
    ("Liikuta varpaitasi.", 6),
    ("Jos haluat, venyttele kevyesti.", 10),
    ("Käänny kyljellesi, ja lepää siinä hetki.", 10),
    ("Kun olet valmis, avaa silmäsi rauhallisesti. Älä kiirehdi nousemaan.", 10),
    ("Sinun ei tarvitse aina olla tekemässä jotakin. Joskus paras asia, jonka voit itsellesi antaa, on lupa levätä.", 5),
    ("Jooga nidra on päättynyt. Kiitos.", 3),
    ("MALJA", 2),
]
