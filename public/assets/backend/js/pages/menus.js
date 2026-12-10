/**
 * Menu management page module (classic script): drag & drop reordering.
 * Loaded on demand by admin.js after lib/Sortable.min.js.
 */
(function () {
    'use strict';
    var instances = [];

    function mount() {
        unmount();
        if (!window.Sortable) { return; }
        var holder = document.querySelector('[data-reorder-url]');
        var url = holder ? holder.dataset.reorderUrl : null;
        var csrf = (document.querySelector('meta[name="csrf-token"]') || {}).content || '';
        if (!url) { return; }

        document.querySelectorAll('ul[data-sortable]').forEach(function (list) {
            instances.push(new Sortable(list, {
                handle: '.drag-handle',
                animation: 160,
                ghostClass: 'sortable-ghost',
                onEnd: function () {
                    var ids = Array.prototype.map.call(list.children, function (li) { return Number(li.dataset.id); });
                    fetch(url, {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrf, Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                        body: JSON.stringify({ ids: ids }),
                    }).then(function (r) { if (!r.ok) { throw new Error(); } window.toast('success', 'Menu order saved.'); })
                      .catch(function () { window.toast('error', 'Could not save the new order.'); });
                },
            }));
        });
    }

    function unmount() {
        instances.forEach(function (s) { try { s.destroy(); } catch (e) { /* already gone */ } });
        instances = [];
    }

    Admin.register('menus', { mount: mount, unmount: unmount });
})();
