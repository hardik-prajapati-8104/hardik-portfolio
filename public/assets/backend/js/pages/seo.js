/**
 * SEO Management form module (classic script). Loaded on demand by admin.js after
 * lib/codemirror/codemirror.bundle.min.js whenever a form[data-seo-form] is on the page.
 *
 *  - tag inputs (meta / secondary keywords)       - robots chips + quick toggles (kept in sync, exclusive pairs)
 *  - repeaters (custom meta tags, hreflang)        - CodeMirror for the custom head scripts
 *  - live SERP preview, length meters, checklist   - slug / path helpers, jump to the first tab with errors
 *
 * Without JavaScript the form still posts normally (plain inputs, checkboxes, textarea).
 */
(function () {
    'use strict';

    var form = null, cm = null, cleanups = [];

    function on(el, ev, fn, opts) { el.addEventListener(ev, fn, opts); cleanups.push(function () { el.removeEventListener(ev, fn, opts); }); }
    function $(sel, root) { return (root || form).querySelector(sel); }
    function $$(sel, root) { return Array.prototype.slice.call((root || form).querySelectorAll(sel)); }
    function val(sel) { var el = $(sel); return el ? el.value.trim() : ''; }

    /* ------------------------------------------------------------------ tags */
    function mountTags() {
        $$('.seo-tags').forEach(function (box) {
            var name = box.dataset.tags, input = $('.seo-tags-input', box);

            function has(text) {
                return $$('[data-chip]', box).some(function (c) { return c.firstChild.nodeValue.toLowerCase() === text.toLowerCase(); });
            }
            function add(text) {
                text = text.replace(/[\s,]+/g, ' ').trim();
                if (!text || has(text)) { return; }
                var chip = document.createElement('span'); chip.className = 'seo-chip'; chip.setAttribute('data-chip', '');
                chip.appendChild(document.createTextNode(text));
                var x = document.createElement('button'); x.type = 'button'; x.setAttribute('data-chip-remove', ''); x.setAttribute('aria-label', 'Remove ' + text); x.innerHTML = '&times;';
                var h = document.createElement('input'); h.type = 'hidden'; h.name = name + '[]'; h.value = text;
                chip.appendChild(x); chip.appendChild(h);
                box.insertBefore(chip, input);
                update();
            }
            function flush() { if (input.value.trim()) { input.value.split(/[,\n]/).forEach(add); } input.value = ''; }

            on(box, 'click', function (e) {
                var rm = e.target.closest('[data-chip-remove]');
                if (rm) { rm.closest('[data-chip]').remove(); update(); input.focus(); }
                else if (e.target === box) { input.focus(); }
            });
            on(input, 'keydown', function (e) {
                if (e.key === 'Enter' || e.key === ',') { e.preventDefault(); flush(); }
                else if (e.key === 'Backspace' && !input.value) { var last = $$('[data-chip]', box).pop(); if (last) { last.remove(); update(); } }
            });
            on(input, 'blur', flush);
            on(input, 'paste', function (e) {
                var t = (e.clipboardData || window.clipboardData).getData('text');
                if (/[,\n]/.test(t)) { e.preventDefault(); t.split(/[,\n]/).forEach(add); }
            });
        });
    }

    /* ---------------------------------------------------------------- robots */
    var PAIRS = { index: 'noindex', noindex: 'index', follow: 'nofollow', nofollow: 'follow' };
    function robotBox(v) { return $('[data-choices="meta_robots"] input[value="' + v + '"]'); }
    function robots() { return $$('[data-choices="meta_robots"] input:checked').map(function (i) { return i.value; }); }

    function robotsContent() {
        var d = robots();
        var snip = val('[name="max_snippet"]'), img = val('[name="max_image_preview"]'), vid = val('[name="max_video_preview"]');
        if (!d.length && snip === '' && !img && vid === '') { return null; }
        var out = [d.indexOf('noindex') > -1 ? 'noindex' : 'index', d.indexOf('nofollow') > -1 ? 'nofollow' : 'follow'];
        ['noarchive', 'nosnippet', 'noimageindex', 'notranslate'].forEach(function (x) { if (d.indexOf(x) > -1) { out.push(x); } });
        if (snip !== '' && d.indexOf('nosnippet') < 0) { out.push('max-snippet:' + parseInt(snip, 10)); }
        if (img) { out.push('max-image-preview:' + img); }
        if (vid !== '') { out.push('max-video-preview:' + parseInt(vid, 10)); }
        return out.join(', ');
    }

    function syncToggles() {
        $$('[data-robot-toggle]').forEach(function (t) {
            var k = t.dataset.robotToggle;
            if (k === 'index') { t.checked = !(robotBox('noindex') || {}).checked; }
            else if (k === 'follow') { t.checked = !(robotBox('nofollow') || {}).checked; }
            else { t.checked = !!(robotBox(k) || {}).checked; }
        });
        var out = $('[data-robots-output]');
        if (out) { out.textContent = robotsContent() || 'index, follow (search-engine default – no tag printed)'; }
    }

    function mountRobots() {
        $$('[data-choices="meta_robots"] input').forEach(function (cb) {
            on(cb, 'change', function () {
                if (cb.checked && PAIRS[cb.value]) { var o = robotBox(PAIRS[cb.value]); if (o) { o.checked = false; } }
                syncToggles(); update();
            });
        });
        $$('[data-robot-toggle]').forEach(function (t) {
            on(t, 'change', function () {
                var k = t.dataset.robotToggle;
                if (k === 'index' || k === 'follow') {
                    var pos = robotBox(k), neg = robotBox(PAIRS[k]);
                    if (pos) { pos.checked = t.checked; } if (neg) { neg.checked = !t.checked; }
                } else if (robotBox(k)) { robotBox(k).checked = t.checked; }
                syncToggles(); update();
            });
        });
        ['max_snippet', 'max_image_preview', 'max_video_preview'].forEach(function (n) {
            var el = $('[name="' + n + '"]'); if (el) { on(el, 'input', syncToggles); on(el, 'change', syncToggles); }
        });
        syncToggles();
    }

    /* ------------------------------------------------------------- repeaters */
    function mountRepeaters() {
        $$('[data-repeater]').forEach(function (list) {
            var name = list.dataset.repeater;
            var tpl = $('template[data-template="' + name + '"]');
            var next = 0;
            $$('[name]', list).forEach(function (el) { var m = el.name.match(/\[(\d+)\]/); if (m) { next = Math.max(next, +m[1] + 1); } });
            var btn = $('[data-repeater-add="' + name + '"]');
            if (!tpl || !btn) { return; }
            on(btn, 'click', function () {
                var wrap = document.createElement('div');
                wrap.innerHTML = tpl.innerHTML.replace(/__INDEX__/g, String(next++)).trim();
                var row = wrap.firstElementChild; list.appendChild(row);
                var first = row.querySelector('input,select'); if (first) { first.focus(); }
            });
            on(list, 'click', function (e) { var rm = e.target.closest('[data-row-remove]'); if (rm) { rm.closest('[data-row]').remove(); } });
        });
    }

    /* ------------------------------------------------------------ code editor */
    function mountCode() {
        var ta = $('[data-code-editor]');
        if (!ta || !window.CodeMirror) { return; }
        var ro = ta.readOnly;
        cm = window.CodeMirror.fromTextArea(ta, {
            mode: 'htmlmixed', lineNumbers: true, lineWrapping: true, tabSize: 2, indentWithTabs: false,
            autoCloseTags: true, autoCloseBrackets: true, matchBrackets: true, readOnly: ro ? 'nocursor' : false,
            viewportMargin: Infinity,
        });
        cm.setSize('100%', 280);
        on(form, 'submit', function () { if (cm) { cm.save(); } });
        $$('[data-bs-toggle="pill"]').forEach(function (b) { on(b, 'shown.bs.tab', function () { if (cm) { cm.refresh(); } }); });
    }

    /* ---------------------------------------------------------------- helpers */
    function mountHelpers() {
        var slug = $('[data-seo="slug"]');
        if (slug) {
            on(slug, 'input', function () { slug.value = slug.value.toLowerCase().replace(/\s+/g, '-').replace(/[^a-z0-9-]/g, '').replace(/-{2,}/g, '-'); });
            on(slug, 'blur', function () { slug.value = slug.value.replace(/^-+|-+$/g, ''); update(); });
        }
        var path = $('[data-page-path]');
        if (path) {
            on(path, 'change', function () {
                var v = path.value.trim().toLowerCase().replace(/[?#].*$/, '');
                if (v && v.charAt(0) !== '/') { v = '/' + v; }
                if (v.length > 1) { v = v.replace(/\/+$/, ''); }
                path.value = v;
                var name = $('[name="page_name"]'), opt = $$('option', $('#seo-known-pages') || form).filter(function (o) { return o.value === v; })[0];
                if (name && !name.value.trim() && opt) { name.value = opt.textContent.trim(); }
                var crumb = $('[name="breadcrumb_title"]');
                if (crumb && !crumb.value.trim() && opt) { crumb.value = opt.textContent.trim(); }
                update();
            });
        }
    }

    /* ----------------------------------------------- preview / meter / checklist */
    function bar(id, len, lo, hi) {
        var i = $('[data-meter="' + id + '"]'), c = $('[data-count="' + id + '"]');
        if (!i) { return; }
        i.style.width = Math.min(100, Math.round(len / hi * 100)) + '%';
        i.className = len === 0 ? '' : (len < lo ? 'warn' : (len > hi ? 'bad' : 'ok'));
        if (c) { c.textContent = len + ' / ' + lo + '–' + hi; }
    }

    function update() {
        if (!form) { return; }
        var title = val('[name="seo_title"]'), desc = val('[name="meta_description"]'), focus = val('[name="focus_keyword"]');
        var pathEl = $('[name="page_path"]'), path = pathEl ? pathEl.value.trim() : '/';
        var isDefault = form.dataset['default'] === '1';
        var site = (form.dataset.siteUrl || '').replace(/\/$/, '');
        var crumb = val('[name="breadcrumb_title"]');

        var u = $('[data-serp-url]'), t = $('[data-serp-title]'), d = $('[data-serp-desc]');
        if (u) {
            var shown = site.replace(/^https?:\/\//, '') + (isDefault || path === '/' || !path ? '' : path.split('/').filter(Boolean).map(function (s) { return ' › ' + s; }).join(''));
            u.textContent = shown;
        }
        if (t) { t.textContent = title || val('[name="page_name"]') || 'Your page title'; t.classList.toggle('is-empty', !title); }
        if (d) { d.textContent = desc || 'No meta description – search engines will pick text from the page.'; d.classList.toggle('is-empty', !desc); }
        bar('title', title.length, 30, 60); bar('description', desc.length, 70, 160);

        var kw = $$('[data-tags="meta_keywords"] [data-chip]').length;
        var rc = robotsContent() || '', lc = function (s) { return s.toLowerCase(); };
        var inc = form.querySelector('[name="sitemap_include"][type="checkbox"]');
        var items = [
            [title.length >= 30 && title.length <= 60, 'SEO title is 30–60 characters'],
            [desc.length >= 70 && desc.length <= 160, 'Meta description is 70–160 characters'],
        ];
        if (!isDefault) {
            items.push([!!focus, 'Focus keyword is set']);
            items.push([!!focus && lc(title).indexOf(lc(focus)) > -1, 'Focus keyword is in the title']);
            items.push([!!focus && lc(desc).indexOf(lc(focus)) > -1, 'Focus keyword is in the description']);
        }
        items.push([kw > 0, 'Meta keywords added']);
        items.push([!!crumb || isDefault, 'Breadcrumb title is set']);
        items.push([rc.indexOf('noindex') < 0, 'Page can be indexed']);
        if (!isDefault) { items.push([!inc || inc.checked, 'Page is in the sitemap']); }

        var list = $('[data-checklist]'); if (list) {
            list.innerHTML = '';
            items.forEach(function (it) {
                var li = document.createElement('li'); li.className = it[0] ? 'ok' : 'todo';
                li.innerHTML = '<i class="bi ' + (it[0] ? 'bi-check-circle-fill' : 'bi-circle') + '"></i>';
                li.appendChild(document.createTextNode(' ' + it[1])); list.appendChild(li);
            });
        }
        var pass = items.filter(function (i) { return i[0]; }).length, pct = Math.round(pass / items.length * 100);
        var badge = $('[data-score]'); if (badge) { badge.textContent = pct + '%'; badge.className = 'badge ' + (pct >= 80 ? 'badge-soft-success' : (pct >= 50 ? 'badge-soft-warning' : 'badge-soft-danger')); }
    }

    function openErrorTab() {
        var bad = $('.is-invalid, .invalid-feedback.d-block'); if (!bad) { return; }
        var pane = bad.closest('.tab-pane'); if (!pane) { return; }
        var btn = $('[data-bs-target="#' + pane.id + '"]');
        if (btn && window.bootstrap && window.bootstrap.Tab) { window.bootstrap.Tab.getOrCreateInstance(btn).show(); }
    }

    /* ------------------------------------------------------------------ mount */
    function mount() {
        unmount();
        form = document.querySelector('form[data-seo-form]');
        if (!form) { return; }
        mountTags(); mountRobots(); mountRepeaters(); mountCode(); mountHelpers();
        on(form, 'input', update); on(form, 'change', update);
        update(); openErrorTab();
    }

    function unmount() {
        cleanups.forEach(function (fn) { try { fn(); } catch (e) {} });
        cleanups = [];
        if (cm) { try { cm.toTextArea(); } catch (e) {} cm = null; }
        form = null;
    }

    window.Admin.register('seo', { mount: mount, unmount: unmount });
})();
