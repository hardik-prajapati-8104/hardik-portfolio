(function () {
  'use strict';

  const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  const clamp = n => Math.min(1, Math.max(0, n));
  document.getElementById('year').textContent = new Date().getFullYear();

  /* ---------- Story: split into words ---------- */
  const story = document.querySelector('.reveal');
  const words = story.textContent.trim().split(/\s+/).map(word => {
    const span = document.createElement('span');
    span.textContent = word;
    return span;
  });
  story.replaceChildren(...words.flatMap(span => [span, ' ']));

  /* ---------- Scroll-linked story and timeline ---------- */
  const timeline = document.querySelector('.tl');
  const fill = timeline.querySelector('.tl__line span');
  const items = timeline.querySelectorAll('.tl__item');

  function update() {
    const vh = window.innerHeight;
    const s = story.getBoundingClientRect();
    const read = clamp((vh * 0.85 - s.top) / (s.height + vh * 0.3));
    words.forEach((w, i) => w.classList.toggle('on', i < read * words.length));

    const t = timeline.getBoundingClientRect();
    const mark = vh * 0.65;
    fill.style.transform = `scaleY(${clamp((mark - t.top) / t.height)})`;
    items.forEach(item => {
      const box = item.getBoundingClientRect();
      item.classList.toggle('on', box.top + box.height / 2 < mark);
    });
  }
  window.addEventListener('scroll', update, { passive: true });
  window.addEventListener('resize', update);
  update();

  /* ---------- Expanding panels ---------- */
  const panels = document.querySelectorAll('.panel');
  const open = panel => panels.forEach(p => p.classList.toggle('is-open', p === panel));
  panels.forEach(p => ['mouseenter', 'focus', 'click'].forEach(e => p.addEventListener(e, () => open(p))));

  /* ---------- Count-up numbers ---------- */
  if (reduceMotion || !('IntersectionObserver' in window)) return;

  const observer = new IntersectionObserver(entries => entries.forEach(entry => {
    if (!entry.isIntersecting) return;
    observer.unobserve(entry.target);
    const el = entry.target;
    const end = Number(el.dataset.count);
    let start;
    requestAnimationFrame(function step(time) {
      start = start || time;
      const p = clamp((time - start) / 1600);
      el.textContent = Math.round(end * (1 - Math.pow(1 - p, 3)));
      if (p < 1) requestAnimationFrame(step);
    });
  }), { threshold: 0.6 });

  document.querySelectorAll('[data-count]').forEach(el => { el.textContent = '0'; observer.observe(el); });
})();
