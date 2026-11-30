(function () {
  'use strict';

  document.getElementById('year').textContent = new Date().getFullYear();

  const form = document.getElementById('contactForm');
  const button = form.querySelector('.btn-send');
  const spinner = button.querySelector('.spinner-border');
  const label = button.querySelector('.btn-send__label');
  const status = form.querySelector('.form-status');
  const message = form.querySelector('#msg');
  const fields = [...form.querySelectorAll('.form-control')];

  // Pre-fill from the brief builder on the home page
  const query = new URLSearchParams(window.location.search);
  const wanted = query.get('service');
  const option = [...form.querySelectorAll('[name="service"]')].find(r => r.value === wanted);
  if (option) option.checked = true;
  if (query.get('message')) {
    message.value = query.get('message').slice(0, message.maxLength);
    document.getElementById('count').textContent = message.value.length;
  }

  const errors = {
    name: 'Please enter your name (at least 2 characters).',
    email: 'Please enter a valid email address.',
    phone: 'Please enter a valid phone number.',
    msg: 'Please write at least 10 characters.'
  };

  function validate(field) {
    // Spaces alone do not count as input
    const value = field.value.trim();
    const tooShort = field.minLength > 0 && value.length < field.minLength;
    const ok = field.checkValidity() && !((field.required || value) && tooShort);

    field.classList.toggle('is-invalid', !ok);
    field.classList.toggle('is-valid', ok && value !== '');
    field.setAttribute('aria-invalid', !ok);
    field.parentElement.querySelector('.invalid-feedback').textContent = ok ? '' : errors[field.id] || '';
    return ok;
  }

  function showStatus(text, isError) {
    status.classList.toggle('is-error', !!isError);
    status.textContent = text;
  }

  function reset() {
    form.reset();
    fields.forEach(f => f.classList.remove('is-valid', 'is-invalid'));
    document.getElementById('count').textContent = '0';
  }

  fields.forEach(field => {
    field.addEventListener('blur', () => { if (field.value) validate(field); });
    field.addEventListener('input', () => { if (field.classList.contains('is-invalid')) validate(field); });
  });
  message.addEventListener('input', () => { document.getElementById('count').textContent = message.value.length; });

  form.addEventListener('submit', async event => {
    event.preventDefault();
    showStatus('');
    if (form.elements.website.value) return;              // spam bot

    const invalid = fields.filter(f => !validate(f));
    if (invalid.length) {
      form.classList.remove('shake');
      void form.offsetWidth;                              // restart animation
      form.classList.add('shake');
      invalid[0].focus();
      return;
    }

    const data = new FormData(form);
    data.delete('website');
    const endpoint = form.dataset.endpoint;

    // No server configured: open the visitor's email app with the message filled in
    if (!endpoint) {
      const body = [...data].map(([k, v]) => `${k}: ${v}`).join('\n');
      window.location.href = `mailto:${form.dataset.email}?subject=${encodeURIComponent('Website enquiry: ' + data.get('service'))}&body=${encodeURIComponent(body)}`;
      showStatus('Your email app should open with the message ready. Press send there to deliver it.');
      return;
    }

    button.disabled = true;
    spinner.classList.remove('d-none');
    label.textContent = 'Sending…';

    try {
      const response = await fetch(endpoint, { method: 'POST', body: data, headers: { Accept: 'application/json' } });
      if (!response.ok) throw new Error(response.status);
      reset();
      showStatus('Thank you! Your message has been sent.');
    } catch (error) {
      showStatus('Sorry, the message could not be sent. Please try again or email us directly.', true);
    } finally {
      button.disabled = false;
      spinner.classList.add('d-none');
      label.textContent = 'Send message';
    }
  });
})();
