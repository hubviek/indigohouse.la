/* Indigo House Blog — main.js | vanilla, no jQuery */
(function () {
  'use strict';

  /* -------------------------------------------------------------------------
     1. SCROLL NAV — becomes solid after 55px
  ------------------------------------------------------------------------- */
  var header = document.getElementById('site-header');

  if (header) {
    var onScroll = function () {
      if (window.scrollY > 55) {
        header.classList.add('scrolled');
      } else {
        header.classList.remove('scrolled');
      }
    };

    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll(); // run once on load
  }

  /* -------------------------------------------------------------------------
     2. MOBILE DRAWER
  ------------------------------------------------------------------------- */
  var hamburger = document.getElementById('nav-hamburger');
  var drawer    = document.getElementById('nav-drawer');
  var overlay   = document.getElementById('nav-overlay');
  var closeBtn  = document.getElementById('drawer-close');

  function openDrawer() {
    drawer.classList.add('is-open');
    overlay.classList.add('is-visible');
    hamburger.classList.add('is-open');
    hamburger.setAttribute('aria-expanded', 'true');
    drawer.setAttribute('aria-hidden', 'false');
    overlay.setAttribute('aria-hidden', 'false');
    document.body.classList.add('nav-drawer-open');

    /* Drop nav behind overlay while drawer is open */
    if (header) {
      header.style.zIndex = '200';
    }

    /* Trap focus in drawer */
    drawer.focus();
  }

  function closeDrawer() {
    drawer.classList.remove('is-open');
    overlay.classList.remove('is-visible');
    hamburger.classList.remove('is-open');
    hamburger.setAttribute('aria-expanded', 'false');
    drawer.setAttribute('aria-hidden', 'true');
    overlay.setAttribute('aria-hidden', 'true');
    document.body.classList.remove('nav-drawer-open');

    if (header) {
      header.style.zIndex = '';
    }
  }

  if (hamburger && drawer && overlay) {
    hamburger.addEventListener('click', function () {
      var isOpen = drawer.classList.contains('is-open');
      if (isOpen) {
        closeDrawer();
      } else {
        openDrawer();
      }
    });

    overlay.addEventListener('click', closeDrawer);

    if (closeBtn) {
      closeBtn.addEventListener('click', closeDrawer);
    }

    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape' && drawer.classList.contains('is-open')) {
        closeDrawer();
        hamburger.focus();
      }
    });

    /* Close drawer when any drawer link is clicked (SPA-style nav) */
    var drawerLinks = drawer.querySelectorAll('a');
    drawerLinks.forEach(function (link) {
      link.addEventListener('click', closeDrawer);
    });
  }

  /* -------------------------------------------------------------------------
     3. REVEAL ANIMATIONS — IntersectionObserver
  ------------------------------------------------------------------------- */
  var prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  if (!prefersReduced && 'IntersectionObserver' in window) {
    var revealObserver = new IntersectionObserver(
      function (entries) {
        entries.forEach(function (entry) {
          if (entry.isIntersecting) {
            entry.target.classList.add('is-visible');
            revealObserver.unobserve(entry.target);
          }
        });
      },
      { threshold: 0.08, rootMargin: '0px 0px -40px 0px' }
    );

    document.querySelectorAll('.reveal').forEach(function (el) {
      revealObserver.observe(el);
    });
  } else {
    /* Reduced motion: show everything immediately */
    document.querySelectorAll('.reveal').forEach(function (el) {
      el.classList.add('is-visible');
    });
  }

  /* -------------------------------------------------------------------------
     4. LOAD MORE — progressive enhancement on pagination
     Targets .indigo-pagination on home / archive pages.
  ------------------------------------------------------------------------- */
  var postsGrid     = document.getElementById('posts-grid');
  var paginationNav = document.querySelector('.indigo-pagination');
  var liveRegion    = document.getElementById('posts-live-region');

  if (postsGrid && paginationNav) {
    var currentPage = parseInt(postsGrid.dataset.currentPage || '1', 10);
    var maxPages    = parseInt(postsGrid.dataset.maxPages || '1', 10);

    /* Build the Load More button */
    var loadMoreWrap = document.createElement('div');
    loadMoreWrap.className = 'load-more-wrap';

    var loadMoreBtn = document.createElement('button');
    loadMoreBtn.className = 'btn-load-more';

    /* i18n strings injected via wp_localize_script */
    var i18n = (window.indigoBlog && window.indigoBlog.i18n) || {};
    loadMoreBtn.textContent = i18n.loadMore || 'Load More Stories';

    loadMoreWrap.appendChild(loadMoreBtn);

    /* Replace native pagination with Load More while JS active */
    paginationNav.parentNode.insertBefore(loadMoreWrap, paginationNav);
    paginationNav.setAttribute('aria-hidden', 'true');
    paginationNav.style.display = 'none';

    /* Hide button if only 1 page */
    if (currentPage >= maxPages) {
      showEndMessage();
    }

    loadMoreBtn.addEventListener('click', function () {
      if (loadMoreBtn.classList.contains('is-loading')) return;

      var nextPage = currentPage + 1;
      var nextUrl  = buildPageUrl(nextPage);

      loadMoreBtn.classList.add('is-loading');
      loadMoreBtn.innerHTML = (i18n.loading || 'Loading…') +
        '<span class="load-spinner" aria-hidden="true"></span>';

      fetch(nextUrl, { credentials: 'same-origin' })
        .then(function (response) {
          if (!response.ok) throw new Error('Network error');
          return response.text();
        })
        .then(function (html) {
          var parser = new DOMParser();
          var doc    = parser.parseFromString(html, 'text/html');

          /* Grab new post card wrappers */
          var newCards = doc.querySelectorAll('#posts-grid > .reveal, #posts-grid > .post-card');
          var fragment  = document.createDocumentFragment();

          newCards.forEach(function (card) {
            var wrapper = document.createElement('div');
            wrapper.className = 'reveal';
            wrapper.innerHTML = card.innerHTML || card.outerHTML;
            /* If card is already a .reveal wrapper, use it directly */
            if (card.classList.contains('reveal') && !card.querySelector('.reveal')) {
              fragment.appendChild(document.importNode(card, true));
            } else {
              var inner = document.createElement('div');
              inner.className = 'reveal';
              inner.appendChild(document.importNode(card, true));
              fragment.appendChild(inner);
            }
          });

          postsGrid.appendChild(fragment);
          currentPage = nextPage;

          /* Update URL without reload */
          if (history.pushState) {
            history.pushState({ page: currentPage }, '', buildPageUrl(currentPage));
          }

          /* Re-observe newly added .reveal elements */
          if (!prefersReduced && 'IntersectionObserver' in window) {
            postsGrid.querySelectorAll('.reveal:not(.is-visible)').forEach(function (el) {
              revealObserver.observe(el);
            });
          } else {
            postsGrid.querySelectorAll('.reveal:not(.is-visible)').forEach(function (el) {
              el.classList.add('is-visible');
            });
          }

          /* Announce to screen readers */
          if (liveRegion) {
            liveRegion.textContent = i18n.newPosts || 'New stories loaded.';
            setTimeout(function () { liveRegion.textContent = ''; }, 2000);
          }

          if (currentPage >= maxPages) {
            showEndMessage();
          } else {
            loadMoreBtn.classList.remove('is-loading');
            loadMoreBtn.textContent = i18n.loadMore || 'Load More Stories';
          }
        })
        .catch(function () {
          /* On error, restore native pagination so content stays accessible */
          loadMoreWrap.remove();
          paginationNav.style.display = '';
          paginationNav.removeAttribute('aria-hidden');
        });
    });
  }

  function showEndMessage() {
    var loadMoreWrap = document.querySelector('.load-more-wrap');
    if (!loadMoreWrap) return;
    var i18n = (window.indigoBlog && window.indigoBlog.i18n) || {};
    loadMoreWrap.innerHTML =
      '<p class="end-of-posts">' +
      (i18n.endOfPosts || '— You\'ve reached the beginning —') +
      '</p>';
  }

  function buildPageUrl(page) {
    /* Works for both ?paged=N and /page/N/ pretty permalinks */
    var url = window.location.href.split('?')[0];
    /* Strip trailing /page/N/ if present */
    url = url.replace(/\/page\/\d+\/?$/, '/');
    if (page > 1) {
      /* Prefer pretty URLs; fall back to query string */
      if (url.indexOf('.php') === -1) {
        url = url.replace(/\/$/, '') + '/page/' + page + '/';
      } else {
        var sep = url.indexOf('?') === -1 ? '?' : '&';
        url = url + sep + 'paged=' + page;
      }
    }
    return url;
  }

})();
