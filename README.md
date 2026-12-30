# manāsvietās.lv

**Manās vietās** — Marko Nakarin (Mana) henkilökohtainen sivusto: Vitrupen ranta, Vidzemen rannikko ja Cēsisin seutu,
elävä kartta, jooga ja pranayama, uutiset, matkablogi ja vieraskirja.
Osoite: [manāsvietās.lv](https://xn--mansviets-7bbf.lv/) (punycode `xn--mansviets-7bbf.lv`).
Ammatillinen sivusto (portfolio, CV, arkkitehtuuri, API) on [manalasdungeon.lv](https://manalasdungeon.lv/).

Sivut siirrettiin manalasdungeon.lv:ltä joulukuussa 2026; vanhat osoitteet ohjautuvat pysyvästi (301) samaan
polkuun täällä. Kumpikin sivusto on samalla palvelintilillä.

## Sivut

| Osoite | Tiedosto | Sisältö |
|---|---|---|
| `/` | `index.php` | Etusivu: Vidzemen kartta taustana, osiot latvju zīmes -merkein |
| `/vitrupe/` | `vitrupe/` | Vitrupes Pludmale: sää, meri, galleriat (oma ilme, kielet `/vitrupe/en/`, `/vitrupe/fi/`) |
| `/vidzeme` | `vidzeme.php` | Vidzemen opas ja 48 h sääkaaviot |
| `/karte` | `karte.php` | Vidzeme elävällä kartalla (aikaliukuri ±24 h) |
| `/joga`, `/pranajama` | `joga.php`, `pranajama.php` | Jooga ja hengitysharjoitukset (ääniopastus, iltaohjelma) |
| `/blogi`, `/blogi/ID-otsikko` | `blogi.php`, `zina.php` | Uutiset, kuukausiarkisto, uutisten omat sivut |
| `/celojums` | `celojums.php` | Matkablogi |
| `/viesu_gramata` | `viesu_gramata.php` | Moderoitu vieraskirja |
| `/raksti` | `raksti.php` | Raksti man: yksityinen postikortti (aihe, lähtösivu `?no=`, paikkavinkki kartalta, vastaustoive, luonnos selaimessa); kantaan `vestules` + sähköposti, ylläpito manalasdungeon.lv/vestules_admin.php |
| `/rss` | `rss.php` | Uutisten RSS-syöte |
| `/privatums` | `privatums.php` | Tietosuoja |

## manalasdungeon.lv:n puolella

- **Tietokanta, ylläpito ja ilmoitukset:** `includes/kanta.php` lukee manalasdungeon.lv:n verkkojuuresta `db_config.php`:n
  ja `mail_config.php`:n (ei tässä repossa). Uutiset kirjoitetaan ja vieraskirjaviestit hyväksytään manalasdungeon.lv:n
  passkey-ylläpidossa. Blogikuvat haetaan manalasdungeon.lv:n `blogi_kuvat`-kansiosta.
- **Säädata:** manalasdungeon.lv:n `scripts/laika_dati.py` kirjoittaa `vitrupe/data/laiks.json`- ja `vidzeme.json`-tiedostot
  kerran tunnissa; Vitrupe, Vidzeme ja kartta lukevat ne (`includes/md_juuri.php`).

## Rakenne

| Tiedosto | Tehtävä |
|---|---|
| `includes/bootstrap.php` | Kieli (`?lang=en` / `?lang=fi`, oletus latvia), osoitteet, hreflang, kielivalitsin, CSP |
| `includes/apaksl.php` | Alasivujen yhteiset osat: paluu, alatunniste, rakenteinen data, jakokuvat |
| `includes/osiot.php` | Etusivun osiot, linkit ja kartan paikat |
| `includes/zimes.php` | Latvju zīmes SVG-muodossa |
| `includes/kartes_pamatne.svg` | Pohjakartta (Natural Earth 1:10m, public domain; `scripts/kartes_pamatne.py`) |
| `pamats.css` | Yhteiset värit, fontit ja kielivalitsin |
| `fonts/` | Young Serif, Alegreya, Alegreya Sans, Playfair Display, EB Garamond, Nunito Sans, Great Vibes (SIL OFL) |
| `scripts/vitrupe_kuvat.py`, `scripts/vitrupe_bootstrap.*` | Vitrupen kuvaversiot ja rajattu Bootstrap |
| `images/logo/`, `favicon.*`, `scripts/logo.py` | Logo (kartan nasta + Auseklis, Young Serif) ja kuvakkeet; `python3 scripts/logo.py` tekee ne uudelleen |

## Julkaisu

cPanel → Git Version Control → Update from Remote → Deploy HEAD Commit (`.cpanel.yml`, rsync ilman `--delete`).

## Testit

```
cd tests && npm install && npx playwright install chromium && node run.js
```

Testit käynnistävät oman `php -S` -palvelimen repokansioon ja käyttävät omaa tilapäistä MariaDB-testikantaa
(`tests/fixtures/schema.sql`, `seed.sql`); oikeaa sivustoa ei kosketa.

## Lisenssi

Koodi MIT (ks. `LICENSE`). Fontit SIL Open Font License 1.1 (ks. `fonts/LICENSE.md`).
