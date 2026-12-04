(function () {
  'use strict';

  const root = document.querySelector('.faq-page');
  if (!root) return;

  const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  const tabsBox = root.querySelector('.faq-tabs');
  const thumb = root.querySelector('.faq-tabs__thumb');
  const tabs = [...root.querySelectorAll('.faq-tab')];
  const panels = [...root.querySelectorAll('.faq-panel')];
  const keys = tabs.map(t => t.dataset.tab);

  /* ---------- AOS: cards in a freshly opened tab fade up again, one after another ---------- */
  function replayCards(panel) {
    if (!panel || reduceMotion) return;
    const cards = [...panel.querySelectorAll('.faq-item[data-aos]')];
    cards.forEach(el => el.classList.remove('aos-animate'));
    void panel.offsetWidth;                                  // flush so the transition restarts
    requestAnimationFrame(() => cards.forEach(el => el.classList.add('aos-animate')));
  }

  /* ---------- Tabs ---------- */
  function moveThumb(instant) {
    const active = tabs.find(t => t.classList.contains('is-active'));
    if (!active || !thumb) return;
    if (instant) thumb.style.transition = 'none';
    thumb.style.width = active.offsetWidth + 'px';
    thumb.style.transform = 'translateX(' + active.offsetLeft + 'px)';
    if (instant) { void thumb.offsetWidth; thumb.style.transition = ''; }
    tabsBox.classList.add('has-thumb');
  }

  function activate(key, opts) {
    opts = opts || {};
    if (!keys.includes(key)) return;
    tabs.forEach(t => {
      const on = t.dataset.tab === key;
      t.classList.toggle('is-active', on);
      t.setAttribute('aria-selected', on ? 'true' : 'false');
      t.tabIndex = on ? 0 : -1;
    });
    panels.forEach(p => { p.hidden = p.id !== 'panel-' + key; });
    replayCards(document.getElementById('panel-' + key));
    moveThumb(opts.instant);

    const tab = tabs[keys.indexOf(key)];
    if (opts.focus) tab.focus();
    if (opts.reveal && tab.scrollIntoView) tab.scrollIntoView({ inline: 'nearest', block: 'nearest', behavior: reduceMotion ? 'auto' : 'smooth' });
    if (opts.hash && history.replaceState) history.replaceState(null, '', '#' + key);
  }

  tabs.forEach(tab => {
    tab.addEventListener('click', () => activate(tab.dataset.tab, { reveal: true, hash: true }));
  });

  // Arrow keys / Home / End move between tabs (WAI-ARIA tabs pattern)
  tabsBox.addEventListener('keydown', e => {
    const i = keys.indexOf(document.activeElement && document.activeElement.dataset ? document.activeElement.dataset.tab : '');
    if (i < 0) return;
    let n = null;
    if (e.key === 'ArrowRight') n = (i + 1) % keys.length;
    else if (e.key === 'ArrowLeft') n = (i - 1 + keys.length) % keys.length;
    else if (e.key === 'Home') n = 0;
    else if (e.key === 'End') n = keys.length - 1;
    if (n === null) return;
    e.preventDefault();
    activate(keys[n], { focus: true, reveal: true, hash: true });
  });

  // Deep links: faq#pricing opens the Pricing tab
  const fromHash = () => location.hash.replace('#', '').toLowerCase();
  window.addEventListener('hashchange', () => { if (keys.includes(fromHash())) activate(fromHash(), { reveal: true }); });
  if (keys.includes(fromHash())) activate(fromHash(), { instant: true });
  else moveThumb(true);

  // Re-measure once web fonts are in (tab widths change) and on resize
  if (document.fonts && document.fonts.ready) document.fonts.ready.then(() => moveThumb(true));
  window.addEventListener('resize', () => moveThumb(true));
  window.addEventListener('load', () => moveThumb(true));

  /* ---------- Accordion (one open per category) ---------- */
  root.addEventListener('click', e => {
    const btn = e.target.closest('.faq-q button');
    if (!btn) return;
    const item = btn.closest('.faq-item');
    const panel = btn.closest('.faq-panel');
    const willOpen = !item.classList.contains('is-open');

    panel.querySelectorAll('.faq-item.is-open').forEach(o => {
      o.classList.remove('is-open');
      o.querySelector('.faq-q button').setAttribute('aria-expanded', 'false');
    });
    if (willOpen) {
      item.classList.add('is-open');
      btn.setAttribute('aria-expanded', 'true');
    }
  });
})();
