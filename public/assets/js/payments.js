document.addEventListener('DOMContentLoaded', () => {
  // Receipt page: print / save as PDF (works with the browser's print dialog).
  document.querySelectorAll('[data-print]').forEach((b) => b.addEventListener('click', () => window.print()));

  // Payment form: the phone number is only needed for mobile money (the server checks this too).
  const method = document.getElementById('method');
  const row = document.getElementById('phone-row');
  const phone = document.getElementById('payer_phone');
  if (!method || !row || !phone) return;
  const sync = () => {
    const card = method.value.startsWith('Card');
    row.hidden = card;
    phone.required = !card;
  };
  method.addEventListener('change', sync);
  sync();
});
