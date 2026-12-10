// Client-side validation (UX only - the server always re-validates).
document.querySelectorAll('form[data-validate]').forEach((form) => {
  const showError = (input, msg) => {
    input.classList.toggle('invalid', !!msg);
    let el = input.parentElement.querySelector('.field-error');
    if (!el && msg) { el = document.createElement('span'); el.className = 'field-error'; input.parentElement.appendChild(el); }
    if (el) el.textContent = msg || '';
  };
  const check = (input) => {
    let msg = '';
    if (input.required && !input.value.trim()) msg = 'This field is required.';
    else if (input.minLength > 0 && input.value && input.value.length < input.minLength) msg = `At least ${input.minLength} characters.`;
    else if (input.type === 'email' && input.value && !/^[^@\s]+@[^@\s]+\.[^@\s]+$/.test(input.value)) msg = 'Enter a valid email.';
    else if (input.pattern && input.value && !new RegExp('^(?:' + input.pattern + ')$').test(input.value)) msg = 'Invalid format.';
    else if (input.type === 'number' && input.value !== '') {
      if (input.min !== '' && Number(input.value) < Number(input.min)) msg = `Minimum is ${input.min}.`;
      if (input.max !== '' && Number(input.value) > Number(input.max)) msg = `Maximum is ${input.max}.`;
    }
    if (!msg && input.dataset.match && input.value !== form.elements[input.dataset.match].value) msg = 'Values do not match.';
    showError(input, msg);
    return !msg;
  };
  form.querySelectorAll('input:not([type=hidden]):not([type=checkbox]), select').forEach((i) => i.addEventListener('blur', () => check(i)));
  form.addEventListener('submit', (e) => {
    let ok = true;
    form.querySelectorAll('input:not([type=hidden]):not([type=checkbox])').forEach((i) => { if (!check(i)) ok = false; });
    if (!ok) e.preventDefault();
  });
});
