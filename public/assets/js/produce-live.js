// Live search + async delete using the JSON API. Falls back to normal GET/POST if JS is off.
const grid = document.querySelector('#produce-grid');
const search = document.querySelector('#produce-search');
const statusEl = document.querySelector('#async-status');
const role = document.body.dataset.role;
const uid = Number(document.body.dataset.uid);

const esc = (v) => String(v).replace(/[&<>"']/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
const canManage = (p) => role === 'admin' || (role === 'farmer' && Number(p.farmer_user_id) === uid);
const fmt = (n) => Number(n).toLocaleString('en-US');

function cardHtml(p) {
  const inStock = Number(p.available) === 1 && Number(p.quantity_kg) > 0;
  const actions = canManage(p) ? `
    <div class="card-actions">
      <a class="button secondary" href="${window.FM.url('/produce-form.php')}?id=${p.produce_id}">Edit</a>
      <button class="button danger js-delete" data-id="${p.produce_id}">Delete</button>
    </div>` : '';
  return `
    <article class="card" data-id="${p.produce_id}">
      ${p.image_path ? `<img class="thumb" src="${window.FM.url('/' + p.image_path)}" alt="${esc(p.name)}">` : `<div class="thumb placeholder" aria-hidden="true"><img src="${window.FM.url('/assets/img/logo.svg')}" alt="" width="56" height="56"></div>`}
      <span class="eyebrow">${inStock ? 'Available' : 'Sold out'}</span>
      <h3><a href="${window.FM.url('/produce-show.php')}?id=${p.produce_id}">${esc(p.name)}</a></h3>
      <p>${fmt(p.price_per_kg)} RWF/kg · ${esc(p.quantity_kg)} kg</p>
      <p class="muted">${esc(p.farmer_name)} — ${esc(p.location)}</p>${actions}
    </article>`;
}

let timer;
async function load() {
  statusEl.textContent = '';
  try {
    const { produce } = await window.FM.api('/api/produce?' + new URLSearchParams({ q: search.value }));
    grid.innerHTML = produce.map(cardHtml).join('') || '<p>No produce matches.</p>';
    document.querySelector('#produce-count').textContent = produce.length;
  } catch (e) { statusEl.textContent = e.message; }
}
search.addEventListener('input', () => { clearTimeout(timer); timer = setTimeout(load, 250); });

grid.addEventListener('click', async (event) => {
  const btn = event.target.closest('.js-delete');
  if (!btn) return;
  event.preventDefault();
  if (!confirm('Delete this produce?')) return;
  btn.disabled = true;
  try {
    await window.FM.api('/api/produce/delete', { method: 'POST', body: JSON.stringify({ id: Number(btn.dataset.id) }) });
    btn.closest('.card').remove();
    document.querySelector('#produce-count').textContent = grid.querySelectorAll('.card').length;
  } catch (e) { btn.disabled = false; statusEl.textContent = e.message; }
});
