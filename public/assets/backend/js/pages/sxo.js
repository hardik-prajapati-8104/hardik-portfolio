/**
 * SXO Management form module (classic script). Loaded on demand by admin.js whenever a
 * form[data-sxo-form] is on the page.
 *  - repeaters (internal links, related links, image alt text)
 *  - page-path -> page-name autofill from the known-pages list
 *  - Flesch reading-ease calculator (fills score + readability select)
 *  - live checklist, first-tab-with-errors opener
 * Without JavaScript the form still posts normally.
 */
(function () {
    'use strict';

    var form = null, cleanups = [];

    function on(el, ev, fn, o) { el.addEventListener(ev, fn, o); cleanups.push(function () { el.removeEventListener(ev, fn, o); }); }
    function $(s, r) { return (r || form).querySelector(s); }
    function $$(s, r) { return Array.prototype.slice.call((r || form).querySelectorAll(s)); }
    function val(s) { var e = $(s); return e ? e.value.trim() : ''; }
    function num(s) { var v = val(s); return v === '' || isNaN(+v) ? null : +v; }
    function checked(name) { var e = $('input[type="checkbox"][name="' + name + '"]'); return !!(e && e.checked); }
    function rows(list) {
        return $$('[data-repeater="' + list + '"] [data-row]').map(function (r) {
            return $$('input,textarea,select', r).map(function (f) { return f.value.trim(); });
        }).filter(function (cells) { return cells.some(Boolean); });
    }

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
                refreshEmpty(); update();
            });
            on(list, 'click', function (e) {
                var rm = e.target.closest('[data-row-remove]');
                if (rm) { rm.closest('[data-row]').remove(); refreshEmpty(); update(); }
            });
        });
        refreshEmpty();
    }

    /* ------------------------------------------------------- page-path autofill */
    function mountPath() {
        var path = $('[data-page-path]'), name = $('[name="page_name"]');
        if (!path || !name) { return; }
        on(path, 'change', function () {
            if (name.value.trim()) { return; }
            var opt = $$('#sxo-known-pages option').filter(function (o) { return o.value === path.value.trim(); })[0];
            if (opt && opt.textContent) { name.value = opt.textContent.trim(); update(); }
        });
    }

    /* ------------------------------------------------------- Flesch calculator */
    function syllables(w) {
        w = w.toLowerCase().replace(/[^a-z]/g, '');
        if (!w) { return 0; }
        if (w.length <= 3) { return 1; }
        w = w.replace(/(?:[^laeiouy]es|ed|[^laeiouy]e)$/, '').replace(/^y/, '');
        var m = w.match(/[aeiouy]{1,2}/g);
        return Math.max(1, m ? m.length : 1);
    }
    function flesch(text) {
        var sentences = (text.match(/[^.!?]+[.!?]+|[^.!?]+$/g) || []).filter(function (s) { return /\w/.test(s); }).length;
        var ws = text.split(/\s+/).filter(function (w) { return /[a-z]/i.test(w); });
        if (!sentences || ws.length < 5) { return null; }
        var syl = ws.reduce(function (a, w) { return a + syllables(w); }, 0);
        var score = 206.835 - 1.015 * (ws.length / sentences) - 84.6 * (syl / ws.length);
        return Math.max(0, Math.min(100, Math.round(score)));
    }
    function band(score) { return score >= 70 ? 'easy' : (score >= 50 ? 'moderate' : 'difficult'); }
    function mountCalc() {
        var run = $('[data-calc-run]'), box = $('[data-calc-text]'), out = $('[data-calc-result]');
        if (!run || !box) { return; }
        on(run, 'click', function () {
            var s = flesch(box.value);
            if (s === null) { out.textContent = 'Paste at least a couple of sentences of English text.'; return; }
            $('[name="content_readability_score"]').value = s;
            var sel = $('[name="page_readability"]');
            if (sel && $$('option', sel).some(function (o) { return o.value === band(s); })) { sel.value = band(s); }
            out.textContent = 'Flesch reading ease: ' + s + ' (filled in).';
            update();
        });
    }

    /* --------------------------------------------------------------- checklist */
    function update() {
        if (!form) { return; }
        var pes = num('[name="page_experience_score"]'), speed = num('[name="target_page_speed"]'), read = num('[name="content_readability_score"]');
        var items = [
            [pes !== null && pes >= 90, 'Page experience score 90+'],
            [speed !== null && speed <= 2.5, 'Target page speed 2.5 s or less'],
            [!!val('[name="cwv_target"]'), 'Core Web Vitals target set'],
            [val('[name="mobile_status"]') === 'optimized', 'Mobile optimized'],
            [val('[name="desktop_status"]') === 'optimized', 'Desktop optimized'],
            [read !== null && read >= 60, 'Readability score 60+'],
            [val('[name="heading_structure"]') === 'good', 'Heading structure good'],
            [rows('internal_links').length >= 3, '3+ internal links'],
            [!!val('[name="cta_text"]') && !!val('[name="cta_destination"]'), 'Call to action (text + destination)'],
            [!!val('[name="primary_goal"]'), 'Primary conversion goal'],
            [!!val('[name="user_journey"]'), 'User journey described'],
            [rows('image_alt_text').length >= 1, 'Image alt text planned'],
            [!!val('[name="accessibility_notes"]'), 'Accessibility notes'],
        ];
        var ul = $('[data-checklist]');
        if (ul) {
            ul.innerHTML = '';
            items.forEach(function (it) {
                var li = document.createElement('li'); li.className = it[0] ? 'ok' : 'todo';
                li.innerHTML = '<i class="bi ' + (it[0] ? 'bi-check-circle-fill' : 'bi-circle') + '"></i>';
                li.appendChild(document.createTextNode(' ' + it[1])); ul.appendChild(li);
            });
        }
        var pass = items.filter(function (i) { return i[0]; }).length, pct = Math.round(pass / items.length * 100), b = $('[data-score]');
        if (b) { b.textContent = pct + '%'; b.className = 'badge ' + (pct >= 80 ? 'badge-soft-success' : (pct >= 50 ? 'badge-soft-warning' : 'badge-soft-danger')); }
    }

    function openErrorTab() {
        var bad = $('.is-invalid, .invalid-feedback.d-block'); if (!bad) { return; }
        var pane = bad.closest('.tab-pane'); if (!pane) { return; }
        var btn = $('[data-bs-target="#' + pane.id + '"]');
        if (btn && window.bootstrap && window.bootstrap.Tab) { window.bootstrap.Tab.getOrCreateInstance(btn).show(); }
    }

    function mount() {
        unmount();
        form = document.querySelector('form[data-sxo-form]');
        if (!form) { return; }
        mountRepeaters(); mountPath(); mountCalc();
        on(form, 'input', update); on(form, 'change', update);
        update(); openErrorTab();
    }
    function unmount() {
        cleanups.forEach(function (fn) { try { fn(); } catch (e) {} }); cleanups = [];
        form = null;
    }

    window.Admin.register('sxo', { mount: mount, unmount: unmount });
})();
