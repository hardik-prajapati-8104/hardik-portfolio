/* About section typing headline (#abType)
   Types each phrase one letter at a time, holds it, deletes it, then types the next one.
   Phrases: data-phrases on the element. Speeds: the numbers below (milliseconds). */
(function () {
  'use strict';

  function init() {
    var el = document.getElementById('abType');
    if (!el || el.getAttribute('data-ready') === '1') return;
    el.setAttribute('data-ready', '1');

    var out = el.querySelector('.ab__type-text');
    var phrases;
    try { phrases = JSON.parse(el.getAttribute('data-phrases') || '[]'); } catch (e) { phrases = []; }
    if (!out || !phrases.length) return;

    var TYPE = 70, ERASE = 36, HOLD = 1700, GAP = 380;
    var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    var p = 0, n = 0, erasing = false, timer = null, visible = true;

    if (reduce) { out.textContent = phrases[0]; return; }   // static text for people who prefer less motion

    function wait(ms) { clearTimeout(timer); timer = setTimeout(tick, ms); }

    function tick() {
      if (!visible || document.hidden) { timer = null; return; }   // paused while off screen
      var word = phrases[p];
      if (!erasing) {
        n++;
        out.textContent = word.slice(0, n);
        el.classList.add('is-typing');
        if (n === word.length) { erasing = true; el.classList.remove('is-typing'); return wait(HOLD); }
        return wait(TYPE + Math.random() * 40);
      }
      n--;
      out.textContent = word.slice(0, n);
      el.classList.add('is-typing');
      if (n === 0) { erasing = false; p = (p + 1) % phrases.length; el.classList.remove('is-typing'); return wait(GAP); }
      wait(ERASE);
    }

    function resume() { if (!timer && visible && !document.hidden) wait(300); }
    document.addEventListener('visibilitychange', resume);
    if ('IntersectionObserver' in window) {
      new IntersectionObserver(function (en) { visible = en[0].isIntersecting; resume(); }, { threshold: 0.2 }).observe(el);
    }
    wait(500);
  }

  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', init); else init();
})();
