/**
 * GEO Management form module (classic script). Loaded on demand by admin.js whenever a form[data-geo-form]
 * is on the page. Repeaters (simple lists and multi-field rows), tag inputs, live "AI overview" preview,
 * word meter and checklist. Without JavaScript the form still posts normally.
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
    function filled(listName, idx) {
        return $$('[data-repeater="' + listName + '"] [data-row]').filter(function (r) {
            var f = r.querySelectorAll('input,textarea'); return f[idx || 0] && f[idx || 0].value.trim();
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
                var f = row.querySelector('input,textarea'); if (f) { f.focus(); }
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
            var name = $('[name="page_name"]'), opt = $$('option', $('#geo-known-pages') || form).filter(function (o) { return o.value === v; })[0];
            if (name && !name.value.trim() && opt) { name.value = opt.textContent.trim(); }
        });
    }

    function update() {
        if (!form) { return; }
        var topic = val('[name="primary_topic"]'), entity = val('[name="entity_name"]'), etype = sel('entity_type'), auth = sel('topic_authority');
        var overview = val('[name="ai_overview_summary"]'), summary = val('[name="content_summary"]');
        var facts = $$('[data-repeater="key_facts"] input').map(function (i) { return i.value.trim(); }).filter(Boolean);
        var srcCount = filled('trusted_sources', 1).length + filled('reference_urls').length;

        var t = $('[data-pv-topic]'), x = $('[data-pv-text]'), f = $('[data-pv-facts]');
        if (t) { t.textContent = topic || 'Your primary topic'; }
        if (x) { var txt = overview || summary; x.textContent = txt || 'Your AI overview summary appears here.'; x.classList.toggle('is-empty', !txt); }
        if (f) { f.innerHTML = ''; facts.slice(0, 3).forEach(function (s) { var li = document.createElement('li'); li.textContent = s.length > 110 ? s.slice(0, 107) + '…' : s; f.appendChild(li); }); }
        var pe = $('[data-pv-entity]'), pa = $('[data-pv-authority]'), ps = $('[data-pv-sources]');
        if (pe) { pe.textContent = entity ? (entity + (etype ? ' · ' + etype : '')) : ''; }
        if (pa) { pa.textContent = auth ? auth.split(' – ')[0] : ''; }
        if (ps) { ps.textContent = srcCount ? srcCount + (srcCount === 1 ? ' source' : ' sources') : ''; }

        var ow = words(overview), mi = $('[data-meter="overview"]'), mc = $('[data-count="overview"]');
        if (mi) { mi.style.width = Math.min(100, Math.round(ow / 80 * 100)) + '%'; mi.className = ow === 0 ? '' : (ow < 30 ? 'warn' : (ow > 80 ? 'bad' : 'ok')); }
        if (mc) { mc.textContent = ow + ' words'; }

        var verified = val('[name="last_verified_date"]'), fresh = true;
        if (verified) { fresh = (Date.now() - new Date(verified + 'T00:00:00').getTime()) < 366 * 864e5; }
        var items = [
            [!!topic, 'Primary topic defined'],
            [!!entity && !!val('[name="entity_type"]'), 'Entity name and type set'],
            [!!val('[name="topic_authority"]'), 'Topic authority chosen (be honest)'],
            [ow >= 30 && ow <= 80, 'AI overview summary is 30–80 words'],
            [!!summary, 'Content summary written'],
            [facts.length >= 3, '3+ key facts'],
            [$$('[data-repeater="unique_insights"] textarea').filter(function (i) { return i.value.trim(); }).length >= 1, 'At least one unique insight'],
            [filled('supporting_evidence').length + filled('statistics').length >= 1, 'Evidence or statistics provided'],
            [srcCount >= 2, '2+ trusted sources / references'],
            [!!val('[name="expert_author"]'), 'Expert author information (name + credentials)'],
            [!!val('[name="content_freshness_date"]'), 'Content freshness date set'],
            [!!verified && fresh, 'Verified within the last 12 months'],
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
        form = document.querySelector('form[data-geo-form]');
        if (!form) { return; }
        mountRepeaters(); mountTags(); mountPath();
        on(form, 'input', update); on(form, 'change', update);
        update(); openErrorTab();
    }
    function unmount() {
        cleanups.forEach(function (fn) { try { fn(); } catch (e) {} }); cleanups = []; form = null;
    }

    window.Admin.register('geo', { mount: mount, unmount: unmount });
})();
