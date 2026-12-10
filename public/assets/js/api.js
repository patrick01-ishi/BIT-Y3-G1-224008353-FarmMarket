window.FM = window.FM || {};
window.FM.csrf = () => document.querySelector('meta[name="csrf"]')?.content || '';
window.FM.base = document.querySelector('meta[name="base"]')?.content || '';
window.FM.url = (p) => window.FM.base + p;
window.FM.api = async (path, options = {}) => {
  const res = await fetch(path.startsWith('/') ? window.FM.url(path) : path, {
    ...options,
    headers: { Accept: 'application/json', 'Content-Type': 'application/json',
               'X-CSRF-Token': window.FM.csrf(), ...(options.headers || {}) },
  });
  const payload = await res.json().catch(() => ({ ok: false, error: 'Invalid JSON' }));
  if (!res.ok || payload.ok === false) {
    throw new Error(payload.error || Object.values(payload.errors || {}).join(' ') || 'Request failed');
  }
  return payload.data;
};
