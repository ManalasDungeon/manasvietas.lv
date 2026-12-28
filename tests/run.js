/*
 * manāsvietās.lv — selaintestit (Playwright + axe-core).
 * Käynnistää oman php -S -palvelimen repokansioon (ei koskaan oikeaa sivustoa) ja tarkistaa sivut.
 *   cd tests && npm install && npx playwright install chromium && node run.js
 * Valinnat: --only=<ryhmä>   ORIGIN=http://127.0.0.1:8125 (valmiiksi käynnissä oleva palvelin)
 */
'use strict';
const { chromium } = require('playwright');
const { spawn } = require('child_process');
const path = require('path');
const fs = require('fs');

const JUURI = path.resolve(__dirname, '..');
const PORTTI = 8125;
const ORIGIN = process.env.ORIGIN || `http://127.0.0.1:${PORTTI}`;
const ONLY = (process.argv.find((a) => a.startsWith('--only=')) || '').slice(7);
const AXE = fs.readFileSync(require.resolve('axe-core/axe.min.js'), 'utf8');
const KIELET = ['lv', 'en', 'fi'];
const OSIOT = ['vitrupe', 'vidzeme', 'karte', 'celojums', 'joga', 'pranajama', 'zinas', 'viesi'];

const tulokset = [];
function rec(ryhma, nimi, ok, tieto = '') {
  if (ONLY && ryhma !== ONLY) return;
  tulokset.push({ ryhma, nimi, ok, tieto });
  console.log(`  ${ok ? '✓' : '✗'} ${nimi}${ok || !tieto ? '' : '\n      → ' + tieto}`);
}
const url = (polku, lang) => ORIGIN + polku + (lang && lang !== 'lv' ? (polku.includes('?') ? '&' : '?') + 'lang=' + lang : '');

async function palvelin() {
  if (process.env.ORIGIN) return null;
  const p = spawn('php', ['-S', `127.0.0.1:${PORTTI}`, '-t', JUURI, path.join(__dirname, 'router.php')], { stdio: 'ignore' });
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
      const okLinkit = r.linkit.every((h) => /^https:\/\/(manalasdungeon\.lv|xn--mansviets-7bbf\.lv)\//.test(h)) &&
        (lang === 'lv' ? r.linkit.every((h) => !h.includes('lang=')) : r.linkit.every((h) => h.includes('lang=' + lang)));
      rec('etusivu', `etusivu · ${lang}: 200, h1, kahdeksan osiota merkkeineen, linkit kielen mukaan, kahdeksan nastaa`,
        vastaus.status() === 200 && r.lang === lang && r.h1 === 'Manās vietās' && r.osiot.join() === OSIOT.join() &&
        r.zimes === 8 && r.nastat === 8 && okLinkit && r.nykyinen === lang.toUpperCase(), JSON.stringify(r));
      rec('etusivu', `etusivu · ${lang}: otsikko ≤ 70, kuvaus 50–200, canonical ja hreflang (lv, en, fi, x-default)`,
        r.title.length <= 70 && r.desc.length >= 50 && r.desc.length <= 200 &&
        r.canonical === 'https://xn--mansviets-7bbf.lv/' + (lang === 'lv' ? '' : '?lang=' + lang) && r.hreflang === 'en,fi,lv,x-default',
        `${r.title.length} / ${r.desc.length} / ${r.canonical} / ${r.hreflang}`);
    }
    const fontit = await page.evaluate(async () => { await document.fonts.ready; return ['Young Serif', 'Alegreya Sans'].map((f) => document.fonts.check(`16px "${f}"`, 'Manās vietās ģķļņšž')); });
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

/* ---------- Saavutettavuus ja asettelu tietokoneella ja puhelimella ---------- */
async function checkSaavutettavuus(browser) {
  for (const [nimi, vp, mob] of [['tietokone', { width: 1366, height: 768 }, false], ['puhelin', { width: 390, height: 844 }, true]]) {
    const ctx = await browser.newContext({ viewport: vp, isMobile: mob, hasTouch: mob });
    const page = await ctx.newPage();
    try {
      for (const polku of ['/', '/olematon-sivu']) {
        await page.goto(url(polku), { waitUntil: 'load' });
        await page.evaluate(AXE);
        const res = await page.evaluate(() => window.axe.run(document, { runOnly: ['wcag2a', 'wcag2aa', 'wcag21aa', 'best-practice'] }));
        const vakavat = res.violations.filter((v) => ['serious', 'critical'].includes(v.impact) || ['region', 'landmark-one-main'].includes(v.id));
        rec('saavutettavuus', `axe ${polku} · ${nimi}: ei vakavia löydöksiä`, vakavat.length === 0,
          vakavat.map((v) => `${v.id}: ${v.nodes.slice(0, 2).map((n) => n.target.join(' ')).join(', ')}`).join(' | '));
        const leveys = await page.evaluate(() => document.documentElement.scrollWidth - window.innerWidth);
        rec('saavutettavuus', `${polku} · ${nimi}: ei vaakavieritystä`, leveys <= 0, `${leveys} px`);
      }
      if (mob) {
        const pienet = await page.goto(url('/'), { waitUntil: 'load' }).then(() => page.evaluate(() =>
          [...document.querySelectorAll('a,button')].filter((e) => { const b = e.getBoundingClientRect(); if (!(b.width > 0) || (b.width >= 24 && b.height >= 24)) return false;
            const isa = e.closest('p,li'); return !(isa && isa.textContent.trim().length > e.textContent.trim().length + 3); })   // linkki tekstin seassa: poikkeus (WCAG 2.5.8)
            .map((e) => e.textContent.trim().slice(0, 20))));
        rec('saavutettavuus', 'puhelin: napautuskohteet vähintään 24 × 24 px', pienet.length === 0, pienet.join(', '));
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
    rec('palvelin', 'sivukartta: etusivu kolmella kielellä hreflang-linkein', s.status === 200 &&
      locs.join() === 'https://xn--mansviets-7bbf.lv/,https://xn--mansviets-7bbf.lv/?lang=en,https://xn--mansviets-7bbf.lv/?lang=fi' &&
      (sT.match(/hreflang=/g) || []).length === 9, locs.join());
    const i = await fetch(url('/includes/osiot.php'));
    rec('palvelin', 'includes/ ei ole suoraan luettavissa', i.status === 403, String(i.status));
    const r = await fetch(url('/'));
    const csp = r.headers.get('content-security-policy') || '';
    rec('palvelin', "CSP: default-src 'self', ei unsafe-inline", csp.includes("default-src 'self'") && !csp.includes('unsafe'), csp);
  } catch (e) {
    rec('palvelin', 'palvelin', false, e.message);
  }
}

(async () => {
  const p = await palvelin();
  const browser = await chromium.launch();
  const alku = Date.now();
  try {
    console.log('ETUSIVU'); await checkEtusivu(browser);
    console.log('KARTTA'); await checkKartta(browser);
    console.log('SAAVUTETTAVUUS'); await checkSaavutettavuus(browser);
    console.log('PALVELIN'); await checkPalvelin();
  } finally {
    await browser.close();
    if (p) p.kill();
  }
  const ok = tulokset.filter((t) => t.ok).length;
  console.log(`\n${ok}/${tulokset.length} läpi · ${Math.round((Date.now() - alku) / 1000)} s`);
  process.exit(ok === tulokset.length && tulokset.length > 0 ? 0 : 1);
})();
