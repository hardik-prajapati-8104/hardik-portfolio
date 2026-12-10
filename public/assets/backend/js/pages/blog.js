/**
 * Blog form page module (classic script). Loaded on demand by admin.js after
 * lib/jquery.min.js, lib/dropify/js/dropify.min.js and lib/ckeditor/ckeditor.js.
 *
 *  - Dropify  : the cover image (existing image shown as default file, "remove" sets #remove_image=1)
 *  - CKEditor : the description (images are uploaded to the server, content synced to the textarea on submit)
 *
 * Mounted on every visit to a blog form and unmounted when the user navigates away, so nothing leaks
 * between AJAX page views. If a library fails to load the plain <input>/<textarea> still works.
 */
(function () {
    'use strict';

    var editor = null;
    var form = null;
    var onSubmit = null;

    function csrf() {
        var m = document.querySelector('meta[name="csrf-token"]');
        return m ? m.content : '';
    }

    /* ---------------------------------------------------------------- Dropify */
    function mountDropify(root) {
        if (!window.jQuery || !jQuery.fn.dropify) { return; }
        var $ = window.jQuery;
        var $input = $(root.querySelector('input.dropify'));
        if (!$input.length) { return; }
        var removeFlag = root.querySelector('#remove_image');
        var hadDefault = !!$input.attr('data-default-file');

        var drop = $input.dropify({
            messages: {
                default: 'Drag and drop an image here or click',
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

        // Dropify 0.2.x never hides its red error overlay after a rejected file, so a valid image picked
        // afterwards would show red on hover. Reset it whenever a file is accepted or the preview is cleared.
        var resetErrors = function () { $input.closest('.dropify-wrapper').find('.dropify-errors-container').removeClass('visible'); };

        drop.on('dropify.afterClear', function () {
            resetErrors();
            if (removeFlag && hadDefault) { removeFlag.value = '1'; }
        });
        drop.on('dropify.fileReady', function () {
            resetErrors();
            if (removeFlag) { removeFlag.value = '0'; }
        });
        // a rejected file (wrong type / too big): Dropify clears the input itself, keep the previous state
    }

    /* --------------------------------------------------------------- CKEditor */
    function UploadAdapterPlugin(ed) {
        var url = form && form.dataset.uploadUrl;
        if (!url) { return; }
        ed.plugins.get('FileRepository').createUploadAdapter = function (loader) {
            var controller = null;
            return {
                upload: function () {
                    return loader.file.then(function (file) {
                        controller = new AbortController();
                        var body = new FormData();
                        body.append('upload', file);
                        return fetch(url, {
                            method: 'POST',
                            body: body,
                            signal: controller.signal,
                            credentials: 'same-origin',
                            headers: { 'X-CSRF-TOKEN': csrf(), 'X-Requested-With': 'XMLHttpRequest', Accept: 'application/json' },
                        }).then(function (res) {
                            return res.json().catch(function () { return {}; }).then(function (json) {
                                if (!res.ok || !json.url) {
                                    var msg = (json && json.errors && json.errors.upload && json.errors.upload[0]) || (json && json.message) || 'Image upload failed.';
                                    throw msg;
                                }
                                return { default: json.url };
                            });
                        });
                    });
                },
                abort: function () { if (controller) { controller.abort(); } },
            };
        };
    }

    function mountEditor(root) {
        var textarea = root.querySelector('#f_description');
        if (!textarea || !window.ClassicEditor) { return; }

        window.ClassicEditor.create(textarea, {
            licenseKey: 'GPL',
            placeholder: textarea.getAttribute('placeholder') || '',
            extraPlugins: [UploadAdapterPlugin],
            link: { addTargetToExternalLinks: true },
        }).then(function (ed) {
            // the page may have been swapped while the editor was still starting
            if (!document.body.contains(textarea)) { ed.destroy(); return; }
            editor = ed;
            ed.ui.view.editable.element.style.minHeight = '320px';
        }).catch(function (err) {
            console.error('CKEditor failed to start:', err);
            if (window.toast) { window.toast('error', 'The rich-text editor could not be loaded. You can still type the description as plain HTML.'); }
        });

        // Runs on the form itself, i.e. before admin.js builds the FormData for its AJAX submit.
        onSubmit = function () { if (editor) { editor.updateSourceElement(); } };
        form.addEventListener('submit', onSubmit);
    }

    /* ------------------------------------------------------------------ mount */
    function mount() {
        unmount();
        form = document.querySelector('form[data-blog-form]');
        if (!form) { return; }
        mountDropify(form);
        mountEditor(form);
    }

    function unmount() {
        if (form && onSubmit) { form.removeEventListener('submit', onSubmit); }
        if (editor) { editor.destroy().catch(function () {}); }
        editor = null; form = null; onSubmit = null;
    }

    window.Admin.register('blog', { mount: mount, unmount: unmount });
})();
