/**
 * Redirect Management form module (classic script). Loaded on demand by admin.js whenever a form[data-redirect-form] is on the page.
 *  - match-type aware help and placeholders
 *  - "Check redirect": asks the server to validate the unsaved form (unsafe URLs, loops, chains) and to test a URL
 * Without JavaScript the form still posts normally and the server applies the same checks.
 */
(function () {
    'use strict';

    var form = null, cleanups = [];

    function on(el, ev, fn, o) { el.addEventListener(ev, fn, o); cleanups.push(function () { el.removeEventListener(ev, fn, o); }); }
    function $(s) { return form.querySelector(s); }
    function esc(s) { var d = document.createElement('div'); d.textContent = s == null ? '' : String(s); return d.innerHTML; }

    var HELP = {
        exact: ['/old-about', 'The exact path of the old page. A trailing slash and the query string are ignored.'],
        wildcard: ['/old-blog/*', 'Use * for “anything”. In the destination, $1, $2… insert what each * matched, e.g. /old-blog/* → /blog/$1.'],
        regex: ['/old/(\\d+)-(.*)', 'A regular expression matched against the whole path (anchored for you). Use (…) groups and $1, $2… in the destination. Keep it simple.']
    };

    function applyMatch() {
        var m = $('[data-match]').value, h = HELP[m] || HELP.exact;
        $('[data-source]').placeholder = h[0];
        $('[data-source-help]').textContent = h[1];
    }

    function list(items, cls, icon) {
        return items.map(function (t) { return '<li class="' + cls + '"><i class="bi ' + icon + '"></i>' + esc(t) + '</li>'; }).join('');
    }

    function check() {
        var box = $('[data-result]'), url = form.dataset.checkUrl;
        var fd = new FormData(form); fd.delete('_method');
        var token = (document.querySelector('meta[name="csrf-token"]') || {}).content || (form.querySelector('[name="_token"]') || {}).value || '';
        box.innerHTML = '<span class="text-muted small">Checking…</span>';
        fetch(url, { method: 'POST', body: fd, credentials: 'same-origin', headers: { 'X-CSRF-TOKEN': token, 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' } })
            .then(function (r) { return r.json().then(function (j) { return { status: r.status, body: j }; }); })
            .then(function (res) {
                if (!form) { return; }
                if (res.status === 422 && res.body.errors) {
                    var msgs = [];
                    Object.keys(res.body.errors).forEach(function (k) { msgs = msgs.concat(res.body.errors[k]); });
                    box.innerHTML = '<ul>' + list(msgs, 'err', 'bi-x-circle-fill') + '</ul>';
                    return;
                }
                if (res.status !== 200) { throw new Error('HTTP ' + res.status); }
                var d = res.body, html = '<li class="ok"><i class="bi bi-check-circle-fill"></i>No loop, chain or unsafe URL found.</li>' + list(d.warnings || [], 'warn', 'bi-exclamation-triangle-fill');
                var t = d.test, extra = '';
                if (t) {
                    extra = '<div class="rd-test">' + (t.matched
                        ? (t.target ? '<strong>Match.</strong> ' + esc(t.path) + ' → <strong>' + esc(t.target) + '</strong>' : '<strong>Matches, but the result is not allowed</strong> (unsafe or unapproved destination).')
                        : '<strong>No match.</strong> ' + esc(t.path) + ' would not be redirected by this rule.') + '</div>';
                }
                box.innerHTML = '<ul>' + html + '</ul>' + extra;
            })
            .catch(function () { if (form) { box.innerHTML = '<ul>' + list(['Could not check right now. Try again.'], 'err', 'bi-x-circle-fill') + '</ul>'; } });
    }

    function mount() {
        unmount();
        form = document.querySelector('form[data-redirect-form]');
        if (!form) { return; }
        applyMatch();
        on($('[data-match]'), 'change', applyMatch);
        on($('[data-check]'), 'click', check);
        on($('#rd_test'), 'keydown', function (e) { if (e.key === 'Enter') { e.preventDefault(); check(); } });
    }
    function unmount() {
        cleanups.forEach(function (fn) { try { fn(); } catch (e) {} }); cleanups = [];
        form = null;
    }

    window.Admin.register('redirect', { mount: mount, unmount: unmount });
})();
