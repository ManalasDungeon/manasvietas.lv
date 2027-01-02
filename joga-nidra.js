/* Joga nidra: vaiheet äänitteen kappaleina (joga-nidra.php).
   Vaiheen napautus siirtää äänitteen vaiheen alkuun ja aloittaa toiston; soiva vaihe saa aria-current="step".
   Ilman JavaScriptiä linkki avaa MP3:n kohdasta #t=sekunnit (median fragmentti). */
(() => {
  'use strict';
  const aani = document.querySelector('.nd-aani audio');
  const posmi = [...document.querySelectorAll('.nd-posms[data-t]')];
  if (!aani || !posmi.length) return;
  const alut = posmi.map((a) => Number(a.dataset.t) || 0);

  const korosta = () => {
    const t = aani.currentTime;
    const kaynnissa = !aani.paused || t > 0.5;
    let nyt = -1;
    if (kaynnissa) alut.forEach((alku, i) => { if (t + 0.25 >= alku) nyt = i; });
    posmi.forEach((a, i) => {
      if (i === nyt) a.setAttribute('aria-current', 'step');
      else a.removeAttribute('aria-current');
    });
  };

  const siirry = (alku) => {
    const aloita = () => {
      try { aani.currentTime = alku; } catch (e) { /* metatiedot puuttuvat vielä */ }
      const p = aani.play();
      if (p && typeof p.catch === 'function') p.catch(() => {});
      korosta();
    };
    if (aani.readyState >= 1) aloita();
    else {
      aani.addEventListener('loadedmetadata', aloita, { once: true });
      aani.preload = 'metadata';
      aani.load();
    }
  };

  posmi.forEach((a, i) => {
    a.addEventListener('click', (e) => {
      if (e.metaKey || e.ctrlKey || e.shiftKey || e.button === 1) return;   // uusi välilehti: anna selaimen hoitaa
      e.preventDefault();
      siirry(alut[i]);
    });
  });
  ['timeupdate', 'seeked', 'play', 'pause', 'ended'].forEach((ev) => aani.addEventListener(ev, korosta));
})();
