/**
 * AIO Management form module (classic script). Loaded on demand by admin.js whenever a form[data-aio-form] is on
 * the page. Repeaters (simple lists and multi-field rows), tag input, live "AI summary" preview, word meter and checklist.
 * Without JavaScript the form still posts normally.
 */
(function () {
    'use strict';

    var form = null, cleanups = [];

    function on(el, ev, fn, o) { el.addEventListener(ev, fn, o); cleanups.push(function () { el.removeEventListener(ev, fn, o); }); }
    function $(s, r) { return (r || form).querySelector(s); }
    function $$(s, r) { return Array.prototype.slice.call((r || form).querySelectorAll(s)); }
    function val(s) { var e = $(s); return e ? e.value.trim() : ''; }
    function words(t) { t = (t || '').trim(); return t ? t.split(/\s+/).length : 0; }
    function sel(name) { var e = $('[name="' + name + '"]'); return e && e.selectedIndex > 0 ? e.options[e.selectedIndex].text : ''; }
    function filled(list) {
        return $$('[data-repeater="' + list + '"] [data-row]').filter(function (r) {
            var f = r.querySelector('input,textarea'); return f && f.value.trim();
        });
    }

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

    function mountTags() {
        $$('.seo-tags').forEach(function (box) {
            var name = box.dataset.tags, input = $('.seo-tags-input', box);
            function has(t) { return $$('[data-chip]', box).some(function (c) { return c.firstChild.nodeValue.toLowerCase() === t.toLowerCase(); }); }
            function add(t) {
                t = t.replace(/[\s,]+/g, ' ').trim();
                if (!t || has(t)) { return; }
                var chip = document.createElement('span'); chip.className = 'seo-chip'; chip.setAttribute('data-chip', '');
                chip.appendChild(document.createTextNode(t));
                var x = document.createElement('button'); x.type = 'button'; x.setAttribute('data-chip-remove', ''); x.setAttribute('aria-label', 'Remove ' + t); x.innerHTML = '&times;';
                var h = document.createElement('input'); h.type = 'hidden'; h.name = name + '[]'; h.value = t;
                chip.appendChild(x); chip.appendChild(h); box.insertBefore(chip, input); update();
            }
            function flush() { if (input.value.trim()) { input.value.split(/[,\n]/).forEach(add); } input.value = ''; }
            on(box, 'click', function (e) {
                var rm = e.target.closest('[data-chip-remove]');
                if (rm) { rm.closest('[data-chip]').remove(); update(); input.focus(); } else if (e.target === box) { input.focus(); }
            });
            on(input, 'keydown', function (e) {
                if (e.key === 'Enter' || e.key === ',') { e.preventDefault(); flush(); }
                else if (e.key === 'Backspace' && !input.value) { var l = $$('[data-chip]', box).pop(); if (l) { l.remove(); update(); } }
            });
            on(input, 'blur', flush);
            on(input, 'paste', function (e) { var t = (e.clipboardData || window.clipboardData).getData('text'); if (/[,\n]/.test(t)) { e.preventDefault(); t.split(/[,\n]/).forEach(add); } });
        });
    }

    function mountPath() {
        var path = $('[data-page-path]'); if (!path) { return; }
        on(path, 'change', function () {
            var v = path.value.trim().toLowerCase().replace(/[?#].*$/, '');
            if (v && v.charAt(0) !== '/') { v = '/' + v; }
            if (v.length > 1) { v = v.replace(/\/+$/, ''); }
            path.value = v;
            var name = $('[name="page_name"]'), opt = $$('option', $('#aio-known-pages') || form).filter(function (o) { return o.value === v; })[0];
            if (name && !name.value.trim() && opt) { name.value = opt.textContent.trim(); }
        });
    }

    function update() {
        if (!form) { return; }
        var title = val('[name="ai_content_title"]'), summary = val('[name="ai_content_summary"]'), topic = val('[name="primary_ai_topic"]');
        var takeaways = $$('[data-repeater="key_takeaways"] textarea').map(function (i) { return i.value.trim(); }).filter(Boolean);
        var facts = $$('[data-repeater="important_facts"] input').filter(function (i) { return i.value.trim(); }).length;
        var kws = $$('[data-tags="ai_context_keywords"] [data-chip]').length;

        var t = $('[data-pv-title]'), x = $('[data-pv-text]'), l = $('[data-pv-list]');
        if (t) { t.textContent = title || val('[name="page_name"]') || 'Your AI content title'; }
        if (x) { var txt = summary || val('[name="ai_overview_description"]'); x.textContent = txt || 'Your AI content summary appears here.'; x.classList.toggle('is-empty', !txt); }
        if (l) { l.innerHTML = ''; takeaways.slice(0, 3).forEach(function (s) { var li = document.createElement('li'); li.textContent = s.length > 110 ? s.slice(0, 107) + '…' : s; l.appendChild(li); }); }
        var c1 = $('[data-pv-class]'), c2 = $('[data-pv-category]'), c3 = $('[data-pv-freq]');
        if (c1) { c1.textContent = sel('content_classification'); }
        if (c2) { c2.textContent = sel('content_category'); }
        if (c3) { var fq = sel('content_update_frequency'); c3.textContent = fq ? 'Updated ' + fq.toLowerCase() : ''; }

        var sw = words(summary), mi = $('[data-meter="summary"]'), mc = $('[data-count="summary"]');
        if (mi) { mi.style.width = Math.min(100, Math.round(sw / 100 * 100)) + '%'; mi.className = sw === 0 ? '' : (sw < 30 ? 'warn' : (sw > 100 ? 'bad' : 'ok')); }
        if (mc) { mc.textContent = sw + ' words'; }

        var items = [
            [!!title, 'AI content title set'],
            [sw >= 30 && sw <= 100, 'AI content summary is 30–100 words'],
            [!!topic, 'Primary AI topic defined'],
            [kws >= 3, '3+ context keywords'],
            [!!val('[name="content_classification"]') && !!val('[name="content_category"]'), 'Classification and category chosen'],
            [!!val('[name="content_update_frequency"]'), 'Update frequency chosen'],
            [!!val('[name="ai_friendly_intro"]'), 'AI-friendly introduction written'],
            [takeaways.length >= 3, '3+ key takeaways'],
            [facts >= 3, '3+ important facts'],
            [!!val('[name="entity_description"]'), 'Entity description written'],
            [filled('knowledge_graph_entities').length >= 1, 'At least one knowledge graph entity'],
            [filled('source_attribution').length >= 1, 'Source attribution added'],
            [!!val('[name="machine_readable_summary"]'), 'Machine readable summary written'],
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
        form = document.querySelector('form[data-aio-form]');
        if (!form) { return; }
        mountRepeaters(); mountTags(); mountPath();
        on(form, 'input', update); on(form, 'change', update);
        update(); openErrorTab();
    }
    function unmount() {
        cleanups.forEach(function (fn) { try { fn(); } catch (e) {} }); cleanups = []; form = null;
    }

    window.Admin.register('aio', { mount: mount, unmount: unmount });
})();
