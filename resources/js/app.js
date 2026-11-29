const $ = (s, r = document) => r.querySelector(s), $$ = (s, r = document) => [...r.querySelectorAll(s)];
const tok = $('meta[name=csrf-token]')?.content;
const rp = n => 'Rp' + Math.round(n).toLocaleString('id-ID');
let tt;
function toast(m) { const t = $('#toast'); if (!m) return; t.textContent = m; t.classList.add('s'); clearTimeout(tt); tt = setTimeout(() => t.classList.remove('s'), 2400); }
toast(document.body.dataset.flash || document.body.dataset.err);

$('[data-menu]')?.addEventListener('click', () => document.body.classList.toggle('nav'));

// Form AJAX (keranjang & wishlist) tanpa reload halaman
$$('form[data-ajax]').forEach(f => f.addEventListener('submit', async e => {
  e.preventDefault();
  const res = await fetch(f.action, { method: 'POST', body: new FormData(f), headers: { 'X-CSRF-TOKEN': tok, Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' } });
  const j = await res.json().catch(() => ({ msg: 'Terjadi kesalahan' }));
  toast(j.msg);
  if (j.cart !== undefined) { $('#cc').textContent = j.cart || ''; $('#wc').textContent = j.wish || ''; }
  if (j.on !== undefined) { const b = $('button', f); b.textContent = b.classList.contains('heart') ? (j.on ? '♥' : '♡') : (j.on ? '♥ Di wishlist' : '♡ Wishlist'); }
}));

// Pemilih shade di halaman produk (tanpa reload)
$$('[data-swatch]').forEach(a => a.addEventListener('click', e => {
  e.preventDefault(); const d = a.dataset;
  $$('[data-swatch]').forEach(x => x.classList.remove('on')); a.classList.add('on');
  $('#shn').textContent = d.name; $('#shm').textContent = d.meta; $('#bpom').textContent = d.bpom; $('#shade_id').value = d.id;
  $('#pimg').style.background = d.hex + '66'; $('#pdot').style.background = d.hex;
  const ok = +d.stock > 0; $('#stk').textContent = ok ? `Tersedia (${d.stock})` : 'Shade ini habis'; $('#addbtn').disabled = !ok;
  history.replaceState(null, '', a.href);
}));
$('[data-share]')?.addEventListener('click', () => { navigator.clipboard?.writeText(location.href); toast('Tautan disalin'); });

// Saran pencarian dari database
const q = $('#q'); let st;
q?.addEventListener('input', () => { clearTimeout(st); st = setTimeout(async () => {
  if (q.value.length < 2) return;
  const r = await fetch(document.body.dataset.suggest + '?q=' + encodeURIComponent(q.value)); const l = await r.json();
  $('#sug').innerHTML = l.map(x => `<option value="${x.replace(/"/g, '&quot;')}">`).join('');
}, 200); });

// FAQ search
$('[data-filter]')?.addEventListener('input', e => $$('details').forEach(d => d.hidden = !d.textContent.toLowerCase().includes(e.target.value.toLowerCase())));

// Checkout: ringkasan & voucher dari server
const cof = $('#cof');
if (cof) {
  const upd = async () => {
    const r = await fetch(`${cof.dataset.quote}?shipping=${$('#ship').value}&voucher=${encodeURIComponent($('#vc').value)}`, { headers: { Accept: 'application/json' } });
    const j = await r.json();
    $('#sum').innerHTML = `<p>Subtotal ${rp(j.sub - j.promo)}<br>${$('#vc').value && !j.voucher_ok ? '<span class="err">Voucher tidak valid</span><br>' : j.voucher_ok ? `Voucher: -${rp(j.voucher_disc)}<br>` : ''}Ongkir ${j.ship ? rp(j.ship) : 'GRATIS'}</p><b>Total ${rp(j.total)}</b>`;
  };
  $('#ship').addEventListener('change', upd); $('#vbtn').addEventListener('click', upd); upd();
}
