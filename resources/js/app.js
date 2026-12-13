/**
 * ESQA Cosmetics – interaksi front-end (JavaScript biasa, tanpa framework).
 * Setiap fitur bekerja tanpa JS (progressive enhancement); JS hanya mempercepat.
 */
const csrf = document.querySelector('meta[name="csrf-token"]')?.content;
const rupiah = (n) => 'Rp' + Math.round(n).toLocaleString('id-ID');

/* ---------- Toast (FR-CART-01) ---------- */
let toastTimer;
function toast(message, { error = false, link = null } = {}) {
    const el = document.querySelector('[data-toast]');
    if (!el) return;
    el.innerHTML = '';
    const text = document.createElement('span');
    text.textContent = message;
    el.append(text);
    if (link) {
        const a = document.createElement('a');
        a.href = link.href;
        a.textContent = link.label;
        el.append(a);
    }
    el.classList.toggle('is-error', error);
    el.hidden = false;
    clearTimeout(toastTimer);
    toastTimer = setTimeout(() => { el.hidden = true; }, 4000);
}

function setCartCount(count) {
    document.querySelectorAll('[data-cart-count]').forEach((b) => {
        b.textContent = count;
        b.hidden = !count;
        b.classList.remove('bump');
        void b.offsetWidth;
        b.classList.add('bump');
    });
}

/* ---------- Auto-submit filter/urutan ---------- */
document.querySelectorAll('form[data-autosubmit]').forEach((form) => {
    form.addEventListener('change', (e) => {
        if (e.target.matches('select, input[type="radio"]')) form.requestSubmit();
    });
});

/* ---------- Konfirmasi aksi berisiko (batal pesanan, hapus ulasan) ---------- */
document.querySelectorAll('form[data-confirm]').forEach((form) => {
    form.addEventListener('submit', (e) => {
        if (!window.confirm(form.dataset.confirm)) e.preventDefault();
    });
});

/* ---------- Stepper jumlah ---------- */
document.querySelectorAll('[data-stepper]').forEach((stepper) => {
    const input = stepper.querySelector('[data-qty]');
    stepper.querySelectorAll('[data-step]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const max = Number(input.max) || 10;
            const next = Math.min(max, Math.max(1, (Number(input.value) || 1) + Number(btn.dataset.step)));
            input.value = next;
        });
    });
    input.addEventListener('change', () => {
        const max = Number(input.max) || 10;
        input.value = Math.min(max, Math.max(1, Number(input.value) || 1));
    });
});

/* ---------- Pilih shade tanpa reload (FR-SHADE-02, FR-SHADE-03, US-01) ---------- */
const productEl = document.querySelector('[data-product]');
if (productEl) {
    const shades = JSON.parse(productEl.dataset.shades || '[]');
    const $ = (sel) => productEl.querySelector(sel);
    const swatches = [...productEl.querySelectorAll('.swatch')];

    const selectShade = (id, focus = false) => {
        const s = shades.find((x) => x.id === id);
        if (!s) return;
        swatches.forEach((b) => {
            const on = Number(b.dataset.shadeId) === id;
            b.setAttribute('aria-checked', on ? 'true' : 'false');
            b.tabIndex = on ? 0 : -1;
            if (on && focus) b.focus();
        });
        $('[data-shade-name]').textContent = s.name;
        $('[data-shade-tone]').textContent = s.tone;
        $('[data-shade-undertone]').textContent = s.undertone;
        $('[data-shade-stock]').textContent = s.stock > 0 ? `Stok ${s.stock}` : 'Habis';
        $('[data-bpom]').textContent = s.bpom;
        $('[data-preview]').style.setProperty('--tint', s.hex);
        $('[data-preview-chip]').style.background = s.hex;
        $('[data-shade-input]').value = s.id;
        const qty = $('[data-qty]');
        qty.max = Math.max(1, s.max);
        qty.value = Math.min(Number(qty.value) || 1, Math.max(1, s.max));
        const out = s.stock < 1;
        $('[data-add-btn]').disabled = out;
        $('[data-add-label]').textContent = out ? 'Shade Habis' : 'Tambah ke Keranjang';
        $('[data-out-note]').hidden = !out;
        const url = new URL(window.location);
        url.searchParams.set('shade_id', s.id);
        history.replaceState(null, '', url);
    };

    swatches.forEach((b, i) => {
        b.tabIndex = b.getAttribute('aria-checked') === 'true' ? 0 : -1;
        b.addEventListener('click', () => selectShade(Number(b.dataset.shadeId)));
        b.addEventListener('keydown', (e) => {
            const dir = { ArrowRight: 1, ArrowDown: 1, ArrowLeft: -1, ArrowUp: -1 }[e.key];
            if (!dir) return;
            e.preventDefault();
            const next = swatches[(i + dir + swatches.length) % swatches.length];
            selectShade(Number(next.dataset.shadeId), true);
        });
    });
}

