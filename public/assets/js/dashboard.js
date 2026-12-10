document.addEventListener('DOMContentLoaded', async () => {
  const els = document.querySelectorAll('[data-stat]');
  if (!els.length) return;
  try {
    const stats = await window.FM.api('/api/dashboard');
    els.forEach((el) => { el.textContent = Number(stats[el.dataset.stat] ?? 0).toLocaleString('en-US'); });
  } catch { /* keep server-rendered values */ }
});
