(function () {
  'use strict';

  const box = document.querySelector('.xp');
  if (!box) return;

  const tabs = [...box.querySelectorAll('.xp__tab')];
  const play = document.querySelector('.xp__play');
  const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  const state = { user: reduceMotion, hover: false, focus: false, hidden: true };

  // The progress bar runs only when nothing is holding it
  function sync() {
    box.classList.toggle('is-paused', state.user || state.hover || state.focus || state.hidden);
    box.classList.toggle('is-manual', reduceMotion);
    play.setAttribute('aria-pressed', state.user);
    play.querySelector('i').className = `bi bi-${state.user ? 'play' : 'pause'}-fill`;
    play.querySelector('span').textContent = state.user ? 'Play' : 'Pause';
  }

  // When a bar fills up, open the next role
  box.addEventListener('animationend', event => {
    if (event.animationName !== 'xpFill') return;
    const index = tabs.indexOf(event.target.closest('.xp__tab'));
    bootstrap.Tab.getOrCreateInstance(tabs[(index + 1) % tabs.length]).show();
  });

  play.addEventListener('click', () => { state.user = !state.user; sync(); });
  box.addEventListener('pointerenter', e => { if (e.pointerType === 'mouse') { state.hover = true; sync(); } });
  box.addEventListener('pointerleave', () => { state.hover = false; sync(); });
  // Pause for keyboard users while they are inside the section
  box.addEventListener('focusin', e => { state.focus = e.target.matches(':focus-visible'); sync(); });
  box.addEventListener('focusout', e => { if (!box.contains(e.relatedTarget)) { state.focus = false; sync(); } });

  if ('IntersectionObserver' in window) {
    new IntersectionObserver(([entry]) => { state.hidden = !entry.isIntersecting; sync(); }, { threshold: 0.35 }).observe(box);
  } else {
    state.hidden = false;
  }
  sync();
})();
