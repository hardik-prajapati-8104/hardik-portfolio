/* Home hero slider: content + buttons slide automatically, the stats bar stays fixed */
(function () {
  const root = document.getElementById('hsHero');
  if (!root) return;

  const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  const slides = Array.from(root.querySelectorAll('.hs__slide'));
  const dots = Array.from(root.querySelectorAll('.hs__dotbtn'));
  const DURATION = 6500;                       // ms each slide stays on screen
  let index = 0, timer = null, leaveTimer = null;
  root.style.setProperty('--hs-dur', DURATION + 'ms');

  /* dot cluster on the left (decor) */
  const cluster = root.querySelector('.hs__cluster');
  if (cluster) {
    const frag = document.createDocumentFragment();
    const cx = 52, cy = 46;
    for (let i = 0; i < 230; i++) {
      const a = Math.random() * Math.PI * 2;
      const r = Math.pow(Math.random(), 1.9) * 42;           // dense core, sparse edge
      const d = document.createElement('i');
      d.className = 'hs__dot';
      d.style.cssText = '--x:' + (cx + Math.cos(a) * r * 0.8).toFixed(2) + '%;--y:' + (cy + Math.sin(a) * r).toFixed(2) + '%;' +
        '--s:' + (3 + Math.random() * (r < 14 ? 6 : 4)).toFixed(1) + 'px;--t:' + (4 + Math.random() * 5).toFixed(1) + 's;' +
        '--dl:-' + (Math.random() * 6).toFixed(1) + 's;--mx:' + (Math.random() * 14 - 7).toFixed(1) + 'px;--my:' + (Math.random() * 14 - 7).toFixed(1) + 'px';
      frag.appendChild(d);
    }
    cluster.appendChild(frag);
  }

  function show(next, first) {
    next = (next + slides.length) % slides.length;
    const prev = slides[index];
    if (!first && next === index) return;

    if (!first) {
      prev.classList.remove('is-active');
      prev.classList.add('is-leaving');
      clearTimeout(leaveTimer);
      leaveTimer = setTimeout(function () { prev.classList.remove('is-leaving'); }, 480);
    }
    index = next;
    const delay = first ? 0 : (reduceMotion ? 0 : 420);   // let the old content leave first
    setTimeout(function () {
      slides.forEach(function (s, i) {
        const on = i === index;
        s.classList.toggle('is-active', on);
        s.setAttribute('aria-hidden', on ? 'false' : 'true');
        if (!on) s.setAttribute('inert', ''); else s.removeAttribute('inert');
      });
    }, delay);

    dots.forEach(function (d, i) {
      d.classList.remove('is-active', 'is-done');
      d.setAttribute('aria-current', i === index ? 'true' : 'false');
      if (i < index) d.classList.add('is-done');
    });
    // restart the progress bar of the current dot
    void root.offsetWidth;
    dots[index].classList.add('is-active');
    schedule();
  }

  function schedule() {
    clearTimeout(timer);
    if (root.classList.contains('is-paused')) return;
    timer = setTimeout(function () { show(index + 1); }, DURATION);
  }
  function pause()  { root.classList.add('is-paused'); clearTimeout(timer); }
  // resume restarts the current slide timer cleanly
  function restart() { root.classList.remove('is-paused'); const i = index; dots[i].classList.remove('is-active'); void root.offsetWidth; dots[i].classList.add('is-active'); schedule(); }

  dots.forEach(function (d, i) { d.addEventListener('click', function () { show(i); }); });

  const stage = root.querySelector('.hs__stage');
  stage.addEventListener('mouseenter', pause);
  stage.addEventListener('mouseleave', restart);
  stage.addEventListener('focusin', pause);
  stage.addEventListener('focusout', restart);
  document.addEventListener('visibilitychange', function () { document.hidden ? pause() : restart(); });

  // swipe on touch screens
  let sx = null;
  stage.addEventListener('touchstart', function (e) { sx = e.touches[0].clientX; }, { passive: true });
  stage.addEventListener('touchend', function (e) {
    if (sx === null) return;
    const dx = e.changedTouches[0].clientX - sx; sx = null;
    if (Math.abs(dx) > 50) show(index + (dx < 0 ? 1 : -1));
  }, { passive: true });

  show(0, true);
})();
