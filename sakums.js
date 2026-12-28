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
})();
