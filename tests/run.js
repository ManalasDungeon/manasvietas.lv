/*
 * manāsvietās.lv — selaintestit (Playwright + axe-core).
 * Käynnistää oman php -S -palvelimen repokansioon (ei koskaan oikeaa sivustoa) ja tarkistaa sivut.
 *   cd tests && npm install && npx playwright install chromium && node run.js
 * Valinnat: --only=<ryhmä>   ORIGIN=http://127.0.0.1:8125 (valmiiksi käynnissä oleva palvelin)
 */
'use strict';
const { chromium } = require('playwright');
const { spawn, execFileSync } = require('child_process');
const path = require('path');
const fs = require('fs');

const JUURI = path.resolve(__dirname, '..');
const PORTTI = 8125;
const ORIGIN = process.env.ORIGIN || `http://127.0.0.1:${PORTTI}`;
const ONLY = (process.argv.find((a) => a.startsWith('--only=')) || '').slice(7);
const AXE = fs.readFileSync(require.resolve('axe-core/axe.min.js'), 'utf8');
const KIELET = ['lv', 'en', 'fi'];
const CFG = { viewports: { tietokone: { width: 1366, height: 900 }, puhelin: { width: 390, height: 844 } } };
const OSIOT = ['vitrupe', 'vidzeme', 'karte', 'celojums', 'joga', 'pranajama', 'nidra', 'zinas', 'viesi', 'raksti'];

const tulokset = [];
function rec(ryhma, nimi, ok, tieto = '') {
  if (ONLY && ryhma !== ONLY) return;
  tulokset.push({ ryhma, nimi, ok, tieto });
  console.log(`  ${ok ? '✓' : '✗'} ${nimi}${ok || !tieto ? '' : '\n      → ' + tieto}`);
}
const url = (polku, lang) => ORIGIN + polku + (lang && lang !== 'lv' ? (polku.includes('?') ? '&' : '?') + 'lang=' + lang : '');

/* manalasdungeon.lv:n säädata (vitrupe/data) testikopiona: tests/fixtures/md → tilapäiskansio,
   johon lisätään tuntisarjat nykyhetken ympärille (kaaviot ja kartan aikaliukuri). Sivut lukevat sen MV_MD_JUURI-muuttujasta. */
const MD_JUURI = fs.mkdtempSync(path.join(require('os').tmpdir(), 'mv-md-'));
fs.cpSync(path.join(__dirname, 'fixtures', 'md'), MD_JUURI, { recursive: true });
function tuntisarjat(site) {
  const kansio = path.join(site, 'vitrupe', 'data');
  const laiks = path.join(kansio, 'laiks.json'), vidz = path.join(kansio, 'vidzeme.json');
  if (!fs.existsSync(laiks) || !fs.existsSync(vidz)) return;
  const riika = new Intl.DateTimeFormat('sv-SE', { timeZone: 'Europe/Riga', year: 'numeric', month: '2-digit', day: '2-digit', hour: '2-digit', hourCycle: 'h23' });
  const alku = Date.now() - 24 * 3600e3;
  const ajat = [...Array(49)].map((_, i) => riika.format(new Date(alku + i * 3600e3)).replace(/^(\d{4}-\d{2}-\d{2}) (\d{2}).*$/, '$1 $2:00'));
  const r1 = (x) => Math.round(x * 10) / 10;
  const saa = (siirto) => ({ time: ajat, temp: ajat.map((_, i) => r1(-2 + siirto + 4 * Math.sin(i / 7.6))),
    wind: ajat.map((_, i) => r1(2 + (i % 9) * 1.4)), dir: ajat.map((_, i) => (180 + i * 5) % 360),
    code: ajat.map((_, i) => [0, 2, 3, 61, 71, 45][Math.floor((i + siirto * 3) / 8) % 6]) });
  const l = JSON.parse(fs.readFileSync(laiks, 'utf8'));
  l.hourly = saa(0);
  l.sea_hourly = { time: ajat, level: ajat.map((_, i) => Math.round(18 * Math.sin(i / 6.2))), waves: ajat.map((_, i) => r1(0.4 + 0.3 * Math.sin(i / 5))) };
  fs.writeFileSync(laiks, JSON.stringify(l));
  const v = JSON.parse(fs.readFileSync(vidz, 'utf8'));
  (v.towns || []).forEach((t, j) => { t.hourly = saa(j); });
  (v.rivers || []).forEach((r, j) => {            // käyrä päättyy aseman nykyiseen lukemaan
    const k = (i) => 6 * Math.sin(i / 9 + j);
    r.series = ajat.map((a, i) => [a, Math.round((r.level || 90) + k(i) - k(48))]);
  });
  fs.writeFileSync(vidz, JSON.stringify(v));
}
tuntisarjat(MD_JUURI);

/* Testitietokanta (blogi, matkablogi, vieraskirja): oma tilapäinen kanta, EI koskaan tuotanto. Tuotannossa
   sivut lukevat manalasdungeon.lv:n db_config.php:n; testikopioon tulee sen tilalle testiasetus. */
fs.copyFileSync(path.join(__dirname, 'fixtures', 'db_config.test.php'), path.join(MD_JUURI, 'db_config.php'));
/* Ylläpitäjän posti testeissä: vastaanottaja keksitty, sendmail.sh tallentaa viestit kansioon (mitään ei lähetetä) */
fs.writeFileSync(path.join(MD_JUURI, 'mail_config.php'), "<?php\nreturn ['to' => 'yllapito@example.test'];\n");
const POSTI = fs.mkdtempSync(path.join(require('os').tmpdir(), 'mv-posti-'));
const postit = () => fs.readdirSync(POSTI).filter((f) => f.endsWith('.eml')).sort().map((f) => fs.readFileSync(path.join(POSTI, f), 'utf8'));
const KANTA = process.env.TEST_DB_NAME || 'manasvietas_test';
const mysqlArgs = (extra = []) => ['-h', process.env.TEST_DB_HOST || '127.0.0.1', '-u', process.env.TEST_DB_USER || 'manalas_test',
  '--default-character-set=utf8mb4', ...extra, KANTA];
const mysqlEnv = () => ({ ...process.env, MYSQL_PWD: process.env.TEST_DB_PASS || 'manalas_test' });
const dbQuery = (sql) => execFileSync('mysql', mysqlArgs(['-N', '-B', '-e', sql]), { env: mysqlEnv() }).toString().trim();
function kantaAlusta() {
  for (const f of ['schema.sql', 'seed.sql']) {
    execFileSync('mysql', mysqlArgs(), { input: fs.readFileSync(path.join(__dirname, 'fixtures', f)), env: mysqlEnv(), stdio: ['pipe', 'ignore', 'pipe'] });
  }
}
kantaAlusta();

async function palvelin() {
  if (process.env.ORIGIN) return null;
  /* MV_KUVAT_URL: blogikuvat testipalvelimelta (router.php jakaa ne md-kansiosta), ei manalasdungeon.lv:ltä */
  const p = spawn('php', ['-d', 'sendmail_path=' + path.join(__dirname, 'fixtures', 'sendmail.sh'), '-S', `127.0.0.1:${PORTTI}`, '-t', JUURI, path.join(__dirname, 'router.php')],
    { stdio: 'ignore', env: { ...process.env, MV_MD_JUURI: MD_JUURI, MV_KUVAT_URL: '/blogi_kuvat/', MAIL_DIR: POSTI } });
  for (let i = 0; i < 50; i++) {
    try { const r = await fetch(ORIGIN + '/'); if (r.ok) return p; } catch (e) { /* ei vielä */ }
    await new Promise((r) => setTimeout(r, 100));
  }
  throw new Error('php -S ei käynnistynyt');
}

/* ---------- Etusivu: sisältö, metatiedot ja linkit kolmella kielellä ---------- */
async function checkEtusivu(browser) {
  const ctx = await browser.newContext({ viewport: { width: 1440, height: 900 } });
  const page = await ctx.newPage();
  const virheet = [];
  page.on('pageerror', (e) => virheet.push(e.message));
  page.on('console', (m) => { if (m.type() === 'error') virheet.push(m.text()); });
  try {
    /* hakukoneet ja jaot: etusivun, tietosuojan ja postikortin jakokuva repossa; etusivulla sivusto + tekijä (sameAs) */
    for (const polku of ['/', '/privatums', '/raksti']) {
      await page.goto(url(polku), { waitUntil: 'load' });
      const kuva = await page.$eval('meta[property="og:image"]', (m) => m.content).catch(() => '');
      const tiedosto = kuva.replace('https://raw.githubusercontent.com/ManalasDungeon/manasvietas.lv/main/', '');
      rec('etusivu', `${polku}: jakokuva (og:image) on repossa`, kuva !== tiedosto && fs.existsSync(path.join(JUURI, tiedosto)), kuva);
    }
    await page.goto(url('/'), { waitUntil: 'load' });
    const ld = await page.evaluate(() => { try { return JSON.parse(document.querySelector('script[type="application/ld+json"]').textContent)['@graph']; } catch (e) { return null; } });
    const sivusto = ld?.find((g) => g['@type'] === 'WebSite'), tekija = ld?.find((g) => g['@type'] === 'Person');
    rec('etusivu', 'etusivun rakenteinen data: WebSite (#sivusto) ja Person, sameAs manalasdungeon.lv, LinkedIn ja GitHub',
      sivusto?.['@id'] === 'https://xn--mansviets-7bbf.lv/#sivusto' && sivusto.author?.['@id'] === tekija?.['@id'] &&
      ['https://manalasdungeon.lv/', 'linkedin.com/in/', 'github.com/'].every((x) => (tekija.sameAs || []).some((u) => u.includes(x))), JSON.stringify(ld));
    for (const lang of KIELET) {
      const vastaus = await page.goto(url('/', lang), { waitUntil: 'load' });
      const r = await page.evaluate(() => ({
        lang: document.documentElement.lang,
        h1: document.querySelector('h1')?.textContent,
        title: document.title,
        desc: document.querySelector('meta[name=description]')?.content || '',
        canonical: document.querySelector('link[rel=canonical]')?.href,
        hreflang: [...document.querySelectorAll('link[rel=alternate][hreflang]')].map((l) => l.hreflang).sort().join(','),
        osiot: [...document.querySelectorAll('.ryhma a[data-osio]')].map((a) => a.dataset.osio),
        linkit: [...document.querySelectorAll('.ryhma a')].map((a) => a.href),
        nykyinen: document.querySelector('.kv a[aria-current]')?.textContent,
        zimes: document.querySelectorAll('.ryhma a .ryhma__z').length,
        nastat: document.querySelectorAll('.pin').length,
      }));
      /* kaikki osiot omalla sivustolla (vaiheet 1–4 siirretty); Vitrupen kieliversiot polkuna /vitrupe/en/ */
      const kieliOk = (h) => (h.includes('/vitrupe/') ? h === 'https://xn--mansviets-7bbf.lv/vitrupe/' + (lang === 'lv' ? '' : lang + '/')
        : (lang === 'lv' ? !h.includes('lang=') : h.includes('lang=' + lang)));
      const okLinkit = r.linkit.every((h) => h.startsWith('https://xn--mansviets-7bbf.lv/') && kieliOk(h));
      rec('etusivu', `etusivu · ${lang}: 200, h1, kymmenen osiota merkkeineen, linkit kielen mukaan, kahdeksan nastaa`,
        vastaus.status() === 200 && r.lang === lang && r.h1 === 'Manās vietās' && r.osiot.join() === OSIOT.join() &&
        r.zimes === 10 && r.nastat === 8 && okLinkit && r.nykyinen === lang.toUpperCase(), JSON.stringify(r));
      rec('etusivu', `etusivu · ${lang}: otsikko ≤ 70, kuvaus 50–200, canonical ja hreflang (lv, en, fi, x-default)`,
        r.title.length <= 70 && r.desc.length >= 50 && r.desc.length <= 200 &&
        r.canonical === 'https://xn--mansviets-7bbf.lv/' + (lang === 'lv' ? '' : '?lang=' + lang) && r.hreflang === 'en,fi,lv,x-default',
        `${r.title.length} / ${r.desc.length} / ${r.canonical} / ${r.hreflang}`);
    }
    /* fonts.load: latin-ext-tiedosto ladataan vasta, kun sivulla on sen merkkejä (otsikko on nyt logo-svg) → ladataan ja tarkistetaan kattavuus */
    const fontit = await page.evaluate(async () => { await document.fonts.ready; const t = 'Manās vietās ģķļņšž';
      return Promise.all(['Young Serif', 'Alegreya Sans'].map(async (f) => { await document.fonts.load(`16px "${f}"`, t); return document.fonts.check(`16px "${f}"`, t); })); });
    rec('etusivu', 'etusivu: omat fontit latautuvat latvian merkkeineen (ā ģ ķ ļ ņ š ž)', fontit.every(Boolean), JSON.stringify(fontit));
    rec('etusivu', 'etusivu: ei JS-virheitä eikä CSP-rikkeitä', virheet.length === 0, virheet.join(' | '));
  } catch (e) {
    rec('etusivu', 'etusivu', false, e.message.split('\n')[0]);
  } finally { await ctx.close(); }
}

/* ---------- Kartta: osion päällä sen paikat korostuvat (hiiri ja näppäimistö) ---------- */
async function checkKartta(browser) {
  const ctx = await browser.newContext({ viewport: { width: 1440, height: 900 } });
  const page = await ctx.newPage();
  try {
    await page.goto(url('/'), { waitUntil: 'load' });
    const paalla = () => page.evaluate(() => [...document.querySelectorAll('.pin.on text')].map((t) => t.textContent).join());
    await page.hover('a[data-osio="vitrupe"]');
    const hiiri = await paalla();
    await page.mouse.move(1300, 880);
    const pois = await paalla();
    await page.focus('a[data-osio="vidzeme"]');
    const fokus = await paalla();
    await page.focus('a[data-osio="joga"]');
    const joga = await paalla();
    rec('kartta', 'kartta: hiiri Vitrupen päällä korostaa Vitrupen ja Tūjan, fokus Vidzemessä sisämaan paikat, joogalla ei nastoja',
      hiiri === 'Vitrupe,Tūja' && pois === '' && fokus === 'Limbaži,Valmiera,Cēsis,Līgatne,Sigulda' && joga === '',
      JSON.stringify({ hiiri, pois, fokus, joga }));
    const r = await page.evaluate(() => {
      const nimet = [...document.querySelectorAll('.pin text')].map((t) => t.getBoundingClientRect());
      const palsta = document.querySelector('.sakums__sisus').getBoundingClientRect();
      const lista = [...document.querySelectorAll('.ryhma a')].map((a) => a.getBoundingClientRect());
      const paallekkain = nimet.filter((n) => lista.some((l) => n.left < l.right && n.right > l.left && n.top < l.bottom && n.bottom > l.top)).length;
      return { paallekkain, palsta: Math.round(palsta.right) };
    });
    rec('kartta', 'kartta tietokoneella: paikkojen nimet eivät mene listan päälle', r.paallekkain === 0, JSON.stringify(r));
  } catch (e) {
    rec('kartta', 'kartta', false, e.message.split('\n')[0]);
  } finally { await ctx.close(); }
}

