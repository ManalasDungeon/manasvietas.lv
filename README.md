# manāsvietās.lv

**Manās vietās** — Marko Nakarin (Mana) henkilökohtainen sivusto: Vidzemen rannikko, Cēsisin seutu, jooga ja matkat.
Osoite: [manāsvietās.lv](https://xn--mansviets-7bbf.lv/) (punycode `xn--mansviets-7bbf.lv`).
Ammatillinen sivusto (portfolio, CV, arkkitehtuuri) on [manalasdungeon.lv](https://manalasdungeon.lv/).

## Rakenne

| Tiedosto | Tehtävä |
|---|---|
| `index.php` | Etusivu: Vidzemen kartta taustana, osiot latvju zīmes -merkein |
| `includes/bootstrap.php` | Kieli (`?lang=en` / `?lang=fi`, oletus latvia), osoitteet, hreflang, kielivalitsin, CSP |
| `includes/osiot.php` | Etusivun osiot, linkit ja kartan paikat |
| `includes/zimes.php` | Latvju zīmes SVG-muodossa |
| `includes/kartes_pamatne.svg` | Pohjakartta (Natural Earth 1:10m, public domain) |
| `pamats.css` | Yhteiset värit, fontit ja kielivalitsin |
| `sakums.css`, `sakums.js` | Etusivun asettelu ja kartan korostus |
| `fonts/` | Young Serif, Alegreya, Alegreya Sans (SIL OFL) |

Sivut siirretään manalasdungeon.lv:ltä vaiheittain. `includes/osiot.php`:n `'url'` kertoo,
kummalla sivustolla osio on (`md` / `mv`); vanhat osoitteet ohjataan 301:llä vasta, kun sivu on täällä.

## Julkaisu

cPanel → Git Version Control → Update from Remote → Deploy HEAD Commit (`.cpanel.yml`, rsync ilman `--delete`).

## Testit

```
cd tests && npm install && npx playwright install chromium && node run.js
```

Testit käynnistävät oman `php -S` -palvelimen repokansioon; oikeaa sivustoa ei kosketa.

## Lisenssi

Koodi MIT (ks. `LICENSE`). Fontit SIL Open Font License 1.1 (ks. `fonts/LICENSE.md`).
