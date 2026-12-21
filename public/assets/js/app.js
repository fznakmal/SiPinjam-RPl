'use strict';
(function () {
  const sidebar = document.getElementById('app-sidebar');
  const overlay = document.getElementById('sidebar-overlay');
  const menuBtn = document.getElementById('menu-button');
  function closeMenu() { sidebar?.classList.remove('is-open'); overlay?.classList.remove('is-open'); }
  menuBtn?.addEventListener('click', () => { sidebar?.classList.toggle('is-open'); overlay?.classList.toggle('is-open'); });
  overlay?.addEventListener('click', closeMenu);
  document.addEventListener('keydown', event => { if (event.key === 'Escape') closeMenu(); });
  sidebar?.querySelectorAll('a').forEach(a => a.addEventListener('click', closeMenu));

  const form = document.getElementById('booking-form');
  if (form) {
    const start = document.getElementById('start_at');
    const end = document.getElementById('end_at');
    const qty = document.getElementById('quantity');
    const box = document.getElementById('availability-box');
    const api = form.dataset.availabilityUrl;
    let available = null;
    let requestId = 0;
    const check = async () => {
      available = null;
      const id = ++requestId;
      box.className = 'availability-check';
      if (!start.value || !end.value) { box.textContent = 'Pilih tanggal dan jam mulai serta selesai untuk melihat ketersediaan.'; return; }
      if (end.value <= start.value) { box.className += ' is-error'; box.textContent = 'Jam selesai harus setelah jam mulai.'; return; }
      box.textContent = 'Memeriksa ketersediaan unit...';
      try {
        const response = await fetch(api + '&start=' + encodeURIComponent(start.value) + '&end=' + encodeURIComponent(end.value), { credentials: 'same-origin' });
        const result = await response.json();
        if (id !== requestId) return;
        if (!response.ok || result.error) throw new Error(result.error || 'Gagal mengecek jadwal');
        available = Number(result.available);
        box.className += available >= Number(qty.value) ? ' is-success' : ' is-error';
        box.textContent = available > 0 ? `Tersedia ${available} dari ${result.total} unit pada jadwal pilihanmu.` : 'Unit tidak tersedia pada jadwal tersebut. Coba waktu lain.';
        if (available > 0 && Number(qty.value) > available) box.textContent += ` Jumlah yang diminta: ${qty.value} unit.`;
      } catch (err) { if (id === requestId) { box.className += ' is-error'; box.textContent = err.message || 'Tidak dapat menghubungi server.'; } }
    };
    [start, end, qty].forEach(input => input?.addEventListener('change', check));
    form.addEventListener('submit', event => {
      if (available !== null && available < Number(qty.value)) {
        event.preventDefault();
        box.className = 'availability-check is-error';
        box.textContent = 'Unit tidak cukup pada jadwal terpilih. Ubah jadwal atau jumlah unit.';
        box.scrollIntoView({ block: 'center', behavior: 'smooth' });
      }
    });
  }
  document.querySelectorAll('[data-reject]').forEach(btn => btn.addEventListener('click', event => {
    const note = btn.closest('form')?.querySelector('textarea');
    if (note && note.value.trim().length < 5) {
      event.preventDefault(); note.setCustomValidity('Alasan penolakan minimal 5 karakter.'); note.reportValidity();
    }
  }));
  document.querySelectorAll('.review-form textarea').forEach(textarea => textarea.addEventListener('input', () => textarea.setCustomValidity('')));
})();
