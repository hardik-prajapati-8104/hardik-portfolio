/* Blog page - search + topic filter + pagination.
   - Type in the search bar (or press Enter / the Search button) to find articles by title,
     excerpt, topic or date. Matching words are highlighted. It works together with the topic chips.
   - Click a chip to show only that topic's cards.
   - Cards are split into pages of PER_PAGE (6). The pager is built into <nav id="blPager"> and
     always works on the cards that match the search + topic.
   - The search word and page number are kept in the URL (?q=laravel&page=2) so refresh / back / share work.
   Each card carries data-cat="..." (laravel, web-design, development, seo, performance). */
(function () {
  'use strict';

  var chips = document.querySelectorAll('[data-bl-filter]');
  var cards = Array.prototype.slice.call(document.querySelectorAll('.bl-item'));
  var empty = document.getElementById('blEmpty');
  var pager = document.getElementById('blPager');
  var pagerList = pager ? pager.querySelector('.bl-pagination') : null;
  var grid = document.getElementById('blGrid');

  var form = document.getElementById('blSearch');
  var input = document.getElementById('blSearchInput');
  var clearBtn = document.getElementById('blSearchClear');
  var countEl = document.getElementById('blCount');
  var statusEl = document.getElementById('blStatus');
  if (!chips.length || !cards.length) return;

  var PER_PAGE = 6;             // blogs shown per page
  var HIDE_IF_SINGLE = false;   // true = hide the pager when there is only one page

  var filter = 'all';
  var query = '';
  var terms = [];
  var current = 1;
  var typingTimer = null;

  var ARROW_R = '<svg viewBox="0 0 20 12" width="20" height="12" focusable="false" aria-hidden="true"><path d="M0 6h18M13 1l5 5-5 5" fill="none" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/></svg>';
  var ARROW_L = '<svg viewBox="0 0 20 12" width="20" height="12" focusable="false" aria-hidden="true"><path d="M20 6H2M7 1L2 6l5 5" fill="none" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/></svg>';

  /* ---------- helpers ---------- */
  function esc(s) {
    return String(s).replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
  }
  function escRe(s) { return s.replace(/[.*+?^${}()|[\]\\]/g, '\\$&'); }
  function clean(s) { return String(s).replace(/\s+/g, ' ').trim(); }

  /* remember each card's searchable text and its original title / excerpt */
  cards.forEach(function (card) {
    var a = card.querySelector('.bl-card__title a');
    var p = card.querySelector('.bl-card__text');
    var cat = card.querySelector('.bl-card__cat');
    var date = card.querySelector('.bl-card__date');
    card._a = a; card._p = p;
    card._title = a ? clean(a.textContent) : '';
    card._text = p ? clean(p.textContent) : '';
    card._hay = (card._title + ' ' + card._text + ' ' + (cat ? clean(cat.textContent) : '') + ' ' +
      (date ? clean(date.textContent) : '') + ' ' + (card.getAttribute('data-cat') || '')).toLowerCase();
  });

  function parseTerms(q) {
    var seen = {}, out = [];
    clean(q).toLowerCase().split(' ').forEach(function (t) {
      if (t && !seen[t]) { seen[t] = 1; out.push(t); }
    });
    return out.slice(0, 6);
  }

  function highlight(text) {
    if (!terms.length) return esc(text);
    var sorted = terms.slice().sort(function (a, b) { return b.length - a.length; });
    var re = new RegExp('(' + sorted.map(escRe).join('|') + ')', 'gi');
    var out = '', last = 0, m;
    while ((m = re.exec(text))) {
      out += esc(text.slice(last, m.index)) + '<mark>' + esc(m[0]) + '</mark>';
      last = m.index + m[0].length;
      if (m[0].length === 0) re.lastIndex++;
    }
    return out + esc(text.slice(last));
  }

  function matching() {
    return cards.filter(function (c) {
      if (filter !== 'all' && c.getAttribute('data-cat') !== filter) return false;
      for (var i = 0; i < terms.length; i++) {
        if (c._hay.indexOf(terms[i]) === -1) return false;
      }
      return true;
    });
  }

  function totalPages(list) {
    return Math.max(1, Math.ceil(list.length / PER_PAGE));
  }

  /* 1 2 3 4 5 … 109  |  1 … 4 5 6 … 109  |  1 … 105 106 107 108 109 */
  function pageItems(page, total) {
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

  function pageHref(p) {
    var qs = [];
    if (query) qs.push('q=' + encodeURIComponent(query));
    if (p > 1) qs.push('page=' + p);
    return window.location.pathname + (qs.length ? '?' + qs.join('&') : '');
  }

  function buildPager(total) {
    if (!pager || !pagerList) return;
    pager.hidden = HIDE_IF_SINGLE && total <= 1;

    var html = '';
    if (current > 1) {
      html += li('<a class="page-link bl-page-arrow" href="' + pageHref(current - 1) + '" data-bl-page="' + (current - 1) + '" aria-label="Previous page">' + ARROW_L + '</a>');
    }
    pageItems(current, total).forEach(function (p) {
      if (p === '\u2026') {
        html += li('<span class="page-link bl-page-dots" aria-hidden="true">&hellip;</span>', 'disabled');
      } else if (p === current) {
        html += li('<span class="page-link" aria-current="page">' + p + '</span>', 'active');
      } else {
        html += li('<a class="page-link" href="' + pageHref(p) + '" data-bl-page="' + p + '" aria-label="Page ' + p + '">' + p + '</a>');
      }
    });
    if (current < total) {
      html += li('<a class="page-link bl-page-arrow" href="' + pageHref(current + 1) + '" data-bl-page="' + (current + 1) + '" aria-label="Next page">' + ARROW_R + '</a>');
    }
    pagerList.innerHTML = html;
  }

  function updateSearchUi(found) {
    if (clearBtn) clearBtn.hidden = !query;
    if (countEl) {
      countEl.hidden = !query;
      countEl.textContent = found + (found === 1 ? ' result' : ' results');
    }
    if (statusEl) {
      statusEl.textContent = query
        ? (found ? found + (found === 1 ? ' article' : ' articles') + ' found for \u201c' + query + '\u201d'
                 : 'No articles found for \u201c' + query + '\u201d')
        : '';
    }
  }

  function updateEmpty(found) {
    if (!empty) return;
    empty.hidden = found > 0;
    if (found > 0) return;
    if (query) {
      empty.innerHTML =
        '<i class="bi bi-search bl-empty__icon" aria-hidden="true"></i>' +
        '<strong>No articles found for \u201c' + esc(query) + '\u201d</strong>' +
        '<span>Try a different keyword, or check the spelling.</span>' +
        '<button type="button" class="bl-empty__btn" data-bl-reset>Clear search</button>';
    } else {
      empty.innerHTML = 'No articles in this topic yet. Please check back soon.';
    }
  }

  function render(animate) {
    var list = matching();
    var total = totalPages(list);
    if (current > total) current = total;
    if (current < 1) current = 1;

    var start = (current - 1) * PER_PAGE;
    var visible = list.slice(start, start + PER_PAGE);
    var shown = 0;

    cards.forEach(function (card) {
      var on = visible.indexOf(card) !== -1;
      card.classList.remove('is-in');
      card.hidden = !on;
      if (card._a) card._a.innerHTML = highlight(card._title);       // highlight the matching words
      if (card._p) card._p.innerHTML = highlight(card._text);
      if (on) {
        if (animate) {
          void card.offsetWidth;                       // restart the fade-in animation
          card.style.animationDelay = (shown * 70) + 'ms';
          card.classList.add('is-in');
        }
        shown++;
      }
    });

    updateEmpty(list.length);
    updateSearchUi(list.length);
    if (pager) pager.hidden = list.length === 0 || (HIDE_IF_SINGLE && total <= 1);
    if (list.length) buildPager(total);

    if (window.AOS) setTimeout(function () { window.AOS.refresh(); }, 80);
  }

  function setUrl(replace) {
    if (!window.history || !history.pushState) return;
    history[replace ? 'replaceState' : 'pushState']({ page: current, q: query }, '', pageHref(current));
  }

  function scrollToGrid() {
    if (!grid) return;
    var top = grid.getBoundingClientRect().top + window.pageYOffset - 140;
    window.scrollTo({ top: Math.max(0, top), behavior: 'smooth' });
  }

  function goTo(page, scroll) {
    current = page;
    render(true);
    setUrl(false);
    if (scroll) scrollToGrid();
  }

  function setQuery(value) {
    query = clean(value).slice(0, 80);
    terms = parseTerms(query);
    current = 1;
    render(true);
    setUrl(true);
  }

  function setFilter(value) {
    filter = value;
    chips.forEach(function (c) {
      var on = c.getAttribute('data-bl-filter') === value;
      c.classList.toggle('is-active', on);
      c.setAttribute('aria-pressed', on ? 'true' : 'false');
    });
  }

  /* ---------- topic chips ---------- */
  chips.forEach(function (chip) {
    chip.addEventListener('click', function () {
      setFilter(chip.getAttribute('data-bl-filter'));
      current = 1;
      render(true);
      setUrl(true);
    });
  });

  /* ---------- search bar ---------- */
  if (input) {
    input.addEventListener('input', function () {
      clearTimeout(typingTimer);
      typingTimer = setTimeout(function () { setQuery(input.value); }, 160);   // search while typing
    });
    input.addEventListener('keydown', function (e) {
      if (e.key === 'Escape' && input.value) {
        e.preventDefault();
        input.value = '';
        setQuery('');
      }
    });
  }
  if (form) {
    form.addEventListener('submit', function (e) {
      e.preventDefault();
      clearTimeout(typingTimer);
      setQuery(input ? input.value : '');
      if (input && window.matchMedia('(pointer: coarse)').matches) input.blur();   // close the phone keyboard
      if (query) scrollToGrid();
    });
  }
  if (clearBtn) {
    clearBtn.addEventListener('click', function () {
      if (input) { input.value = ''; input.focus(); }
      setQuery('');
    });
  }
  if (empty) {
    empty.addEventListener('click', function (e) {
      if (!(e.target.closest && e.target.closest('[data-bl-reset]'))) return;
      if (input) input.value = '';
      setFilter('all');
      setQuery('');
    });
  }

  /* ---------- pager ---------- */
  if (pagerList) {
    pagerList.addEventListener('click', function (e) {
      var link = e.target.closest ? e.target.closest('[data-bl-page]') : null;
      if (!link) return;
      e.preventDefault();
      goTo(parseInt(link.getAttribute('data-bl-page'), 10), true);
    });
  }

  function readUrl() {
    var mq = /[?&]q=([^&]*)/.exec(window.location.search);
    var mp = /[?&]page=(\d+)/.exec(window.location.search);
    var q = '';
    if (mq) { try { q = decodeURIComponent(mq[1].replace(/\+/g, ' ')); } catch (err) { q = ''; } }
    query = clean(q).slice(0, 80);
    terms = parseTerms(query);
    current = mp ? parseInt(mp[1], 10) : 1;
    if (input) input.value = query;
  }

  window.addEventListener('popstate', function () {
    readUrl();
    render(true);
  });

  /* first load: honour ?q=...&page=N */
  readUrl();
  render(false);
})();
