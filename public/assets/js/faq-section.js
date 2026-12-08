/* Reusable FAQ section: one answer open at a time per list, keyboard friendly.
   Works for any number of .fqs lists on the same page. */
(function () {
  'use strict';

  function setItem(item, open) {
    item.classList.toggle('is-open', open);
    const btn = item.querySelector('.fqs__q button');
    if (btn) btn.setAttribute('aria-expanded', open ? 'true' : 'false');
  }

  document.querySelectorAll('[data-fqs]').forEach(function (list) {
    const items = Array.prototype.slice.call(list.querySelectorAll('.fqs__item'));
    const buttons = items.map(function (item) { return item.querySelector('.fqs__q button'); });

    buttons.forEach(function (btn, i) {
      btn.addEventListener('click', function () {
        const willOpen = !items[i].classList.contains('is-open');
        items.forEach(function (item) { setItem(item, false); });
        setItem(items[i], willOpen);
      });

      btn.addEventListener('keydown', function (e) {
        const to = { ArrowDown: i + 1, ArrowUp: i - 1, Home: 0, End: buttons.length - 1 }[e.key];
        if (to === undefined) return;
        e.preventDefault();
        buttons[(to + buttons.length) % buttons.length].focus();
      });
    });
  });
})();
