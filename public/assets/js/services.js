(function () {
  'use strict';

  const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  const canHover = window.matchMedia('(hover: hover)').matches;

  /* ---------- Hero: floating elements follow the pointer ---------- */
  const hero = document.querySelector('.svc-hero');
  if (hero && !reduceMotion && canHover) {
    const floats = [...hero.querySelectorAll('.svc-float')];
    let targetX = 0, targetY = 0, x = 0, y = 0, running = false;

    function frame() {
      x += (targetX - x) * 0.08;
      y += (targetY - y) * 0.08;
      floats.forEach(el => {
        const depth = +el.dataset.depth || 20;
        el.style.setProperty('--tx', `${(x * depth).toFixed(2)}px`);
        el.style.setProperty('--ty', `${(y * depth).toFixed(2)}px`);
      });
      if (Math.abs(targetX - x) > 0.001 || Math.abs(targetY - y) > 0.001) requestAnimationFrame(frame);
      else running = false;
    }

    hero.addEventListener('pointermove', e => {
      const box = hero.getBoundingClientRect();
      targetX = (e.clientX - box.left) / box.width - 0.5;
      targetY = (e.clientY - box.top) / box.height - 0.5;
      if (!running) { running = true; requestAnimationFrame(frame); }
    });
    hero.addEventListener('pointerleave', () => {
      targetX = 0; targetY = 0;
      if (!running) { running = true; requestAnimationFrame(frame); }
    });
  }

  /* ---------- Hero: stats count up ---------- */
  document.querySelectorAll('[data-count]').forEach(el => {
    const end = +el.dataset.count;
    if (reduceMotion || !end) return;
    el.textContent = '0';
    const start = performance.now() + 900;          // wait for the pop-in
    (function tick(now) {
      const t = Math.min(1, Math.max(0, (now - start) / 1300));
      el.textContent = Math.round(end * (1 - Math.pow(1 - t, 3)));
      if (t < 1) requestAnimationFrame(tick);
    })(performance.now());
  });

  /* ---------- Services carousel ---------- */
  const carousel = document.querySelector('.svc-carousel');
  if (!carousel) return;
  const track = carousel.querySelector('.svc-track');
  const cards = [...track.children];
  const prev = carousel.querySelector('.svc-arrow--prev');
  const next = carousel.querySelector('.svc-arrow--next');
  const fill = carousel.querySelector('.svc-progress span');

  // Cards animate in when the carousel scrolls into view
  if ('IntersectionObserver' in window && !reduceMotion) {
    const io = new IntersectionObserver(([entry]) => {
      if (!entry.isIntersecting) return;
      carousel.classList.add('is-in');
      io.disconnect();
    }, { threshold: 0.2 });
    io.observe(carousel);
  } else {
    carousel.classList.add('is-in');
  }

  function step() {
    const gap = parseFloat(getComputedStyle(track).columnGap) || 0;
    return cards[0].getBoundingClientRect().width + gap;
  }

  function maxScroll() { return Math.max(0, track.scrollWidth - track.clientWidth); }

  function update() {
    const pos = track.scrollLeft;
    fill.style.transform = `scaleX(${Math.min(1, (pos + track.clientWidth) / track.scrollWidth).toFixed(3)})`;
  }

  // Move one card forward / back. At either end the carousel wraps around,
  // so the arrows and the autoplay never get stuck.
  function go(dir) {
    const max = maxScroll();
    const pos = track.scrollLeft;
    let left;
    if (dir > 0) left = pos >= max - 6 ? 0 : Math.min(max, (Math.round(pos / step()) + 1) * step());
    else left = pos <= 6 ? max : Math.max(0, (Math.round(pos / step()) - 1) * step());
    track.scrollTo({ left, behavior: 'smooth' });
  }

  /* ---------- Autoplay ---------- */
  const AUTO_DELAY = 4500;                      // ms each card group stays on screen
  const hold = new Set();                       // reasons autoplay is paused
  let timer = null;

  function stopAuto() { clearTimeout(timer); timer = null; }
  function startAuto() {
    stopAuto();
    if (reduceMotion || hold.size) return;      // respect reduced-motion + any active pause
    timer = setTimeout(() => { go(1); startAuto(); }, AUTO_DELAY);
  }
  function pause(reason) { hold.add(reason); stopAuto(); }
  function resume(reason) { hold.delete(reason); startAuto(); }

  // Manual use restarts the full delay so the slide never jumps right after a click
  prev.addEventListener('click', () => { go(-1); startAuto(); });
  next.addEventListener('click', () => { go(1); startAuto(); });
  track.addEventListener('scroll', () => requestAnimationFrame(update), { passive: true });
  window.addEventListener('resize', () => { update(); startAuto(); });

  track.addEventListener('keydown', e => {
    if (e.key === 'ArrowRight') { e.preventDefault(); go(1); startAuto(); }
    if (e.key === 'ArrowLeft') { e.preventDefault(); go(-1); startAuto(); }
  });

  // Pause while the visitor is interacting with the carousel
  carousel.addEventListener('pointerenter', e => { if (e.pointerType === 'mouse') pause('hover'); });
  carousel.addEventListener('pointerleave', e => { if (e.pointerType === 'mouse') resume('hover'); });
  carousel.addEventListener('focusin', () => pause('focus'));
  carousel.addEventListener('focusout', e => { if (!carousel.contains(e.relatedTarget)) resume('focus'); });
  track.addEventListener('touchstart', () => pause('touch'), { passive: true });
  track.addEventListener('touchend', () => setTimeout(() => resume('touch'), 1200), { passive: true });
  track.addEventListener('touchcancel', () => resume('touch'), { passive: true });

  // Pause when the tab is hidden or the carousel is off screen
  document.addEventListener('visibilitychange', () => { document.hidden ? pause('tab') : resume('tab'); });
  if ('IntersectionObserver' in window) {
    new IntersectionObserver(([entry]) => { entry.isIntersecting ? resume('offscreen') : pause('offscreen'); },
      { threshold: 0.35 }).observe(carousel);
  } else {
    startAuto();
  }

  // Drag to scroll with a mouse (touch screens already scroll natively)
  let startX = 0, startLeft = 0, dragging = false, moved = false;
  track.addEventListener('pointerdown', e => {
    if (e.pointerType !== 'mouse' || e.button !== 0) return;
    dragging = true; moved = false; startX = e.clientX; startLeft = track.scrollLeft;
    pause('drag');
  });
  window.addEventListener('pointermove', e => {
    if (!dragging) return;
    const dx = e.clientX - startX;
    if (!moved && Math.abs(dx) > 5) { moved = true; track.classList.add('is-drag'); }
    if (moved) track.scrollLeft = startLeft - dx;
  });
  window.addEventListener('pointerup', () => {
    if (!dragging) return;
    dragging = false;
    resume('drag');
    if (moved) {
      track.classList.remove('is-drag');
      // snap to the nearest card
      track.scrollTo({ left: Math.round(track.scrollLeft / step()) * step(), behavior: 'smooth' });
    }
  });
  track.addEventListener('click', e => { if (moved) { e.preventDefault(); moved = false; } }, true);

  update();
})();
