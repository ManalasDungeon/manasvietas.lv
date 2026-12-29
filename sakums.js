/* manāsvietās.lv — etusivu: osion päällä (hiiri tai näppäimistön fokus) sen paikat korostuvat kartalla. */
(function () {
  'use strict';
  document.querySelectorAll('.ryhma a[data-osio]').forEach(function (a) {
    var nastat = document.querySelectorAll('.pin[data-osio="' + a.dataset.osio + '"]');
    if (!nastat.length) return;
    function korosta(paalla) { nastat.forEach(function (n) { n.classList.toggle('on', paalla); }); }
    a.addEventListener('mouseenter', function () { korosta(true); });
    a.addEventListener('mouseleave', function () { korosta(false); });
    a.addEventListener('focus', function () { korosta(true); });
    a.addEventListener('blur', function () { korosta(false); });
  });

  /* Kartta sovitetaan ruutuun niin, että kaikki paikat näkyvät: tietokoneella tekstipalstan oikealle puolelle,
     puhelimella ja pystynäytöllä yläpalkin ja logon väliin (kiinteä viewBox + slice leikkasi reunat).
     Ilman JS:ää käytetään alkuperäistä viewBoxia. */
  var svg = document.querySelector('.karte > svg'), sisus = document.querySelector('.sakums__sisus');
  if (!svg || !sisus) return;
  var alku = svg.getAttribute('viewBox'), alkuPar = svg.getAttribute('preserveAspectRatio');
  var kapea = window.matchMedia('(max-width:760px), (orientation:portrait) and (max-width:1100px)');
  var MAA_OIKEA = 1000, VALI = 28, KOROSTUS = 6;   // pohjakartan maa ulottuu x = 1000 asti; .pin.on kasvattaa ympyrää
  function alue() {   // kaikkien nastojen (ympyrä + nimi) yhteinen rajaus kartan yksiköissä
    var x1 = Infinity, y1 = Infinity, x2 = -Infinity, y2 = -Infinity;
    svg.querySelectorAll('.pin').forEach(function (g) {
      var b = g.getBBox();
      x1 = Math.min(x1, b.x); y1 = Math.min(y1, b.y); x2 = Math.max(x2, b.x + b.width); y2 = Math.max(y2, b.y + b.height);
    });
    return { x: x1 - KOROSTUS, y: y1 - KOROSTUS, w: x2 - x1 + 2 * KOROSTUS, h: y2 - y1 + 2 * KOROSTUS };
  }
  var yla = document.querySelector('.sakums__yla'), logo = document.querySelector('.sakums__logo');
  function palauta() { svg.classList.remove('sovitettu'); svg.setAttribute('viewBox', alku); svg.setAttribute('preserveAspectRatio', alkuPar); }
  function sovita() {
    svg.classList.add('sovitettu');   // puhelimella: svg ruudun levyiseksi (ilman JS:ää leveämpi ja vasemmalle siirretty)
    var W = svg.clientWidth, H = svg.clientHeight, r = svg.getBoundingClientRect(), B = alue(), vasen, yla0, aw, ah;
    if (kapea.matches) {
      /* Puhelin ja pystynäyttö: nastat yläpalkin ja logon väliin koko leveydelle (29.12.: Valmiera, Līgatne ja
         Sigulda jäivät reunan, logon ja häivytyksen alle). */
      var VALI_P = 14;
      yla0 = (yla ? yla.getBoundingClientRect().bottom - r.top : 0) + 8;
      var ala = (logo ? logo.getBoundingClientRect().top - r.top : H) - 8;
      vasen = VALI_P; aw = W - 2 * VALI_P; ah = Math.min(ala, H) - yla0;
    } else {
      vasen = sisus.getBoundingClientRect().right + VALI; yla0 = VALI;
      aw = W - vasen - VALI; ah = H - 2 * VALI;
    }
    if (aw < 160 || ah < 120 || !isFinite(B.w) || B.w <= 0) { palauta(); return; }
    var s = Math.min(aw / B.w, ah / B.h);
    var x0 = B.x - (vasen + (aw - B.w * s) / 2) / s;                   // nastat keskelle vapaata aluetta
    x0 = Math.max(Math.min(x0, MAA_OIKEA - W / s), B.x + B.w - (W - VALI) / s);   // ei merta maan oikealle puolelle
    var y0 = B.y - (yla0 + (ah - B.h * s) / 2) / s;
    svg.setAttribute('viewBox', [x0, y0, W / s, H / s].map(function (v) { return Math.round(v * 10) / 10; }).join(' '));
    svg.setAttribute('preserveAspectRatio', 'xMidYMid meet');
  }
  var ajastin = 0;
  function myohemmin() { cancelAnimationFrame(ajastin); ajastin = requestAnimationFrame(sovita); }
  sovita();
  window.addEventListener('resize', myohemmin);
  if (document.fonts && document.fonts.ready) document.fonts.ready.then(sovita);   // nimien leveys fontin mukaan
})();
