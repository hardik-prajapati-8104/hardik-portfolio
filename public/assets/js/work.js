(function () {
  'use strict';

  const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  document.getElementById('year').textContent = new Date().getFullYear();

  /* ---------- Rotating headline word ---------- */
  const word = document.querySelector('.swap__word');
  const list = ['character', 'purpose', 'movement', 'clarity'];
  let current = 0;
  if (!reduceMotion) setInterval(() => {
    word.classList.add('is-out');
    setTimeout(() => {
      current = (current + 1) % list.length;
      word.textContent = list[current];
      word.classList.remove('is-out');
    }, 380);
  }, 2600);

  /* ---------- Floating screens follow the mouse ---------- */
  const floats = document.querySelectorAll('.float');
  if (!reduceMotion) document.querySelector('.w-hero').addEventListener('mousemove', e => {
    const x = e.clientX / window.innerWidth - 0.5;
    const y = e.clientY / window.innerHeight - 0.5;
    floats.forEach(f => {
      f.style.transform = `translate(${x * f.dataset.depth}px, ${y * f.dataset.depth}px)`;
    });
  });

  /* ---------- Filters with smooth re-layout ---------- */
  const items = [...document.querySelectorAll('.work-item')];
  const filters = document.querySelectorAll('.filter');

  filters.forEach(button => button.addEventListener('click', () => {
    const key = button.dataset.filter;
    filters.forEach(b => {
      b.classList.toggle('is-active', b === button);
      b.setAttribute('aria-pressed', b === button);
    });

    // Remember positions, change the list, then animate from old to new
    const before = new Map(items.filter(i => !i.classList.contains('is-hidden'))
      .map(i => [i, i.getBoundingClientRect()]));
    items.forEach(i => i.classList.toggle('is-hidden', key !== 'all' && !i.dataset.cat.split(' ').includes(key)));
    const shown = items.filter(i => !i.classList.contains('is-hidden'));
    document.getElementById('filterStatus').textContent = `${shown.length} projects shown`;

    if (!reduceMotion) shown.forEach((item, n) => {
      const now = item.getBoundingClientRect();
      const old = before.get(item);
      const from = old
        ? { transform: `translate(${old.left - now.left}px, ${old.top - now.top}px)` }
        : { opacity: 0, transform: 'translateY(40px) scale(.94)' };
      item.animate([from, { opacity: 1, transform: 'none' }],
        { duration: 600, delay: old ? 0 : n * 60, easing: 'cubic-bezier(.2,.8,.2,1)', fill: 'backwards' });
    });
    if (window.AOS) AOS.refresh();
  }));

  /* ---------- Cursor label ---------- */
  const cursor = document.querySelector('.cursor');
  let point = null;
  function moveCursor() {
    if (!point) return;
    const over = document.elementFromPoint(point.x, point.y);
    cursor.style.transform = `translate(${point.x}px, ${point.y}px)`;
    cursor.classList.toggle('is-visible', !!(over && over.closest('.project')));
  }
  document.addEventListener('pointermove', e => {
    if (e.pointerType !== 'mouse') return;
    point = { x: e.clientX, y: e.clientY };
    moveCursor();
  });
  window.addEventListener('scroll', moveCursor, { passive: true });
  document.documentElement.addEventListener('mouseleave', () => cursor.classList.remove('is-visible'));

  /* ---------- Project popup ---------- */
  document.getElementById('projectModal').addEventListener('show.bs.modal', e => {
    const card = e.relatedTarget;
    const data = card.dataset;
    cursor.classList.remove('is-visible');
    point = null;
    document.getElementById('modalTitle').textContent = data.title;
    document.getElementById('modalType').textContent = `${data.type} · Concept`;
    document.getElementById('modalText').textContent = data.text;
    document.getElementById('modalMock').replaceChildren(card.querySelector('.mock').cloneNode(true));
    document.getElementById('modalFeatures').replaceChildren(...data.features.split('|').map(text => {
      const li = document.createElement('li');
      li.textContent = text;
      return li;
    }));
  });

  /* ---------- Before / after slider ---------- */
  const compare = document.querySelector('.compare');
  compare.querySelector('input').addEventListener('input', e => {
    compare.style.setProperty('--pos', `${e.target.value}%`);
  });
})();
