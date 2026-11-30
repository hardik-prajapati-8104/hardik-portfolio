(function () {
  'use strict';

  document.getElementById('year').textContent = new Date().getFullYear();

  const journey = document.querySelector('.journey');
  const track = journey.querySelector('.journey__track');
  const bar = journey.querySelector('.journey__bar span');
  const slides = [...journey.querySelectorAll('.slide')];
  const buttons = [...journey.querySelectorAll('.journey__nav button')];

  // Sideways scroll only where there is room for it
  const roomy = window.matchMedia('(min-width: 992px) and (min-height: 640px) and (prefers-reduced-motion: no-preference)');
  let distance = 0;

  function update() {
    if (!journey.classList.contains('is-pinned')) return;
    const progress = Math.min(1, Math.max(0, -journey.getBoundingClientRect().top / distance || 0));
    const active = Math.round(progress * (slides.length - 1));

    // Move evenly from the first card to the last
    track.style.transform = `translateX(${-progress * distance}px)`;
    bar.style.transform = `scaleX(${progress})`;
    slides.forEach((s, i) => s.classList.toggle('is-active', i === active));
    buttons.forEach((b, i) => {
      b.classList.toggle('is-active', i === active);
      b.setAttribute('aria-current', i === active ? 'step' : 'false');
    });
  }

  function layout() {
    journey.classList.toggle('is-pinned', roomy.matches);
    track.style.transform = '';
    journey.style.height = '';
    if (roomy.matches) {
      distance = Math.max(1, track.scrollWidth - journey.clientWidth);
      journey.style.height = `${distance + window.innerHeight}px`;
      update();
    }
    if (window.AOS) AOS.refresh();
  }

  function goTo(index) {
    if (journey.classList.contains('is-pinned')) {
      const start = journey.getBoundingClientRect().top + window.scrollY;
      window.scrollTo({ top: start + distance * index / (slides.length - 1), behavior: 'smooth' });
    } else {
      slides[index].scrollIntoView({ behavior: 'smooth' });
    }
  }

  buttons.forEach(b => b.addEventListener('click', () => goTo(Number(b.dataset.step))));
  document.querySelectorAll('.node').forEach(node => node.addEventListener('click', event => {
    event.preventDefault();
    goTo(Number(node.dataset.step));
  }));

  window.addEventListener('scroll', update, { passive: true });
  window.addEventListener('resize', layout);
  window.addEventListener('load', layout);
  layout();

  if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
    document.querySelector('.roadmap svg').pauseAnimations();
  }
})();
