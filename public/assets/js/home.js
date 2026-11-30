(function () {
  'use strict';

  const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  document.getElementById('year').textContent = new Date().getFullYear();

  /* ---------- Hero dot field: dots move away from the pointer ---------- */
  const canvas = document.getElementById('field');
  const ctx = canvas.getContext('2d');
  const mouse = { x: -999, y: -999 };
  let width = 0, height = 0, visible = true, frame = 0;

  function resize() {
    const ratio = window.devicePixelRatio || 1;
    width = canvas.clientWidth;
    height = canvas.clientHeight;
    canvas.width = width * ratio;
    canvas.height = height * ratio;
    ctx.setTransform(ratio, 0, 0, ratio, 0, 0);
    if (reduceMotion) draw(0);
  }

  function draw(time) {
    frame = 0;
    ctx.clearRect(0, 0, width, height);
    const gap = 36;
    for (let y = gap / 2; y < height; y += gap) {
      for (let x = gap / 2; x < width; x += gap) {
        const dx = x - mouse.x, dy = y - mouse.y;
        const dist = Math.hypot(dx, dy) || 1;
        const push = Math.max(0, 1 - dist / 160);
        const wave = reduceMotion ? 0 : Math.sin(time / 700 - (x + y) / 140);
        ctx.beginPath();
        ctx.arc(x + dx / dist * push * 28, y + dy / dist * push * 28, 2.4 + wave * 0.9 + push * 3, 0, Math.PI * 2);
        ctx.fillStyle = `rgba(97, 83, 230, ${0.22 + wave * 0.08 + push * 0.55})`;
        ctx.fill();
      }
    }
    if (!reduceMotion && visible) frame = requestAnimationFrame(draw);
  }

  const hero = document.querySelector('.h-hero');
  hero.addEventListener('pointermove', e => {
    const box = canvas.getBoundingClientRect();
    mouse.x = e.clientX - box.left;
    mouse.y = e.clientY - box.top;
  });
  hero.addEventListener('pointerleave', () => { mouse.x = mouse.y = -999; });
  window.addEventListener('resize', resize);
  resize();
  if (!reduceMotion) {
    // Pause drawing while the hero is off screen
    new IntersectionObserver(([entry]) => {
      visible = entry.isIntersecting;
      if (visible && !frame) frame = requestAnimationFrame(draw);
    }).observe(hero);
  }

  /* ---------- Buttons lean toward the mouse ---------- */
  if (!reduceMotion) document.querySelectorAll('.magnetic').forEach(button => {
    button.addEventListener('mousemove', e => {
      const b = button.getBoundingClientRect();
      button.style.translate = `${(e.clientX - b.left - b.width / 2) * 0.18}px ${(e.clientY - b.top - b.height / 2) * 0.35}px`;
    });
    button.addEventListener('mouseleave', () => { button.style.translate = ''; });
  });

  /* ---------- "How we work" cards: spotlight follows the pointer ---------- */
  document.querySelectorAll('.wwd-card').forEach(card => {
    card.addEventListener('pointermove', e => {
      const b = card.getBoundingClientRect();
      card.style.setProperty('--mx', `${e.clientX - b.left}px`);
      card.style.setProperty('--my', `${e.clientY - b.top}px`);
    });
  });

  /* ---------- Typing code ---------- */
  const typed = document.getElementById('typed');
  const code = '<section class="hero">\n  <h1>Your idea</h1>\n  <a class="btn">Start</a>\n</section>';
  if (reduceMotion) {
    typed.textContent = code;
  } else {
    let n = 0;
    (function type() {
      typed.textContent = code.slice(0, n);
      n = n > code.length ? 0 : n + 1;
      setTimeout(type, n > code.length ? 2200 : 55);
    })();
  }

  /* ---------- "Why now": active point drives the quote card ---------- */
  const whyItems = [...document.querySelectorAll('.why__item')];
  if (whyItems.length) {
    const whyQuotes = document.querySelectorAll('.why__quote');
    const whyDots = document.querySelectorAll('.why__dots i');
    const whyCard = document.querySelector('.why__card');
    let whyIndex = 0;

    function setWhy(i) {
      if (i === whyIndex) return;
      whyIndex = i;
      whyItems.forEach((el, n) => el.classList.toggle('is-active', n === i));
      whyQuotes.forEach((el, n) => el.classList.toggle('is-active', n === i));
      whyDots.forEach((el, n) => el.classList.toggle('is-active', n === i));
    }

    whyItems.forEach((el, i) => {
      el.addEventListener('mouseenter', () => setWhy(i));
      el.addEventListener('focusin', () => setWhy(i));
    });

    // While scrolling, the point closest to the middle of the screen is active
    function whyScroll() {
      const middle = window.innerHeight / 2;
      const gap = el => { const b = el.getBoundingClientRect(); return Math.abs(b.top + b.height / 2 - middle); };
      setWhy(whyItems.indexOf(whyItems.reduce((a, b) => gap(a) <= gap(b) ? a : b)));
    }
    window.addEventListener('scroll', whyScroll, { passive: true });

    // Gentle 3D tilt on the profile card
    if (!reduceMotion && window.matchMedia('(hover: hover)').matches) {
      whyCard.addEventListener('pointermove', e => {
        const b = whyCard.getBoundingClientRect();
        whyCard.style.setProperty('--ry', `${((e.clientX - b.left) / b.width - 0.5) * 8}deg`);
        whyCard.style.setProperty('--rx', `${(0.5 - (e.clientY - b.top) / b.height) * 6}deg`);
      });
      whyCard.addEventListener('pointerleave', () => {
        whyCard.style.setProperty('--rx', '0deg');
        whyCard.style.setProperty('--ry', '0deg');
      });
    }
  }

  /* ---------- "How it works": timeline fills step by step ---------- */
  const howSteps = [...document.querySelectorAll('.how__step')];
  if (howSteps.length) {
    let howTimers = [];

    function setHow(active) {
      howSteps.forEach((el, i) => {
        el.classList.toggle('is-on', i <= active);
        el.classList.toggle('is-passed', i < active);
        el.classList.toggle('is-current', i === active);
      });
    }
    function stopHow() { howTimers.forEach(clearTimeout); howTimers = []; }

    // Hover, focus or tap a step to jump to it
    howSteps.forEach((el, i) => {
      ['mouseenter', 'focusin', 'click'].forEach(type => el.addEventListener(type, () => { stopHow(); setHow(i); }));
    });

    // Play once when the card scrolls into view
    const howCard = document.querySelector('.how__card');
    if (reduceMotion || !('IntersectionObserver' in window)) {
      setHow(howSteps.length - 1);
    } else {
      const howObserver = new IntersectionObserver(([entry]) => {
        if (!entry.isIntersecting) return;
        howObserver.disconnect();
        howSteps.forEach((_, i) => howTimers.push(setTimeout(() => setHow(i), 700 + i * 1100)));
      }, { threshold: 0.3 });
      howObserver.observe(howCard);
    }
  }

  /* ---------- FAQ accordion (one open at a time) ---------- */
  const qaItems = [...document.querySelectorAll('.qa__item')];
  if (qaItems.length) {
    const qaButtons = qaItems.map(item => item.querySelector('.qa__q button'));

    function setQa(item, open) {
      item.classList.toggle('is-open', open);
      item.querySelector('.qa__q button').setAttribute('aria-expanded', open);
    }

    qaButtons.forEach((button, i) => {
      button.addEventListener('click', () => {
        const willOpen = !qaItems[i].classList.contains('is-open');
        qaItems.forEach(item => setQa(item, false));
        setQa(qaItems[i], willOpen);
      });

      // Arrow keys, Home and End move between questions
      button.addEventListener('keydown', e => {
        const move = { ArrowDown: i + 1, ArrowUp: i - 1, Home: 0, End: qaButtons.length - 1 }[e.key];
        if (move === undefined) return;
        e.preventDefault();
        qaButtons[(move + qaButtons.length) % qaButtons.length].focus();
      });
    });
  }

  /* ---------- Showcase: preview follows the text ---------- */
  const items = [...document.querySelectorAll('.show__item')];
  const screens = document.querySelectorAll('.show__screen');
  function showcase() {
    const middle = window.innerHeight / 2;
    const distance = el => { const b = el.getBoundingClientRect(); return Math.abs(b.top + b.height / 2 - middle); };
    const active = items.indexOf(items.reduce((a, b) => distance(a) <= distance(b) ? a : b));
    items.forEach((el, i) => el.classList.toggle('is-active', i === active));
    screens.forEach((el, i) => el.classList.toggle('is-active', i === active));
  }
  window.addEventListener('scroll', showcase, { passive: true });
  showcase();

  /* ---------- Brief builder ---------- */
  const form = document.getElementById('briefForm');
  const list = document.getElementById('briefList');
  const link = document.getElementById('briefSend');

  function row(text) {
    const li = document.createElement('li');
    const icon = document.createElement('i');
    icon.className = 'bi bi-check2-circle';
    li.append(icon, text);
    li.dataset.value = text;
    return li;
  }

  function brief() {
    const type = form.elements.type.value;
    const features = [...form.querySelectorAll('[name="feature"]:checked')].map(f => f.value);
    document.getElementById('briefType').textContent = type;

    // Keep existing rows so only new choices animate
    const old = new Map([...list.children].map(li => [li.dataset.value, li]));
    const wanted = features.length ? features : ['Choose the features you need'];
    list.replaceChildren(...wanted.map(text => old.get(text) || row(text)));

    const message = `Hello, I am interested in: ${type}.` +
      (features.length ? ` Features: ${features.join(', ')}.` : '');
    link.href = `contact.html?${new URLSearchParams({ service: type, message })}#message`;
  }
  form.addEventListener('change', brief);
  brief();
})();