/* ---------- Kartta näkyy kaikissa ko'oissa: myös tabletti pystyssä (28.12.: iPadilla näkyi vain meri) ---------- */
async function checkKarttaKoot(browser) {
  /* Tietokoneella kaikki paikat (ympyrä ja nimi) näkyvät kokonaan tekstipalstan oikealla puolella (29.12.: Sigulda
     leikkautui leveällä näytöllä). */
  for (const [w, h] of [[1288, 708], [1366, 768], [1440, 900], [1920, 1080], [2560, 1080], [1024, 768], [1180, 820], [1280, 1024]]) {
    const ctx = await browser.newContext({ viewport: { width: w, height: h } });
    const page = await ctx.newPage();
    try {
      await page.goto(url('/'), { waitUntil: 'load' });
      await page.evaluate(() => document.fonts.ready);
      await page.waitForTimeout(100);
      const r = await page.evaluate(() => {
        const raja = document.querySelector('.sakums__sisus').getBoundingClientRect().right;
        return [...document.querySelectorAll('.pin')].filter((g) => {
          const c = g.querySelector('circle').getBoundingClientRect(), t = g.querySelector('text').getBoundingClientRect();
          return !(c.left > raja && t.right < innerWidth && c.top >= 0 && t.top >= 0 && c.bottom <= innerHeight && t.bottom <= innerHeight);
        }).map((g) => g.querySelector('text').textContent);
      });
      rec('kartta', `kartta ${w}×${h}: kaikki 8 paikkaa näkyvät kokonaan palstan oikealla puolella`, r.length === 0, r.join(', '));
    } catch (e) {
      rec('kartta', `kartta ${w}×${h} (tietokone)`, false, e.message.split('\n')[0]);
    } finally { await ctx.close(); }
  }
  /* Puhelin ja pystynäyttö: kaikki paikat näkyvät kokonaan kartalla yläpalkin ja logon välissä (29.12.). */
  for (const [w, h] of [[390, 844], [360, 740], [412, 915], [768, 1024], [820, 1180], [1024, 1366]]) {
    const ctx = await browser.newContext({ viewport: { width: w, height: h }, isMobile: true, hasTouch: true });
    const page = await ctx.newPage();
    try {
      await page.goto(url('/'), { waitUntil: 'load' });
      await page.evaluate(() => document.fonts.ready);
      await page.waitForTimeout(100);
      const r = await page.evaluate(() => {
        const yla = document.querySelector('.sakums__yla').getBoundingClientRect().bottom;
        const logo = document.querySelector('.sakums__logo').getBoundingClientRect().top;
        return [...document.querySelectorAll('.pin')].filter((g) => {
          const c = g.querySelector('circle').getBoundingClientRect(), t = g.querySelector('text').getBoundingClientRect();
          return !(c.left >= 0 && t.right <= innerWidth && Math.min(c.top, t.top) >= yla && Math.max(c.bottom, t.bottom) <= logo);
        }).map((g) => g.querySelector('text').textContent);
      });
      const vaaka = await page.evaluate(() => document.documentElement.scrollWidth - innerWidth);
      rec('kartta', `kartta ${w}×${h} (puhelin/pysty): kaikki 8 paikkaa näkyvät yläpalkin ja logon välissä`, r.length === 0 && vaaka <= 0, r.join(', ') + ` vaaka ${vaaka}`);
    } catch (e) {
      rec('kartta', `kartta ${w}×${h} (puhelin/pysty)`, false, e.message.split('\n')[0]);
    } finally { await ctx.close(); }
  }
  for (const [w, h] of [[1440, 900], [1180, 820], [1024, 1366], [820, 1180], [768, 1024], [390, 844]]) {
    const ctx = await browser.newContext({ viewport: { width: w, height: h }, isMobile: w < 1100, hasTouch: w < 1100 });
    const page = await ctx.newPage();
    try {
      await page.goto(url('/'), { waitUntil: 'load' });
      const r = await page.evaluate(() => Object.fromEntries([...document.querySelectorAll('.pin')].map((g) => {
        const b = g.querySelector('circle').getBoundingClientRect();
        return [g.querySelector('text').textContent, b.x > 0 && b.right < innerWidth && b.y > 0 && b.bottom < innerHeight];
      })));
      const nakyvat = Object.entries(r).filter(([, v]) => v).map(([k]) => k);
      rec('kartta', `kartta ${w}×${h}: rannikon paikat näkyvät (Salacgrīva, Vitrupe, Tūja, Limbaži)`,
        ['Salacgrīva', 'Vitrupe', 'Tūja', 'Limbaži'].every((n) => r[n]), nakyvat.join(', '));
    } catch (e) {
      rec('kartta', `kartta ${w}×${h}`, false, e.message.split('\n')[0]);
    } finally { await ctx.close(); }
  }
}

/* ---------- Saavutettavuus ja asettelu tietokoneella ja puhelimella ---------- */
async function checkSaavutettavuus(browser) {
  for (const [nimi, vp, mob] of [['tietokone', { width: 1366, height: 768 }, false], ['puhelin', { width: 390, height: 844 }, true]]) {
    const ctx = await browser.newContext({ viewport: vp, isMobile: mob, hasTouch: mob });
    const page = await ctx.newPage();
    try {
      for (const polku of ['/', '/vidzeme', '/karte', '/joga', '/joga-nidra', '/pranajama', '/blogi', '/blogi/1-marraskuinen-aamu', '/celojums', '/viesu_gramata', '/raksti', '/vitrupe/', '/vitrupe/kuvat.php', '/privatums', '/olematon-sivu']) {
        await page.goto(url(polku), { waitUntil: 'load' });
        /* kertaluonteiset tuloanimaatiot (esim. vieraskirjan kortit) loppuun ennen kontrastimittausta, enintään 3 s */
        await page.evaluate(() => Promise.race([Promise.all(document.getAnimations().filter((a) => a.effect?.getComputedTiming().endTime !== Infinity).map((a) => a.finished.catch(() => null))),
          new Promise((r) => setTimeout(r, 3000))]));
        await page.evaluate(AXE);
        const res = await page.evaluate(() => window.axe.run(document, { runOnly: ['wcag2a', 'wcag2aa', 'wcag21aa', 'best-practice'] }));
        const vakavat = res.violations.filter((v) => ['serious', 'critical'].includes(v.impact) || ['region', 'landmark-one-main'].includes(v.id));
        rec('saavutettavuus', `axe ${polku} · ${nimi}: ei vakavia löydöksiä`, vakavat.length === 0,
          vakavat.map((v) => `${v.id}: ${v.nodes.slice(0, 2).map((n) => n.target.join(' ')).join(', ')}`).join(' | '));
        const leveys = await page.evaluate(() => document.documentElement.scrollWidth - window.innerWidth);
        rec('saavutettavuus', `${polku} · ${nimi}: ei vaakavieritystä`, leveys <= 0, `${leveys} px`);
      }
      if (mob) for (const polku of ['/', '/vidzeme', '/karte', '/joga', '/joga-nidra', '/pranajama', '/blogi', '/blogi/1-marraskuinen-aamu', '/celojums', '/viesu_gramata', '/raksti', '/vitrupe/', '/vitrupe/kuvat.php', '/privatums']) {
        const pienet = await page.goto(url(polku), { waitUntil: 'load' }).then(() => page.evaluate(() =>
          [...document.querySelectorAll('a,button')].filter((e) => { const b = e.getBoundingClientRect(); if (!(b.width > 0) || (b.width >= 24 && b.height >= 24)) return false;
            const isa = e.closest('p,li'); return !(isa && isa.textContent.trim().length > e.textContent.trim().length + 3); })   // linkki tekstin seassa: poikkeus (WCAG 2.5.8)
            .map((e) => e.textContent.trim().slice(0, 20))));
        rec('saavutettavuus', `puhelin ${polku}: napautuskohteet vähintään 24 × 24 px`, pienet.length === 0, pienet.join(', '));
      }
    } catch (e) {
      rec('saavutettavuus', `saavutettavuus · ${nimi}`, false, e.message.split('\n')[0]);
    } finally { await ctx.close(); }
  }
}

/* ---------- Palvelin: 404, sivukartta, suojatut kansiot ---------- */
async function checkPalvelin() {
  try {
    const e = await fetch(url('/ei-ole')); const eT = await e.text();
    rec('palvelin', '404: tuntematon osoite antaa 404:n ja oman sivun', e.status === 404 && eT.includes('Šī vieta nav kartē'), String(e.status));
    const s = await fetch(url('/sitemap.xml')); const sT = await s.text();
    const locs = [...sT.matchAll(/<loc>([^<]+)<\/loc>/g)].map((m) => m[1]);
    const odotetut = ['', 'vidzeme', 'karte', 'joga', 'joga-nidra', 'pranajama', 'blogi', 'celojums', 'viesu_gramata', 'raksti', 'privatums', 'blogi/1-marraskuinen-aamu', 'blogi/2-testiuutinen-kaksi']
      .flatMap((sv) => KIELET.map((l) => 'https://xn--mansviets-7bbf.lv/' + sv + (l === 'lv' ? '' : '?lang=' + l)));
    rec('palvelin', 'sivukartta: kaikki sivut ja julkaistut blogipäivitykset kolmella kielellä hreflang-linkein (ei luonnosta)', s.status === 200 &&
      locs.join() === odotetut.join() && (sT.match(/hreflang=/g) || []).length === odotetut.length * 3, locs.join());
    const i = await fetch(url('/includes/osiot.php'));
    rec('palvelin', 'includes/ ei ole suoraan luettavissa', i.status === 403, String(i.status));
    const r = await fetch(url('/'));
    const csp = r.headers.get('content-security-policy') || '';
    /* Kuvakkeet (logo: nasta + Auseklis, 28.12.2026) */
    const kuvakkeet = [];
    for (const [u, tyyppi] of [['/favicon.svg', 'svg'], ['/favicon.ico', 'icon'], ['/apple-touch-icon.png', 'png'], ['/images/icon-192.png', 'png'], ['/images/icon-512.png', 'png'], ['/images/logo/logo.svg', 'svg']]) {
      const k = await fetch(url(u));
      if (k.status !== 200 || !(k.headers.get('content-type') || '').includes(tyyppi)) kuvakkeet.push(`${u} ${k.status} ${k.headers.get('content-type')}`);
    }
    const etuHtml = await (await fetch(url('/'))).text();
    const linkit = ['rel="icon" href="/favicon.svg"', 'rel="icon" href="/favicon.ico"', 'rel="apple-touch-icon"', 'rel="manifest" href="/site.webmanifest"'].filter((l) => !etuHtml.includes(l));
    const mf = JSON.parse(await (await fetch(url('/site.webmanifest'))).text());
    rec('palvelin', 'kuvakkeet ja logo saatavilla, linkitetty etusivulla, manifestissa 192 ja 512 px', kuvakkeet.length === 0 && linkit.length === 0 &&
      mf.icons.map((i) => i.sizes).join() === '192x192,512x512' && mf.name === 'Manās vietās', JSON.stringify({ kuvakkeet, linkit }));
    rec('palvelin', "CSP: default-src 'self', skriptit ja tyylitiedostot vain omasta osoitteesta (unsafe-inline vain style-attribuuteille)",
      csp.includes("default-src 'self'") && csp.includes("script-src 'self';") && csp.includes("style-src 'self';") && csp.replace("style-src-attr 'unsafe-inline'", '').indexOf('unsafe') === -1, csp);
  } catch (e) {
    rec('palvelin', 'palvelin', false, e.message);
  }
}

