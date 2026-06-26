/* ════════════════════════════════════════════════════════
   AL CARDINALE — Script della pagina Menù
   Evidenzia la voce attiva nella navigazione delle sezioni.
════════════════════════════════════════════════════════ */
(function () {
  var navLinks = document.querySelectorAll('.sec-nav-link');
  if (!navLinks.length) return;

  var observer = new IntersectionObserver(function (entries) {
    entries.forEach(function (entry) {
      if (entry.isIntersecting) {
        navLinks.forEach(function (l) {
          l.classList.toggle('active', l.dataset.section === entry.target.id);
        });
      }
    });
  }, { rootMargin: '-30% 0px -60% 0px' });

  ['carne', 'cucina', 'pizza'].forEach(function (id) {
    var el = document.getElementById(id);
    if (el) observer.observe(el);
  });
})();
