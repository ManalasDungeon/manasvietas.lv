/* Raksti man: paikkavinkin kartta (napautus tai nuolinäppäimet), lähin paikkakunta, vastaustoive → sähköposti
   pakolliseksi, merkkilaskuri ja luonnos selaimen tallennustilaan. Lomake toimii myös ilman tätä tiedostoa. */
(function () {
  'use strict';
  var LUONNOS = 'mv-raksti-melnraksts';
  function lue() { try { return JSON.parse(localStorage.getItem(LUONNOS) || 'null'); } catch (e) { return null; } }
  function kirjoita(v) { try { localStorage.setItem(LUONNOS, JSON.stringify(v)); return true; } catch (e) { return false; } }
  function poista() { try { localStorage.removeItem(LUONNOS); } catch (e) { /* ei tallennusta */ } }

  /* Kiitosnäkymä: kortti lähti, luonnosta ei enää tarvita */
  if (document.body.hasAttribute('data-nosutits')) { poista(); return; }

  var lomake = document.getElementById('kartite');
  if (!lomake) return;
  var teksti = lomake.querySelector('#rk-teksts'), nimi = lomake.querySelector('#rk-vards'), sposti = lomake.querySelector('#rk-epasts');
  var atb = lomake.querySelector('input[name=atbilde]'), ob = lomake.querySelector('[data-ob]');
  var liite = lomake.querySelector('[data-pielikums]'), mel = lomake.querySelector('[data-mel]');
  var skaits = lomake.querySelector('[data-skaits]');
  var aiheet = lomake.querySelectorAll('input[name=temats]');
  function aihe() { var c = lomake.querySelector('input[name=temats]:checked'); return c ? c.value : ''; }

  /* ---- Vastaustoive: sähköposti pakolliseksi ---- */
  function vastaus() {
    sposti.required = atb.checked;
    if (ob) ob.hidden = atb.checked;
  }
  atb.addEventListener('change', vastaus);
  vastaus();

  /* ---- Merkkilaskuri ---- */
  function laske() { skaits.textContent = String(teksti.value.length); }
  teksti.addEventListener('input', laske);

  /* ---- Kartta ---- */
  var k = lomake.querySelector('.rk-k'), svg = k.querySelector('svg'), atz = k.querySelector('.rk-k__atz');
  var lat = lomake.querySelector('input[name=lat]'), lon = lomake.querySelector('input[name=lon]');
  var tieto = lomake.querySelector('#rk-vieta'), nonemt = lomake.querySelector('[data-nonemt]');
  var vietat = JSON.parse(k.dataset.vietas || '[]');
  /* Sama projektio kuin includes/osiot.php mv_xy() */
  var KK = Math.cos(57.45 * Math.PI / 180), S = 1000 / ((26.75 - 23.75) * KK);
  function lonlat(x, y) { return [x / (KK * S) + 23.75, 58.12 - y / S]; }
  function xy(lo, la) { return [(lo - 23.75) * KK * S, (58.12 - la) * S]; }
  function km(la1, lo1, la2, lo2) {
    var r = Math.PI / 180, dLa = (la2 - la1) * r, dLo = (lo2 - lo1) * r;
    var a = Math.pow(Math.sin(dLa / 2), 2) + Math.cos(la1 * r) * Math.cos(la2 * r) * Math.pow(Math.sin(dLo / 2), 2);
    return 2 * 6371 * Math.asin(Math.min(1, Math.sqrt(a)));
  }
  function lahin(la, lo) {
    var paras = null;
    vietat.forEach(function (v) { var d = km(la, lo, v[2], v[1]); if (!paras || d < paras[1]) paras = [v[0], d]; });
    return paras;
  }
  var piste = null;   // [x, y] kartan yksiköissä
  function aseta(x, y) {
    var vb = svg.viewBox.baseVal;
    x = Math.max(vb.x + 4, Math.min(vb.x + vb.width - 4, x));
    y = Math.max(vb.y + 4, Math.min(vb.y + vb.height - 4, y));
    piste = [x, y];
    atz.setAttribute('transform', 'translate(' + x.toFixed(1) + ' ' + y.toFixed(1) + ')');
    atz.removeAttribute('hidden');
    var ll = lonlat(x, y), p = lahin(ll[1], ll[0]);
    lat.value = ll[1].toFixed(4); lon.value = ll[0].toFixed(4);
    tieto.textContent = k.dataset.vIr.replace('%s', p[0]).replace('%s', p[1] < 1 ? '<1' : String(Math.round(p[1])));
    nonemt.hidden = false;
  }
  function tyhjenna() {
    piste = null; atz.setAttribute('hidden', ''); lat.value = ''; lon.value = '';
    tieto.textContent = k.dataset.vNav; nonemt.hidden = true;
  }
  k.addEventListener('click', function (e) {
    var m = svg.getScreenCTM();
    if (!m) return;
    var p = svg.createSVGPoint(); p.x = e.clientX; p.y = e.clientY;
    var q = p.matrixTransform(m.inverse());
    aseta(q.x, q.y);
    talleta();
  });
  k.addEventListener('keydown', function (e) {
    var vb = svg.viewBox.baseVal, askel = e.shiftKey ? 24 : 6;
    var d = { ArrowLeft: [-askel, 0], ArrowRight: [askel, 0], ArrowUp: [0, -askel], ArrowDown: [0, askel] }[e.key];
    if (d) {
      e.preventDefault();
      var a = piste || [vb.x + vb.width / 2, vb.y + vb.height / 2];
      aseta(a[0] + (piste ? d[0] : 0), a[1] + (piste ? d[1] : 0));
      talleta();
    } else if ((e.key === 'Enter' || e.key === ' ') && !piste) {
      e.preventDefault(); aseta(vb.x + vb.width / 2, vb.y + vb.height / 2); talleta();
    } else if (e.key === 'Delete' || e.key === 'Backspace') {
      e.preventDefault(); tyhjenna(); talleta();
    }
  });
  nonemt.addEventListener('click', function () { tyhjenna(); talleta(); k.focus(); });
  function naytaLiite() {
    liite.hidden = aihe() !== 'vieta';
    if (liite.hidden && piste) tyhjenna();
  }
  aiheet.forEach(function (r) { r.addEventListener('change', function () { naytaLiite(); talleta(); }); });

  /* ---- Luonnos: viesti, nimi, aihe, vastaustoive ja paikka (ei sähköpostia) ---- */
  function talleta() {
    if (teksti.value.trim() === '' && nimi.value.trim() === '') { poista(); mel.hidden = true; return; }
    if (kirjoita({ teksts: teksti.value, vards: nimi.value, temats: aihe(), atbilde: atb.checked,
                   lat: lat.value, lon: lon.value, t: Date.now() })) mel.hidden = false;
  }
  var ajastin = 0;
  function myohemmin() { clearTimeout(ajastin); ajastin = setTimeout(talleta, 400); }
  [teksti, nimi].forEach(function (el) { el.addEventListener('input', myohemmin); });
  atb.addEventListener('change', talleta);
  lomake.querySelector('[data-mel-dz]').addEventListener('click', function () {
    poista(); teksti.value = ''; nimi.value = ''; laske(); mel.hidden = true; teksti.focus();
  });

  /* Palautus vain tyhjään lomakkeeseen (palvelimen palauttama virhelomake säilyttää omat arvonsa) */
  var l = lue();
  if (l && teksti.value === '' && nimi.value === '') {
    teksti.value = l.teksts || ''; nimi.value = l.vards || '';
    if (l.temats) aiheet.forEach(function (r) { r.checked = r.value === l.temats; });   // luonnoksen aihe voittaa lähtösivun oletuksen
    atb.checked = !!l.atbilde; vastaus();
    if (l.lat && l.lon && (l.temats === aihe())) { var p = xy(parseFloat(l.lon), parseFloat(l.lat)); aseta(p[0], p[1]); }
    mel.hidden = !(teksti.value || nimi.value);
  } else if (lat.value && lon.value) {   // virhelomake: palvelimen palauttama paikka kartalle
    var q = xy(parseFloat(lon.value), parseFloat(lat.value)); aseta(q[0], q[1]);
  }
  laske();
  naytaLiite();
})();
