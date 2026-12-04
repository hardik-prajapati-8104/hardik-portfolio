/* Contact page: validation, file picker, AJAX submit.
   Works with ContactController@store (returns JSON). */
(function () {
  'use strict';

  var card = document.getElementById('cxCard');
  if (!card) return;
  if (card.getAttribute('data-cx-ready')) return;   // never initialise twice (would double the phone widget and the submit)
  card.setAttribute('data-cx-ready', '1');

  var form = document.getElementById('cxForm');
  var head = document.getElementById('cxHead');
  var done = document.getElementById('cxDone');
  var MAX_MB = 5;
  var OK_EXT = ['pdf', 'doc', 'docx', 'png', 'jpg', 'jpeg', 'txt'];

  /* ---------- phone field (intl-tel-input) ---------- */
  var phoneInput = form.querySelector('input[name=phone]');
  var codeInput = form.querySelector('input[name=phone_code]');
  var iti = null;
  if (phoneInput && window.intlTelInput) {
    iti = window.intlTelInput(phoneInput, {
      initialCountry: 'in',
      separateDialCode: true,          // shows the flag + "+91" like the reference
      countrySearch: true,             // "Search country" box in the dropdown
      strictMode: true,                // only digits / valid length
      nationalMode: true,
      formatAsYouType: true,
      countryOrder: ['in', 'us', 'gb', 'ae', 'au', 'sg', 'ca', 'de', 'fr'],
      dropdownContainer: document.body // so the card's overflow:hidden never clips the list
    });
    var syncCode = function () {
      var c = iti.getSelectedCountryData();
      if (codeInput && c && c.dialCode) codeInput.value = '+' + c.dialCode;
    };
    // keep the typing area clear of the flag + dial code, whatever its width (+1, +91, +971 ...)
    var fixPad = function () {
      var box = phoneInput.parentNode.querySelector('.iti__country-container');
      if (box && box.offsetWidth) phoneInput.style.paddingLeft = (box.offsetWidth + 8) + 'px';
    };
    phoneInput.addEventListener('countrychange', function () { syncCode(); fixPad(); });
    syncCode(); fixPad();
    if (document.fonts && document.fonts.ready) document.fonts.ready.then(fixPad);
    window.addEventListener('load', fixPad);
  }

  /* ---------- helpers ---------- */
  function fieldOf(el) { return el.closest('.cx-field') || el.parentNode; }

  function setError(el, msg) {
    var box = fieldOf(el);
    clearError(el);
    box.classList.add('is-invalid');
    el.setAttribute('aria-invalid', 'true');
    var p = document.createElement('span');
    p.className = 'cx-err';
    p.textContent = msg;
    box.appendChild(p);
  }
  function clearError(el) {
    var box = fieldOf(el);
    box.classList.remove('is-invalid');
    el.removeAttribute('aria-invalid');
    var old = box.querySelector('.cx-err');
    if (old) old.remove();
  }

  function check(el) {
    var v = (el.type === 'checkbox' || el.type === 'file') ? '' : el.value.trim();
    var name = el.name;

    if (el.type === 'file') {
      var f = el.files && el.files[0];
      if (!f) return '';
      var ext = f.name.split('.').pop().toLowerCase();
      if (OK_EXT.indexOf(ext) === -1) return 'Please attach a PDF, DOC, DOCX, JPG, PNG or TXT file.';
      if (f.size > MAX_MB * 1024 * 1024) return 'The file is too large. Please keep it under ' + MAX_MB + ' MB.';
      return '';
    }
    if (el.type === 'checkbox') return (el.required && !el.checked) ? 'Please tick this box to continue.' : '';
    if (el.required && !v) {
      if (name === 'name') return 'Please enter your name.';
      if (name === 'email') return 'Please enter your email address.';
      if (name === 'phone') return 'Please enter your phone number.';
      if (name === 'message') return 'Please tell us a little more.';
      if (name === 'project_type') return 'Please choose what you need.';
      return 'This field is required.';
    }
    if (!v) return '';
    if (name === 'name' && v.length < 2) return 'Please enter your full name.';
    if (name === 'email' && !/^[^@\s]+@[^@\s]+\.[^@\s]+$/.test(v)) return 'Please enter a valid email address.';
    if (name === 'phone') {
      var ok = (iti && iti.isValidNumber() !== null) ? iti.isValidNumber() : /^[0-9\-\s()]{6,18}$/.test(v);
      if (!ok) return 'Please enter a valid phone number for the selected country.';
    }
    if (name === 'message' && v.length < 10) return 'Please write at least 10 characters.';
    return '';
  }

  function showStatus(form, msg, isError) {
    var s = form.querySelector('.cx-status');
    s.className = 'cx-status' + (isError ? ' is-error' : '');
    s.innerHTML = '';
    s.appendChild(document.createTextNode(msg));
  }

  /* ---------- the form ---------- */
  (function () {
    var fields = Array.prototype.slice.call(form.querySelectorAll('input:not([type=hidden]):not(.cx-trap), select, textarea'));
    var btn = form.querySelector('.cx-submit');

    // placeholder colour for empty selects
    fields.filter(function (f) { return f.tagName === 'SELECT' && f.name !== 'phone_code'; }).forEach(function (s) {
      var sync = function () { s.classList.toggle('is-empty', !s.value); };
      s.addEventListener('change', sync); sync();
    });

    // file picker label
    var fileInput = form.querySelector('input[type=file]');
    if (fileInput) {
      var lbl = fileInput.closest('.cx-file');
      var txt = lbl.querySelector('[data-file-label]');
      var original = txt.textContent;
      fileInput.addEventListener('change', function () {
        var f = fileInput.files[0];
        txt.textContent = f ? f.name : original;
        lbl.classList.toggle('has-file', !!f);
        var m = check(fileInput);
        if (m) setError(fileInput, m); else clearError(fileInput);
      });
      form._resetFile = function () { txt.textContent = original; lbl.classList.remove('has-file'); };
    }

    // live validation
    fields.forEach(function (el) {
      var evt = (el.type === 'checkbox' || el.tagName === 'SELECT') ? 'change' : 'blur';
      el.addEventListener(evt, function () {
        if (el.type === 'file') return;
        var m = check(el);
        if (m) setError(el, m); else clearError(el);
      });
      el.addEventListener('input', function () { if (fieldOf(el).classList.contains('is-invalid')) { var m = check(el); if (!m) clearError(el); } });
    });

    // project type pre-fill from ?service= (e.g. links from other pages)
    var wanted = new URLSearchParams(location.search).get('service');
    var svc = form.querySelector('select[name=project_type]');
    if (wanted && svc) {
      Array.prototype.forEach.call(svc.options, function (o) {
        if (o.value && o.value.toLowerCase().indexOf(wanted.toLowerCase()) !== -1) { svc.value = o.value; svc.dispatchEvent(new Event('change')); }
      });
    }

    form.addEventListener('submit', function (e) {
      e.preventDefault();
      var first = null;
      fields.forEach(function (el) {
        var m = check(el);
        if (m) { setError(el, m); if (!first) first = el; } else clearError(el);
      });
      if (first) {
        showStatus(form, 'Please fix the highlighted fields and try again.', true);
        first.focus();
        return;
      }

      form.querySelector('.cx-status').textContent = '';
      btn.disabled = true;
      btn.setAttribute('aria-busy', 'true');

      if (iti && codeInput) codeInput.value = '+' + iti.getSelectedCountryData().dialCode;

      fetch(form.action, {
        method: 'POST',
        body: new FormData(form),
        headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
        credentials: 'same-origin'
      })
        .then(function (r) { return r.json().catch(function () { return {}; }).then(function (j) { return { status: r.status, ok: r.ok, body: j }; }); })
        .then(function (res) {
          if (res.ok && res.body.ok !== false) {
            var nm = form.querySelector('input[name=name]').value.trim().split(' ')[0] || 'friend';
            document.getElementById('cxDoneName').textContent = nm;
            document.getElementById('cxDoneText').textContent = res.body.message || 'Your message has been sent.';
            form.reset();
            if (iti) { iti.setCountry('in'); if (codeInput) codeInput.value = '+91'; }
            if (form._resetFile) form._resetFile();
            fields.forEach(function (el) { if (el.tagName === 'SELECT') el.dispatchEvent(new Event('change')); });
            form.hidden = true;
            head.hidden = true;
            done.hidden = false;
            done.focus();
            return;
          }
          if (res.status === 422 && res.body.errors) {
            var firstBad = null;
            Object.keys(res.body.errors).forEach(function (k) {
              var el = form.querySelector('[name="' + k + '"]');
              if (el) { setError(el, res.body.errors[k][0]); if (!firstBad) firstBad = el; }
            });
            showStatus(form, 'Please fix the highlighted fields and try again.', true);
            if (firstBad) firstBad.focus();
            return;
          }
          if (res.status === 419) { showStatus(form, 'Your session expired. Please refresh the page and try again.', true); return; }
          if (res.status === 429) { showStatus(form, 'Too many attempts. Please wait a minute and try again.', true); return; }
          showStatus(form, res.body.message || 'Something went wrong. Please try again in a moment.', true);
        })
        .catch(function () {
          showStatus(form, 'Network problem. Please check your connection and try again.', true);
        })
        .then(function () {
          btn.disabled = false;
          btn.removeAttribute('aria-busy');
        });
    });

  })();

  document.getElementById('cxAgain').addEventListener('click', function () {
    done.hidden = true;
    form.hidden = false;
    head.hidden = false;
    var firstField = form.querySelector('input[name=name]');
    if (firstField) firstField.focus();
  });
})();