/* ---------- Alasivut (siirretty manalasdungeon.lv:ltä, oma ilme säilyy): Joga ja Prānājāma 28.12., Vidzeme ja kartta 28.12. ---------- */
async function checkJoga(browser) {
  const ctx = await browser.newContext({ viewport: { width: 1440, height: 900 } });
  const page = await ctx.newPage();
  const virheet = [];
  page.on('pageerror', (e) => virheet.push(e.message));
  page.on('console', (m) => { if (m.type() === 'error') virheet.push(m.text()); });
  try {
    for (const [polku, h1] of [['/joga', { lv: 'Joga', en: 'Yoga', fi: 'Jooga' }], ['/joga-nidra', { lv: 'Joga nidra latviski', en: 'Yoga Nidra in Latvian', fi: 'Yoga Nidra latviaksi' }], ['/pranajama', { lv: 'Prānājāma', en: 'Pranayama', fi: 'Pranayama' }],
        ['/vidzeme', { lv: 'Piedzīvo Vidzemi', en: 'Experience Vidzeme', fi: 'Koe Vidzeme' }], ['/karte', { lv: 'Vidzeme dzīvajā kartē', en: 'Vidzeme on a living map', fi: 'Vidzeme elävällä kartalla' }],
        ['/blogi', { lv: 'Manas ziņas', en: 'My news', fi: 'Omat uutiset' }], ['/celojums', { lv: 'Ceļojums pa Latviju', en: 'A journey through Latvia', fi: 'Matka halki Latvian' }],
        ['/viesu_gramata', { lv: 'Viesu grāmata', en: 'Guestbook', fi: 'Vieraskirja' }]]) {
      for (const lang of KIELET) {
        const v = await page.goto(url(polku, lang), { waitUntil: 'load' });
        const r = await page.evaluate(() => ({
          h1: document.querySelector('h1')?.textContent.trim(),
          title: document.title,
          canonical: document.querySelector('link[rel=canonical]')?.href,
          hreflang: document.querySelectorAll('link[rel=alternate][hreflang]').length,
          paluu: document.querySelector('.paluu')?.href,
          kieli: document.querySelector('.kv a[aria-current]')?.textContent,
          ala: [...document.querySelectorAll('.mvf__copy a')].map((a) => a.href),
          ld: (() => { try { return JSON.parse(document.querySelector('script[type="application/ld+json"]').textContent)['@graph'][1].itemListElement.map((i) => i.name); } catch (e) { return null; } })(),
          vanhat: [...document.querySelectorAll('a[href*="manalasdungeon.lv"]')].map((a) => a.getAttribute('href'))
            /* sallittu: alatunnisteen linkki ammattisivustolle */
            .filter((h) => !/^https:\/\/manalasdungeon\.lv\/(\?lang=(en|fi))?$/.test(h)),
        }));
        const kanoninen = 'https://xn--mansviets-7bbf.lv' + polku + (lang === 'lv' ? '' : '?lang=' + lang);
        const paluu = polku === '/pranajama' ? kanoninen.replace('pranajama', 'joga') : 'https://xn--mansviets-7bbf.lv/' + (lang === 'lv' ? '' : '?lang=' + lang);
        rec('alasivut', `${polku} · ${lang}: 200, otsikko, canonical ja hreflang uudessa osoitteessa, paluu ${polku === '/pranajama' ? 'joogasivulle' : 'etusivulle'}, alatunniste, murupolku (lyhyt nimi = h1)`,
          v.status() === 200 && r.h1 === h1[lang] && r.title.endsWith('— Manās vietās') && r.canonical === kanoninen && r.hreflang === 4 &&
          r.paluu === paluu && r.kieli === lang.toUpperCase() && r.ala.length >= 2 && r.ala[1].startsWith('https://manalasdungeon.lv/') &&
          Array.isArray(r.ld) && r.ld[0] === 'Manās vietās' && r.ld.at(-1) === h1[lang] && r.vanhat.length === 0, JSON.stringify(r));
        if (lang === 'lv') {
          const kuva = await page.$eval('meta[property="og:image"]', (m) => m.content).catch(() => '');
          const tiedosto = kuva.replace('https://raw.githubusercontent.com/ManalasDungeon/manasvietas.lv/main/', '');
          rec('alasivut', `${polku}: jakokuva (og:image) on repossa`, kuva !== tiedosto && fs.existsSync(path.join(JUURI, tiedosto)), kuva);
        }
      }
    }
    await page.goto(url('/joga'), { waitUntil: 'load' });
    const pj = await page.evaluate(() => [...document.querySelectorAll('a[href*="pranajama"]')].map((a) => a.href));
    rec('jooga', 'joga: linkit Prānājāmaan vievät saman sivuston sivulle', pj.length >= 2 && pj.every((h) => h === 'https://xn--mansviets-7bbf.lv/pranajama'), pj.join());
    /* Yoga Nidra omalla sivullaan (2.1.2027): joogasivulla kortti (#nidra) ja sisällysluettelon linkki uudelle sivulle */
    const nid = {};
    for (const [lang, h2] of [['lv', 'Joga nidra – ceļojums dziļā atpūtā'], ['en', 'Yoga Nidra – a journey into deep rest'], ['fi', 'Yoga Nidra – matka syvään lepoon']]) {
      await page.goto(url('/joga', lang), { waitUntil: 'load' });
      const sivu = 'https://xn--mansviets-7bbf.lv/joga-nidra' + (lang === 'lv' ? '' : '?lang=' + lang);
      nid[lang] = await page.evaluate(([odotettu, sivu]) => {
        const s = document.querySelector('section#nidra');
        if (!s) return 'ei korttia';
        const ok = s.querySelector('h2')?.textContent === odotettu && document.querySelector('.jg-toc a[href="' + sivu + '"]') !== null &&
          s.querySelector('a.jg-nidra__nappi')?.href === sivu && !s.querySelector('audio') &&
          s.compareDocumentPosition(document.querySelector('#studio')) === Node.DOCUMENT_POSITION_FOLLOWING;
        return ok ? 'ok' : JSON.stringify({ h2: s.querySelector('h2')?.textContent, nappi: s.querySelector('a.jg-nidra__nappi')?.href });
      }, [h2, sivu]);
    }
    rec('jooga', 'joga: Yoga Nidra -kortti 3 kielellä (otsikko, painike ja sisällysluettelo vievät /joga-nidra-sivulle, ei soitinta, ennen studiota)',
      Object.values(nid).every((v) => v === 'ok'), JSON.stringify(nid));
    /* Yoga Nidra -sivu: soitin, 8 vaihetta kappaleina (ajat kasvavat, #t-linkit), pirms sāc, turvahuomautus, teksti, tutkimus DOI, Asana-asema, AudioObject */
    const nds = {};
    for (const lang of KIELET) {
      await page.goto(url('/joga-nidra', lang), { waitUntil: 'load' });
      nds[lang] = await page.evaluate(() => {
        const v = [...document.querySelectorAll('.nd-posms')];
        const ajat = v.map((a) => Number(a.dataset.t));
        const doi = [...document.querySelectorAll('.jg-tutk__lahde')].map((a) => a.href);
        let ld = null; try { ld = JSON.parse(document.querySelector('script[type="application/ld+json"]').textContent)['@graph'][0].mainEntity; } catch (e) { /* */ }
        const ok = !!document.querySelector('.nd-aani audio[controls][preload="none"][src*="audio/joga-nidra-lv.mp3"]') &&
          v.length === 8 && ajat[0] === 0 && ajat.every((t, i) => i === 0 || t > ajat[i - 1]) && ajat[7] < 1202 &&
          v.every((a, i) => a.getAttribute('href').endsWith('#t=' + ajat[i]) && a.querySelector('time')) &&
          document.querySelectorAll('#pirms li').length === 4 && !!document.querySelector('#pirms .jg-nidra__huom[role=note]')?.textContent.trim() &&
          document.querySelectorAll('.nd-teksts [lang=lv] p').length === 7 && document.querySelectorAll('#kas [lang="sa-Latn"]').length >= 2 &&
          doi.length === 4 && doi.every((h) => h.startsWith('https://doi.org/10.')) &&
          !!document.querySelector('.jg-nidra__studio a[href="https://www.asana-asema.fi/tulevattapahtumat"]') &&
          document.querySelectorAll('.nd-silta a').length === 2 && !!document.querySelector('.nd-kuu svg path') &&
          ld?.['@type'] === 'AudioObject' && ld.duration === 'PT20M2S' && ld.inLanguage === 'lv' && ld.transcript.length > 3000;
        return ok ? 'ok' : JSON.stringify({ n: v.length, ajat, doi: doi.length, ld: ld && ld['@type'] });
      });
    }
    rec('jooga', 'joga-nidra: sivu 3 kielellä (soitin, 8 vaihetta ajat ja #t-linkit, pirms sāc, turvahuomautus, teksti, 4 tutkimusta DOI, Asana-asema, linkit, AudioObject)',
      Object.values(nds).every((v) => v === 'ok'), JSON.stringify(nds));
    /* Vaiheeseen hyppääminen: napautus asettaa äänitteen kohdan ja soivan vaiheen (testipalvelin ei tue Rangea, joten ääni stubataan) */
    await page.goto(url('/joga-nidra', 'fi'), { waitUntil: 'load' });
    const hyppy = await page.evaluate(async () => {
      const a = document.querySelector('.nd-aani audio'); let t = 0;
      Object.defineProperty(a, 'readyState', { get: () => 4 });
      Object.defineProperty(a, 'currentTime', { get: () => t, set: (x) => { t = x; a.dispatchEvent(new Event('timeupdate')); } });
      Object.defineProperty(a, 'paused', { get: () => false });
      a.play = () => Promise.resolve();
      const v = [...document.querySelectorAll('.nd-posms')];
      v[3].click();
      const eka = { t, nyt: v.findIndex((x) => x.getAttribute('aria-current') === 'step') };
      a.currentTime = Number(v[5].dataset.t) + 20;
      return { eka, toka: v.findIndex((x) => x.getAttribute('aria-current') === 'step'), t4: Number(v[3].dataset.t) };
    });
    rec('jooga', 'joga-nidra: vaiheen napautus siirtää äänitteen vaiheen alkuun ja soiva vaihe korostuu (aria-current)',
      hyppy.eka.t === hyppy.t4 && hyppy.eka.nyt === 3 && hyppy.toka === 5, JSON.stringify(hyppy));
    const mp3 = await page.request.get(url('/audio/joga-nidra-lv.mp3'), { headers: { Range: 'bytes=0-1023' } });
    rec('jooga', 'joga: Yoga Nidra -äänite (MP3) latautuu, ja palvelin tukee osittaista latausta (Range)',
      [200, 206].includes(mp3.status()) && (mp3.headers()['content-type'] || '').includes('audio/mpeg'), `${mp3.status()} ${mp3.headers()['content-type']}`);
    rec('alasivut', 'kaikki alasivut: ei JS-virheitä eikä CSP-rikkeitä', virheet.length === 0, virheet.join(' | '));
  } catch (e) {
    rec('jooga', 'joga', false, e.message.split('\n')[0]);
  } finally { await ctx.close(); }
}

async function checkPranajama(browser) {
  for (const [nimi, vp, mob] of [['tietokone', { width: 1366, height: 900 }, false], ['puhelin', { width: 390, height: 844 }, true]]) {
    const ctx = await browser.newContext({ viewport: vp, isMobile: mob, hasTouch: mob });
    const page = await ctx.newPage();
    const jsVirheet = [];
    page.on('pageerror', e => jsVirheet.push(e.message));
    const tila = () => page.evaluate(() => {
      const o = document.querySelector('.pj-ohjain');
      return { tila: o.dataset.tila, p: +o.style.getPropertyValue('--p'), sana: document.querySelector('.pj-vaihe__sana').textContent,
        painettu: document.querySelector('.pj-lootus').getAttribute('aria-pressed'), piilo: document.querySelector('.pj-yla').classList.contains('pj-yla--piilo'),
        kahva: !document.querySelector('.pj-kahva').hidden, kuvio: document.querySelector('.pj-kuvio').textContent,
        ohjeet: [...document.querySelectorAll('.pj-ohje')].filter(a => !a.hidden).map(a => a.dataset.tek),
        pid: !document.querySelector('.pj-pidatykset').hidden, url: location.search };
    });
    try {
      await page.goto(ORIGIN + '/pranajama?lang=fi', { waitUntil: 'load' });
      await page.waitForTimeout(400);
      const alku = await tila();
      rec('jooga', `pranayama · ${nimi}: alussa valmis, yläreuna näkyvissä, yksi ohje (dirga)`,
        alku.tila === 'valmis' && alku.painettu === 'false' && !alku.piilo && !alku.kahva && alku.ohjeet.join() === 'dirga', JSON.stringify(alku));

      await page.click('.pj-lootus');
      await page.waitForTimeout(1600);
      const a = await tila();
      await page.waitForTimeout(1200);
      const b = await tila();
      rec('jooga', `pranayama · ${nimi}: lootus käynnistyy, avautuu sisäänhengityksellä ja yläreuna piiloutuu`,
        a.tila === 'kaynnissa' && a.painettu === 'true' && a.sana === 'Sisään' && b.p > a.p && a.piilo && a.kahva, JSON.stringify([a, b]));

      if (mob) {
        await page.tap('.pj-kahva');
        await page.waitForTimeout(500);
        const k = await tila();
        rec('jooga', 'pranayama · puhelin: kahva tuo harjoitukset esiin', !k.piilo && !k.kahva, JSON.stringify(k));
      } else {
        await page.keyboard.press('Escape');
        await page.waitForTimeout(200);
        const e = await tila();
        rec('jooga', 'pranayama · tietokone: Escape keskeyttää', e.tila === 'tauko' && e.painettu === 'false', JSON.stringify(e));
        await page.mouse.move(683, 10);
        await page.waitForTimeout(600);
      }
      await page.click('.pj-tek[data-tek="chandra-bhedana"]');
      await page.waitForTimeout(300);
      const c1 = await tila();
      await page.click('.pj-pidatykset');
      await page.waitForTimeout(100);
      const c2 = await tila();
      rec('jooga', `pranayama · ${nimi}: harjoituksen vaihto (osoite, ohje, pidätykset)`,
        c1.url.includes('t=chandra-bhedana') && c1.ohjeet.join() === 'chandra-bhedana' && c1.tila === 'valmis' && c1.pid
        && c1.kuvio === '4 · 6' && c2.kuvio === '4 · 4 · 6', JSON.stringify([c1, c2]));
      rec('jooga', `pranayama · ${nimi}: ei JS-virheitä`, jsVirheet.length === 0, jsVirheet.join('; '));
    } catch (e) {
      rec('jooga', `pranayama · ${nimi}`, false, e.message.split('\n')[0]);
    } finally { await ctx.close(); }
  }
}

/* Pranayaman iltaohjelma (?t=ilta): neljä vaihetta peräkkäin, vaihe vaihtuu ajan täyttyessä, alateksti seuraa vaihetta,
   uloshengityksen rytmi vaihdettavissa, lopuksi "Hyvää yötä". Aika kulkee testissä 60-kertaisena (window.__pjNopeus). */
