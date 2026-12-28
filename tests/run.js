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

/* ---------- Kartta näkyy kaikissa ko'oissa: myös tabletti pystyssä (28.12.: iPadilla näkyi vain meri) ---------- */
async function checkKarttaKoot(browser) {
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
      for (const polku of ['/', '/joga', '/pranajama', '/olematon-sivu']) {
        await page.goto(url(polku), { waitUntil: 'load' });
        await page.evaluate(AXE);
        const res = await page.evaluate(() => window.axe.run(document, { runOnly: ['wcag2a', 'wcag2aa', 'wcag21aa', 'best-practice'] }));
        const vakavat = res.violations.filter((v) => ['serious', 'critical'].includes(v.impact) || ['region', 'landmark-one-main'].includes(v.id));
        rec('saavutettavuus', `axe ${polku} · ${nimi}: ei vakavia löydöksiä`, vakavat.length === 0,
          vakavat.map((v) => `${v.id}: ${v.nodes.slice(0, 2).map((n) => n.target.join(' ')).join(', ')}`).join(' | '));
        const leveys = await page.evaluate(() => document.documentElement.scrollWidth - window.innerWidth);
        rec('saavutettavuus', `${polku} · ${nimi}: ei vaakavieritystä`, leveys <= 0, `${leveys} px`);
      }
      if (mob) for (const polku of ['/', '/joga', '/pranajama']) {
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
    const odotetut = ['', 'joga', 'pranajama'].flatMap((sv) => KIELET.map((l) => 'https://xn--mansviets-7bbf.lv/' + sv + (l === 'lv' ? '' : '?lang=' + l)));
    rec('palvelin', 'sivukartta: etusivu, joga ja prānājāma kolmella kielellä hreflang-linkein', s.status === 200 &&
      locs.join() === odotetut.join() && (sT.match(/hreflang=/g) || []).length === 27, locs.join());
    const i = await fetch(url('/includes/osiot.php'));
    rec('palvelin', 'includes/ ei ole suoraan luettavissa', i.status === 403, String(i.status));
    const r = await fetch(url('/'));
    const csp = r.headers.get('content-security-policy') || '';
    rec('palvelin', "CSP: default-src 'self', ei unsafe-inline", csp.includes("default-src 'self'") && !csp.includes('unsafe'), csp);
  } catch (e) {
    rec('palvelin', 'palvelin', false, e.message);
  }
}

/* ---------- Joga ja Prānājāma (siirretty manalasdungeon.lv:ltä 28.12.2026, oma ilme säilyy) ---------- */
async function checkJoga(browser) {
  const ctx = await browser.newContext({ viewport: { width: 1440, height: 900 } });
  const page = await ctx.newPage();
  const virheet = [];
  page.on('pageerror', (e) => virheet.push(e.message));
  page.on('console', (m) => { if (m.type() === 'error') virheet.push(m.text()); });
  try {
    for (const [polku, h1] of [['/joga', { lv: 'Joga', en: 'Yoga', fi: 'Jooga' }], ['/pranajama', { lv: 'Prānājāma', en: 'Pranayama', fi: 'Pranayama' }]]) {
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
          vanhat: [...document.querySelectorAll('a[href*="manalasdungeon.lv"]')].map((a) => a.getAttribute('href')).filter((h) => !/^https:\/\/manalasdungeon\.lv\/(\?lang=(en|fi))?$/.test(h)),
        }));
        const kanoninen = 'https://xn--mansviets-7bbf.lv' + polku + (lang === 'lv' ? '' : '?lang=' + lang);
        const paluu = polku === '/joga' ? 'https://xn--mansviets-7bbf.lv/' + (lang === 'lv' ? '' : '?lang=' + lang) : kanoninen.replace('pranajama', 'joga');
        rec('jooga', `${polku} · ${lang}: 200, otsikko, canonical ja hreflang uudessa osoitteessa, paluu ${polku === '/joga' ? 'etusivulle' : 'joogasivulle'}, alatunniste, murupolku`,
          v.status() === 200 && r.h1 === h1[lang] && r.title.endsWith('— Manās vietās') && r.canonical === kanoninen && r.hreflang === 4 &&
          r.paluu === paluu && r.kieli === lang.toUpperCase() && r.ala.length === 2 && r.ala[1].startsWith('https://manalasdungeon.lv/') &&
          Array.isArray(r.ld) && r.ld[0] === 'Manās vietās' && r.vanhat.length === 0, JSON.stringify(r));
      }
    }
    await page.goto(url('/joga'), { waitUntil: 'load' });
    const pj = await page.evaluate(() => [...document.querySelectorAll('a[href*="pranajama"]')].map((a) => a.href));
    rec('jooga', 'joga: linkit Prānājāmaan vievät saman sivuston sivulle', pj.length >= 2 && pj.every((h) => h === 'https://xn--mansviets-7bbf.lv/pranajama'), pj.join());
    rec('jooga', 'joga ja prānājāma: ei JS-virheitä eikä CSP-rikkeitä', virheet.length === 0, virheet.join(' | '));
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

/* Pranayaman ääniopastus silmät kiinni harjoitteluun: Puhe sanoo vaiheen ja dirghan osat sivun kielellä
   (selaimen puhe korvataan nauhurilla), Aalto käynnistyy ilman virheitä ja kytkimet muistetaan. */
async function checkPranajamaAani(browser) {
  const ctx = await browser.newContext({ viewport: { width: 1366, height: 900 } });
  const page = await ctx.newPage();
  const jsVirheet = [];
  page.on('pageerror', e => jsVirheet.push(e.message));
  await page.addInitScript(() => {
    window.__puhe = [];
    const aani = { lang: 'fi-FI', name: 'testi' };
    Object.defineProperty(window, 'speechSynthesis', { configurable: true, value: {
      speak(u) { if (u.text.trim()) window.__puhe.push(u.text + '|' + u.lang); }, cancel() {}, getVoices() { return [aani]; }, addEventListener() {} } });
  });
  try {
    await page.goto(ORIGIN + '/pranajama?lang=fi', { waitUntil: 'load' });
    await page.click('label:has([data-aani="puhe"])');
    await page.click('label:has([data-aani="aalto"])');
    await page.click('.pj-lootus');
    await page.waitForTimeout(3400);
    const r = await page.evaluate(() => ({ puhe: window.__puhe.slice(), muisti: [localStorage.getItem('md-pj-puhe'), localStorage.getItem('md-pj-aalto')],
      huom: !document.querySelector('.pj-aani__huom').hidden }));
    rec('jooga', 'pranayama · ääniopastus: puhe sanoo vaiheen ja dirghan osat suomeksi, aalto käynnistyy, valinnat muistetaan',
      r.puhe[0] === 'Sisään, vatsa|fi-FI' && r.puhe.includes('kyljet|fi-FI') && r.muisti.join() === '1,1' && !r.huom && jsVirheet.length === 0,
      JSON.stringify(r) + ' ' + jsVirheet.join('; '));
  } catch (e) {
    rec('jooga', 'pranayama · ääniopastus', false, e.message.split('\n')[0]);
  } finally { await ctx.close(); }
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
    console.log('PALVELIN'); await checkPalvelin();
  } finally {
    await browser.close();
    if (p) p.kill();
  }
  const ok = tulokset.filter((t) => t.ok).length;
  console.log(`\n${ok}/${tulokset.length} läpi · ${Math.round((Date.now() - alku) / 1000)} s`);
  process.exit(ok === tulokset.length && tulokset.length > 0 ? 0 : 1);
})();
