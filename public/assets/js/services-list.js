/* Our Services - pagination (no page reload).
   - Shows PER_PAGE (6) service cards at a time; the rest stay hidden in the page and are swapped in
     with a short fade, so there is no refresh and no server request.
   - The page number is kept in the URL (?page=2) so back / forward / refresh / share links work.
   - Without JavaScript every card simply stays visible.
   Each card is a [data-sl-item] inside .sl__grid. Add or remove cards and the pager adjusts itself. */
(function () {
  'use strict';

  var grid = document.querySelector('.sl__grid');
  if (!grid) return;

  var items = Array.prototype.slice.call(grid.querySelectorAll('[data-sl-item]'));
  var pager = document.getElementById('slPager');
  var list = pager ? pager.querySelector('.sl-pagination') : null;
  var info = document.getElementById('slInfo');
  if (!items.length || !list) return;

  var PER_PAGE = 6;             // service cards shown per page
  var HIDE_IF_SINGLE = true;    // hide the pager when everything fits on one page

  var total = Math.max(1, Math.ceil(items.length / PER_PAGE));
  var current = 1;
  var busy = false;
  var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  var ARROW_R = '<svg viewBox="0 0 20 12" width="20" height="12" focusable="false" aria-hidden="true"><path d="M0 6h18M13 1l5 5-5 5" fill="none" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/></svg>';
  var ARROW_L = '<svg viewBox="0 0 20 12" width="20" height="12" focusable="false" aria-hidden="true"><path d="M20 6H2M7 1L2 6l5 5" fill="none" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/></svg>';

  /* 1 2 3 4 5 … 20  |  1 … 4 5 6 … 20  |  1 … 16 17 18 19 20 */
  function pageItems(page) {
    var out = [], i;
    if (total <= 7) {
      for (i = 1; i <= total; i++) out.push(i);
      return out;
    }
    if (page <= 4) {
      for (i = 1; i <= 5; i++) out.push(i);
      out.push('\u2026', total);
    } else if (page >= total - 3) {
      out.push(1, '\u2026');
      for (i = total - 4; i <= total; i++) out.push(i);
    } else {
      out.push(1, '\u2026', page - 1, page, page + 1, '\u2026', total);
    }
    return out;
  }

  function li(inner, cls) {
    return '<li class="page-item' + (cls ? ' ' + cls : '') + '">' + inner + '</li>';
  }

  function href(p) {
    return window.location.pathname + (p > 1 ? '?page=' + p : '');
  }

  function buildPager(focusActive) {
    pager.hidden = HIDE_IF_SINGLE && total <= 1;

    var html = '';
    if (current > 1) {
      html += li('<a class="page-link sl-page-arrow" href="' + href(current - 1) + '" data-sl-page="' + (current - 1) + '" aria-label="Previous page">' + ARROW_L + '</a>');
    }
    pageItems(current).forEach(function (p) {
      if (p === '\u2026') {
        html += li('<span class="page-link" aria-hidden="true">&hellip;</span>', 'disabled');
      } else if (p === current) {
        html += li('<span class="page-link" aria-current="page" tabindex="-1">' + p + '</span>', 'active');
      } else {
        html += li('<a class="page-link" href="' + href(p) + '" data-sl-page="' + p + '" aria-label="Page ' + p + '">' + p + '</a>');
      }
    });
    if (current < total) {
      html += li('<a class="page-link sl-page-arrow" href="' + href(current + 1) + '" data-sl-page="' + (current + 1) + '" aria-label="Next page">' + ARROW_R + '</a>');
    }
    list.innerHTML = html;

    if (focusActive) {                                   // keep keyboard focus on the pager
      var act = list.querySelector('[aria-current="page"]');
      if (act && act.focus) act.focus({ preventScroll: true });
    }
  }

  function updateInfo() {
    if (!info) return;
    var from = (current - 1) * PER_PAGE + 1;
    var to = Math.min(current * PER_PAGE, items.length);
    info.textContent = 'Showing ' + from + '\u2013' + to + ' of ' + items.length + ' services';
  }

  /* put the right cards on screen */
  function apply(animate, forceVisible, focusActive) {
    var start = (current - 1) * PER_PAGE;
    var shown = 0;

    items.forEach(function (item, i) {
      var on = i >= start && i < start + PER_PAGE;
      item.classList.remove('is-in');
      item.hidden = !on;
      if (!on) return;
      if (forceVisible) item.classList.add('aos-animate');      // AOS never saw these cards on screen
      if (animate) {
        void item.offsetWidth;                                  // restart the fade-in
        item.style.animationDelay = (shown * 80) + 'ms';
        item.classList.add('is-in');
      }
      shown++;
    });

    buildPager(focusActive);
    updateInfo();
    if (window.AOS) setTimeout(function () { window.AOS.refresh(); }, 60);
  }

  function show(page, focusActive) {
    page = Math.min(Math.max(1, page), total);
    if (page === current && !focusActive) return;
    current = page;

    if (reduce) { apply(false, true, focusActive); return; }

    busy = true;
    grid.classList.add('is-swapping');                          // fade the old cards out
    setTimeout(function () {
      apply(true, true, focusActive);
      grid.classList.remove('is-swapping');
      busy = false;
    }, 220);
  }

  function scrollToGrid() {
    var top = grid.getBoundingClientRect().top + window.pageYOffset - 150;
    window.scrollTo({ top: Math.max(0, top), behavior: reduce ? 'auto' : 'smooth' });
  }

  list.addEventListener('click', function (e) {
    var link = e.target.closest ? e.target.closest('[data-sl-page]') : null;
    if (!link) return;
    e.preventDefault();                                         // no page refresh
    if (busy) return;
    var page = parseInt(link.getAttribute('data-sl-page'), 10);
    if (!page || page === current) return;
    if (window.history && history.pushState) history.pushState({ page: page }, '', href(page));
    show(page, true);
    scrollToGrid();
  });

  function pageFromUrl() {
    var m = /[?&]page=(\d+)/.exec(window.location.search);
    return m ? parseInt(m[1], 10) : 1;
  }

  window.addEventListener('popstate', function () {
    show(pageFromUrl(), false);
    scrollToGrid();
  });

  /* first load: honour ?page=N (page 1 keeps the normal AOS entrance) */
  current = Math.min(Math.max(1, pageFromUrl()), total);
  apply(false, current > 1, false);
})();