async function checkPranajamaIlta(browser) {
  const ctx = await browser.newContext({ viewport: { width: 1366, height: 900 } });
  const page = await ctx.newPage();
  const jsVirheet = [];
  page.on('pageerror', e => jsVirheet.push(e.message));
  await page.addInitScript(() => { window.__pjNopeus = 60; });
  const tila = () => page.evaluate(() => ({
    tr: document.querySelector('.pj-tekniikka__tr').textContent, kuvio: document.querySelector('.pj-kuvio').textContent,
    sana: document.querySelector('.pj-vaihe__sana').textContent, osa: document.querySelector('.pj-vaihe__osa').textContent,
    tila: document.querySelector('.pj-ohjain').dataset.tila, paneeli: !document.querySelector('.pj-ohjelma').hidden,
    tahti: !document.querySelector('.pj-tahti').hidden, et: document.querySelector('.pj-ohjelma__eteneminen').value,
    malja: !!document.querySelector('.pj-malja__k')?.checked,
    ohjeet: [...document.querySelectorAll('.pj-ohje')].filter(a => !a.hidden).map(a => a.dataset.tek).join() }));
  const odota = async (ehto, ms) => { const loppu = Date.now() + ms; let x; do { x = await tila(); if (ehto(x)) return x; await page.waitForTimeout(150); } while (Date.now() < loppu); return x; };
  try {
    await page.goto(ORIGIN + '/pranajama?lang=fi&t=ilta', { waitUntil: 'load' });
    const alku = await tila();
    rec('jooga', 'pranayama · iltaohjelma: vaihe 1/4, etenemispalkki ja äänimalja näkyvät, tahtisäädin piilossa, ohje = iltaohjelma',
      alku.tr.startsWith('1/4') && alku.paneeli && alku.malja && !alku.tahti && alku.kuvio === '6 · 6' && alku.ohjeet === 'ilta', JSON.stringify(alku));
    await page.click('.pj-lootus');
    const v2 = await odota(x => x.tr.startsWith('2/4'), 6000);
    rec('jooga', 'pranayama · iltaohjelma: vaihe vaihtuu vuorosierainhengitykseen (sieraimet alatekstinä)',
      v2.tr.startsWith('2/4') && v2.kuvio === '4 · 6 · 4 · 6' && v2.tila === 'kaynnissa', JSON.stringify(v2));
    const v3 = await odota(x => x.tr.startsWith('3/4') && x.sana === 'Ulos', 8000);
    await page.click('[data-rytmi="2"]');
    const v3b = await tila();
    rec('jooga', 'pranayama · iltaohjelma: pidennetty uloshengitys, ei vanhaa sierainalatekstiä, rytmi 3–6 vaihtuu',
      v3.kuvio === '4 · 8' && v3.osa === '' && v3b.kuvio === '3 · 6', JSON.stringify([v3, v3b]));
    const loppu = await odota(x => x.tila === 'loppu', 12000);
    rec('jooga', 'pranayama · iltaohjelma: päättyy toivotukseen ja etenemispalkki täyttyy',
      loppu.tila === 'loppu' && loppu.tr.startsWith('4/4') && loppu.sana === 'Hyvää yötä' && loppu.et === 1, JSON.stringify(loppu));
    rec('jooga', 'pranayama · iltaohjelma: ei JS-virheitä', jsVirheet.length === 0, jsVirheet.join('; '));
  } catch (e) {
    rec('jooga', 'pranayama · iltaohjelma', false, e.message.split('\n')[0]);
  } finally { await ctx.close(); }
}

/* Pranayaman ääniopastus silmät kiinni harjoitteluun: vain Aalto (puheopastus poistettu 28.12.). Aalto käynnistyy
   ilman virheitä, valinta muistetaan, puhekytkintä ei ole eikä selaimen puhetta käytetä. */
async function checkPranajamaAani(browser) {
  const ctx = await browser.newContext({ viewport: { width: 1366, height: 900 } });
  const page = await ctx.newPage();
  const jsVirheet = [];
  page.on('pageerror', e => jsVirheet.push(e.message));
  await page.addInitScript(() => {
    window.__puhe = [];
    try { localStorage.setItem('md-pj-puhe', '1'); } catch (e) { /* ei tallennusta */ }
    Object.defineProperty(window, 'speechSynthesis', { configurable: true, value: {
      speak(u) { window.__puhe.push(u.text); }, cancel() {}, getVoices() { return []; }, addEventListener() {} } });
  });
  try {
    await page.goto(ORIGIN + '/pranajama?lang=fi', { waitUntil: 'load' });
    const kytkimet = await page.$$eval('[data-aani]', (k) => k.map((x) => x.dataset.aani));
    await page.click('label:has([data-aani="aalto"])');
    await page.click('.pj-lootus');
    await page.waitForTimeout(3400);
    const r = await page.evaluate(() => ({ puhe: window.__puhe.length, aalto: localStorage.getItem('md-pj-aalto'), vanha: localStorage.getItem('md-pj-puhe') }));
    rec('jooga', 'pranayama · ääniopastus: vain aalto (ei puhetta), aalto käynnistyy, valinta muistetaan, vanha puheasetus poistuu',
      kytkimet.join() === 'aalto' && r.puhe === 0 && r.aalto === '1' && r.vanha === null && jsVirheet.length === 0,
      JSON.stringify({ kytkimet, ...r }) + ' ' + jsVirheet.join('; '));
  } catch (e) {
    rec('jooga', 'pranayama · ääniopastus', false, e.message.split('\n')[0]);
  } finally { await ctx.close(); }
}

/* ---------- Vidzeme ja kartta (siirretty manalasdungeon.lv:ltä, testit sieltä) ---------- */
async function checkSaakaaviot(browser) {
  for (const [vpName, vp] of Object.entries(CFG.viewports)) {
    const ctx = await browser.newContext({ viewport: vp });
    const page = await ctx.newPage();
    try {
      await page.goto(ORIGIN + '/vidzeme?lang=fi', { waitUntil: 'load' });
      const tabs = page.locator('.vz-charts .sk-tabs__tab');
      const nakyvat = async () => page.locator('.vz-charts .sk-tabs__panel:not([hidden])').count();
      rec('sääkaaviot', `${vpName}: Vidzeme — neljä kaupunkia välilehdillä, yksi kaavio kerrallaan`,
          await tabs.count() === 4 && await nakyvat() === 1 && await page.locator('.vz-charts .sk[data-sk]').count() === 4, `välilehtiä ${await tabs.count()}`);
      await tabs.nth(2).click();
      rec('sääkaaviot', `${vpName}: välilehti vaihtaa kaupungin (Cēsis)`, await nakyvat() === 1
          && await page.locator('#vz-panel-cesis').isVisible() && await tabs.nth(2).getAttribute('aria-selected') === 'true', '');
      const fig = page.locator('#vz-panel-cesis .sk');
      await fig.scrollIntoViewIfNeeded();
      const nyt = page.locator('#vz-panel-cesis .sk-now');
      const nb = await nyt.boundingBox(), fb = await fig.boundingBox();
      rec('sääkaaviot', `${vpName}: nyt-viiva näkyy kaavion alueella (kapealla näytöllä vieritetty nykyhetkeen)`,
          !!nb && nb.x >= fb.x && nb.x <= fb.x + fb.width, nb ? `${Math.round(nb.x)} / ${Math.round(fb.x)}–${Math.round(fb.x + fb.width)}` : '');
      const viiva = await page.locator('#vz-panel-cesis .sk-line').first().boundingBox();
      await page.mouse.click(nb.x + 30, viiva.y + viiva.height / 2);
      const vihje = page.locator('#vz-panel-cesis .sk-tip');
      const teksti = await vihje.innerText().catch(() => '');
      rec('sääkaaviot', `${vpName}: napautus näyttää tunnin lukeman (lämpötila ja tuuli suuntineen)`,
          await vihje.isVisible() && /Lämpötila\s+[−\d]/.test(teksti) && /m\/s\s+(P|KO|I|KA|E|LO|L|LU)\b/.test(teksti), teksti.replace(/\s+/g, ' '));
      await fig.locator('.sk-scroll').focus();
      await page.keyboard.press('Escape');
      await page.keyboard.press('ArrowRight');
      const ennen = await vihje.innerText().catch(() => '');
      await page.keyboard.press('ArrowRight');
      const jalkeen = await vihje.innerText().catch(() => '');
      rec('sääkaaviot', `${vpName}: nuolinäppäimet liikkuvat tunti kerrallaan`, await vihje.isVisible() && ennen !== jalkeen && /\d{2}:00/.test(jalkeen), `${ennen.split('\n')[0]} → ${jalkeen.split('\n')[0]}`);
      rec('sääkaaviot', `${vpName}: jokien 48 h käyrät`, await page.locator('.vz-river .sk-river').count() === 3, '');
      const taivasV = await page.locator('.vz-weather .taivas .taivas__teksti').innerText().catch(() => '');
      rec('sääkaaviot', `${vpName}: Vidzemen taivas (Cēsis: vuorokaudenaika ja sää)`, /^Cēsis nyt: (yö|aamuhämärä|päivä|iltahämärä) · /.test(taivasV), taivasV);

      /* Tiekamerat: linkkikortti viralliseen liikennekarttaan (talvitila) Vidzeme- ja Vitrupe-sivulla, mahtuu ruutuun */
      for (const [polku, sel, koordit] of [['/vidzeme', '.vz-kameras', '#8/57.30/25.00'], ['/vitrupe/', '.lv-kameras', '#10/57.62/24.40']]) {
        await page.goto(url(polku, 'fi'), { waitUntil: 'load' });
        const k = await page.evaluate(([s]) => { const a = document.querySelector(s); const l = a?.querySelector('a');
          if (!a || !l) return null; a.scrollIntoView(); const r = a.getBoundingClientRect(), lr = l.getBoundingClientRect();
          return { href: l.getAttribute('href'), target: l.target, rel: l.rel, otsikko: a.querySelector('h3')?.textContent || '',
                   mahtuu: r.left >= 0 && r.right <= document.documentElement.clientWidth + 1, korkeus: lr.height }; }, [sel]);
        rec('sääkaaviot', `${vpName}: ${polku} tiekamerat-kortti avaa liikennekartan oikeaan kohtaan`,
          !!k && k.href === 'https://map.transportdata.gov.lv/public?mode=winter' + koordit && k.target === '_blank' && /noopener/.test(k.rel) &&
          k.otsikko === 'Tiekamerat ja ajokeli' && k.mahtuu && k.korkeus >= 44, JSON.stringify(k));
      }

    } catch (e) {
      rec('sääkaaviot', `${vpName}: sääkaaviot`, false, e.message.split('\n')[0]);
    } finally {
      await ctx.close();
    }
  }
}

