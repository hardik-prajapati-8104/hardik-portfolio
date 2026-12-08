/* Blog page - topic filter.
   Click a chip to show only that topic's cards; the cards fade in again.
   Each card carries data-cat="..." (laravel, web-design, development, seo, performance). */
(function () {
  'use strict';

  var chips = document.querySelectorAll('[data-bl-filter]');
  var cards = Array.prototype.slice.call(document.querySelectorAll('.bl-item'));
  var empty = document.getElementById('blEmpty');
  if (!chips.length || !cards.length) return;

  chips.forEach(function (chip) {
    chip.addEventListener('click', function () {
      var filter = chip.getAttribute('data-bl-filter');
      var shown = 0;

      chips.forEach(function (c) {
        var on = c === chip;
        c.classList.toggle('is-active', on);
        c.setAttribute('aria-pressed', on ? 'true' : 'false');
      });

      cards.forEach(function (card) {
        var match = filter === 'all' || card.getAttribute('data-cat') === filter;
        card.classList.remove('is-in');
        card.hidden = !match;
        if (match) {
          void card.offsetWidth;                         // restart the fade-in animation
          card.style.animationDelay = (shown * 70) + 'ms';
          card.classList.add('is-in');
          shown++;
        }
      });

      if (empty) empty.hidden = shown > 0;
      if (window.AOS) setTimeout(function () { window.AOS.refresh(); }, 80);
    });
  });
})();
