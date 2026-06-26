/* ════════════════════════════════════════════════════════
   AL CARDINALE — Script condivisi
   Comportamenti comuni a tutte le pagine.
   Caricato DOPO header.js / footer.js, così #nav esiste già.
════════════════════════════════════════════════════════ */

// ─── Nav sticky on scroll ───────────────────────────────
(function () {
  var nav = document.getElementById('nav');
  if (!nav) return;
  window.addEventListener('scroll', function () {
    nav.classList.toggle('scrolled', window.scrollY > 60);
  });
})();

// ─── IT/EN toggle (solo visivo — sostituire con i18n reale) ─
function setLang(lang) {
  document.querySelectorAll('.lang-toggle button').forEach(function (btn) {
    btn.classList.toggle('active', btn.textContent.toLowerCase() === lang);
  });
}
