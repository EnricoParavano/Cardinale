/* ════════════════════════════════════════════════════════
   AL CARDINALE — Script della homepage
   Intro splash + form "Lavora con noi" a scomparsa.
════════════════════════════════════════════════════════ */

// ─── Intro splash dismiss ───────────────────────────────
(function () {
  var splash = document.getElementById('intro-splash');
  if (!splash) return;
  setTimeout(function () {
    splash.style.opacity = '0';
    splash.style.pointerEvents = 'none';
    setTimeout(function () { splash.style.display = 'none'; }, 800);
  }, 2000);
})();

// ─── Lavora con noi — form a scomparsa ──────────────────
function toggleLavora() {
  var form = document.getElementById('lavoraForm');
  var btn  = document.getElementById('lavToggle');
  if (!form || !btn) return;
  var open = form.classList.toggle('open');
  btn.classList.toggle('open', open);
}
