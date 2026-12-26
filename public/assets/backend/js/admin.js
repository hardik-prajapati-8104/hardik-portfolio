/**
 * Admin panel runtime (classic script - no build step, no ES-module imports).
 *
 * Libraries (bootstrap, AOS, Swal) are loaded by the layout before this file.
 * Chart.js and Sortable are lazy-loaded together with their page module.
 *
 *  1. Toasts / flash messages      6. Search (live suggestions)
 *  2. Theme + mega menu + search 7. Table kit (search / sort / paginate)
 *  3. Confirm dialogs + form lock  8. Small helpers (delegated)
 *  4. No-refresh navigation (AJAX) 9. Page modules (dashboard, menus)
 *  5. Page lifecycle               10. Boot
 *
 * Opt-outs for the AJAX navigation:  <a data-no-ajax>  /  <form data-no-ajax>
 */
(function () {
    'use strict';

    var root = document.documentElement;
    if (root.dataset.adminBooted) { return; }   // safe against double inclusion
    root.dataset.adminBooted = '1';
    root.classList.add('admin-js');

    var SELF = document.currentScript;
    var SELF_URL = SELF ? new URL(SELF.src, location.href) : null;
    var ASSET_BASE = SELF_URL ? SELF_URL.href.replace(/js\/admin\.js.*$/, '') : '';
    var ASSET_V = SELF_URL ? SELF_URL.searchParams.get('v') : null;

    /* ------------------------------------------------------------ helpers */
    var $ = function (s, c) { return (c || document).querySelector(s); };
    var $$ = function (s, c) { return Array.prototype.slice.call((c || document).querySelectorAll(s)); };
    var csrf = function () { var m = $('meta[name="csrf-token"]'); return m ? m.content : ''; };
    var reduceMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    var store = {
        get: function (k) { try { return localStorage.getItem(k); } catch (e) { return null; } },
        set: function (k, v) { try { localStorage.setItem(k, v); } catch (e) { /* private mode */ } },
    };
    var isDesktop = function () { return window.matchMedia('(min-width: 992px)').matches; };
    var isAdminLayout = function () { return document.body && document.body.dataset.layout === 'admin'; };

    var scriptCache = {};
    function loadScript(src) {
        if (scriptCache[src]) { return scriptCache[src]; }
        scriptCache[src] = new Promise(function (resolve, reject) {
            var s = document.createElement('script');
            s.src = src + (ASSET_V ? (src.indexOf('?') > -1 ? '&' : '?') + 'v=' + ASSET_V : '');
            s.onload = resolve;
            s.onerror = function () { delete scriptCache[src]; reject(new Error('Failed to load ' + src)); };
            document.head.appendChild(s);
        });
        return scriptCache[src];
    }

    /* -------------------------------------------------------------- toasts */
    var Toast = window.Swal ? Swal.mixin({
        toast: true, position: 'top-end', showConfirmButton: false, timer: 4200, timerProgressBar: true,
        didOpen: function (t) { t.addEventListener('mouseenter', Swal.stopTimer); t.addEventListener('mouseleave', Swal.resumeTimer); },
    }) : null;
    window.toast = function (icon, title) { if (Toast) { Toast.fire({ icon: icon, title: title }); } };

    function readFlash(doc) {
        var el = (doc || document).getElementById('flash-data');
        if (el) { try { return JSON.parse(el.textContent); } catch (e) { return {}; } }
        return (doc ? null : window.__flash) || {};
    }
    function showFlash(f) {
        f = f || {};
        ['success', 'error', 'warning', 'info'].forEach(function (k) { if (f[k]) { window.toast(k, f[k]); } });
        if (f.errors) { window.toast('error', 'Please fix the highlighted fields and try again.'); }
    }

    /* --------------------------------------------------- progress bar (top) */
    var progress = { start: function () {}, done: function () {} };
    var progressUnused = (function () {
        var bar, timer, value = 0;
        function el() {
            if (!bar) { bar = document.createElement('div'); bar.id = 'adminProgress'; document.body.appendChild(bar); }
            return bar;
        }
        return {
            start: function () {
                clearInterval(timer); value = 8;
                var b = el(); b.style.width = '8%'; b.classList.add('on');
                timer = setInterval(function () { value += (92 - value) * 0.12; b.style.width = value + '%'; }, 180);
            },
            done: function () {
                clearInterval(timer);
                var b = el(); b.style.width = '100%';
                setTimeout(function () { b.classList.remove('on'); setTimeout(function () { b.style.width = '0'; }, 300); }, 160);
            },
        };
    })();

    /* ------------------------------------------------------------- theme */
    function applyTheme(t) {
        root.setAttribute('data-bs-theme', t);
        $$('.js-theme-icon').forEach(function (i) { i.className = 'js-theme-icon bi ' + (t === 'dark' ? 'bi-sun' : 'bi-moon-stars'); });
        document.dispatchEvent(new CustomEvent('themechange', { detail: t }));
    }

    /* ------------------------------------------------- mega menu + search */
    var canHover = function () { return window.matchMedia('(hover: hover) and (min-width: 992px)').matches; };

    function setMega(open) {
        var m = $('#megaMenu'), btn = $('[data-mega-toggle]');
        if (!m || !btn) { return; }
        m.classList.toggle('show', open);
        btn.setAttribute('aria-expanded', open ? 'true' : 'false');
        if (open) {
            // start on the section that holds the current page
            $$('.mega-item.open', m).forEach(function (i) { i.classList.remove('open'); });
            var cur = $('.mega-item.has-sub.is-current', m);
            if (cur && isDesktop()) { cur.classList.add('open'); }
        }
    }
    function openMegaItem(li) {
        $$('.mega-item.open').forEach(function (i) { if (i !== li) { i.classList.remove('open'); } });
        if (li) { li.classList.add('open'); }
    }
    function setSearch(open) {
        var box = $('#tnSearch'), btn = $('[data-search-toggle]');
        if (!box || !btn) { return; }
        box.classList.toggle('show', open);
        btn.setAttribute('aria-expanded', open ? 'true' : 'false');
        if (open) { var i = $('#globalSearch'); if (i) { i.focus(); i.select(); } }
        else { var r = $('#searchResults'); if (r) { r.classList.remove('show'); } }
    }

    /* ------------------------------------------------------ confirm dialogs */
    function initConfirm() {
        document.addEventListener('submit', function (e) {
            var form = e.target;
            if (!(form instanceof HTMLFormElement) || !form.dataset.confirm || form.dataset.confirmed) { return; }
            e.preventDefault();
            var danger = form.dataset.confirmType !== 'primary';
            var submitter = e.submitter || null;
            Swal.fire({
                title: form.dataset.confirm,
                text: form.dataset.confirmText || '',
                icon: danger ? 'warning' : 'question',
                showCancelButton: true,
                confirmButtonText: form.dataset.confirmBtn || 'Yes, continue',
                cancelButtonText: 'Cancel',
                confirmButtonColor: '#DC2626',
                cancelButtonColor: '#52525B',
                reverseButtons: true,
                focusCancel: true,
            }).then(function (r) {
                if (!r.isConfirmed) { return; }
                form.dataset.confirmed = '1';
                if (form.requestSubmit) { submitter ? form.requestSubmit(submitter) : form.requestSubmit(); } else { form.submit(); }
            });
        }, true);
    }

    /* Disable the submit button while a request runs (prevents double posts) */
    var lockedButton = null;
    function lockSubmit(form, submitter) {
        if (form.dataset.noLock !== undefined) { return; }
        var btn = (submitter && submitter.matches('button[type="submit"]:not([data-no-lock])')) ? submitter : form.querySelector('button[type="submit"]:not([data-no-lock])');
        if (!btn) { return; }
        unlockSubmit();
        lockedButton = btn;
        btn.dataset.html = btn.innerHTML;
        btn.disabled = true;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Please wait…';
    }
    function unlockSubmit() {
        if (lockedButton && lockedButton.isConnected && lockedButton.dataset.html !== undefined) {
            lockedButton.disabled = false;
            lockedButton.innerHTML = lockedButton.dataset.html;
        }
        lockedButton = null;
    }

    /* ======================================================================
       4. No-refresh navigation
       Links and forms inside /admin are fetched with fetch(), and only the
       changing regions (page + band, mega menu, header actions, footer) are
       swapped. History, scroll position, flash toasts and redirects all work.
       ==================================================================== */
    var adminPath = (function () {
        var m = $('meta[name="admin-base"]');
        try { return new URL(m ? m.content : '/admin', location.href).pathname.replace(/\/$/, ''); } catch (e) { return '/admin'; }
    })();
    var isAdminUrl = function (u) {
        return u.origin === location.origin && (u.pathname === adminPath || u.pathname.indexOf(adminPath + '/') === 0);
    };

    var navId = 0, navCtrl = null, busyWrite = false, histKey = 0, scrollPos = {}, renderedPath = location.pathname + location.search;

    function stripEmpty(params) {
        var out = new URLSearchParams();
        params.forEach(function (v, k) { if (typeof v === 'string' && v !== '') { out.append(k, v); } });
        return out;
    }

    function downloadBlob(res) {
        var disp = res.headers.get('content-disposition') || '';
        var m = /filename\*?=(?:UTF-8'')?"?([^";]+)"?/i.exec(disp);
        return res.blob().then(function (blob) {
            var a = document.createElement('a');
            a.href = URL.createObjectURL(blob);
            a.download = m ? decodeURIComponent(m[1]) : 'download';
            document.body.appendChild(a); a.click(); a.remove();
            setTimeout(function () { URL.revokeObjectURL(a.href); }, 4000);
        });
    }

    function visit(url, opts) {
        opts = opts || {};
        var method = (opts.method || 'GET').toUpperCase();
        var write = method !== 'GET';
        if (busyWrite) { return Promise.resolve(); }
        var target = new URL(url, location.href);
        var id = ++navId;

        if (navCtrl) { navCtrl.abort(); }
        navCtrl = new AbortController();
        if (write) { busyWrite = true; }

        var main = $('#main');
        progress.start();
        closeTransient();

        var headers = { 'X-Requested-With': 'XMLHttpRequest', 'X-PJAX': 'true', Accept: 'text/html,application/xhtml+xml' };
        var init = { method: method, headers: headers, credentials: 'same-origin', signal: navCtrl.signal, redirect: 'follow' };
        if (write) { init.body = opts.body; }

        var settle = function () {
            if (write) { busyWrite = false; }
            if (id === navId) { if (main) { main.classList.remove('is-loading'); } progress.done(); }
            unlockSubmit();
        };

        return fetch(target.href, init).then(function (res) {
            var type = res.headers.get('content-type') || '';
            var disp = res.headers.get('content-disposition') || '';

            if (/attachment/i.test(disp) || (type && !/html/i.test(type))) {
                if (/json/i.test(type)) {
                    return res.json().then(function (j) { window.toast(res.ok ? 'success' : 'error', (j && j.message) || (res.ok ? 'Done.' : 'Something went wrong.')); });
                }
                return downloadBlob(res);
            }

            return res.text().then(function (text) {
                if (id !== navId && !write) { return; }   // a newer navigation replaced this one
                var doc = new DOMParser().parseFromString(text, 'text/html');
                var swappable = doc.body && doc.body.dataset.layout === 'admin' && doc.querySelector('#main');

                if (!swappable) {
                    // login page, error page, front-end page… -> let the browser render it properly
                    if (!write || res.redirected) { location.assign(res.url || target.href); return; }
                    document.open(); document.write(text); document.close();
                    return;
                }

                var finalUrl = new URL(res.url || target.href);
                if (!res.redirected && target.hash) { finalUrl.hash = target.hash; }
                swapPage(doc, finalUrl, { push: opts.push !== false && (res.redirected || !write), scroll: opts.scroll });
            });
        }).catch(function (err) {
            if (err && err.name === 'AbortError') { return; }
            if (!write) { location.assign(target.href); return; }
            window.toast('error', 'Network problem — please check your connection and try again.');
        }).then(settle, settle);
    }

    function closeTransient() {
        $$('.dropdown-menu.show').forEach(function (m) {
            var t = m.parentElement && m.parentElement.querySelector('[data-bs-toggle="dropdown"]');
            var inst = t && bootstrap.Dropdown.getInstance(t);
            if (inst) { inst.hide(); }
        });
        setMega(false);
        setSearch(false);
        $$('.tooltip').forEach(function (t) { t.remove(); });
    }

    function disposeTooltips(scope) {
        $$('[data-bs-toggle="tooltip"]', scope).forEach(function (el) {
            var t = bootstrap.Tooltip.getInstance(el); if (t) { t.dispose(); }
        });
    }

    function swapPage(doc, url, o) {
        var main = $('#main');
        var newMain = doc.querySelector('#main');

        // remember where we were, then leave the old page
        scrollPos[histKey] = window.scrollY;
        unmountPages();
        disposeTooltips(document);
        $$('.tooltip').forEach(function (t) { t.remove(); });

        document.title = doc.title;

        // mega menu (current page highlight) + header actions (notifications / profile)
        var megaNew = doc.getElementById('megaMenu'), megaOld = $('#megaMenu');
        if (megaNew && megaOld) { megaOld.innerHTML = megaNew.innerHTML; }
        var barNew = doc.querySelector('.tn-right'), barOld = $('.tn-right');
        if (barNew && barOld) { barOld.innerHTML = barNew.innerHTML; }

        // footer
        var fNew = doc.querySelector('.app-footer'), fOld = $('.app-footer');
        if (fNew && fOld) { fOld.innerHTML = fNew.innerHTML; }

        // the page itself - swapped instantly, without entrance animations (feels like an app, not a reload)
        newMain.querySelectorAll('[data-aos]').forEach(function (n) {
            n.removeAttribute('data-aos'); n.removeAttribute('data-aos-delay'); n.removeAttribute('data-aos-duration');
        });
        var samePath = location.pathname === url.pathname;
        main.innerHTML = newMain.innerHTML;
        main.classList.remove('is-loading', 'page-swap');

        // history
        var cleanPath = url.pathname + url.search;
        if (o.push) {
            var same = cleanPath === renderedPath;
            if (same) { history.replaceState({ k: histKey }, '', url.href); }
            else { histKey += 1; history.pushState({ k: histKey }, '', url.href); }
        }
        if (o.push || o.scroll !== undefined) { renderedPath = cleanPath; }

        // scroll
        if (typeof o.scroll === 'number') { window.scrollTo(0, o.scroll); }
        else if (samePath && !url.hash) { /* tab / filter change on the same page: stay where we are */ }
        else if (url.hash && document.getElementById(decodeURIComponent(url.hash.slice(1)))) {
            document.getElementById(decodeURIComponent(url.hash.slice(1))).scrollIntoView();
        } else { window.scrollTo(0, 0); }

        // scripts a page pushed onto the stack (inline ones only; assets are already loaded)
        $$('script', doc.body).forEach(function (s) {
            if (s.src || (s.type && s.type !== 'text/javascript') || s.id === 'flash-data') { return; }
            var n = document.createElement('script'); n.textContent = s.textContent;
            document.body.appendChild(n); n.remove();
        });

        initPage();
        showFlash(readFlash(doc));
        document.dispatchEvent(new CustomEvent('admin:navigate', { detail: { url: url.href } }));
    }

    function initNavigation() {
        history.scrollRestoration = 'manual';
        history.replaceState({ k: 0 }, '', location.href);

        document.addEventListener('click', function (e) {
            if (e.defaultPrevented || e.button !== 0 || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey || !isAdminLayout()) { return; }
            var a = e.target.closest && e.target.closest('a[href]');
            if (!a) { return; }
            if (a.hasAttribute('download') || a.hasAttribute('data-no-ajax') || a.dataset.bsToggle || (a.target && a.target !== '_self')) { return; }
            var href = a.getAttribute('href');
            if (!href || href.charAt(0) === '#' || /^(mailto|tel|javascript):/i.test(href)) { return; }
            var u = new URL(a.href, location.href);
            if (!isAdminUrl(u)) { return; }
            if (u.pathname + u.search === location.pathname + location.search && u.hash) { return; }  // in-page anchor
            e.preventDefault();
            visit(u.href, { push: true });
        });

        document.addEventListener('submit', function (e) {
            if (e.defaultPrevented || !isAdminLayout()) { return; }
            var form = e.target;
            if (!(form instanceof HTMLFormElement) || form.hasAttribute('data-no-ajax') || (form.target && form.target !== '_self')) { return; }
            var submitter = e.submitter || null;
            var action = new URL((submitter && submitter.getAttribute('formaction')) || form.getAttribute('action') || location.href, location.href);
            if (!isAdminUrl(action)) { return; }
            var method = ((submitter && submitter.getAttribute('formmethod')) || form.getAttribute('method') || 'GET').toUpperCase();
            e.preventDefault();

            if (method === 'GET') {
                action.search = stripEmpty(new URLSearchParams(new FormData(form))).toString();
                visit(action.href, { push: true });
            } else {
                var fd = new FormData(form);
                if (submitter && submitter.name && !fd.has(submitter.name)) { fd.append(submitter.name, submitter.value); }
                delete form.dataset.confirmed;
                lockSubmit(form, submitter);
                visit(action.href, { method: 'POST', body: fd, push: true });
            }
        });

        window.addEventListener('popstate', function (e) {
            if (!isAdminLayout()) { return; }
            var path = location.pathname + location.search;
            if (path === renderedPath) { return; }          // only the #hash changed
            var k = e.state && typeof e.state.k === 'number' ? e.state.k : 0;
            histKey = k;
            visit(location.href, { push: false, scroll: scrollPos[k] || 0 });
        });
    }

    /* ---------------------------------------------------------- global search */
    var searchState = { timer: null, ctrl: null, index: -1 };
    function bindSearch() {
        var input = $('#globalSearch'), box = $('#searchResults');
        if (!input || !box || input.dataset.bound) { return; }
        input.dataset.bound = '1';
        var close = function () { box.classList.remove('show'); searchState.index = -1; };
        var items = function () { return $$('.search-item', box); };
        var focusItem = function (i) { items().forEach(function (el, n) { el.classList.toggle('focus', n === i); }); };

        function render(groups, q) {
            box.replaceChildren();
            if (!groups.length) {
                var d = document.createElement('div');
                d.className = 'text-center text-muted py-4 small';
                d.textContent = 'No quick matches for “' + q + '”. Press Enter for full search.';
                box.append(d);
            }
            groups.forEach(function (g) {
                var t = document.createElement('div'); t.className = 'search-group-title'; t.textContent = g.title; box.append(t);
                g.items.forEach(function (it) {
                    var a = document.createElement('a'); a.className = 'search-item'; a.href = it.url;
                    var si = document.createElement('span'); si.className = 'si'; var i = document.createElement('i'); i.className = 'bi ' + it.icon; si.append(i);
                    var w = document.createElement('div'); w.className = 'min-w-0';
                    var l = document.createElement('div'); l.className = 'text-truncate'; l.textContent = it.label;
                    var s = document.createElement('small'); s.className = 'text-truncate'; s.textContent = it.sub;
                    w.append(l, s); a.append(si, w); box.append(a);
                });
            });
            var all = document.createElement('a');
            all.className = 'search-item border-top rounded-0 mt-1 pt-2'; all.href = input.form.action + '?q=' + encodeURIComponent(q);
            all.innerHTML = '<span class="si"><i class="bi bi-search"></i></span><div>See all results</div>';
            box.append(all);
            box.classList.add('show');
        }

        input.addEventListener('input', function () {
            clearTimeout(searchState.timer);
            var q = input.value.trim();
            if (q.length < 2) { return close(); }
            searchState.timer = setTimeout(function () {
                if (searchState.ctrl) { searchState.ctrl.abort(); }
                searchState.ctrl = new AbortController();
                fetch(input.dataset.suggest + '?q=' + encodeURIComponent(q), { headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' }, signal: searchState.ctrl.signal })
                    .then(function (r) { return r.ok ? r.json() : null; })
                    .then(function (j) { if (j) { render(j.groups, q); } })
                    .catch(function () { /* aborted */ });
            }, 250);
        });
        input.addEventListener('keydown', function (e) {
            var list = items();
            if (e.key === 'ArrowDown' && list.length) { e.preventDefault(); searchState.index = (searchState.index + 1) % list.length; focusItem(searchState.index); }
            else if (e.key === 'ArrowUp' && list.length) { e.preventDefault(); searchState.index = (searchState.index - 1 + list.length) % list.length; focusItem(searchState.index); }
            else if (e.key === 'Enter' && searchState.index > -1) { e.preventDefault(); list[searchState.index].click(); }
            else if (e.key === 'Escape') { close(); input.blur(); }
        });
    }

    /* ======================================================================
       7. Table kit - client-side search, sort and pagination (no plugin)
       <table data-datatable="client" data-page-length="10" data-order-col="3" data-order-dir="desc">
       data-datatable="server" => rows are paginated by Laravel, nothing to do.
       ==================================================================== */
    function cellValue(td) {
        if (!td) { return ''; }
        if (td.dataset.order !== undefined) { return Number(td.dataset.order); }
        var t = td.textContent.trim().toLowerCase();
        var n = parseFloat(t.replace(/[, ]/g, ''));
        return (!isNaN(n) && /^[-+]?[\d.,\s]+%?$/.test(t)) ? n : t;
    }
    function buildTable(table) {
        var tbody = table.tBodies[0];
        if (!tbody) { return; }
        var rows = Array.prototype.slice.call(tbody.rows);
        var heads = $$('thead th', table);
        var state = { q: '', col: -1, dir: 'asc', page: 1, size: Number(table.dataset.pageLength || 10) };
        if (table.dataset.orderCol !== undefined) { state.col = Number(table.dataset.orderCol); state.dir = table.dataset.orderDir || 'asc'; }

        var wrap = table.closest('.table-responsive') || table;
        var top = document.createElement('div'); top.className = 'tk-top';
        top.innerHTML = '<label>Display <select class="form-select form-select-sm" aria-label="Records per page">' +
            [5, 10, 25, 50, 100].concat([5, 10, 25, 50, 100].indexOf(state.size) < 0 ? [state.size] : []).sort(function (x, y) { return x - y; }).map(function (n) { return '<option value="' + n + '"' + (n === state.size ? ' selected' : '') + '>' + n + '</option>'; }).join('') +
            '</select> Records Per Page</label><label>Search: <input type="search" class="form-control form-control-sm" aria-label="Search table"></label>';
        var bottom = document.createElement('div'); bottom.className = 'tk-bottom';
        bottom.innerHTML = '<div class="tk-info"></div><ul class="pagination pagination-sm mb-0"></ul>';
        wrap.before(top); wrap.after(bottom);

        var empty = document.createElement('tr'); empty.className = 'tk-empty';
        empty.innerHTML = '<td colspan="' + heads.length + '">No matching records found</td>';

        heads.forEach(function (th, i) {
            if (th.classList.contains('no-sort')) { return; }
            th.classList.add('tk-sort'); th.tabIndex = 0;
            var act = function () {
                state.dir = (state.col === i && state.dir === 'asc') ? 'desc' : 'asc'; state.col = i; state.page = 1; draw();
            };
            th.addEventListener('click', act);
            th.addEventListener('keydown', function (e) { if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); act(); } });
        });
        top.querySelector('select').addEventListener('change', function (e) { state.size = Number(e.target.value); state.page = 1; draw(); });
        top.querySelector('input').addEventListener('input', function (e) { state.q = e.target.value.trim().toLowerCase(); state.page = 1; draw(); });

        function draw() {
            var list = rows.filter(function (r) { return !state.q || r.textContent.toLowerCase().indexOf(state.q) > -1; });
            if (state.col > -1) {
                list.sort(function (a, b) {
                    var x = cellValue(a.cells[state.col]), y = cellValue(b.cells[state.col]);
                    var c = (typeof x === 'number' && typeof y === 'number') ? x - y : String(x).localeCompare(String(y), undefined, { numeric: true });
                    return state.dir === 'asc' ? c : -c;
                });
            }
            heads.forEach(function (th, i) { th.setAttribute('aria-sort', i === state.col ? (state.dir === 'asc' ? 'ascending' : 'descending') : 'none'); });

            var pages = Math.max(1, Math.ceil(list.length / state.size));
            state.page = Math.min(state.page, pages);
            var start = (state.page - 1) * state.size;
            var slice = list.slice(start, start + state.size);

            while (tbody.firstChild) { tbody.removeChild(tbody.firstChild); }
            if (slice.length) { slice.forEach(function (r) { tbody.appendChild(r); }); } else { tbody.appendChild(empty); }

            bottom.querySelector('.tk-info').textContent = list.length
                ? 'Showing ' + (start + 1) + ' to ' + (start + slice.length) + ' of ' + list.length + ' entries' + (list.length !== rows.length ? ' (filtered from ' + rows.length + ' total entries)' : '')
                : 'Showing 0 of ' + rows.length;

            var ul = bottom.querySelector('.pagination'); ul.innerHTML = '';
            var add = function (label, p, disabled, active) {
                var li = document.createElement('li'); li.className = 'page-item' + (disabled ? ' disabled' : '') + (active ? ' active' : '');
                var a = document.createElement('a'); a.className = 'page-link'; a.href = '#'; a.innerHTML = label;
                a.addEventListener('click', function (e) { e.preventDefault(); if (!disabled && !active) { state.page = p; draw(); } });
                li.appendChild(a); ul.appendChild(li);
            };
            if (list.length) {
                add('Previous', state.page - 1, state.page === 1);
                var from = Math.max(1, state.page - 2), to = Math.min(pages, from + 4); from = Math.max(1, to - 4);
                for (var p = from; p <= to; p++) { add(String(p), p, false, p === state.page); }
                add('Next', state.page + 1, state.page === pages);
            }
            initTooltips(tbody);
        }
        draw();
    }
    function initTables(scope) {
        $$('table[data-datatable]', scope).forEach(function (t) {
            if (t.dataset.tkInit) { return; }
            t.dataset.tkInit = '1';
            if (t.dataset.datatable !== 'server') { buildTable(t); }
        });
    }

    /* ------------------------------------------------------- small helpers */
    function initTooltips(scope) {
        $$('[data-bs-toggle="tooltip"]', scope).forEach(function (el) {
            if (!bootstrap.Tooltip.getInstance(el)) { new bootstrap.Tooltip(el); }
        });
    }
    function syncCheckGroup(g) {
        var masters = $$('[data-check-all="' + g + '"]');
        var items = $$('[data-check-item="' + g + '"]');
        var on = items.filter(function (i) { return i.checked; }).length;
        masters.forEach(function (m) { m.checked = on === items.length && items.length > 0; m.indeterminate = on > 0 && on < items.length; });
        document.dispatchEvent(new CustomEvent('checkchange', { detail: { group: g, count: on } }));
    }
    function syncAllCheckGroups() {
        var seen = {};
        $$('[data-check-all]').forEach(function (m) { if (!seen[m.dataset.checkAll]) { seen[m.dataset.checkAll] = 1; syncCheckGroup(m.dataset.checkAll); } });
    }
    function syncCounters() {
        $$('[data-counter]').forEach(function (el) {
            var out = $(el.dataset.counter), max = el.getAttribute('maxlength');
            if (out) { out.textContent = el.value.length + (max ? ' / ' + max : ''); }
        });
    }
    function syncMenuForm() {
        var head = $('#sw_is_heading');
        if (!head) { return; }
        $$('#f_route_name,#f_url,#f_permission,#f_parent_id,#f_target').forEach(function (el) { el.disabled = head.checked; });
    }
    function syncEverythingMaster() {
        var master = $('#checkEverything');
        if (!master) { return; }
        var all = $$('input[name="permissions[]"]'), on = all.filter(function (i) { return i.checked; }).length;
        master.checked = on === all.length && all.length > 0; master.indeterminate = on > 0 && on < all.length;
    }

    function initDelegatedHelpers() {
        // theme / sidebar / fullscreen buttons survive page swaps because they are delegated
        document.addEventListener('click', function (e) {
            var t = e.target.closest ? e.target : e.target.parentElement;
            if (!t || !t.closest) { return; }

            var theme = t.closest('.js-theme-toggle');
            if (theme) { var next = root.getAttribute('data-bs-theme') === 'dark' ? 'light' : 'dark'; store.set('admin-theme', next); applyTheme(next); return; }

            // mega menu
            var mt = t.closest('[data-mega-toggle]');
            if (mt) { setMega(!$('#megaMenu').classList.contains('show')); return; }
            var mi = t.closest('.mega-item.has-sub > .mega-link');
            if (mi) {
                var li = mi.parentElement;
                if (isDesktop()) { openMegaItem(li); } else { var was = li.classList.contains('open'); openMegaItem(null); if (!was) { li.classList.add('open'); } }
                return;
            }
            if (t.closest('#megaMenu a')) { setMega(false); }

            // search popover
            var st = t.closest('[data-search-toggle]');
            if (st) { setSearch(!$('#tnSearch').classList.contains('show')); return; }

            var fs = t.closest('.js-fullscreen');
            if (fs) { if (!document.fullscreenElement) { root.requestFullscreen && root.requestFullscreen(); } else { document.exitFullscreen && document.exitFullscreen(); } return; }

            var pw = t.closest('[data-toggle-password]');
            if (pw) {
                var inp = $(pw.dataset.togglePassword); if (!inp) { return; }
                inp.type = inp.type === 'password' ? 'text' : 'password';
                var ic = pw.querySelector('i'); if (ic) { ic.className = 'bi ' + (inp.type === 'password' ? 'bi-eye' : 'bi-eye-slash'); }
                return;
            }

            // dashboard-style year switcher etc. is handled by page modules; bulk delete lives here
            if (t.closest('#bulkDelete')) { confirmBulk('Delete selected enquiries?', $('#bulkCount').textContent + ' enquiries will be permanently deleted.', 'delete'); }
        });

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') { setMega(false); setSearch(false); }
            if (e.key === '/' && !/INPUT|TEXTAREA|SELECT/.test(document.activeElement.tagName) && !document.activeElement.isContentEditable) {
                if ($('#tnSearch')) { e.preventDefault(); setSearch(true); }
            }
        });
        document.addEventListener('click', function (e) {
            if (!e.target.closest('.tn-menu')) { setMega(false); }
            if (!e.target.closest('#tnSearch') && !e.target.closest('[data-search-toggle]')) { setSearch(false); }
            else if (!e.target.closest('.search-box')) { var sr = $('#searchResults'); if (sr) { sr.classList.remove('show'); } }
        });
        // hover opens the section panel on desktop (click works everywhere, incl. touch)
        document.addEventListener('mouseover', function (e) {
            if (!canHover() || !e.target.closest) { return; }
            var item = e.target.closest('#megaMenu .mega-l1 > .mega-item');
            if (item) { if (item.classList.contains('has-sub')) { openMegaItem(item); } else { openMegaItem(null); } }
        });
        document.addEventListener('fullscreenchange', function () {
            var i = $('.js-fullscreen i'); if (i) { i.className = 'bi ' + (document.fullscreenElement ? 'bi-fullscreen-exit' : 'bi-arrows-fullscreen'); }
        });
        window.addEventListener('resize', function () { setMega(false); });

        document.addEventListener('change', function (e) {
            var el = e.target;
            if (!el || !el.matches) { return; }

            // check-all groups (permission matrix, bulk selection)
            if (el.matches('[data-check-all]')) {
                var g = el.dataset.checkAll;
                $$('[data-check-item="' + g + '"]').forEach(function (i) { if (!i.disabled) { i.checked = el.checked; } });
                syncCheckGroup(g);
            } else if (el.matches('[data-check-item]')) { syncCheckGroup(el.dataset.checkItem); }

            // "select every permission" master on the role form
            if (el.id === 'checkEverything') {
                $$('input[name="permissions[]"]').forEach(function (i) { i.checked = el.checked; });
                $$('[data-check-all^="perm-"]').forEach(function (m) { m.checked = el.checked; m.indeterminate = false; });
            }

            // menu form: heading toggle
            if (el.id === 'sw_is_heading') { syncMenuForm(); }

            // bulk "set status"
            if (el.id === 'bulkStatusSelect' && el.value) {
                var v = el.value, label = el.options[el.selectedIndex].text;
                el.value = '';
                confirmBulk('Update status?', 'Set ' + $('#bulkCount').textContent + ' enquiries to "' + label + '"?', 'status', v);
            }

            // image preview
            if (el.matches('input[type="file"][data-preview]')) {
                var file = el.files && el.files[0], target = $(el.dataset.preview);
                if (!file || !target) { return; }
                if (file.size > 2 * 1024 * 1024) { window.toast('error', 'Image must be 2 MB or smaller.'); el.value = ''; return; }
                target.src = URL.createObjectURL(file);
                target.classList.remove('d-none');
                var emp = el.dataset.previewEmpty && $(el.dataset.previewEmpty); if (emp) { emp.classList.add('d-none'); }
            }

            // ajax switches (enable / disable)
            if (el.matches('input[data-toggle-url]')) {
                el.disabled = true;
                fetch(el.dataset.toggleUrl, { method: 'PATCH', headers: { 'X-CSRF-TOKEN': csrf(), Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' } })
                    .then(function (r) { if (!r.ok) { throw new Error(); } return r.json(); })
                    .then(function (d) { var n = el.closest('.menu-node'); if (n) { n.classList.toggle('inactive', !d.active); } window.toast('success', d.message); })
                    .catch(function () { el.checked = !el.checked; window.toast('error', 'Could not update. Please try again.'); })
                    .then(function () { el.disabled = false; });
            }
        });

        document.addEventListener('checkchange', function (e) {
            if (e.detail.group === 'rows') {
                var bar = $('#bulkBar'), count = $('#bulkCount');
                if (count) { count.textContent = e.detail.count; }
                if (bar) { bar.classList.toggle('d-none', e.detail.count === 0); bar.classList.toggle('d-flex', e.detail.count > 0); }
            }
            syncEverythingMaster();
        });

        document.addEventListener('input', function (e) {
            var el = e.target;
            if (!el || !el.matches) { return; }
            if (el.matches('[data-counter]')) { syncCounters(); }
            // configuration form: build the KEY from the name until the user edits the key by hand
            if (el.matches('[data-key-from]')) { el.dataset.touched = '1'; }
            var keyField = el.id && $('[data-key-from="#' + el.id + '"]');
            if (keyField && !keyField.dataset.touched) {
                keyField.value = el.value.trim().toUpperCase().replace(/[^A-Z0-9]+/g, '_').replace(/^_+|_+$/g, '');
            }
            if (el.id === 'f_icon') {
                var prev = $('#iconPreview');
                if (prev) { prev.className = 'bi ' + (el.value.trim().replace(/[^a-z0-9\- ]/gi, '') || 'bi-emoji-smile'); }
            }
        });

        // bootstrap client-side validation look
        document.addEventListener('submit', function (e) {
            var f = e.target;
            if (f instanceof HTMLFormElement && f.classList.contains('needs-validation')) {
                if (!f.checkValidity()) { e.preventDefault(); e.stopPropagation(); }
                f.classList.add('was-validated');
            }
        });

        // restore locked buttons when the browser brings the page back from bfcache
        window.addEventListener('pageshow', function (e) {
            if (e.persisted) { $$('button[data-html]').forEach(function (b) { b.disabled = false; b.innerHTML = b.dataset.html; }); }
        });
    }

    function confirmBulk(title, text, action, status) {
        var form = $('#bulkForm');
        if (!form) { return; }
        Swal.fire({ title: title, text: text, icon: 'warning', showCancelButton: true, confirmButtonColor: '#DC2626', cancelButtonColor: '#52525B', reverseButtons: true, confirmButtonText: 'Yes, continue' })
            .then(function (r) {
                if (!r.isConfirmed) { return; }
                $('#bulkAction').value = action;
                $('#bulkStatus').value = status || '';
                form.requestSubmit();       // goes through the AJAX submit handler (no page refresh)
            });
    }

    /* ======================================================================
       9. Page modules (js/pages/*.js) - loaded on demand
       Each registers itself:  Admin.register('name', { mount(), unmount() })
       ==================================================================== */
    var pages = {};
    function mountPages() {
        var wants = [];
        if ($('#monthlyChart')) { wants.push(['dashboard', ['lib/chart.umd.min.js', 'js/pages/dashboard.js']]); }
        if ($('[data-sortable]')) { wants.push(['menus', ['lib/Sortable.min.js', 'js/pages/menus.js']]); }
        if ($('[data-banner-form]')) { wants.push(['banner', ['lib/jquery.min.js', 'lib/dropify/js/dropify.min.js', 'js/pages/banner.js']]); }
        if ($('[data-blog-form]')) { wants.push(['blog', ['lib/jquery.min.js', 'lib/dropify/js/dropify.min.js', 'lib/ckeditor/ckeditor.js', 'js/pages/blog.js']]); }
        if ($('[data-seo-form]')) { wants.push(['seo', ['lib/codemirror/codemirror.bundle.min.js', 'js/pages/seo.js']]); }
        if ($('[data-aeo-form]')) { wants.push(['aeo', ['lib/ckeditor/ckeditor.js', 'js/pages/aeo.js']]); }
        if ($('[data-geo-form]')) { wants.push(['geo', ['js/pages/geo.js']]); }
        if ($('[data-aio-form]')) { wants.push(['aio', ['js/pages/aio.js']]); }
        if ($('[data-llmo-form]')) { wants.push(['llmo', ['lib/codemirror/codemirror.bundle.min.js', 'js/pages/llmo.js']]); }
        if ($('[data-sxo-form]')) { wants.push(['sxo', ['js/pages/sxo.js']]); }
        if ($('[data-redirect-form]')) { wants.push(['redirect', ['js/pages/redirect.js']]); }
        if ($('[data-schema-form]')) { wants.push(['schema', ['js/pages/schema.js']]); }
        wants.forEach(function (w) {
            w[1].reduce(function (p, f) { return p.then(function () { return loadScript(ASSET_BASE + f); }); }, Promise.resolve())
                .then(function () { if (pages[w[0]]) { pages[w[0]].mount(); } })
                .catch(function () { window.toast('error', 'Could not load part of this page. Please refresh.'); });
        });
    }
    function unmountPages() {
        Object.keys(pages).forEach(function (k) { if (pages[k].unmount) { pages[k].unmount(); } });
    }

    /* ======================================================================
       5. Page lifecycle - runs on first load and after every swap
       ==================================================================== */
    var pending = [];
    function initPage() {
        initTooltips(document);
        initTables($('#main'));
        syncAllCheckGroups();
        syncCounters();
        syncMenuForm();
        syncEverythingMaster();
        bindSearch();
        mountPages();
        if (window.AOS) { AOS.refreshHard(); }
    }

    window.Admin = {
        visit: function (url) { return visit(url, { push: true }); },
        toast: window.toast,
        register: function (name, mod) { pages[name] = mod; },
        /** run once for the page being shown (inline page scripts use this instead of DOMContentLoaded) */
        page: function (fn) { if (booted) { try { fn(); } catch (err) { console.error(err); } } else { pending.push(fn); } },
        asset: function (p) { return ASSET_BASE + p; },
    };

    /* ================================================================ boot */
    var booted = false;
    function boot() {
        applyTheme(root.getAttribute('data-bs-theme') || 'light');
        initConfirm();
        initDelegatedHelpers();
        if (isAdminLayout()) { initNavigation(); }
        if (window.AOS) { AOS.init({ duration: 650, easing: 'ease-out-cubic', once: true, offset: 30, disable: function () { return reduceMotion; } }); }
        initPage();
        booted = true;
        pending.splice(0).forEach(function (fn) { try { fn(); } catch (err) { console.error(err); } });
        showFlash(readFlash());
    }
    if (document.readyState === 'loading') { document.addEventListener('DOMContentLoaded', boot); } else { boot(); }
})();
