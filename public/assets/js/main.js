(function () {
  'use strict';

  const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  /* ---------- AOS ---------- */
  if (window.AOS) {
    AOS.init({ duration: 800, easing: 'ease-out-cubic', once: true, offset: 0, disable: reduceMotion });
  } else {
    // Keep content visible if AOS fails to load
    document.querySelectorAll('[data-aos]').forEach(el => el.removeAttribute('data-aos'));
  }

  /* ---------- Floating nav: open / close ---------- */
  const nav = document.getElementById('siteNav');
  const toggle = nav.querySelector('.site-nav__toggle');
  const panel = document.getElementById('menuPanel');
  const links = [...nav.querySelectorAll('.site-nav__link')];
  const behind = document.querySelectorAll('body > main, body > section, body > footer');

  // Stagger order for the open animation (links first, then the intro block)
  links.forEach((link, i) => link.parentElement.style.setProperty('--i', i));
  nav.querySelectorAll('.site-nav__intro > *').forEach((el, i) => el.style.setProperty('--i', links.length + i));

  // Mark the link that matches the current page
  const clean = path => path.replace(/\/+$/, '').toLowerCase();
  const current = clean(location.pathname);
  const match = links.find(a => clean(a.pathname) === current);
  if (match) { match.classList.add('is-active'); match.setAttribute('aria-current', 'page'); }

  const isOpen = () => document.body.classList.contains('menu-open');

  function setMenu(open) {
    document.body.classList.toggle('menu-open', open);
    toggle.setAttribute('aria-expanded', open);
    toggle.setAttribute('aria-label', open ? 'Close menu' : 'Open menu');
    panel.inert = !open;                       // keep closed links out of the tab order
    behind.forEach(el => { el.inert = open; });
  }

  toggle.addEventListener('click', () => setMenu(!isOpen()));
  document.querySelector('[data-menu-close]').addEventListener('click', () => setMenu(false));
  links.forEach(link => link.addEventListener('click', () => setMenu(false)));
  nav.querySelector('.site-nav__cta').addEventListener('click', () => setMenu(false));

  document.addEventListener('keydown', e => {
    if (e.key === 'Escape' && isOpen()) { setMenu(false); toggle.focus(); }
  });

  /* ---------- Nav shadow once the page is scrolled ---------- */
  function onScroll() {
    const y = Math.max(0, window.scrollY);
    nav.classList.toggle('is-scrolled', y > 30);
    document.body.classList.toggle('scrolled', y > 30);
  }
  window.addEventListener('scroll', onScroll, { passive: true });
  onScroll();

  /* ---------- Animated dot grid ---------- */
  const canvas = document.getElementById('dotGrid');
  if (!canvas) return;               // home page only
  const ctx = canvas.getContext('2d');
  const W = 400, H = 380, COLS = 9, ROWS = 8, GAP_X = 42, GAP_Y = 45;
  const ratio = window.devicePixelRatio || 1;
  const mouse = { x: -999, y: -999 };

  canvas.width = W * ratio;
  canvas.height = H * ratio;
  canvas.style.width = W + 'px';
  ctx.scale(ratio, ratio);

  function draw(time) {
    ctx.clearRect(0, 0, W, H);
    for (let r = 0; r < ROWS; r++) {
      for (let c = 0; c < COLS; c++) {
        const x = 32 + c * GAP_X;
        const y = 32 + r * GAP_Y;
        const dist = Math.hypot(x - W / 2, y - H / 2);
        const fade = Math.max(0, 1 - dist / 205);                 // soft circle
        const wave = reduceMotion ? 0 : Math.sin(time / 600 - dist / 35);
        const near = Math.max(0, 1 - Math.hypot(x - mouse.x, y - mouse.y) / 90);

        const alpha = Math.min(1, fade * (0.24 + wave * 0.08) + near * 0.5);
        ctx.beginPath();
        ctx.arc(x, y, 7 + wave * 0.8 * fade + near * 3, 0, Math.PI * 2);
        ctx.fillStyle = `rgba(97, 83, 230, ${Math.max(0, alpha)})`;
        ctx.fill();
      }
    }
    if (!reduceMotion) requestAnimationFrame(draw);
  }

  window.addEventListener('mousemove', e => {
    const box = canvas.getBoundingClientRect();
    if (!box.width) return;
    mouse.x = (e.clientX - box.left) * (W / box.width);
    mouse.y = (e.clientY - box.top) * (H / box.height);
  });

  requestAnimationFrame(draw);
})();
