(function () {
  'use strict';

  const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  document.getElementById('year').textContent = new Date().getFullYear();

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
  if (!typed) {
    // nothing to type on this page
  } else if (reduceMotion) {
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

  /* ---------- "How we work": roadmap plays once when it scrolls into view ---------- */
  const hwSteps = document.querySelector('.hw__steps');
  if (hwSteps) {
    if (reduceMotion || !('IntersectionObserver' in window)) {
      hwSteps.classList.add('is-in');
    } else {
      const hwObserver = new IntersectionObserver(([entry]) => {
        if (!entry.isIntersecting) return;
        hwObserver.disconnect();
        hwSteps.classList.add('is-in');
      }, { threshold: 0.25 });
      hwObserver.observe(hwSteps);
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
    if (!items.length) return;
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
  if (form) {
    form.addEventListener('change', brief);
    brief();
  }

    /* ---------- Technologies: category tabs ---------- */
  const techTabs = [...document.querySelectorAll('.tech__tab')];
  if (techTabs.length) {
    const techPanels = techTabs.map(tab => document.getElementById(tab.getAttribute('aria-controls')));

    function showTech(index, focus) {
      techTabs.forEach((tab, i) => {
        const on = i === index;
        tab.classList.toggle('is-active', on);
        tab.setAttribute('aria-selected', String(on));
        tab.tabIndex = on ? 0 : -1;
        techPanels[i].classList.toggle('is-active', on);
        techPanels[i].setAttribute('aria-hidden', String(!on));
        techPanels[i].querySelectorAll('a').forEach(a => { a.tabIndex = on ? 0 : -1; });
      });
      if (focus) techTabs[index].focus();
      // On phones the pill row scrolls so the chosen tab stays in view
      techTabs[index].scrollIntoView({ block: 'nearest', inline: 'nearest', behavior: reduceMotion ? 'auto' : 'smooth' });
    }

    techTabs.forEach((tab, i) => {
      tab.addEventListener('click', () => showTech(i, false));
      tab.addEventListener('keydown', e => {
        const last = techTabs.length - 1;
        const next = { ArrowDown: i + 1, ArrowRight: i + 1, ArrowUp: i - 1, ArrowLeft: i - 1, Home: 0, End: last }[e.key];
        if (next === undefined) return;
        e.preventDefault();
        showTech((next + techTabs.length) % techTabs.length, true);
      });
    });
  }

  /* ---------- Our Journey: the line fills and each step lights up as you scroll ---------- */
  const jrList = document.querySelector('.jr__list');
  if (jrList) {
    const jrItems = [...jrList.querySelectorAll('.jr__item')];
    const jrDots = jrItems.map(item => item.querySelector('.jr__dot'));
    let jrTicking = false;

    function jrMeasure() {
      // Centre of the first and last dot, measured from the top of the list
      const top = jrList.getBoundingClientRect().top;
      const centre = dot => { const b = dot.getBoundingClientRect(); return b.top - top + b.height / 2; };
      const first = centre(jrDots[0]);
      const last = centre(jrDots[jrDots.length - 1]);
      jrList.style.setProperty('--t', `${first}px`);
      jrList.style.setProperty('--b', `${jrList.offsetHeight - last}px`);
      return { first, last };
    }

    function jrUpdate() {
      jrTicking = false;
      const { first, last } = jrMeasure();
      const trigger = window.innerHeight * 0.55;         // the "reading line" on screen
      const reached = trigger - jrList.getBoundingClientRect().top;
      jrList.style.setProperty('--fill', `${Math.max(0, Math.min(reached - first, last - first))}px`);
      jrItems.forEach((item, i) => item.classList.toggle('is-reached', reduceMotion || jrDots[i].getBoundingClientRect().top < trigger));
    }

    const jrQueue = () => { if (!jrTicking) { jrTicking = true; requestAnimationFrame(jrUpdate); } };
    window.addEventListener('scroll', jrQueue, { passive: true });
    window.addEventListener('resize', jrQueue);
    window.addEventListener('load', jrQueue);
    jrUpdate();
  }

  
  /* ---------- Our Blogs: arrows change the featured article and the two listed below ---------- */
  const blgSlides = [...document.querySelectorAll('.blg__slide')];
  if (blgSlides.length) {
    const blgItems = [...document.querySelectorAll('.blg__item')];
    const blgList = document.querySelector('.blg__list');
    const blgCount = document.querySelector('.blg__count b');
    const total = blgSlides.length;
    let blgIndex = 0;

    function showBlog(next, animate) {
      blgIndex = (next + total) % total;
      blgSlides.forEach((slide, i) => {
        const on = i === blgIndex;
        slide.classList.toggle('is-active', on);
        slide.tabIndex = on ? 0 : -1;
        slide.setAttribute('aria-hidden', String(!on));
      });
      // The list always shows the two articles that follow the featured one
      blgItems.forEach((item, i) => {
        const pos = (i - blgIndex - 1 + total) % total;
        item.style.order = pos;
        item.hidden = pos > 1;
        item.classList.toggle('is-last', pos === 1);
        item.querySelectorAll('a').forEach(a => { a.tabIndex = pos > 1 ? -1 : 0; });
      });
      blgCount.textContent = String(blgIndex + 1).padStart(2, '0');
      if (animate && !reduceMotion) {
        blgList.classList.remove('is-swap');
        void blgList.offsetWidth;                          // restart the animation
        blgList.classList.add('is-swap');
      }
    }

    document.querySelector('.blg__arrow--prev').addEventListener('click', () => showBlog(blgIndex - 1, true));
    document.querySelector('.blg__arrow--next').addEventListener('click', () => showBlog(blgIndex + 1, true));
    showBlog(0, false);
  }

  /* Hero headline: typewriter that cycles through the phrases */
  (function () {
    const box = document.querySelector('.hx-type');
    if (!box) return;
    const out = box.querySelector('.hx-type__text');
    let phrases = [];
    try { phrases = JSON.parse(box.getAttribute('data-phrases') || '[]'); } catch (e) {}
    if (!phrases.length || reduceMotion) return;   // reduced motion: keep the first phrase, no typing
    let i = 0, n = 0, deleting = false;
    function tick() {
      if (document.hidden) { setTimeout(tick, 400); return; }
      const word = phrases[i];
      n += deleting ? -1 : 1;
      out.textContent = word.slice(0, n) || '\u200b';
      box.classList.toggle('is-typing', n > 0 && n < word.length);
      let wait = deleting ? 32 : 70 + Math.random() * 55;
      if (!deleting && n === word.length) { deleting = true; wait = 1900; }
      else if (deleting && n === 0) { deleting = false; i = (i + 1) % phrases.length; wait = 380; }
      setTimeout(tick, wait);
    }
    n = phrases[0].length; deleting = true;      // first phrase is already shown: pause, then erase it
    setTimeout(tick, 1900);
  })();
})();
