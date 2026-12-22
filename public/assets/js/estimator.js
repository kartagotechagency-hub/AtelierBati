(() => {
  const form = document.getElementById('estimator-form');
  if (!form) return;
  const minEl = document.getElementById('est-min');
  const maxEl = document.getElementById('est-max');
  const values = document.getElementById('estimator-values');
  const placeholder = document.getElementById('estimator-placeholder');
  const note = document.getElementById('est-note');

  form.addEventListener('submit', async (e) => {
    e.preventDefault();
    const fd = new FormData(form);
    try {
      const res = await fetch(form.action, { method: 'POST', body: fd, headers: {'X-Requested-With': 'XMLHttpRequest'} });
      const data = await res.json();
      if (data && data.ok) {
        minEl.textContent = new Intl.NumberFormat('fr-FR').format(data.min) + ' ' + (data.currency || 'EUR');
        maxEl.textContent = new Intl.NumberFormat('fr-FR').format(data.max) + ' ' + (data.currency || 'EUR');
        if (note && data.note) note.textContent = data.note;
        placeholder.style.display = 'none';
        values.style.display = 'block';
      }
    } catch (err) {
      // fallback: simple client-side calc not needed; show placeholder
      placeholder.textContent = 'Erreur. Veuillez réessayer.';
    }
  });
})();
