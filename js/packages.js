/* ── Packages page — package tab switching ──
 * The packages page lives on its own URL now (packages.html), so the tab
 * logic from the old homepage SPA is provided here. Site chrome (drawer,
 * language switcher, FAQ accordion, scroll reveal) comes from js/site.js. */

(function () {
  var revealObserver = new IntersectionObserver(
    function (entries) {
      entries.forEach(function (entry) {
        if (entry.isIntersecting) {
          entry.target.classList.add('vis');
          revealObserver.unobserve(entry.target);
        }
      });
    },
    { threshold: 0.08, rootMargin: '0px 0px -40px 0px' }
  );

  function observeReveals(scope) {
    (scope || document)
      .querySelectorAll('.reveal:not(.vis), .line-reveal:not(.vis)')
      .forEach(function (el) {
        revealObserver.observe(el);
      });
  }

  window.showPkg = function (id, btn) {
    document.querySelectorAll('.pkg-section').forEach(function (section) {
      section.classList.remove('active');
    });
    document.querySelectorAll('.pkg-tab').forEach(function (tab) {
      tab.classList.remove('active');
    });

    var active = document.getElementById('pkg-' + id);
    if (active) {
      active.classList.add('active');
      observeReveals(active);
    }
    if (btn) btn.classList.add('active');
  };

  observeReveals(document);

  // Deep links from the homepage preview cards: packages.html#romance etc.
  var TABS = ['romance', 'explorer', 'longstay'];
  var hash = (window.location.hash || '').replace('#', '');
  if (TABS.indexOf(hash) !== -1) {
    var tabButtons = document.querySelectorAll('.pkg-tab');
    window.showPkg(hash, tabButtons[TABS.indexOf(hash)]);
  }
})();
