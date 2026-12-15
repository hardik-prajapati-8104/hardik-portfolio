/**
 * LLMO Management form module (classic script). Loaded on demand by admin.js after
 * lib/codemirror/codemirror.bundle.min.js whenever a form[data-llmo-form] is on the page.
 *
 *  - tag inputs and repeaters (relationships, FAQs, profiles, sources)
 *  - CodeMirror for llms.txt content and the custom AI crawler instructions
 *  - AI bot policy presets, "generate llms.txt draft", live checklist
 * Without JavaScript the form still posts normally.
 */
(function () {
    'use strict';

    var form = null, cleanups = [], editors = {};

    function on(el, ev, fn, o) { el.addEventListener(ev, fn, o); cleanups.push(function () { el.removeEventListener(ev, fn, o); }); }
    function $(s, r) { return (r || form).querySelector(s); }
    function $$(s, r) { return Array.prototype.slice.call((r || form).querySelectorAll(s)); }
    function val(s) { var e = $(s); return e ? e.value.trim() : ''; }
    function words(t) { t = (t || '').trim(); return t ? t.split(/\s+/).length : 0; }
    function tags(name) { return $$('[data-tags="' + name + '"] input[type="hidden"]').map(function (i) { return i.value; }); }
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

    /* ----------------------------------------------------------------- tags */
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

    /* ---------------------------------------------------------- code editors */
    function mountCode() {
        $$('[data-code-editor]').forEach(function (ta) {
            if (!window.CodeMirror) { return; }
            var cm = window.CodeMirror.fromTextArea(ta, { mode: 'text/plain', lineNumbers: true, lineWrapping: true, tabSize: 2, indentWithTabs: false, viewportMargin: Infinity });
            cm.setSize('100%', 300);
            cm.on('change', function () { cm.save(); update(); });
            editors[ta.dataset.codeEditor] = cm;
        });
        on(form, 'submit', function () { Object.keys(editors).forEach(function (k) { editors[k].save(); }); });
        $$('[data-bs-toggle="pill"]').forEach(function (b) {
            on(b, 'shown.bs.tab', function () { Object.keys(editors).forEach(function (k) { editors[k].refresh(); }); });
        });
    }
    function setEditor(key, text) {
        if (editors[key]) { editors[key].setValue(text); } else { var ta = $('[data-code-editor="' + key + '"]'); if (ta) { ta.value = text; } }
    }
    function getEditor(key) {
        if (editors[key]) { return editors[key].getValue(); }
        var ta = $('[data-code-editor="' + key + '"]'); return ta ? ta.value : '';
    }

    /* ------------------------------------------------------------ AI bot policy */
    function mountPolicy() {
        $$('[data-preset]').forEach(function (btn) {
            on(btn, 'click', function () {
                var p = btn.dataset.preset;
                $$('tr[data-bot]').forEach(function (tr) {
                    var cat = tr.dataset.category, v = '';
                    if (p === 'allow') { v = 'allow'; }
                    else if (p === 'block-all') { v = 'block'; }
                    else if (p === 'block-training') { v = cat === 'training' ? 'block' : ''; }
                    var r = tr.querySelector('input[type="radio"][value="' + v + '"]'); if (r) { r.checked = true; }
                });
            });
        });
    }

    /* ---------------------------------------------------------- llms.txt draft */
    function generateDraft() {
        var brand = val('[name="brand_identity"]') || 'My website', site = val('[name="official_website"]');
        var L = ['# ' + brand, ''];
        var sum = val('[name="llm_content_summary"]'); if (sum) { L.push('> ' + sum.replace(/\s+/g, ' '), ''); }
        var desc = val('[name="brand_description"]'); if (desc) { L.push(desc, ''); }

        var about = val('[name="about_author"]'), cred = val('[name="author_credentials"]'), ent = val('[name="entity_definition"]');
        if (ent || about || cred) {
            L.push('## About', '');
            if (ent) { L.push(ent, ''); }
            if (about) { L.push(about, ''); }
            if (cred) { L.push('Credentials: ' + cred.replace(/\s*\n\s*/g, '; '), ''); }
        }
        var links = [];
        if (site) { links.push('- [Official website](' + site + ')'); }
        $$('[data-repeater="professional_profiles"] [data-row]').forEach(function (r) {
            var s = r.querySelector('select'), u = r.querySelector('input'); if (s && u && s.value && u.value.trim()) { links.push('- [' + s.options[s.selectedIndex].text + '](' + u.value.trim() + ')'); }
        });
        if (links.length) { L.push('## Links', '', links.join('\n'), ''); }

        var exp = [['Professional expertise', 'professional_expertise'], ['Technical skills', 'technical_skills'], ['Industry expertise', 'industry_expertise'], ['Core topics', 'core_topics'], ['Related topics', 'related_topics']]
            .map(function (p) { var t = tags(p[1]); return t.length ? '- ' + p[0] + ': ' + t.join(', ') : ''; }).filter(Boolean);
        if (exp.length) { L.push('## Expertise and topics', '', exp.join('\n'), ''); }

        var pages = []; try { pages = JSON.parse(form.dataset.pages || '[]'); } catch (e) {}
        if (pages.length) {
            L.push('## Key pages', '');
            pages.forEach(function (p) { L.push('- [' + p.title + '](' + p.url + ')' + (p.summary ? ': ' + String(p.summary).replace(/\s+/g, ' ') : '')); });
            L.push('');
        }
        var faqs = rows('faqs');
        if (faqs.length) {
            L.push('## FAQ', '');
            faqs.forEach(function (f) { L.push('### ' + f[0], '', f[1] || '', ''); });
        }
        var refs = rows('reference_sources');
        if (refs.length) {
            L.push('## Reference sources', '');
            refs.forEach(function (r) { L.push('- ' + (r[1] ? '[' + r[0] + '](' + r[1] + ')' : r[0]) + (r[2] ? ': ' + r[2] : '')); });
            L.push('');
        }
        var attr = val('[name="content_attribution"]'), ver = val('[name="last_content_verification"]');
        if (attr || ver) { L.push('## Attribution', ''); if (attr) { L.push(attr); } if (ver) { L.push('Content last verified: ' + ver); } L.push(''); }
        return L.join('\n').replace(/\n{3,}/g, '\n\n').trim() + '\n';
    }
    function mountGenerate() {
        var btn = $('[data-generate-llms]'); if (!btn) { return; }
        on(btn, 'click', function () {
            if (getEditor('llms').trim() && !window.confirm('Replace the current llms.txt content with a new draft?')) { return; }
            setEditor('llms', generateDraft());
        });
    }

    /* --------------------------------------------------------------- checklist */
    function update() {
        if (!form) { return; }
        var verified = val('[name="last_content_verification"]'), fresh = !!verified && (Date.now() - new Date(verified + 'T00:00:00').getTime()) < 366 * 864e5;
        var sw = words(val('[name="llm_content_summary"]'));
        var items = [
            [sw >= 40 && sw <= 100, 'LLM content summary is 40–100 words'],
            [!!val('[name="brand_identity"]') && !!val('[name="brand_description"]'), 'Brand identity and description'],
            [!!val('[name="official_website"]'), 'Official website set'],
            [!!val('[name="about_author"]') && !!val('[name="author_credentials"]'), 'About the author and credentials'],
            [tags('professional_expertise').length + tags('technical_skills').length + tags('industry_expertise').length >= 5, '5+ expertise and skill tags'],
            [tags('core_topics').length >= 3, '3+ core topics'],
            [!!val('[name="entity_definition"]'), 'Entity definition written'],
            [rows('faqs').length >= 3, '3+ FAQs'],
            [rows('professional_profiles').length >= 2, '2+ professional profiles'],
            [rows('reference_sources').length >= 1, 'Reference source added'],
            [fresh, 'Content verified in the last 12 months'],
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
        form = document.querySelector('form[data-llmo-form]');
        if (!form) { return; }
        mountRepeaters(); mountTags(); mountCode(); mountPolicy(); mountGenerate();
        on(form, 'input', update); on(form, 'change', update);
        update(); openErrorTab();
    }
    function unmount() {
        cleanups.forEach(function (fn) { try { fn(); } catch (e) {} }); cleanups = [];
        Object.keys(editors).forEach(function (k) { try { editors[k].toTextArea(); } catch (e) {} }); editors = {};
        form = null;
    }

    window.Admin.register('llmo', { mount: mount, unmount: unmount });
})();
