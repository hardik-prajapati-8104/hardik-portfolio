/**
 * Schema Markup form module (classic script). Loaded on demand by admin.js whenever a form[data-schema-form] is on the page.
 *  - repeaters (sameAs, breadcrumbs, FAQ, steps, additional properties)
 *  - type-aware UI: purpose hint, site-wide only for allowed types, type-specific panels
 *  - custom JSON-LD syntax check + formatter
 *  - live preview / validation from the server (works on unsaved forms)
 * Without JavaScript the form still posts normally.
 */
(function () {
    'use strict';

    var form = null, cleanups = [], timer = null;

    function on(el, ev, fn, o) { el.addEventListener(ev, fn, o); cleanups.push(function () { el.removeEventListener(ev, fn, o); }); }
    function $(s, r) { return (r || form).querySelector(s); }
    function $$(s, r) { return Array.prototype.slice.call((r || form).querySelectorAll(s)); }
    function esc(s) { var d = document.createElement('div'); d.textContent = s; return d.innerHTML; }

    /* ------------------------------------------------------------ repeaters */
    function refreshEmpty() {
        $$('[data-empty-for]').forEach(function (m) {
            var list = $('[data-repeater="' + m.dataset.emptyFor + '"]');
            m.classList.toggle('show', !!list && !list.querySelector('[data-row]'));
        });
    }
    function mountRepeaters() {
        $$('[data-repeater]').forEach(function (list) {
            var name = list.dataset.repeater, tpl = $('template[data-template="' + name + '"]'), btn = $('[data-repeater-add="' + name + '"]');
            var next = 0;
            $$('[name]', list).forEach(function (el) { var m = el.name.match(/\[(\d+)\]/); if (m) { next = Math.max(next, +m[1] + 1); } });
            if (!tpl || !btn) { return; }
            on(btn, 'click', function () {
                var w = document.createElement('div');
                w.innerHTML = tpl.innerHTML.replace(/__INDEX__/g, String(next++)).trim();
                var row = w.firstElementChild; list.appendChild(row);
                var f = row.querySelector('input,textarea,select'); if (f) { f.focus(); }
                refreshEmpty(); schedule();
            });
            on(list, 'click', function (e) {
                var rm = e.target.closest('[data-row-remove]');
                if (rm) { rm.closest('[data-row]').remove(); refreshEmpty(); schedule(); }
            });
        });
        refreshEmpty();
    }

    /* ------------------------------------------------------------ type-aware UI */
    function applyType() {
        var sel = $('[data-schema-type]'); if (!sel) { return; }
        var opt = sel.options[sel.selectedIndex], type = sel.value;
        var hint = $('[data-type-hint]'); if (hint) { hint.textContent = opt ? 'Purpose: ' + opt.dataset.purpose + '.' : ''; }

        var siteOk = opt && opt.dataset.site === '1';
        var siteRadio = $('input[name="placement"][value="site"]'), pageRadio = $('input[name="placement"][value="page"]');
        if (siteRadio) {
            siteRadio.disabled = !siteOk;
            siteRadio.closest('.form-check').classList.toggle('disabled', !siteOk);
            if (!siteOk && siteRadio.checked && pageRadio) { pageRadio.checked = true; }
        }
        var site = siteRadio && siteRadio.checked;
        var box = $('[data-path-box]'); if (box) { box.style.display = site ? 'none' : ''; }

        var any = false;
        $$('[data-type-panel]').forEach(function (p) { var show = p.dataset.typePanel === type; p.classList.toggle('show', show); any = any || show; });
        var none = $('[data-type-panel-none]'); if (none) { none.classList.toggle('show', !any); var n = $('[data-type-name]', none); if (n) { n.textContent = type; } }
    }

    /* ------------------------------------------------------------ custom JSON */
    function checkJson() {
        var ta = $('[data-custom-json]'), st = $('[data-json-state]'); if (!ta || !st) { return true; }
        var v = ta.value.trim();
        if (!v) { st.textContent = ''; return true; }
        v = v.replace(/^\s*<script[^>]*>|<\/script>\s*$/gi, '');
        try { JSON.parse(v); st.textContent = 'Valid JSON'; st.className = 'text-success'; return true; }
        catch (e) { st.textContent = 'Invalid JSON'; st.className = 'text-danger'; return false; }
    }
    function mountJson() {
        var ta = $('[data-custom-json]'), fm = $('[data-json-format]');
        if (!ta) { return; }
        on(ta, 'input', function () { checkJson(); schedule(); });
        if (fm) {
            on(fm, 'click', function () {
                try { ta.value = JSON.stringify(JSON.parse(ta.value.replace(/^\s*<script[^>]*>|<\/script>\s*$/gi, '')), null, 2); } catch (e) { /* leave as is */ }
                checkJson(); schedule();
            });
        }
        checkJson();
    }

    /* ------------------------------------------------------------ preview / validation */
    function list(items, cls, icon) {
        return items.map(function (m) { return '<li class="' + cls + '"><i class="bi ' + icon + '"></i> ' + esc(m) + '</li>'; }).join('');
    }
    function render(d) {
        var pre = $('[data-json-preview]'); if (pre) { pre.textContent = d.json; }
        var map = { valid: 'badge-soft-success', warnings: 'badge-soft-warning', invalid: 'badge-soft-danger' };
        [$('[data-result-badge]'), $('[data-side-badge]')].forEach(function (b) {
            if (b) { b.textContent = d.label; b.className = 'badge ' + (map[d.status] || 'badge-soft-secondary') + (b.hasAttribute('data-result-badge') ? ' ms-auto' : ''); }
        });
        var html = list(d.errors, 'err', 'bi-x-circle-fill') + list(d.warnings, 'warn', 'bi-exclamation-triangle-fill');
        var side = $('[data-side-messages]');
        if (side) {
            side.innerHTML = (html || '<li class="ok"><i class="bi bi-check-circle-fill"></i> No problems found.</li>').replace(/class="err"/g, 'class="todo err"').replace(/class="warn"/g, 'class="todo"');
        }
        var box = $('[data-result-messages]');
        if (box) {
            var all = list(d.errors, 'err', 'bi-x-circle-fill') + list(d.warnings, 'warn', 'bi-exclamation-triangle-fill') + list(d.notes, 'note', 'bi-info-circle-fill');
            box.innerHTML = '<ul>' + (all || '<li class="ok"><i class="bi bi-check-circle-fill"></i> No problems found.</li>') + '</ul>';
        }
    }
    function validate() {
        var url = form.dataset.previewUrl; if (!url) { return; }
        var fd = new FormData(form); fd.delete('_method');
        var token = (document.querySelector('meta[name="csrf-token"]') || {}).content || (form.querySelector('[name="_token"]') || {}).value || '';
        return fetch(url, { method: 'POST', body: fd, credentials: 'same-origin', headers: { 'X-CSRF-TOKEN': token, 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' } })
            .then(function (r) { if (!r.ok) { throw new Error('HTTP ' + r.status); } return r.json(); })
            .then(function (d) { if (form) { render(d); } })
            .catch(function () {
                var box = $('[data-result-messages]');
                if (box) { box.innerHTML = '<ul><li class="err"><i class="bi bi-x-circle-fill"></i> Could not validate right now. Check your connection and try again.</li></ul>'; }
            });
    }
    function previewTabActive() { var p = $('#sch-tab-preview'); return !!p && p.classList.contains('active'); }
    function schedule() { clearTimeout(timer); if (previewTabActive()) { timer = setTimeout(validate, 500); } }

    function mountPreview() {
        var tab = $('[data-preview-tab]'), btn = $('[data-validate]'), copy = $('[data-copy]');
        if (tab) { on(tab, 'shown.bs.tab', validate); }
        if (btn) { on(btn, 'click', validate); }
        if (copy) {
            on(copy, 'click', function () {
                var t = ($('[data-json-preview]') || {}).textContent || '';
                if (navigator.clipboard) { navigator.clipboard.writeText('<script type="application/ld+json">\n' + t + '\n</script>').then(function () { copy.textContent = 'Copied'; setTimeout(function () { copy.innerHTML = '<i class="bi bi-clipboard me-1"></i> Copy JSON-LD'; }, 1500); }); }
            });
        }
    }

    function openErrorTab() {
        var bad = $('.is-invalid, .invalid-feedback.d-block, .text-danger.small'); if (!bad) { return; }
        var pane = bad.closest('.tab-pane'); if (!pane) { return; }
        var btn = $('[data-bs-target="#' + pane.id + '"]');
        if (btn && window.bootstrap && window.bootstrap.Tab) { window.bootstrap.Tab.getOrCreateInstance(btn).show(); }
    }

    function mount() {
        unmount();
        form = document.querySelector('form[data-schema-form]');
        if (!form) { return; }
        mountRepeaters(); mountJson(); mountPreview(); applyType();
        on(form, 'change', function (e) { if (e.target.matches('[data-schema-type], input[name="placement"]')) { applyType(); } schedule(); });
        on(form, 'input', function () { schedule(); });
        openErrorTab();
    }
    function unmount() {
        clearTimeout(timer);
        cleanups.forEach(function (fn) { try { fn(); } catch (e) {} }); cleanups = [];
        form = null;
    }

    window.Admin.register('schema', { mount: mount, unmount: unmount });
})();