/* ---------- Tambah ke keranjang via AJAX (FR-CART-01) ---------- */
document.querySelectorAll('form[data-add-to-cart]').forEach((form) => {
    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        const btn = form.querySelector('[type="submit"]');
        btn.disabled = true;
        try {
            const res = await fetch(form.action, {
                method: 'POST',
                headers: { Accept: 'application/json', 'X-CSRF-TOKEN': csrf },
                body: new FormData(form),
            });
            const data = await res.json();
            if (res.ok && data.ok) {
                setCartCount(data.count);
                toast(data.message, { link: { href: form.dataset.cartUrl || '/cart', label: 'Lihat Keranjang ›' } });
            } else {
                toast(data.message || 'Gagal menambahkan ke keranjang.', { error: true });
            }
        } catch {
            form.submit();
        } finally {
            const out = form.querySelector('[data-add-label]')?.textContent === 'Shade Habis';
            btn.disabled = out;
        }
    });
});

/* ---------- Ringkasan checkout dinamis (FR-CO-03, FR-CO-04) ---------- */
const checkout = document.querySelector('form[data-checkout]');
if (checkout) {
    const calc = JSON.parse(checkout.dataset.calc);
    const voucherInput = checkout.querySelector('[data-voucher]');
    const voucherMsg = checkout.querySelector('[data-voucher-msg]');
    let appliedVoucher = null;

    const out = (key, text) => { const el = checkout.querySelector(`[data-sum="${key}"]`); if (el) el.textContent = text; };

    const recalc = () => {
        const afterPromo = calc.subtotal - calc.promo;
        const v = appliedVoucher ? calc.vouchers[appliedVoucher] : null;
        const voucherDisc = v ? Math.round(afterPromo * v.percent / 100) : 0;
        const afterDisc = afterPromo - voucherDisc;
        const method = checkout.querySelector('input[name="shipping"]:checked')?.value || 'reguler';
        let ship = calc.shipping[method] ?? 0;
        if (method === 'reguler' && afterDisc >= calc.freeMin) ship = 0;
        out('voucher', '−' + rupiah(voucherDisc));
        checkout.querySelector('[data-row="voucher"]').hidden = !voucherDisc;
        out('shipping', ship ? rupiah(ship) : 'Gratis');
        out('total', rupiah(afterDisc + ship));
    };

    const applyVoucher = () => {
        const code = voucherInput.value.trim().toUpperCase();
        voucherMsg.className = 'small';
        if (!code) { appliedVoucher = null; voucherMsg.textContent = ''; recalc(); return; }
        if (calc.vouchers[code]) {
            appliedVoucher = code;
            voucherInput.value = code;
            voucherMsg.textContent = `Voucher ${code} dipakai: ${calc.vouchers[code].label}.`;
            voucherMsg.classList.add('is-ok');
        } else {
            appliedVoucher = null;
            voucherMsg.textContent = 'Kode voucher tidak berlaku. Coba ESQA10.';
            voucherMsg.classList.add('is-err');
        }
        recalc();
    };

    checkout.querySelector('[data-voucher-apply]').addEventListener('click', applyVoucher);
    voucherInput.addEventListener('keydown', (e) => { if (e.key === 'Enter') { e.preventDefault(); applyVoucher(); } });
    checkout.addEventListener('change', (e) => { if (e.target.name === 'shipping') recalc(); });
    if (voucherInput.value) applyVoucher();
    recalc();
}

/* ---------- Penghitung karakter ulasan ---------- */
document.querySelectorAll('[data-counter]').forEach((ta) => {
    const outEl = ta.parentElement.querySelector('[data-counter-out]');
    const update = () => { outEl.textContent = `${ta.value.length}/${ta.maxLength}`; };
    ta.addEventListener('input', update);
    update();
});

/* ---------- Widget WhatsApp menyingkir bila menutupi harga (US-05) ---------- */
const wa = document.querySelector('.wa-widget');
if (wa) {
    const guarded = () => document.querySelectorAll('.price-box, .price, .price-big, .buy-box, .summary, .pay-box');
    const overlaps = (a, b) => !(a.right < b.left || a.left > b.right || a.bottom < b.top || a.top > b.bottom);
    let ticking = false;
    const check = () => {
        ticking = false;
        wa.classList.remove('is-dodging');
        const w = wa.getBoundingClientRect();
        const hit = [...guarded()].some((el) => overlaps(w, el.getBoundingClientRect()));
        wa.classList.toggle('is-dodging', hit);
    };
    const onScroll = () => { if (!ticking) { ticking = true; requestAnimationFrame(check); } };
    window.addEventListener('scroll', onScroll, { passive: true });
    window.addEventListener('resize', onScroll);
    check();
}

/* ---------- Fokus ke ringkasan error ---------- */
document.querySelector('[data-focus]')?.focus();
