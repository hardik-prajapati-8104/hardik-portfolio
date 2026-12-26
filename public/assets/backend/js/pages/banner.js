/**
 * Banner form page module (classic script). Loaded on demand by admin.js after lib/jquery.min.js and
 * lib/dropify/js/dropify.min.js whenever a form[data-banner-form] is on the page.
 *
 *  - Dropify : the banner image (existing image shown as default file; clearing it sets #remove_image=1,
 *              and the server then asks for a new image)
 *  - Is News = Yes      -> shows "Select News", hides "Link URL"
 *  - Is Animate = Yes   -> shows "Animate Name"
 * Mounted on every visit and unmounted when the user navigates away. Without JavaScript the plain
 * <input type="file"> and the selects still work (the server decides what is used).
 */
(function () {
    'use strict';

    var form = null, cleanups = [];

    function on(el, ev, fn) { el.addEventListener(ev, fn); cleanups.push(function () { el.removeEventListener(ev, fn); }); }

    function mountDropify(root) {
        if (!window.jQuery || !jQuery.fn.dropify) { return; }
        var $ = window.jQuery;
        var $input = $(root.querySelector('input.dropify'));
        if (!$input.length) { return; }
        var removeFlag = root.querySelector('#remove_image');
        var hadDefault = !!$input.attr('data-default-file');

        var drop = $input.dropify({
            messages: {
                default: 'Drag and drop a file here or click',
                replace: 'Drag and drop or click to replace',
                remove: 'Remove',
                error: 'Oops, something went wrong.',
            },
            error: {
                fileSize: 'The image is too big (max {{ value }}).',
                fileExtension: 'Only JPG, PNG or WebP images are allowed ({{ value }}).',
                imageFormat: 'The image format is not allowed ({{ value }} only).',
            },
        });

        // Dropify 0.2.x never hides its red error overlay after a rejected file (see blog.js).
        var resetErrors = function () { $input.closest('.dropify-wrapper').find('.dropify-errors-container').removeClass('visible'); };
        drop.on('dropify.afterClear', function () { resetErrors(); if (removeFlag && hadDefault) { removeFlag.value = '1'; } });
        drop.on('dropify.fileReady', function () { resetErrors(); if (removeFlag) { removeFlag.value = '0'; } });
    }

    function show(box, yes) { if (box) { box.style.display = yes ? '' : 'none'; } }

    function mountToggles(root) {
        var news = root.querySelector('[data-toggle-news]'), anim = root.querySelector('[data-toggle-animate]');
        var newsBox = root.querySelector('[data-news-box]'), linkBox = root.querySelector('[data-link-box]'), animBox = root.querySelector('[data-animate-box]');
        function apply() {
            var isNews = news && news.value === '1', isAnim = anim && anim.value === '1';
            show(newsBox, isNews); show(linkBox, !isNews); show(animBox, isAnim);
        }
        if (news) { on(news, 'change', apply); }
        if (anim) { on(anim, 'change', apply); }
        apply();
    }

    function mount() {
        unmount();
        form = document.querySelector('form[data-banner-form]');
        if (!form) { return; }
        mountDropify(form);
        mountToggles(form);
    }

    function unmount() {
        cleanups.forEach(function (fn) { try { fn(); } catch (e) {} }); cleanups = [];
        form = null;
    }

    window.Admin.register('banner', { mount: mount, unmount: unmount });
})();
