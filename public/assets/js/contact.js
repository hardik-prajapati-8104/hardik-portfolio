(function () {
  'use strict';

  // Footer year (this file loads on every page)
  const year = document.getElementById('year');
  if (year) year.textContent = new Date().getFullYear();

  const form = document.getElementById('contactForm');
  if (!form) return;                                   // not the contact page

  /* ---------- Elements ---------- */
  const $ = (sel, root = document) => root.querySelector(sel);
  const tabs = [...form.querySelectorAll('.bk-tab')];
  const panels = [...form.querySelectorAll('.bk-panel')];
  const backBtn = $('#bkBack');
  const nextBtn = $('#bkNext');
  const submitBtn = $('#bkSubmit');
  const progress = $('#bkProgress');
  const status = $('.form-status', form);
  const spinner = $('.spinner-border', submitBtn);
  const label = $('.btn-send__label', submitBtn);
  const message = $('#msg');
  const count = $('#count');
  const card = $('#bookingCard');
  const done = $('#bkDone');
  const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  // Which text fields belong to which step
  const stepFields = [
    ['name', 'email', 'phone', 'company'].map(id => document.getElementById(id)),
    [], [],
    [message]
  ];
  const allFields = stepFields.flat();

  let current = 0;

  /* ---------- Pre-fill from the brief builder on the home page ---------- */
  const query = new URLSearchParams(window.location.search);
  const wanted = query.get('service');
  const boxes = [...form.querySelectorAll('[name="service"]')];
  if (wanted && boxes.some(b => b.value === wanted)) boxes.forEach(b => { b.checked = b.value === wanted; });
  if (query.get('message')) {
    message.value = query.get('message').slice(0, message.maxLength);
    count.textContent = message.value.length;
  }

  /* ---------- Validation ---------- */
  const errors = {
    name: 'Please enter your name (at least 2 characters).',
    email: 'Please enter a valid email address.',
    phone: 'Please enter a valid phone number.',
    msg: 'Please write at least 10 characters.'
  };

  function validate(field) {
    const value = field.value.trim();                  // spaces alone do not count
    const tooShort = field.minLength > 0 && value.length < field.minLength;
    const ok = field.checkValidity() && !((field.required || value) && tooShort);
    field.classList.toggle('is-invalid', !ok);
    field.classList.toggle('is-valid', ok && value !== '');
    field.setAttribute('aria-invalid', String(!ok));
    field.parentElement.querySelector('.invalid-feedback').textContent = ok ? '' : errors[field.id] || '';
    return ok;
  }

  function validateStep(i) {
    const invalid = stepFields[i].filter(f => !validate(f));
    if (invalid.length) {
      shake();
      invalid[0].focus();
    }
    return !invalid.length;
  }

  function shake() {
    card.classList.remove('shake');
    void card.offsetWidth;                             // restart animation
    card.classList.add('shake');
  }

  allFields.forEach(field => {
    field.addEventListener('blur', () => { if (field.value) validate(field); });
    field.addEventListener('input', () => { if (field.classList.contains('is-invalid')) validate(field); });
  });
  message.addEventListener('input', () => { count.textContent = message.value.length; });

  function showStatus(text, isError) {
    status.classList.toggle('is-error', !!isError);
    status.textContent = text;
  }

  /* ---------- Calendar ---------- */
  const calGrid = $('#calGrid');
  const calTitle = $('#calTitle');
  const calPrev = $('#calPrev');
  const calNext = $('#calNext');
  const slotList = $('#slotList');
  const slotHint = $('#slotHint');
  const slotToggle = $('#slotToggle');
  const sched = $('.bk-sched');
  const schedText = $('#schedText');
  const dateValue = $('#dateValue');

  const MAX_DAYS_AHEAD = 90;
  const startOfDay = d => new Date(d.getFullYear(), d.getMonth(), d.getDate());
  const today = startOfDay(new Date());
  const maxDate = new Date(today); maxDate.setDate(maxDate.getDate() + MAX_DAYS_AHEAD);
  const sameDay = (a, b) => a && b && a.getTime() === b.getTime();
  const fmtDate = d => d.toLocaleDateString('en-GB', { weekday: 'short', day: 'numeric', month: 'long', year: 'numeric' });

  let view = new Date(today.getFullYear(), today.getMonth(), 1);
  let selectedDate = null;
  let selectedTime = '';

  // Opening hours: Mon–Fri 10–7, Sat 10–2, Sun closed
  const SLOTS = {
    weekday: [['10:00 AM', 600], ['11:30 AM', 690], ['1:00 PM', 780], ['3:30 PM', 930], ['5:30 PM', 1050]],
    saturday: [['10:00 AM', 600], ['11:30 AM', 690], ['1:00 PM', 780]]
  };
  const slotsFor = date => {
    const day = date.getDay();
    if (day === 0) return [];
    let list = day === 6 ? SLOTS.saturday : SLOTS.weekday;
    if (sameDay(date, today)) {
      const now = new Date();
      const mins = now.getHours() * 60 + now.getMinutes() + 30;   // 30 min notice
      list = list.filter(([, m]) => m > mins);
    }
    return list;
  };

  function renderCalendar() {
    calTitle.textContent = view.toLocaleDateString('en-GB', { month: 'long', year: 'numeric' });
    calPrev.disabled = view <= new Date(today.getFullYear(), today.getMonth(), 1);
    calNext.disabled = new Date(view.getFullYear(), view.getMonth() + 1, 1) > maxDate;

    const offset = (new Date(view.getFullYear(), view.getMonth(), 1).getDay() + 6) % 7;   // Monday first
    const total = new Date(view.getFullYear(), view.getMonth() + 1, 0).getDate();
    const frag = document.createDocumentFragment();

    for (let i = 0; i < offset; i++) {
      const pad = document.createElement('span');
      pad.className = 'bk-day is-pad';
      frag.appendChild(pad);
    }
    for (let n = 1; n <= total; n++) {
      const date = new Date(view.getFullYear(), view.getMonth(), n);
      const btn = document.createElement('button');
      btn.type = 'button';
      btn.className = 'bk-day';
      btn.textContent = n;
      btn.dataset.date = date.getTime();
      btn.setAttribute('aria-label', fmtDate(date));
      const closed = date < today || date > maxDate || date.getDay() === 0 || (sameDay(date, today) && !slotsFor(date).length);
      btn.disabled = closed;
      if (sameDay(date, today)) btn.classList.add('is-today');
      if (sameDay(date, selectedDate)) { btn.classList.add('is-selected'); btn.setAttribute('aria-pressed', 'true'); }
      frag.appendChild(btn);
    }
    calGrid.replaceChildren(frag);
  }

  function renderSlots() {
    slotList.replaceChildren();
    if (!selectedDate) { slotHint.textContent = 'Pick a date to see available times.'; return; }
    const list = slotsFor(selectedDate);
    slotHint.textContent = list.length ? '' : 'No more slots on this day. Please choose another date.';
    list.forEach(([text], i) => {
      const row = document.createElement('label');
      row.className = 'bk-slot';
      row.style.animationDelay = `${i * 60}ms`;
      row.innerHTML = '<i class="bi bi-clock"></i><span></span><input type="radio" name="time"><span class="bk-radio" aria-hidden="true"></span>';
      row.querySelector('span').textContent = text;
      const input = row.querySelector('input');
      input.value = text;
      input.checked = text === selectedTime;
      slotList.appendChild(row);
    });
  }

  function renderSummary() {
    const parts = [];
    if (selectedDate) parts.push(fmtDate(selectedDate));
    if (selectedTime) parts.push(selectedTime);
    schedText.textContent = parts.length ? parts.join(' · ') : 'No time selected yet';
    sched.classList.toggle('has-time', !!(selectedDate && selectedTime));
    dateValue.value = selectedDate ? fmtDate(selectedDate) : '';
  }

  calPrev.addEventListener('click', () => { view = new Date(view.getFullYear(), view.getMonth() - 1, 1); renderCalendar(); });
  calNext.addEventListener('click', () => { view = new Date(view.getFullYear(), view.getMonth() + 1, 1); renderCalendar(); });

  calGrid.addEventListener('click', e => {
    const btn = e.target.closest('.bk-day[data-date]');
    if (!btn || btn.disabled) return;
    selectedDate = new Date(Number(btn.dataset.date));
    if (!slotsFor(selectedDate).some(([t]) => t === selectedTime)) selectedTime = '';
    renderCalendar();
    renderSlots();
    renderSummary();
  });

  slotList.addEventListener('change', e => {
    if (e.target.name === 'time') { selectedTime = e.target.value; renderSummary(); }
  });

  slotToggle.addEventListener('click', () => {
    const open = slotToggle.getAttribute('aria-expanded') === 'true';
    slotToggle.setAttribute('aria-expanded', String(!open));
    slotList.hidden = open;
  });

  /* ---------- Wizard navigation ---------- */
  function goTo(index, focus = true) {
    current = Math.max(0, Math.min(index, panels.length - 1));
    showStatus('');

    panels.forEach((p, i) => {
      const on = i === current;
      p.hidden = !on;
      p.classList.toggle('is-active', on);
    });
    tabs.forEach((t, i) => {
      t.classList.toggle('is-active', i === current);
      t.classList.toggle('is-done', i < current);
      t.setAttribute('aria-selected', String(i === current));
      t.tabIndex = i === current ? 0 : -1;
    });

    const last = current === panels.length - 1;
    backBtn.hidden = current === 0;
    nextBtn.hidden = last;
    submitBtn.hidden = !last;
    progress.setAttribute('aria-label', `Step ${current + 1} of ${panels.length}`);
    progress.querySelectorAll('.bk-dot').forEach((dot, i) => {
      dot.classList.toggle('is-active', i === current);
      dot.classList.toggle('is-done', i < current);
    });
    if (last) renderReview();

    if (focus) {
      const top = card.getBoundingClientRect().top;
      if (top < 0 || top > window.innerHeight * 0.4) {
        card.scrollIntoView({ behavior: reduceMotion ? 'auto' : 'smooth', block: 'start' });
      }
      panels[current].focus({ preventScroll: true });
    }
  }

  nextBtn.addEventListener('click', () => {
    if (validateStep(current)) goTo(current + 1);
  });
  backBtn.addEventListener('click', () => goTo(current - 1));

  tabs.forEach((tab, i) => {
    tab.addEventListener('click', () => {
      if (i === current) return;
      if (i < current) return goTo(i);
      for (let s = current; s < i; s++) {
        if (!validateStep(s)) { goTo(s); return; }
      }
      goTo(i);
    });
    tab.addEventListener('keydown', e => {              // arrow-key navigation on the tab list
      const to = { ArrowRight: i + 1, ArrowLeft: i - 1, Home: 0, End: tabs.length - 1 }[e.key];
      if (to === undefined || !tabs[to]) return;
      e.preventDefault();
      tabs[to].focus();
    });
  });

  // Pressing Enter inside a text field moves on instead of submitting early
  form.addEventListener('keydown', e => {
    if (e.key === 'Enter' && e.target.matches('input:not([type=checkbox]):not([type=radio])') && current < panels.length - 1) {
      e.preventDefault();
      nextBtn.click();
    }
  });

  /* ---------- Review (step 4) ---------- */
  const checked = name => [...form.querySelectorAll(`[name="${name}"]:checked`)].map(i => i.value);

  function renderReview() {
    const rows = [
      ['Name', $('#name').value.trim()],
      ['Email', $('#email').value.trim()],
      ['Appointment', selectedDate ? [fmtDate(selectedDate), selectedTime].filter(Boolean).join(' · ') : 'We will suggest a time'],
      ['Meeting', checked('mode')[0] || '—'],
      ['Interested in', checked('service').join(', ') || 'Not specified'],
      ['Budget · Timeline', `${checked('budget')[0]} · ${checked('timeline')[0]}`]
    ];
    const list = $('#reviewList');
    list.replaceChildren();
    rows.forEach(([k, v]) => {
      const wrap = document.createElement('div');
      const dt = document.createElement('dt'); dt.textContent = k;
      const dd = document.createElement('dd'); dd.textContent = v;
      wrap.append(dt, dd);
      list.appendChild(wrap);
    });
  }

  /* ---------- Submit ---------- */
  function collect() {
    const data = new FormData();
    data.set('name', $('#name').value.trim());
    data.set('email', $('#email').value.trim());
    data.set('phone', $('#phone').value.trim());
    data.set('company', $('#company').value.trim());
    data.set('appointment_date', selectedDate ? fmtDate(selectedDate) : '');
    data.set('appointment_time', selectedTime);
    data.set('meeting_mode', checked('mode')[0] || '');
    data.set('reminder', form.elements.reminder.checked ? 'Yes' : 'No');
    data.set('services', checked('service').join(', '));
    data.set('budget', checked('budget')[0] || '');
    data.set('timeline', checked('timeline')[0] || '');
    data.set('message', message.value.trim());
    return data;
  }

  function resetAll() {
    form.reset();
    allFields.forEach(f => f.classList.remove('is-valid', 'is-invalid'));
    count.textContent = '0';
    selectedDate = null; selectedTime = '';
    view = new Date(today.getFullYear(), today.getMonth(), 1);
    renderCalendar(); renderSlots(); renderSummary();
    showStatus('');
    done.hidden = true;
    form.hidden = false;
    goTo(0, false);
  }

  form.addEventListener('submit', async event => {
    event.preventDefault();
    showStatus('');
    if (form.elements.website.value) return;           // spam bot

    // Re-check every step in case someone jumped ahead
    for (let i = 0; i < stepFields.length; i++) {
      if (!validateStep(i)) { goTo(i, false); stepFields[i].find(f => f.classList.contains('is-invalid')).focus(); return; }
    }

    const data = collect();
    const endpoint = form.dataset.endpoint;

    // No server configured: open the visitor's email app with the message filled in
    if (!endpoint) {
      const body = [...data].filter(([, v]) => v).map(([k, v]) => `${k.replace(/_/g, ' ')}: ${v}`).join('\n');
      window.location.href = `mailto:${form.dataset.email}?subject=${encodeURIComponent('Website enquiry: ' + (data.get('services') || 'General'))}&body=${encodeURIComponent(body)}`;
      showStatus('Your email app should open with the message ready. Press send there to deliver it.');
      return;
    }

    submitBtn.disabled = true;
    spinner.classList.remove('d-none');
    label.textContent = 'Sending…';

    try {
      const response = await fetch(endpoint, { method: 'POST', body: data, headers: { Accept: 'application/json' } });
      if (!response.ok) throw new Error(response.status);
      $('#doneName').textContent = data.get('name').split(' ')[0];
      $('#doneText').textContent = data.get('appointment_date')
        ? `Your request for ${data.get('appointment_date')}${data.get('appointment_time') ? ' at ' + data.get('appointment_time') : ''} has been sent. We will confirm by email shortly.`
        : 'Your message has been sent. We aim to reply within one business day.';
      form.hidden = true;
      done.hidden = false;
      done.focus({ preventScroll: true });
      card.scrollIntoView({ behavior: reduceMotion ? 'auto' : 'smooth', block: 'start' });
    } catch (error) {
      showStatus('Sorry, the message could not be sent. Please try again or email us directly.', true);
    } finally {
      submitBtn.disabled = false;
      spinner.classList.add('d-none');
      label.textContent = 'Send message';
    }
  });

  $('#bkAgain').addEventListener('click', resetAll);

  /* ---------- Init ---------- */
  renderCalendar();
  renderSlots();
  renderSummary();
  goTo(0, false);
})();
