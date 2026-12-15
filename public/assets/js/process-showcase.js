/* Process showcase - scroll-linked steps.
   Desktop: the section is a tall track with a sticky screen. The scroll position inside the track
   chooses the active step (left) and the matching window (right). Clicking a step scrolls to it.
   Phones / tablets (under 992px): no sticky scrolling; the four windows are moved under their steps. */
(function () {
  'use strict';

  var track = document.querySelector('[data-ps-track]');
  if (!track) return;

  var items = Array.prototype.slice.call(track.querySelectorAll('[data-ps-item]'));
  var panels = Array.prototype.slice.call(track.querySelectorAll('[data-ps-panel]'));
  var stage = track.querySelector('[data-ps-stage]');
  var n = items.length;
  if (!n || panels.length !== n || !stage) return;

  var mq = window.matchMedia('(max-width: 991.98px)');
  var active = -1;
  var ticking = false;

  function setActive(i) {
    if (i === active) return;
    active = i;
    items.forEach(function (item, k) {
      var on = k === i;
      item.classList.toggle('is-active', on);
      var btn = item.querySelector('.ps__btn');
      if (btn) { if (on) btn.setAttribute('aria-current', 'true'); else btn.removeAttribute('aria-current'); }
    });
    panels.forEach(function (p, k) { p.classList.toggle('is-active', k === i); });
  }

  /* where the track starts on the page, and how far you scroll through it */
  function metrics() {
    var top = track.getBoundingClientRect().top + window.pageYOffset;
    var range = Math.max(1, track.offsetHeight - window.innerHeight);
    return { top: top, range: range };
  }

  function update() {
    ticking = false;
    if (mq.matches) return;
    var m = metrics();
    var p = (window.pageYOffset - m.top) / m.range;
    p = Math.min(0.9999, Math.max(0, p));
    setActive(Math.floor(p * n));
  }

  function onScroll() {
    if (ticking) return;
    ticking = true;
    window.requestAnimationFrame(update);
  }

  /* click or keyboard: scroll to the middle of that step's part of the track */
  items.forEach(function (item, i) {
    var btn = item.querySelector('.ps__btn');
    if (!btn) return;
    btn.addEventListener('click', function () {
      if (mq.matches) return;
      var m = metrics();
      var y = m.top + ((i + 0.5) / n) * m.range;
      var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
      window.scrollTo({ top: y, behavior: reduce ? 'auto' : 'smooth' });
    });
  });

  /* phones: move each window under its step; desktop: put them back on the stage */
  function place() {
    if (mq.matches) {
      items.forEach(function (item, i) {
        var slot = item.querySelector('.ps__slot');
        if (slot && panels[i].parentNode !== slot) slot.appendChild(panels[i]);
        panels[i].classList.add('is-active');                    // every window is visible on phones
      });
    } else {
      panels.forEach(function (p) { if (p.parentNode !== stage) stage.appendChild(p); });
      active = -1;
      update();
      if (active === -1) setActive(0);
    }
    if (window.AOS) setTimeout(function () { window.AOS.refresh(); }, 60);
  }

  window.addEventListener('scroll', onScroll, { passive: true });
  window.addEventListener('resize', function () { onScroll(); });
  if (mq.addEventListener) mq.addEventListener('change', place); else if (mq.addListener) mq.addListener(place);

  place();
  update();
})();
