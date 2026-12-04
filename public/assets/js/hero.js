/* Home hero slider (section #home.hv)
   - slides are plain <article class="hv__slide"> items, so any number can be added in the Blade view
   - autoplay time: data-interval on the section (milliseconds)
   - slides change automatically (no arrow buttons); the bullets below the hero show progress and can be clicked
   - only the active slide's video plays
   Stand-alone on purpose: it does not depend on home.js or any other script. */
(function () {
  'use strict';

  function init() {
    var root = document.getElementById('home');
    if (!root || !root.classList.contains('hv') || root.getAttribute('data-ready') === '1') return;
    root.setAttribute('data-ready', '1');

    var slides = Array.prototype.slice.call(root.querySelectorAll('.hv__slide'));
    var bars = Array.prototype.slice.call(root.querySelectorAll('.hv__bar'));
    var stage = root.querySelector('.hv__stage');
    var n = slides.length;
    if (n < 1 || !stage) return;

    var DUR = parseInt(root.getAttribute('data-interval'), 10) || 7000;
    var reduceMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    root.style.setProperty('--hv-dur', DUR + 'ms');

    var i = 0, timer = null, leaveTimer = null, remaining = DUR, startedAt = 0;
    var hold = { hover: false, focus: false, hidden: document.hidden === true, offscreen: false };
    var canPlay = function () { return n > 1 && !reduceMotion && !hold.hover && !hold.focus && !hold.hidden && !hold.offscreen; };
    var videoOf = function (s) { return s ? s.querySelector('video') : null; };

    /* ---------- video: only the visible, active slide plays ---------- */
    function playVideo(s) {
      var v = videoOf(s);
      if (!v || reduceMotion || hold.hidden || hold.offscreen) return;
      v.muted = true;
      if (v.preload === 'none') v.preload = 'auto';
      var p = v.play();
      if (p && p.catch) p.catch(function () { /* autoplay blocked: the poster stays visible */ });
    }
    function stopVideo(s) { var v = videoOf(s); if (v) v.pause(); }
    function warm(s) { var v = videoOf(s); if (v && v.preload === 'none') { v.preload = 'auto'; try { v.load(); } catch (e) {} } }

    /* ---------- autoplay timer ---------- */
    function schedule() {
      clearTimeout(timer); timer = null;
      if (!canPlay()) return;
      startedAt = Date.now();
      timer = setTimeout(function () { show(i + 1, 1); }, remaining);
    }
    function sync() {
      if (canPlay()) {
        if (!timer) { root.classList.remove('is-paused'); schedule(); }
      } else {
        if (timer) { clearTimeout(timer); timer = null; remaining = Math.max(300, remaining - (Date.now() - startedAt)); }
        root.classList.add('is-paused');
      }
      if (hold.hidden || hold.offscreen) stopVideo(slides[i]); else playVideo(slides[i]);
    }

    /* ---------- change slide ---------- */
    function show(k, dir) {
      var next = ((k % n) + n) % n;
      if (next === i && slides[i].classList.contains('is-active')) return;
      var from = slides[i];
      i = next;
      root.style.setProperty('--dir', dir < 0 ? -1 : 1);

      // old slide leaves, new slide arrives; the background colour fades to the new theme
      from.classList.remove('is-active');
      from.classList.add('is-leaving');
      from.setAttribute('aria-hidden', 'true');
      slides.forEach(function (s, idx) { if (idx !== i && s !== from) s.classList.remove('is-active', 'is-leaving'); });
      slides[i].classList.remove('is-leaving');
      slides[i].classList.add('is-active');
      slides[i].setAttribute('aria-hidden', 'false');
      root.setAttribute('data-theme', slides[i].getAttribute('data-theme') || 'light');

      clearTimeout(leaveTimer);
      leaveTimer = setTimeout(function () {
        slides.forEach(function (s, idx) { if (idx !== i) { s.classList.remove('is-leaving'); stopVideo(s); } });
      }, 950);

      var v = videoOf(slides[i]);
      if (v) { try { v.currentTime = 0; } catch (e) {} }
      playVideo(slides[i]);
      warm(slides[(i + 1) % n]);

      bars.forEach(function (b) { b.classList.remove('is-current'); });
      bars.forEach(function (b, idx) {
        b.classList.toggle('is-done', idx < i);
        if (idx === i) b.setAttribute('aria-current', 'true'); else b.removeAttribute('aria-current');
      });
      void root.offsetWidth; // restart the progress bar
      if (bars[i]) bars[i].classList.add('is-current');

      remaining = DUR;
      clearTimeout(timer); timer = null;
      if (canPlay()) schedule();
    }

    /* ---------- controls ---------- */
    bars.forEach(function (b, idx) { b.addEventListener('click', function () { show(idx, idx < i ? -1 : 1); }); });

    stage.addEventListener('mouseenter', function () { hold.hover = true; sync(); });
    stage.addEventListener('mouseleave', function () { hold.hover = false; sync(); });
    stage.addEventListener('focusin', function () { hold.focus = true; sync(); });
    stage.addEventListener('focusout', function () { hold.focus = false; sync(); });
    document.addEventListener('visibilitychange', function () { hold.hidden = document.hidden; sync(); });

    if ('IntersectionObserver' in window) {
      new IntersectionObserver(function (en) { hold.offscreen = !en[0].isIntersecting; sync(); }, { threshold: 0.2 }).observe(root);
    }

    if (reduceMotion) root.classList.add('is-static');
    root.setAttribute('data-theme', slides[0].getAttribute('data-theme') || 'light');
    playVideo(slides[0]);
    warm(slides[1 % n]);
    schedule();
  }

  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', init); else init();
})();