async function checkKarttaSivu(browser) {
  const vps = Object.entries(CFG.viewports);
  const ctx = await browser.newContext({ viewport: vps[0][1] });
  const page = await ctx.newPage();
  const virheet = [];
  page.on('pageerror', (e) => virheet.push(e.message));
  try {
    await page.goto(ORIGIN + '/karte', { waitUntil: 'load' });
    const alku = await page.evaluate(() => ({
      saa: document.querySelectorAll('.kt-p--saa').length, meri: !!document.querySelector('[data-p="meri"]'),
      joet: document.querySelectorAll('.kt-p--joki').length, liukuri: !document.querySelector('#kt-liukuri').disabled,
      arvo: document.querySelector('.kt-aika__arvo').textContent }));
    rec('kartta', 'viisi sääpistettä, meri ja joet kartalla; liukuri käytössä nykyhetkessä', alku.saa === 5 && alku.meri && alku.joet === 3 && alku.liukuri && /^Tagad/.test(alku.arvo), JSON.stringify(alku));
    const lue = () => page.evaluate(() => ({ t: document.querySelector('[data-pt="cesis"] [data-arvo="temp"]').textContent,
      arvo: document.querySelector('.kt-aika__arvo').textContent, tuuli: document.querySelector('[data-p="cesis"] .kt-tuuli').style.transform }));
    const ennen = await lue();
    await page.$eval('#kt-liukuri', (e) => { e.value = '9'; e.dispatchEvent(new Event('input', { bubbles: true })); });
    const jalkeen = await lue();
    rec('kartta', 'liukuri +9 h: aika, lämpötila ja tuulinuoli päivittyvät', /^\+9 h/.test(jalkeen.arvo) && (jalkeen.t !== ennen.t || jalkeen.tuuli !== ennen.tuuli), `${ennen.t} → ${jalkeen.t}, ${jalkeen.arvo}`);
    await page.click('[data-p="cesis"]');
    const kortti = await page.evaluate(() => { const k = document.getElementById('kt-kortti'); return { auki: !k.hidden, otsikko: k.querySelector('h3')?.textContent, linkki: k.querySelector('.kt-kortti__linkki')?.getAttribute('href'), kayra: !!k.querySelector('.kt-kortti__kayra'), aika: k.querySelector('.kt-kortti__aika')?.textContent }; });
    rec('kartta', 'pisteen klikkaus avaa kortin (valittu tunti, käyrä, linkki Vidzeme-sivulle)', kortti.auki && kortti.otsikko === 'Cēsis' && /\/vidzeme/.test(kortti.linkki || '') && kortti.kayra && /^\+9 h/.test(kortti.aika || ''), JSON.stringify(kortti));
    await page.keyboard.press('Escape');
    const kiinni = await page.evaluate(() => ({ piilossa: document.getElementById('kt-kortti').hidden, fokus: document.activeElement?.getAttribute('data-p') }));
    rec('kartta', 'Escape sulkee kortin ja palauttaa fokuksen pisteeseen', kiinni.piilossa && kiinni.fokus === 'cesis', JSON.stringify(kiinni));
    await page.focus('[data-p="vitrupe"]');
    await page.keyboard.press('Enter');
    const vk = await page.evaluate(() => ({ o: document.querySelector('#kt-kortti h3')?.textContent, l: document.querySelector('#kt-kortti .kt-kortti__linkki')?.getAttribute('href'), e: document.querySelector('[data-p="vitrupe"]').getAttribute('aria-expanded') }));
    rec('kartta', 'näppäimistö: Enter avaa Vitrupen kortin (linkki Vitrupen sääosioon)', vk.o === 'Vitrupe' && /\/vitrupe\/#laiks$/.test(vk.l || '') && vk.e === 'true', JSON.stringify(vk));
    await page.click('.kt-taso[data-taso="udens"]');
    const taso = await page.evaluate(() => ({ p: document.querySelector('.kt-taso[data-taso="udens"]').getAttribute('aria-pressed'), n: getComputedStyle(document.querySelector('[data-p="meri"]')).visibility }));
    rec('kartta', 'tasonappi piilottaa meren ja joet', taso.p === 'false' && taso.n === 'hidden', JSON.stringify(taso));
    await page.click('.kt-taso[data-taso="udens"]');
    await page.$eval('#kt-liukuri', (e) => { e.value = '0'; e.dispatchEvent(new Event('input', { bubbles: true })); });
    await page.click('.kt-aika__toista');
    await page.waitForTimeout(1500);
    const toisto = await page.evaluate(() => ({ p: document.querySelector('.kt-aika__toista').getAttribute('aria-pressed'), v: +document.querySelector('#kt-liukuri').value }));
    await page.click('.kt-aika__toista');
    rec('kartta', 'toisto etenee tunti kerrallaan ja pysähtyy napista', toisto.p === 'true' && toisto.v >= 1 && (await page.$eval('.kt-aika__toista', (b) => b.getAttribute('aria-pressed'))) === 'false', JSON.stringify(toisto));
    await page.keyboard.press('Escape');
    await page.click('[data-p="v-turaida"]');
    const vieta = await page.evaluate(() => { const k = document.getElementById('kt-kortti'); const a = [...k.querySelectorAll('a')];
      return { o: k.querySelector('h3')?.textContent, ulk: a.some((x) => new URL(x.href).hostname === 'www.turaida-muzejs.lv' && x.target === '_blank' && /noopener/.test(x.rel)), saa: /Cēsis|Limbaži/.test(k.textContent) }; });
    rec('kartta', 'nähtävyyden kortti: virallinen sivu uuteen välilehteen ja lähimmän paikan sää', vieta.o === 'Turaidas muzejrezervāts' && vieta.ulk && vieta.saa, JSON.stringify(vieta));
    await page.click('[data-p="kuvat"]');
    await page.waitForFunction(() => [...document.querySelectorAll('#kt-kortti img')].every((i) => i.complete && i.naturalWidth > 0), null, { timeout: 5000 }).catch(() => {});
    const kuvat = await page.evaluate(() => [...document.querySelectorAll('#kt-kortti img')].map((i) => ({ w: i.naturalWidth, alt: i.alt })));
    rec('kartta', 'Vitrupen kuvat: kuusi kuvaa kuvateksteineen ladataan vasta kortissa', kuvat.length === 6 && kuvat.every((k) => k.w === 240 && k.alt.length > 3), JSON.stringify(kuvat.slice(0, 2)));
    const johdot = await page.$$eval('.kt-johto', (l) => l.length);
    rec('kartta', 'siirretyt merkit yhdistetty oikeaan paikkaansa johtoviivalla', johdot >= 3, `${johdot} viivaa`);
    if (vps.length > 1) {
      const mob = await browser.newContext({ viewport: vps[vps.length - 1][1], isMobile: true, hasTouch: true });
      const mp = await mob.newPage();
      mp.on('pageerror', (e) => virheet.push(e.message));
      await mp.goto(ORIGIN + '/karte?lang=fi', { waitUntil: 'load' });
      await mp.tap('[data-p="valmiera"]');
      const m = await mp.evaluate(() => { const k = document.getElementById('kt-kortti'), s = document.querySelector('.kt-svg');
        return { vb: s.getAttribute('viewBox'), staattinen: getComputedStyle(k).position, alla: k.getBoundingClientRect().top >= s.getBoundingClientRect().bottom - 1,
                 yli: document.documentElement.scrollWidth - document.documentElement.clientWidth }; });
      rec('kartta', 'puhelin: kartta rajattu pisteiden alueelle, kortti kartan alla, ei vaakavieritystä', m.vb === '20 110 700 670' && m.staattinen === 'relative' && m.alla && m.yli <= 0, JSON.stringify(m));
      await mob.close();
    }
    rec('kartta', 'karttasivu ilman JavaScript-virheitä', virheet.length === 0, virheet.join(' | '));
  } catch (e) {
    rec('kartta', 'karttasivu', false, e.message.split('\n').filter(l => /intercepts|stable|waiting for locator/.test(l)).slice(0,4).join(' | '));
  } finally {
    await ctx.close();
  }
}

async function checkRevontulet(browser) {
  const ctx = await browser.newContext({ viewport: CFG.viewports.tietokone });
  const page = await ctx.newPage();
  const virheet = [];
  page.on('pageerror', (e) => virheet.push(e.message));
  try {
    await page.goto(ORIGIN + '/vidzeme?revontulet', { waitUntil: 'load' });
    rec('revontulet', 'Vidzemen (Cēsis) taivaalla revontulet esikatselussa', !!(await page.$('.taivas .taivas__revontulet--3')), '');
    await page.goto(ORIGIN + '/vidzeme', { waitUntil: 'load' });
    rec('revontulet', 'ilman esikatselua ja ilman Kp-dataa ei revontulia', !(await page.$('.taivas__revontulet')), '');
    await page.goto(ORIGIN + '/karte?revontulet=2', { waitUntil: 'load' });
    const k1 = await page.$eval('.kt-revontulet', (e) => getComputedStyle(e).opacity).catch(() => null);
    await page.$eval('#kt-liukuri', (e) => { e.value = '5'; e.dispatchEvent(new Event('input', { bubbles: true })); });
    await page.waitForTimeout(900);
    const k2 = await page.$eval('.kt-revontulet', (e) => getComputedStyle(e).opacity).catch(() => null);
    rec('revontulet', 'kartalla revontulet nykyhetkellä, liukurilla muuhun tuntiin ne häipyvät', k1 !== null && +k1 > 0.3 && k2 !== null && +k2 < 0.05, `${k1} → ${k2}`);
    rec('revontulet', 'revontulet ilman JavaScript-virheitä', virheet.length === 0, virheet.join(' | '));
  } catch (e) {
    rec('revontulet', 'revontulet', false, e.message.split('\n')[0]);
  } finally { await ctx.close(); }
}

/* ---------- Blogi, uutissivu, matkablogi, RSS ja vieraskirja (siirretty manalasdungeon.lv:ltä 28.12.2026) ---------- */
const MV = 'https://xn--mansviets-7bbf.lv/';
function virheKuuntelija(page) {
  const v = [];
  page.on('pageerror', (e) => v.push(e.message));
  page.on('console', (m) => { if (m.type() === 'error') v.push(m.text()); });
  page.on('response', (r) => { if (r.status() >= 400) v.push(r.status() + ' ' + r.url()); });
  return v;
}

async function checkBlogi(browser) {
  const ctx = await browser.newContext({ viewport: CFG.viewports.tietokone });
  const page = await ctx.newPage();
  const virheet = virheKuuntelija(page);
  try {
    await page.goto(url('/blogi'), { waitUntil: 'load' });
    await page.evaluate(() => window.scrollTo(0, document.body.scrollHeight));
    await page.waitForTimeout(400);
    const r = await page.evaluate(() => ({
      otsikot: [...document.querySelectorAll('article.zina .zina-title')].map((e) => e.textContent.trim()),
      linkit: [...document.querySelectorAll('article.zina .zina-title a')].map((a) => a.href),
      html: [...document.querySelectorAll('.zina-text')].some((t) => t.querySelector('b, script')),
      raaka: document.body.textContent.includes('<b>ei saa</b>'),
      kuva: (() => { const i = document.querySelector('.zina-fig img'); return i ? [i.complete && i.naturalWidth > 0, i.currentSrc] : null; })(),
      matka: document.querySelector('.zinas-bottom a[href*="celojums"]')?.href,
      rss: document.querySelector('link[type="application/rss+xml"]')?.href,
      ala: [...document.querySelectorAll('.mvf__copy a')].map((a) => a.href),
    }));
    rec('blogi', 'blogi: julkaistut päivitykset uusin ensin, luonnos ei näy, otsikot linkkaavat omalle sivulle uudessa osoitteessa',
      r.otsikot.join('|') === 'Marraskuinen aamu|Testiuutinen kaksi' && r.linkit[0] === MV + 'blogi/1-marraskuinen-aamu', JSON.stringify(r.otsikot.concat(r.linkit)));
    rec('blogi', 'blogi: teksti näkyy tekstinä (ei HTML:ää eikä skriptiä)', !r.html && r.raaka, JSON.stringify(r));
    rec('blogi', 'blogi: blogikuva latautuu (WebP-versio blogikuvien kansiosta)', !!r.kuva && r.kuva[0] && /\/blogi_kuvat\/marraskuun_aamu(-900)?\.webp$/.test(r.kuva[1]), JSON.stringify(r.kuva));
    rec('blogi', 'blogi: matkablogi, RSS ja alatunnisteen RSS uudessa osoitteessa', r.matka === MV + 'celojums' && r.rss === MV + 'rss' && r.ala.includes(MV + 'rss'), JSON.stringify(r));
    await page.click('.zina-fig img');
    const auki = await page.evaluate(() => { const d = document.querySelector('div[role=dialog]'); return d && getComputedStyle(d).display === 'flex' ? d.querySelector('img').getAttribute('src') : null; });
    await page.keyboard.press('Escape');
    const kiinni = await page.evaluate(() => getComputedStyle(document.querySelector('div[role=dialog]')).display);
    rec('blogi', 'blogi: kuvan suurennus avautuu suurimpaan WebP-versioon ja sulkeutuu Escillä', /marraskuun_aamu\.webp$/.test(auki || '') && kiinni === 'none', `${auki} / ${kiinni}`);
    await page.goto(url('/blogi?kk=2026-11'), { waitUntil: 'load' });
    const kk = await page.evaluate(() => [document.querySelectorAll('article.zina').length, document.querySelector('meta[name=robots]').content, document.querySelector('.zinas-lead').textContent]);
    await page.goto(url('/blogi?kk=2026-10', 'fi'), { waitUntil: 'load' });
    const tyhja = await page.evaluate(() => document.querySelector('.zinas-empty')?.textContent);
    rec('blogi', 'blogi: kuukausiarkisto (?kk=) näyttää kuukauden päivitykset, noindex; tyhjä kuukausi kertoo sen', kk[0] === 2 && kk[1] === 'noindex, follow' && kk[2] === 'Novembris 2026' && tyhja === 'Tältä kuukaudelta ei ole uutisia.', JSON.stringify([kk, tyhja]));
    rec('blogi', 'blogi: ei JS-virheitä, CSP-rikkeitä eikä puuttuvia tiedostoja', virheet.length === 0, virheet.join(' | '));
  } catch (e) {
    rec('blogi', 'blogi', false, e.message.split('\n')[0]);
  } finally { await ctx.close(); }
}

async function checkZina(browser) {
  const ctx = await browser.newContext({ viewport: CFG.viewports.puhelin, isMobile: true, hasTouch: true });
  const page = await ctx.newPage();
  const virheet = virheKuuntelija(page);
  try {
    const v = await page.goto(url('/blogi/1-marraskuinen-aamu', 'fi'), { waitUntil: 'load' });
    const r = await page.evaluate(() => ({
      h1: document.querySelector('h1')?.textContent.trim(),
      canonical: document.querySelector('link[rel=canonical]')?.href,
      og: document.querySelector('meta[property="og:image"]')?.content,
      vanhempi: document.querySelector('a[rel=prev]')?.href,
      uudempi: document.querySelector('a[rel=next]')?.href || null,
      paluu: document.querySelector('.paluu')?.href,
      ld: (() => { try { const g = JSON.parse(document.querySelector('script[type="application/ld+json"]').textContent)['@graph']; return [g[0]['@type'], g[0].headline, g[1].itemListElement.map((i) => i.name).join(' › ')]; } catch (e) { return null; } })(),
      kieli: [...document.querySelectorAll('.kv a')].map((a) => a.href),
    }));
    rec('blogi', 'uutissivu: otsikko, canonical, jakokuvana päivityksen kuva, edellinen päivitys, paluu blogiin, BlogPosting ja murupolku',
      v.status() === 200 && r.h1 === 'Marraskuinen aamu' && r.canonical === MV + 'blogi/1-marraskuinen-aamu?lang=fi' &&
      r.og === 'https://manalasdungeon.lv/blogi_kuvat/marraskuun_aamu.jpg' && r.vanhempi === MV + 'blogi/2-testiuutinen-kaksi?lang=fi' && r.uudempi === null &&
      r.paluu === MV + 'blogi?lang=fi' && JSON.stringify(r.ld) === JSON.stringify(['BlogPosting', 'Marraskuinen aamu', 'Manās vietās › Omat uutiset › Marraskuinen aamu']) &&
      r.kieli[0] === MV + 'blogi/1-marraskuinen-aamu', JSON.stringify(r));
    await page.goto(url('/blogi/2-testiuutinen-kaksi'), { waitUntil: 'load' });
    const og2 = await page.$eval('meta[property="og:image"]', (m) => m.content);
    rec('blogi', 'uutissivu ilman kuvaa: jakokuvana blogin kuva (repossa)', og2 === 'https://raw.githubusercontent.com/ManalasDungeon/manasvietas.lv/main/images/blogi_bg.jpg', og2);
    const o = await fetch(url('/blogi/1'), { redirect: 'manual' });
    const o2 = await fetch(url('/blogi/1-vanha-otsikko?lang=en'), { redirect: 'manual' });
    rec('blogi', 'uutissivu: lyhyt tai vanha osoite ohjautuu pysyvästi (301) kanoniseen', o.status === 301 && o.headers.get('location') === MV + 'blogi/1-marraskuinen-aamu' &&
      o2.status === 301 && o2.headers.get('location') === MV + 'blogi/1-marraskuinen-aamu?lang=en', `${o.status} ${o.headers.get('location')} / ${o2.status} ${o2.headers.get('location')}`);
    const l = await fetch(url('/blogi/3'), { redirect: 'manual' });
    const m = await fetch(url('/blogi/999-ei-ole'), { redirect: 'manual' });
    const lT = await l.text();
    rec('blogi', 'uutissivu: luonnos ja tuntematon päivitys antavat 404:n (ei sisältöä)', l.status === 404 && m.status === 404 && !lT.includes('Piilotettu'), `${l.status} ${m.status}`);
    rec('blogi', 'uutissivu: ei JS-virheitä, CSP-rikkeitä eikä puuttuvia tiedostoja', virheet.length === 0, virheet.join(' | '));
  } catch (e) {
    rec('blogi', 'uutissivu', false, e.message.split('\n')[0]);
  } finally { await ctx.close(); }
}

async function checkCelojums(browser) {
  const ctx = await browser.newContext({ viewport: CFG.viewports.tietokone });
  const page = await ctx.newPage();
  const virheet = virheKuuntelija(page);
  try {
    await page.goto(url('/celojums', 'en'), { waitUntil: 'load' });
    await page.evaluate(() => window.scrollTo(0, document.body.scrollHeight));
    await page.waitForTimeout(900);
    const r = await page.evaluate(() => ({
      otsikot: [...document.querySelectorAll('.cel-zina .cel-title')].map((e) => e.textContent.trim()),
      nakyvat: document.querySelectorAll('.cel-zina.vis').length,
      vaakunat: [...document.querySelectorAll('.cel-vaakuna img')].map((i) => i.complete && i.naturalWidth > 0),
      vieraskirja: document.querySelector('.cel-btn')?.href,
    }));
    rec('blogi', 'matkablogi: merkinnät uusin ensin, tulevat esiin (celojums.js), vaakunat latautuvat, vieraskirja uudessa osoitteessa',
      r.otsikot.join('|') === '2. diena — Valmiera|1. diena — Vitrupe' && r.nakyvat === 2 && r.vaakunat.length === 2 && r.vaakunat.every(Boolean) &&
      r.vieraskirja === MV + 'viesu_gramata?lang=en', JSON.stringify(r));
    rec('blogi', 'matkablogi: ei JS-virheitä, CSP-rikkeitä eikä puuttuvia tiedostoja', virheet.length === 0, virheet.join(' | '));
  } catch (e) {
    rec('blogi', 'matkablogi', false, e.message.split('\n')[0]);
  } finally { await ctx.close(); }
}

async function checkRss() {
  try {
    const r = await fetch(url('/rss'));
    const t = await r.text();
    const linkit = [...t.matchAll(/<item>[\s\S]*?<link>([^<]+)<\/link>/g)].map((m) => m[1]);
    const guid = [...t.matchAll(/<guid[^>]*>([^<]+)<\/guid>/g)].map((m) => m[1]);
    rec('blogi', 'RSS: syöte, kaksi julkaistua päivitystä uusin ensin, linkit uuteen osoitteeseen, tunnisteet ennallaan (lukijat eivät näytä vanhoja uusina)',
      r.status === 200 && (r.headers.get('content-type') || '').startsWith('application/rss+xml') &&
      linkit.join() === [MV + 'blogi/1-marraskuinen-aamu', MV + 'blogi/2-testiuutinen-kaksi'].join() &&
      guid.join() === 'https://manalasdungeon.lv/blogi#zina-1,https://manalasdungeon.lv/blogi#zina-2' &&
      t.includes('&lt;img src=&quot;/blogi_kuvat/marraskuun_aamu.jpg&quot;') && !t.includes('Piilotettu') && t.includes(`<atom:link href="${MV}rss"`), `${r.status} ${linkit} ${guid}`);
  } catch (e) {
    rec('blogi', 'RSS', false, e.message);
  }
}

async function checkVieraskirja(browser) {
  const ctx = await browser.newContext({ viewport: CFG.viewports.tietokone });
  const page = await ctx.newPage();
  const virheet = virheKuuntelija(page);
  const lukumaara = () => Number(dbQuery("SELECT COUNT(*) FROM viesu_gramata WHERE nosaukums LIKE 'Testi%'"));
  try {
    dbQuery("DELETE FROM viesu_gramata WHERE nosaukums LIKE 'Testi%'");
    await page.goto(url('/viesu_gramata', 'fi'), { waitUntil: 'load' });
    const r = await page.evaluate(() => ({
      nimet: [...document.querySelectorAll('.gb-entry .gb-name')].map((e) => e.textContent.trim()),
      html: !!document.querySelector('.gb-text img'),
      linkki: document.querySelector('.gb-entry-link')?.rel,
      kortti: getComputedStyle(document.querySelector('.gb-card')).borderRadius,
      otsikko: getComputedStyle(document.querySelector('.gb-title')).fontFamily,
    }));
    rec('vieraskirja', 'vieraskirja: hyväksytyt viestit uusin ensin, odottava ei näy, teksti ei HTML:ää, linkit nofollow ugc, kortit ja koristefontti',
      r.nimet.join() === 'Matti,Ilze' && !r.html && r.linkki === 'nofollow noopener ugc' && r.kortti === '18px' && r.otsikko.startsWith('"Great Vibes"'), JSON.stringify(r));
    await page.fill('#nosaukums', 'Testi Vieras');
    await page.fill('#zina', 'Terveisiä testistä.');
    await Promise.all([page.waitForNavigation(), page.click('.gb-submit')]);
    const ok = await page.evaluate(() => [location.search, document.querySelector('.gb-msg-ok')?.textContent || '', [...document.querySelectorAll('.gb-name')].map((e) => e.textContent).join()]);
    const rivi = dbQuery("SELECT apstiprinats, LENGTH(ip_hash) FROM viesu_gramata WHERE nosaukums = 'Testi Vieras'");
    rec('vieraskirja', 'lähetys: tallentuu odottamaan hyväksyntää (IP vain tiivisteenä), kiitos uudelleenohjauksen (303) jälkeen, ei näy vielä listassa',
      ok[0] === '?lang=fi&kiitos=1' && ok[1].startsWith('Kiitos!') && !ok[2].includes('Testi') && rivi === '0\t64', JSON.stringify([ok, rivi]));
    await page.fill('#nosaukums', 'Testi Toinen');
    await page.fill('#zina', 'Heti perään.');
    await Promise.all([page.waitForNavigation(), page.click('.gb-submit')]);
    const raja = await page.evaluate(() => [...document.querySelectorAll('.gb-msg-err')].map((e) => e.textContent).join());
    rec('vieraskirja', 'pyyntöraja: toinen viesti heti perään hylätään ystävällisesti, lomake säilyttää tekstin', raja === 'Odota hetki ennen seuraavan viestin lähettämistä.' &&
      (await page.inputValue('#zina')) === 'Heti perään.' && lukumaara() === 1, raja);
    await page.$eval('input[name=csrf]', (i) => { i.value = 'vaara'; });
    await Promise.all([page.waitForNavigation(), page.click('.gb-submit')]);
    const csrf = await page.evaluate(() => [...document.querySelectorAll('.gb-msg-err')].map((e) => e.textContent).join());
    rec('vieraskirja', 'CSRF: väärä tunnus hylätään (istuntovirhe), mitään ei tallennu', csrf === 'Istuntovirhe. Yritä uudelleen.' && lukumaara() === 1, csrf);
    dbQuery("DELETE FROM viesu_gramata WHERE nosaukums LIKE 'Testi%'");
    await page.goto(url('/viesu_gramata'), { waitUntil: 'load' });
    await page.fill('#nosaukums', 'Testi Botti');
    await page.fill('#zina', 'Roskaa.');
    await page.$eval('input[name=website]', (i) => { i.value = 'https://roska.example'; });
    await Promise.all([page.waitForNavigation(), page.click('.gb-submit')]);
    const botti = await page.evaluate(() => !!document.querySelector('.gb-msg-ok'));
    rec('vieraskirja', 'hunajapurkki: botti saa kiitoksen, mutta mitään ei tallennu', botti && lukumaara() === 0, String(botti));
    rec('vieraskirja', 'vieraskirja: ei JS-virheitä, CSP-rikkeitä eikä puuttuvia tiedostoja', virheet.length === 0, virheet.join(' | '));
  } catch (e) {
    rec('vieraskirja', 'vieraskirja', false, e.message.split('\n')[0]);
  } finally {
    try { dbQuery("DELETE FROM viesu_gramata WHERE nosaukums LIKE 'Testi%'"); } catch (e) { /* ei kantaa */ }
    await ctx.close();
  }
}

/* ---------- Vitrupe (siirretty manalasdungeon.lv:ltä 28.12.2026; oma ilme, omat kieliosoitteet /vitrupe/en/) ---------- */
const VS = MV + 'vitrupe/';
const vUrl = (sivu, lang) => VS + (lang === 'lv' ? '' : lang + '/') + sivu;
async function checkVitrupeSivut(browser) {
  const ctx = await browser.newContext({ viewport: CFG.viewports.tietokone });
  const page = await ctx.newPage();
  const virheet = [];
  page.on('pageerror', (e) => virheet.push(page.url() + ': ' + e.message));
  page.on('console', (m) => { if (m.type() === 'error' && !/google\.com|ERR_TUNNEL|ERR_PROXY|ERR_CONNECTION/.test(m.text() + (m.location()?.url || ''))) virheet.push(page.url() + ': ' + m.text()); });
  page.on('response', (r) => { if (r.status() >= 400 && r.url().startsWith(ORIGIN)) virheet.push(r.status() + ' ' + r.url()); });
  try {
    for (const sivu of ['', 'kuvat.php', 'kuvat2.php', 'kuvat3.php']) {
      for (const lang of KIELET) {
        const polku = '/vitrupe/' + (lang === 'lv' ? '' : lang + '/') + sivu;
        const v = await page.goto(ORIGIN + polku, { waitUntil: 'load' });
        const r = await page.evaluate(() => ({
          lang: document.documentElement.lang,
          canonical: document.querySelector('link[rel=canonical]')?.href,
          hreflang: [...document.querySelectorAll('link[rel=alternate][hreflang]')].map((l) => l.hreflang + '=' + l.href),
          og: document.querySelector('meta[property="og:image"]')?.content,
          nimi: document.querySelector('meta[property="og:site_name"]')?.content,
          ld: (() => { try { return JSON.parse(document.querySelector('script[type="application/ld+json"]').textContent).image; } catch (e) { return null; } })(),
          vanhat: [...document.querySelectorAll('a[href*="manalasdungeon.lv"]')].map((a) => a.getAttribute('href'))
            .filter((h) => !/^https:\/\/manalasdungeon\.lv(\/\?lang=(en|fi))?$/.test(h) && !/^https:\/\/manalasdungeon\.lv\/privatums/.test(h)),
          kuvat: [...document.querySelectorAll('img')].filter((i) => i.complete && i.naturalWidth === 0 && i.getAttribute('loading') !== 'lazy').map((i) => i.src),
        }));
        const ok = v.status() === 200 && r.lang === lang && r.canonical === vUrl(sivu, lang) && r.hreflang.length === 4 &&
          r.hreflang.includes('x-default=' + vUrl(sivu, 'lv')) && r.og.startsWith(VS + 'images/') && r.nimi === 'Manās vietās' &&
          Array.isArray(r.ld) && r.ld.every((u) => u.startsWith(VS)) && r.vanhat.length === 0 && r.kuvat.length === 0;
        rec('vitrupe', `${polku}: 200, kieli, canonical ja hreflang uudessa osoitteessa, jakokuva, ei vanhoja linkkejä, kuvat latautuvat`, ok, JSON.stringify(r));
      }
    }
    const s = await fetch(url('/vitrupe/sitemap.xml'));
    const st = await s.text();
    const rb = await (await fetch(url('/robots.txt'))).text();
    rec('vitrupe', 'Vitrupen sivukartta uusilla osoitteilla ja mainittu robots.txt:ssä', s.status === 200 && !st.includes('manalasdungeon.lv') &&
      (st.match(/<loc>/g) || []).length === 12 && rb.includes('Sitemap: ' + VS + 'sitemap.xml'), `${s.status}`);
    /* IndexNow: avaintiedosto juuressa, sisältönä pelkkä avain; ilmoitusskripti käyttää samaa avainta */
    const avain = 'b548368f33a64238b97050708e85f19f';
    const ak = await fetch(url('/' + avain + '.txt'));
    const skripti = fs.readFileSync(path.join(JUURI, 'scripts', 'indexnow.py'), 'utf8');
    rec('vitrupe', 'IndexNow-avain sivuston juuressa ja ilmoitusskriptissä', ak.status === 200 && (await ak.text()).trim() === avain &&
      skripti.includes(`AVAIN = '${avain}'`), `${ak.status}`);
    const csp = (await fetch(url('/vitrupe/'))).headers.get('content-security-policy') || '';
    rec('vitrupe', "Vitrupen CSP: skriptit vain omasta osoitteesta, Google Maps -upotus sallittu", csp.includes("script-src 'self';") && csp.includes('frame-src https://www.google.com') && !csp.includes('report-uri'), csp);
    rec('vitrupe', 'Vitrupe: ei JS-virheitä eikä puuttuvia tiedostoja', virheet.length === 0, virheet.join(' | '));
  } catch (e) {
    rec('vitrupe', 'Vitrupen sivut', false, e.message.split('\n')[0]);
  } finally { await ctx.close(); }
}

/* Valikot (rajattu Bootstrap + oma valikkoskripti), paluu etusivulle, galleria ja sää */
async function checkVitrupeToiminnot(browser) {
  const viat = [];
  for (const [nimi, vp] of [['tietokone', CFG.viewports.tietokone], ['puhelin', CFG.viewports.puhelin]]) {
    const ctx = await browser.newContext({ viewport: vp, isMobile: nimi === 'puhelin' });
    const page = await ctx.newPage();
    try {
      await page.goto(url('/vitrupe/'), { waitUntil: 'load' });
      if (nimi === 'puhelin') {
        await page.click('.navbar-toggler');
        await page.waitForFunction(() => document.querySelector('#navMenu')?.classList.contains('show'), null, { timeout: 4000 });
      }
      await page.click('#navDrop');
      const t = await page.evaluate(() => {
        const m = document.querySelector('[aria-labelledby="navDrop"]');
        const b = m?.getBoundingClientRect();
        return { auki: !!m?.classList.contains('show'), nakyy: !!b && b.height > 40 && getComputedStyle(m).display !== 'none' && b.right <= innerWidth + 1, linkit: m ? m.querySelectorAll('a').length : 0 };
      });
      if (!t.auki || !t.nakyy || t.linkit < 2) viat.push(nimi + ': ' + JSON.stringify(t));
      await page.keyboard.press('Escape');
      const esc = await page.evaluate(() => ({ kiinni: !document.querySelector('.dropdown-menu.show'), fokus: document.activeElement?.id }));
      if (!esc.kiinni || esc.fokus !== 'navDrop') viat.push(nimi + ' Escape: ' + JSON.stringify(esc));
    } catch (e) {
      viat.push(nimi + ': ' + e.message.split('\n')[0]);
    } finally { await ctx.close(); }
  }
  rec('vitrupe', 'Vitrupe: mobiilivalikko ja pudotusvalikko aukeavat, Escape sulkee', viat.length === 0, viat.join(' | '));

  const ctx = await browser.newContext({ viewport: CFG.viewports.tietokone });
  const page = await ctx.newPage();
  try {
    const koti = [];
    for (const [polku, lang] of [['/vitrupe/', 'lv'], ['/vitrupe/en/', 'en'], ['/vitrupe/fi/kuvat.php', 'fi']]) {
      await page.goto(url(polku), { waitUntil: 'load' });
      const odotus = MV + (lang === 'lv' ? '' : '?lang=' + lang);
      const t = await page.evaluate(() => ({
        sinetti: document.querySelector('a.lv-zimogs')?.href || null, nimi: document.querySelector('a.lv-zimogs .lv-sr')?.textContent.trim() || null,
        ala: document.querySelector('.lv-footer__md a')?.href || null, alaT: document.querySelector('.lv-footer__md a')?.textContent.trim() || null,
        valikko: document.querySelector('[aria-labelledby="navDrop"] a')?.href || null,
        matka: [...document.querySelectorAll('a')].filter((a) => /celojums/.test(a.href)).map((a) => a.href),
        vieraskirja: document.querySelector('.lv-nav__cta')?.href }));
      const matka = MV + 'celojums' + (lang === 'lv' ? '' : '?lang=' + lang);
      const ok = t.ala === odotus && t.alaT === 'Manās vietās' && t.valikko === odotus && (polku.includes('kuvat') ? t.sinetti === null : t.sinetti === odotus && /^Manās vietās — /.test(t.nimi)) &&
        t.matka.length >= 2 && t.matka.every((h) => h === matka) && t.vieraskirja === MV + 'viesu_gramata?no=vitrupe' + (lang === 'lv' ? '' : '&lang=' + lang);
      if (!ok) koti.push(polku + ': ' + JSON.stringify(t));
    }
    rec('vitrupe', 'Vitrupelta pääsee Manās vietās -etusivulle, matkablogiin ja vieraskirjaan (sinetti, alatunniste, valikko; kieli säilyy)', koti.length === 0, koti.join(' | '));
    await page.goto(url('/viesu_gramata?no=vitrupe&lang=en'), { waitUntil: 'load' });
    const takaisin = await page.$$eval('a', (as) => as.map((a) => a.href).filter((h) => h.includes('/vitrupe/')));
    rec('vitrupe', 'vieraskirjasta (?no=vitrupe) takaisin Vitrupeen uudessa osoitteessa samalla kielellä', takaisin.length > 0 && takaisin.every((h) => h === VS + 'en/'), takaisin.join());

    await page.goto(url('/vitrupe/kuvat.php'), { waitUntil: 'load' });
    const kuva = page.locator('.gallery__media img').first();
    await kuva.scrollIntoViewIfNeeded();
    await kuva.click();
    await page.waitForTimeout(400);
    const lb = await page.evaluate(() => { const l = document.getElementById('lightbox'); const i = document.getElementById('lightbox-img');
      return { auki: !!l && getComputedStyle(l).display !== 'none' && !l.hidden, src: i?.getAttribute('src') || '', ladattu: !!i && i.complete && i.naturalWidth > 0 }; });
    await page.keyboard.press('ArrowRight');
    await page.waitForTimeout(300);
    const seuraava = await page.evaluate(() => document.getElementById('lightbox-img')?.getAttribute('src'));
    await page.keyboard.press('Escape');
    await page.waitForTimeout(300);
    const kiinni = await page.evaluate(() => ({ fokus: document.activeElement?.closest('.gallery__media') !== null }));
    rec('vitrupe', 'galleria: kuva aukeaa suurena (alkuperäinen), nuolinäppäin vaihtaa, Escape sulkee ja fokus palaa kuvaan',
      lb.auki && /^images\/[^/]+\.webp$/.test(lb.src) && lb.ladattu && !!seuraava && seuraava !== lb.src && kiinni.fokus, JSON.stringify([lb, seuraava, kiinni]));

    await page.goto(url('/vitrupe/', 'fi'), { waitUntil: 'load' });
    const taivas = page.locator('.lv-weather .taivas');
    const tk = await taivas.boundingBox();
    rec('vitrupe', 'Vitrupen sää: taivas (kiinteä korkeus, teksti) manalasdungeon.lv:n säädatasta',
      /^Vitrupe nyt: /.test(await taivas.locator('.taivas__teksti').innerText().catch(() => '')) && !!tk && [120, 150].includes(Math.round(tk.height)), tk ? String(Math.round(tk.height)) : '');
    const meri = page.locator('.lv-charts .sk--meri');
    rec('vitrupe', 'Vitrupen sää: lämpötila/tuuli- ja merenpinta/aallot-kaaviot', await page.locator('.lv-charts .sk--saa').count() === 1 && await meri.count() === 1, '');
    await meri.scrollIntoViewIfNeeded();
    await meri.locator('.sk-scroll').focus();
    await page.keyboard.press('ArrowLeft');
    const mt = await meri.locator('.sk-tip').innerText().catch(() => '');
    rec('vitrupe', 'Vitrupen sää: merenpinnan lukema (cm) ja aallot (m) näppäimistöllä', /Merenpinta\s+[−\d]+ cm/.test(mt) && /Aallot\s+[\d,]+ m/.test(mt), mt.replace(/\s+/g, ' '));
    await page.goto(url('/vitrupe/'), { waitUntil: 'load' });
    const vesi = await page.evaluate(() => [...document.querySelectorAll('.lv-weather__small')].map((e) => e.textContent.trim()).find((t) => /Salacgrīva/.test(t)) || null);
    rec('vitrupe', 'Vitrupen sää: meriveden lämpö kertoo mittausaseman (LVĢMC Salacgrīva)', vesi === 'Ūdens mērījums: Salacgrīva 16:00', String(vesi));
    rec('vitrupe', 'ilman esikatselua ja ilman Kp-dataa ei revontulia', !(await page.$('.taivas__revontulet')), '');
    await page.goto(url('/vitrupe/?revontulet=2'), { waitUntil: 'load' });
    const rv = await page.evaluate(() => { const t = document.querySelector('.taivas'); return t && { yo: t.classList.contains('taivas--yo'), rv: !!t.querySelector('.taivas__revontulet--2'), verhot: t.querySelectorAll('.taivas__revontulet i').length, teksti: t.textContent }; });
    rec('vitrupe', 'Vitrupen taivas: revontulien esikatselussa yö, kolme verhoa ja maininta tekstissä', !!rv && rv.yo && rv.rv && rv.verhot === 3 && /ziemeļblāzma/.test(rv.teksti), JSON.stringify(rv));
  } catch (e) {
    rec('vitrupe', 'Vitrupen toiminnot', false, e.message.split('\n')[0]);
  } finally { await ctx.close(); }
}

/* ---------- Tietosuojasivu (28.12.2026) ja linkit siihen ---------- */
/* ---------- Raksti man: yksityinen postikortti (30.12.2026) ---------- */
async function checkRaksti(browser) {
  const ctx = await browser.newContext({ viewport: CFG.viewports.tietokone });
  const page = await ctx.newPage();
  const virheet = virheKuuntelija(page);
  const kortit = (ehto = "vards LIKE 'Testi%'") => Number(dbQuery(`SELECT COUNT(*) FROM vestules WHERE ${ehto}`));
  const odota = (ms) => new Promise((r) => setTimeout(r, ms));
  const laheta = () => Promise.all([page.waitForNavigation(), page.click('.rk-sutit')]);
  const virheTekstit = () => page.$$eval('.rk-kludas li', (li) => li.map((e) => e.textContent));
  try {
    dbQuery("DELETE FROM vestules");
    /* 1. Lähtösivu valitsee aiheen ja paluulinkin; kartta vain paikkavinkissä */
    await page.goto(url('/raksti?no=vitrupe', 'en'), { waitUntil: 'load' });
    const a = await page.evaluate(() => ({ aihe: document.querySelector('input[name=temats]:checked')?.value, h1: document.querySelector('h1')?.textContent,
      paluu: document.querySelector('.rk__koti')?.href, kartta: document.querySelector('[data-pielikums]').hidden, robots: document.querySelector('meta[name=robots]')?.content,
      canonical: document.querySelector('link[rel=canonical]')?.href, kv: document.querySelector('.kv a[hreflang=fi]')?.href }));
    rec('raksti', 'raksti?no=vitrupe · en: aihe valmiiksi, paluu Vitrupeen, kartta piilossa, kielivalitsin säilyttää lähtösivun, ei indeksoida',
      a.aihe === 'vitrupe' && a.h1 === 'A few lines to me' && a.paluu === MV + 'vitrupe/en/' && a.kartta && a.robots === 'noindex' && a.canonical === MV + 'raksti?lang=en' &&
      a.kv === MV + 'raksti?lang=fi&no=vitrupe', JSON.stringify(a));
    /* 2. Paikkavinkki: kartta näkyviin, nuolinäppäimet asettavat merkin ja lähimmän paikan, Delete poistaa */
    await page.check('input[name=temats][value=vieta]');
    await page.focus('.rk-k');
    await page.keyboard.press('ArrowRight');
    const k1 = await page.evaluate(() => ({ nak: !document.querySelector('[data-pielikums]').hidden, lat: document.querySelector('input[name=lat]').value,
      lon: document.querySelector('input[name=lon]').value, t: document.querySelector('#rk-vieta').textContent, atz: !document.querySelector('.rk-k__atz').hasAttribute('hidden') }));
    await page.keyboard.press('Delete');
    const k2 = await page.evaluate(() => [document.querySelector('input[name=lat]').value, document.querySelector('#rk-vieta').textContent]);
    rec('raksti', 'paikkavinkki: kartta näkyy, näppäimistöllä merkki ja lähin paikka, Delete poistaa',
      k1.nak && k1.atz && /^5[78]\.\d{4}$/.test(k1.lat) && /^2[456]\.\d{4}$/.test(k1.lon) && k1.t.startsWith('Nearest place: ') && k2[0] === '' && k2[1] === 'No place marked.', JSON.stringify([k1, k2]));
    /* 3. Luonnos: säilyy uudelleenlatauksessa (ei sähköpostia), poisto tyhjentää */
    await page.fill('#rk-teksts', 'Luonnoksen teksti.');
    await page.fill('#rk-vards', 'Testi Luonnos');
    await page.fill('#rk-epasts', 'luonnos@example.test');
    await odota(600);
    await page.reload({ waitUntil: 'load' });
    const l1 = await page.evaluate(() => ({ t: document.querySelector('#rk-teksts').value, n: document.querySelector('#rk-vards').value, e: document.querySelector('#rk-epasts').value,
      aihe: document.querySelector('input[name=temats]:checked')?.value, mel: !document.querySelector('[data-mel]').hidden,
      tallessa: localStorage.getItem('mv-raksti-melnraksts') || '' }));
    await page.click('[data-mel-dz]');
    const l2 = await page.evaluate(() => [document.querySelector('#rk-teksts').value, localStorage.getItem('mv-raksti-melnraksts')]);
    rec('raksti', 'luonnos: viesti, nimi ja aihe säilyvät selaimessa (ei sähköpostia), "Poista luonnos" tyhjentää',
      l1.t === 'Luonnoksen teksti.' && l1.n === 'Testi Luonnos' && l1.e === '' && l1.aihe === 'vieta' && l1.mel && !l1.tallessa.includes('@') && l2[0] === '' && l2[1] === null, JSON.stringify([l1, l2]));
    /* 4. Vastaustoive tekee sähköpostista pakollisen (selain ja palvelin) */
    await page.goto(url('/raksti?no=karte', 'fi'), { waitUntil: 'load' });
    await page.fill('#rk-teksts', 'Haluan vastauksen.');
    await page.check('input[name=atbilde]');
    const pakollinen = await page.$eval('#rk-epasts', (i) => i.required);
    await odota(3100);
    await page.$eval('#rk-epasts', (i) => { i.required = false; });
    await laheta();
    const v4 = await virheTekstit();
    rec('raksti', 'vastaustoive: sähköposti pakolliseksi; palvelin hylkää ilman osoitetta ja lomake säilyttää tekstin',
      pakollinen && v4.join() === 'Jotta voin vastata, kirjoita sähköpostiosoitteesi.' && (await page.inputValue('#rk-teksts')) === 'Haluan vastauksen.' && kortit('1') === 0, v4.join());
    /* 5. Onnistunut lähetys: kanta + posti + 303 → kiitos postileimalla, luonnos pois */
    await page.fill('#rk-vards', 'Testi Anna');
    await page.fill('#rk-epasts', 'anna@example.test');
    await page.check('input[name=temats][value=vieta]');
    const kb = await page.locator('.rk-k').boundingBox();
    await page.locator('.rk-k').click({ position: { x: kb.width * 0.24, y: kb.height * 0.42 } });
    const postiEnnen = postit().length;
    await odota(3100);
    await laheta();
    const kiitos = await page.evaluate(() => ({ url: location.search, h1: document.querySelector('h1')?.textContent, p: document.querySelector('.rk-nos p')?.textContent,
      leima: !!document.querySelector('.rk-zimogs__d'), luonnos: localStorage.getItem('mv-raksti-melnraksts') }));
    const rivi = dbQuery("SELECT CONCAT_WS('|', temats, lapa, vieta, lat IS NOT NULL, atbilde, valoda, LENGTH(ip_hash), statuss, pasts) FROM vestules WHERE vards = 'Testi Anna'");
    const posti = postit().slice(postiEnnen).join('\n');
    rec('raksti', 'lähetys: 303 → kiitos nimellä ja postileimalla, luonnos poistuu selaimesta',
      kiitos.url === '?lang=fi&no=karte&nosutits=1' && kiitos.h1 === 'Kiitos, Testi Anna!' && kiitos.p === 'Kortti on matkalla. Vastaan sähköpostiisi.' && kiitos.leima && kiitos.luonnos === null, JSON.stringify(kiitos));
    const sutra = await page.evaluate(() => ({ i: document.querySelector('.rk-sutra')?.dataset.sutra, k: document.querySelector('.rk-sutra__vards [lang=sa-Latn]')?.textContent,
      t: document.querySelector('.rk-sutra blockquote')?.textContent.trim() || '', l: document.querySelector('.rk-sutra figcaption')?.textContent }));
    await page.reload({ waitUntil: 'load' });
    const sama = await page.$eval('.rk-sutra', (f) => f.dataset.sutra);
    rec('raksti', 'kiitos: arvottu joogasutrien ajatus (käsite, viesti, lähde) ja sama ajatus päivitettäessä',
      ['Ahiṃsā', 'Satya', 'Aparigraha', 'Santoṣa', 'Tapas', 'Svādhyāya'].includes(sutra.k) && sutra.t.startsWith(sutra.k + ' on ') && sutra.l === 'Patañjali, Joogasutrat II.30–32' && sama === sutra.i,
      JSON.stringify(sutra) + ' päivitys ' + sama);
    /* Arvonta: uudet istunnot saavat eri ajatuksia, kaikki kuusi löytyvät jokaiselta kieleltä */
    const nahdyt = new Set(), puuttuvat = [];
    for (let n = 0; n < 14; n++) {
      await ctx.clearCookies();
      await page.goto(url('/raksti?nosutits=1', ['lv', 'en', 'fi'][n % 3]), { waitUntil: 'load' });
      const r = await page.evaluate(() => [document.querySelector('.rk-sutra')?.dataset.sutra, document.querySelector('.rk-sutra blockquote')?.textContent.trim()]);
      nahdyt.add(r[0]);
      if (!r[1]) puuttuvat.push(n);
    }
    rec('raksti', 'kiitos: ajatus arvotaan lähettäjälle (useita eri ajatuksia 14 istunnossa, teksti joka kielellä)', nahdyt.size >= 3 && puuttuvat.length === 0,
      [...nahdyt].join(',') + ' puuttuu ' + puuttuvat.join(','));
    rec('raksti', 'lähetys: kortti kantaan (aihe, lähtösivu, lähin paikka, koordinaatit, vastaustoive, kieli, IP vain tiivisteenä, posti lähti)',
      /^vieta\|karte\|[A-ZĀ-Ž][^|]+\|1\|1\|fi\|64\|jauns\|1$/.test(rivi), rivi);
    const otsakkeet = posti.split(/\r?\n\r?\n/)[0];
    rec('raksti', 'lähetys: posti ylläpitäjälle (aihe otsikossa, Reply-To lähettäjälle, lähtösivu ja kartta, linkki ylläpitoon, otsakkeet ASCII:na)',
      posti.includes('To: yllapito@example.test') && /^From: =\?UTF-8\?B\?[A-Za-z0-9+\/=]+\?= <noreply@manalasdungeon\.lv>/m.test(otsakkeet) && !/[^\x00-\x7F]/.test(otsakkeet) && /^Reply-To: .*<anna@example\.test>/m.test(posti) && posti.includes('Temats: Vietas ieteikums') &&
      posti.includes('Atvērts no lapas: https://xn--mansviets-7bbf.lv/karte') && posti.includes('openstreetmap.org/?mlat=') && posti.includes('https://manalasdungeon.lv/vestules_admin.php'),
      posti.slice(0, 300));
    /* 6. Pyyntöraja: toinen kortti heti perään hylätään */
    await page.goto(url('/raksti'), { waitUntil: 'load' });
    await page.fill('#rk-teksts', 'Heti perään.');
    await odota(3100);
    await laheta();
    const v6 = await virheTekstit();
    rec('raksti', 'pyyntöraja: toinen kortti heti perään hylätään ystävällisesti', v6.join() === 'Lūdzu, uzgaidi brīdi pirms nākamās pastkartes.' && kortit('1') === 1, v6.join());
    /* 7. Kartan ulkopuolinen paikka ei tallennu, aihe muuksi kuin paikkavinkiksi → ei koordinaatteja */
    dbQuery("UPDATE vestules SET izveidots = izveidots - INTERVAL 5 MINUTE");
    await page.check('input[name=temats][value=vieta]');
    await page.$eval('input[name=lat]', (i) => { i.value = '10'; });
    await page.$eval('input[name=lon]', (i) => { i.value = '24.4'; });
    await page.fill('#rk-vards', 'Testi Kaukana');
    await odota(3100);
    await laheta();
    const kaukana = dbQuery("SELECT CONCAT_WS('|', vieta, IFNULL(lat, 'null'), lapa) FROM vestules WHERE vards = 'Testi Kaukana'");
    rec('raksti', 'koordinaatit kartan ulkopuolelta hylätään (kortti tallentuu ilman paikkaa)', kaukana === '|null|', kaukana);
    /* 8. CSRF ja hunajapurkki */
    dbQuery("UPDATE vestules SET izveidots = izveidots - INTERVAL 5 MINUTE");
    await page.goto(url('/raksti'), { waitUntil: 'load' });
    await page.fill('#rk-teksts', 'CSRF-testi.');
    await page.fill('#rk-vards', 'Testi Csrf');
    await page.$eval('input[name=csrf]', (i) => { i.value = 'vaara'; });
    await odota(3100);
    await laheta();
    const v8 = await virheTekstit();
    await page.goto(url('/raksti'), { waitUntil: 'load' });
    await page.fill('#rk-teksts', 'Roskaa.');
    await page.fill('#rk-vards', 'Testi Botti');
    await page.$eval('input[name=website]', (i) => { i.value = 'https://roska.example'; });
    await odota(3100);
    await laheta();
    const botti = await page.evaluate(() => document.querySelector('h1')?.textContent);
    rec('raksti', 'CSRF: väärä tunnus hylätään; hunajapurkki: botti saa kiitoksen, mitään ei tallennu',
      v8.join() === 'Sesijas kļūda. Lūdzu, mēģini vēlreiz.' && botti === 'Paldies!' && kortit("vards IN ('Testi Csrf', 'Testi Botti')") === 0, `${v8.join()} / ${botti}`);
    rec('raksti', 'Raksti man: ei JS-virheitä, CSP-rikkeitä eikä puuttuvia tiedostoja', virheet.length === 0, virheet.join(' | '));
  } catch (e) {
    rec('raksti', 'Raksti man', false, e.message.split('\n')[0]);
  } finally {
    try { dbQuery("DELETE FROM vestules"); } catch (e) { /* ei kantaa */ }
    await ctx.close();
  }
}

async function checkPrivatums(browser) {
  const ctx = await browser.newContext({ viewport: CFG.viewports.tietokone });
  const page = await ctx.newPage();
  const virheet = virheKuuntelija(page);
  const h1 = { lv: 'Privātums', en: 'Privacy', fi: 'Tietosuoja' };
  try {
    for (const lang of KIELET) {
      const v = await page.goto(url('/privatums', lang), { waitUntil: 'load' });
      const r = await page.evaluate(() => ({
        h1: document.querySelector('h1')?.textContent.trim(), title: document.title, lang: document.documentElement.lang,
        canonical: document.querySelector('link[rel=canonical]')?.href,
        hreflang: document.querySelectorAll('link[rel=alternate][hreflang]').length,
        osiot: document.querySelectorAll('main section h2').length,
        rivit: [...document.querySelectorAll('main tbody tr td:first-child')].map((t) => t.textContent.trim()),
        teksti: document.querySelector('main').textContent,
        alue: document.querySelector('.pr__tabula')?.getAttribute('tabindex'),
        koti: document.querySelector('.pr__koti')?.href,
      }));
      const ok = v.status() === 200 && r.h1 === h1[lang] && r.title === h1[lang] + ' — Manās vietās' && r.lang === lang &&
        r.canonical === MV + 'privatums' + (lang === 'lv' ? '' : '?lang=' + lang) && r.hreflang === 4 && r.osiot === 8 &&
        r.rivit[0] === 'PHPSESSID' && r.rivit[1] === 'mv-raksti-melnraksts' && r.rivit[2] === 'md-pj-malja, md-pj-aalto' && r.rivit.length === 4 &&
        r.teksti.includes('marko.nakari(at)inbox.lv') && !/@gmail|@inbox\.lv/.test(r.teksti) && r.teksti.includes('dvi.gov.lv') &&
        r.alue === '0' && r.koti === MV + (lang === 'lv' ? '' : '?lang=' + lang);
      rec('tietosuoja', `/privatums · ${lang}: otsikko, canonical, osiot (vieraskirja, postikortti, Google Maps, lokit), tallennustaulukko, yhteys ilman @-osoitetta`, ok, JSON.stringify({ ...r, teksti: r.teksti.length }));
    }
    /* sivuston käyttämä selaintallennus vastaa selostetta: blogi ei enää tallenna mitään */
    await page.goto(url('/blogi'), { waitUntil: 'load' });
    const blogiTallennus = await page.evaluate(() => Object.keys(localStorage));
    rec('tietosuoja', 'blogi ei tallenna selaimeen mitään (seloste: vain Pranayaman ääniasetukset)', blogiTallennus.length === 0, blogiTallennus.join());
    const linkit = [];
    for (const [polku, valitsin] of [['/', '.sakums__copy a'], ['/joga', '.mvf__copy a'], ['/viesu_gramata', '.mvf__copy a'], ['/vitrupe/', '.lv-footer a']]) {
      await page.goto(url(polku, 'fi'), { waitUntil: 'load' });
      const l = await page.$$eval(valitsin, (as) => as.map((a) => a.href));
      if (!l.includes(MV + 'privatums?lang=fi')) linkit.push(polku + ': ' + l.join());
    }
    rec('tietosuoja', 'etusivun, alasivujen ja Vitrupen alatunnisteissa linkki tietosuojasivulle samalla kielellä', linkit.length === 0, linkit.join(' | '));
    /* Raksti man -linkki alatunnisteissa kertoo lähtösivun (?no=…) */
    const rk = [];
    for (const [polku, odotettu] of [['/joga', 'raksti?lang=fi&no=joga'], ['/blogi/1-marraskuinen-aamu', 'raksti?lang=fi&no=zina-1'], ['/viesu_gramata', 'raksti?lang=fi&no=viesu_gramata'],
      ['/vitrupe/', 'raksti?no=vitrupe&lang=fi']]) {
      await page.goto(url(polku, 'fi'), { waitUntil: 'load' });
      const l = await page.$$eval('footer a', (as) => as.map((a) => a.href));
      if (!l.includes(MV + odotettu)) rk.push(polku + ': ' + l.filter((h) => h.includes('raksti')).join());
    }
    rec('raksti', 'alasivujen ja Vitrupen alatunnisteissa Raksti man -linkki lähtösivun kanssa (no=…)', rk.length === 0, rk.join(' | '));
    rec('tietosuoja', 'tietosuojasivu: ei JS-virheitä, CSP-rikkeitä eikä puuttuvia tiedostoja', virheet.length === 0, virheet.join(' | '));
  } catch (e) {
    rec('tietosuoja', 'tietosuojasivu', false, e.message.split('\n')[0]);
  } finally { await ctx.close(); }
}

/* Tietokantakatko: toinen testipalvelin, jonka tietokantayhteys ei voi onnistua (portti 1) → 503-sivu, sivukartta silti */
async function checkKatko() {
  if (process.env.ORIGIN) return;
  const KP = 8126, KO = `http://127.0.0.1:${KP}`;
  const p = spawn('php', ['-S', `127.0.0.1:${KP}`, '-t', JUURI, path.join(__dirname, 'router.php')], { stdio: 'ignore',
    env: { ...process.env, MV_MD_JUURI: MD_JUURI, MV_KUVAT_URL: '/blogi_kuvat/', TEST_DB_HOST: '127.0.0.1;port=1' } });
  try {
    for (let i = 0; i < 50; i++) { try { if ((await fetch(KO + '/')).ok) break; } catch (e) { /* ei vielä */ } await new Promise((r) => setTimeout(r, 100)); }
    for (const [polku, teksti] of [['/blogi', 'Mirklīti — drīz atgriezīsimies'], ['/blogi/1-marraskuinen-aamu?lang=en', 'Back in a moment'],
        ['/celojums?lang=fi', 'Hetki vain — palaamme pian'], ['/viesu_gramata', 'Mirklīti — drīz atgriezīsimies'], ['/rss', 'Mirklīti']]) {
      const r = await fetch(KO + polku);
      const t = await r.text();
      rec('katko', `tietokantakatko ${polku}: 503 + Retry-After, oma sivu, ei virhetekstiä`, r.status === 503 && r.headers.get('retry-after') === '300' &&
        t.includes(teksti) && !/SQLSTATE|PDOException|Fatal|Warning/.test(t), `${r.status} ${r.headers.get('retry-after')}`);
    }
    const s = await fetch(KO + '/sitemap.xml');
    const n = ((await s.text()).match(/<loc>/g) || []).length;
    rec('katko', 'tietokantakatko: sivukartta toimii silti (sivut ilman blogipäivityksiä)', s.status === 200 && n === 33, `${s.status} ${n}`);
  } catch (e) {
    rec('katko', 'katko', false, e.message);
  } finally { p.kill(); }
}

(async () => {
  const p = await palvelin();
  const browser = await chromium.launch();
  const alku = Date.now();
  try {
    console.log('ETUSIVU'); await checkEtusivu(browser);
    console.log('KARTTA'); await checkKartta(browser); await checkKarttaKoot(browser);
    console.log('SAAVUTETTAVUUS'); await checkSaavutettavuus(browser);
    console.log('JOOGA'); await checkJoga(browser); await checkPranajama(browser); await checkPranajamaIlta(browser); await checkPranajamaAani(browser);
    console.log('VIDZEME JA KARTTA'); await checkSaakaaviot(browser); await checkKarttaSivu(browser); await checkRevontulet(browser);
    console.log('TIETOSUOJA'); await checkPrivatums(browser);
    console.log('RAKSTI MAN'); await checkRaksti(browser);
    console.log('VITRUPE'); await checkVitrupeSivut(browser); await checkVitrupeToiminnot(browser);
    console.log('BLOGI JA VIERASKIRJA'); await checkBlogi(browser); await checkZina(browser); await checkCelojums(browser); await checkRss(); await checkVieraskirja(browser); await checkKatko();
    console.log('PALVELIN'); await checkPalvelin();
  } finally {
    await browser.close();
    if (p) p.kill();
  }
  const ok = tulokset.filter((t) => t.ok).length;
  console.log(`\n${ok}/${tulokset.length} läpi · ${Math.round((Date.now() - alku) / 1000)} s`);
  fs.rmSync(MD_JUURI, { recursive: true, force: true });
  fs.rmSync(POSTI, { recursive: true, force: true });
  process.exit(ok === tulokset.length && tulokset.length > 0 ? 0 : 1);
})();
