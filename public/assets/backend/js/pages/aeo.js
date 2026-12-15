/**
 * AEO Management form module (classic script). Loaded on demand by admin.js after lib/ckeditor/ckeditor.js
 * whenever a form[data-aeo-form] is on the page.
 *
 *  - repeaters (secondary questions, FAQs, People Also Ask, how-to steps with up/down)
 *  - CKEditor 5 for "Detailed Answer" and for every FAQ answer (created/destroyed with the rows)
 *  - tag input (conversational keywords), live answer preview, word meters and checklist
 *
 * Without JavaScript the form still posts normally (plain textareas / inputs).
 */
(function () {
    'use strict';

    var form = null, cleanups = [], editors = [];

    function on(el, ev, fn, o) { el.addEventListener(ev, fn, o); cleanups.push(function () { el.removeEventListener(ev, fn, o); }); }
    function $(s, r) { return (r || form).querySelector(s); }
    function $$(s, r) { return Array.prototype.slice.call((r || form).querySelectorAll(s)); }
    function val(s) { var e = $(s); return e ? e.value.trim() : ''; }
    function words(t) { t = (t || '').replace(/<[^>]*>/g, ' ').trim(); return t ? t.split(/\s+/).length : 0; }

    /* ---------------------------------------------------------------- CKEditor */
    function initEditor(ta) {
        if (!window.ClassicEditor || !ta || ta.__aeo) { return; }
        ta.__aeo = true;
        window.ClassicEditor.create(ta, {
            licenseKey: 'GPL',
            placeholder: ta.getAttribute('placeholder') || '',
            toolbar: { removeItems: ['uploadImage', 'insertImage', 'mediaEmbed', 'imageUpload', 'codeBlock'] },
            link: { addTargetToExternalLinks: true },
        }).then(function (ed) {
            if (!document.body.contains(ta)) { ed.destroy(); return; }
            editors.push({ ta: ta, ed: ed });
            ed.model.document.on('change:data', update);
            update();
        }).catch(function (err) {
            ta.__aeo = false;
            console.error('CKEditor failed to start:', err);
        });
    }
    function destroyEditorsIn(root) {
        editors = editors.filter(function (e) {
            if (root.contains(e.ta)) { e.ed.destroy().catch(function () {}); return false; }
            return true;
        });
    }
    function editorData(ta) {
        for (var i = 0; i < editors.length; i++) { if (editors[i].ta === ta) { return editors[i].ed.getData(); } }
        return ta ? ta.value : '';
    }

    /* --------------------------------------------------------------- repeaters */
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
                $$('[data-faq-editor]', row).forEach(initEditor);
                var f = row.querySelector('input,textarea'); if (f) { f.focus(); }
                refreshEmpty(); update();
            });
            on(list, 'click', function (e) {
                var row = e.target.closest('[data-row]');
                if (!row) { return; }
                if (e.target.closest('[data-row-remove]')) { destroyEditorsIn(row); row.remove(); }
                else if (e.target.closest('[data-row-up]') && row.previousElementSibling) { list.insertBefore(row, row.previousElementSibling); }
                else if (e.target.closest('[data-row-down]') && row.nextElementSibling) { list.insertBefore(row.nextElementSibling, row); }
                else { return; }
                refreshEmpty(); update();
            });
        });
        refreshEmpty();
    }

    /* -------------------------------------------------------------------- tags */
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
            var name = $('[name="page_name"]'), opt = $$('option', $('#aeo-known-pages') || form).filter(function (o) { return o.value === v; })[0];
            if (name && !name.value.trim() && opt) { name.value = opt.textContent.trim(); }
        });
    }

    /* ------------------------------------------------- preview / meters / checklist */
    function meter(id, n, lo, hi) {
        var i = $('[data-meter="' + id + '"]'), c = $('[data-count="' + id + '"]');
        if (i) { i.style.width = Math.min(100, Math.round(n / hi * 100)) + '%'; i.className = n === 0 ? '' : (n < lo ? 'warn' : (n > hi ? 'bad' : 'ok')); }
        if (c) { c.textContent = n + ' words'; }
    }
    function sel(name) { var e = $('[name="' + name + '"]'); return e && e.selectedIndex > 0 ? e.options[e.selectedIndex].text : ''; }

    function update() {
        if (!form) { return; }
        var q = val('[name="primary_question"]'), direct = val('[name="direct_answer"]'), short = val('[name="short_answer"]'), fmt = val('[name="answer_format"]');
        var dw = words(direct), sw = words(short);

        var pq = $('[data-pv-question]'), pa = $('[data-pv-answer]');
        if (pq) { pq.textContent = q || 'Your primary question'; pq.classList.toggle('is-empty', !q); }
        if (pa) { var txt = direct || short || val('[name="answer_summary"]'); pa.textContent = txt || 'Your direct answer appears here.'; pa.classList.toggle('is-empty', !txt); }

        var list = $('[data-pv-list]'), steps = $$('[data-repeater="howto"] [data-row]').map(function (r) {
            var t = r.querySelector('input'), x = r.querySelector('textarea'); return ((t && t.value.trim()) || (x && x.value.trim()) || '');
        }).filter(Boolean);
        if (list) {
            var asList = (fmt === 'numbered_list' || fmt === 'bullet_list' || fmt === 'step_by_step') && steps.length;
            list.hidden = !asList; list.innerHTML = '';
            list.style.listStyleType = fmt === 'bullet_list' ? 'disc' : 'decimal';
            if (asList) { steps.slice(0, 4).forEach(function (s) { var li = document.createElement('li'); li.textContent = s.length > 90 ? s.slice(0, 87) + '…' : s; list.appendChild(li); }); }
        }
        var f = $('[data-pv-format]'), s = $('[data-pv-snippet]');
        if (f) { f.textContent = sel('answer_format') || 'No format'; }
        if (s) { s.textContent = sel('featured_snippet_target') || 'No snippet target'; }
        meter('direct', dw, 40, 60); meter('short', sw, 1, 30);

        var det = $('#f_detailed_answer'), detWords = words(det ? editorData(det) : '');
        var faqCount = $$('[data-repeater="faqs"] [data-row]').filter(function (r) { var i = r.querySelector('input'); return i && i.value.trim(); }).length;
        var items = [
            [/\?\s*$/.test(q), 'Primary question is phrased as a question'],
            [dw >= 40 && dw <= 60, 'Direct answer is 40–60 words'],
            [sw > 0 && sw <= 30, 'Short answer is 30 words or fewer'],
            [detWords >= 100, 'Detailed answer has 100+ words'],
            [!!fmt && !!val('[name="featured_snippet_target"]'), 'Answer format and snippet target chosen'],
            [$$('[data-repeater="secondary"] input').filter(function (i) { return i.value.trim(); }).length >= 2, '2+ secondary questions'],
            [faqCount >= 3, '3+ FAQs'],
            [$$('[data-tags="conversational_keywords"] [data-chip]').length > 0, 'Conversational keywords added'],
            [!!val('[name="answer_source"]'), 'Answer source / reference added'],
        ];
        if (fmt === 'step_by_step' || fmt === 'numbered_list') { items.push([steps.length >= 2, 'How-to steps match the list format']); }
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

    /* ------------------------------------------------------------------- mount */
    function mount() {
        unmount();
        form = document.querySelector('form[data-aeo-form]');
        if (!form) { return; }
        mountRepeaters(); mountTags(); mountPath();
        initEditor($('#f_detailed_answer'));
        $$('[data-faq-editor]').forEach(initEditor);
        // runs on the form itself, i.e. before admin.js builds the FormData for its AJAX submit
        on(form, 'submit', function () { editors.forEach(function (e) { e.ed.updateSourceElement(); }); });
        on(form, 'input', update); on(form, 'change', update);
        update(); openErrorTab();
    }
    function unmount() {
        cleanups.forEach(function (fn) { try { fn(); } catch (e) {} }); cleanups = [];
        editors.forEach(function (e) { e.ed.destroy().catch(function () {}); }); editors = [];
        form = null;
    }

    window.Admin.register('aeo', { mount: mount, unmount: unmount });
})();
