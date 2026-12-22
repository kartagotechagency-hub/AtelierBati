/* Quote form JS */
(() => {
  const form = document.getElementById('quote-form');
  if (!form) return;
  const panels = Array.from(form.querySelectorAll('.quote-panel'));
  const indicators = Array.from(document.querySelectorAll('.quote-step-indicator'));
  const prev = document.getElementById('quote-prev');
  const next = document.getElementById('quote-next');
  const submit = document.getElementById('quote-submit');
  const i18n = window.AB_QUOTE_I18N || {};
  let step = 1;
  const total = panels.length;

  function showStep(n) {
    step = Math.max(1, Math.min(total, n));
    panels.forEach(p => p.classList.toggle('is-active', parseInt(p.dataset.step, 10) === step));
    indicators.forEach(ind => {
      const s = parseInt(ind.dataset.step, 10);
      ind.classList.toggle('is-active', s === step);
      ind.classList.toggle('is-done', s < step);
    });
    prev.style.visibility = step === 1 ? 'hidden' : 'visible';
    next.style.display = step === total ? 'none' : 'inline-flex';
    submit.style.display = step === total ? 'inline-flex' : 'none';
    if (step === total) buildReview();
    const top = form.closest('.quote-main');
    if (top) {
      const y = top.getBoundingClientRect().top + window.scrollY - 100;
      window.scrollTo({ top: Math.max(0, y), behavior: 'smooth' });
    }
  }

  function validateStep(n) {
    // Step 1: at least one service
    if (n === 1) {
      const checked = form.querySelectorAll('input[name="services[]"]:checked');
      if (!checked.length) { alert(i18n.required || 'Required'); return false; }
    }
    // Step 3: description required
    if (n === 3) {
      const desc = form.querySelector('#description');
      if (desc && !desc.value.trim()) { desc.focus(); desc.classList.add('has-error'); return false; }
      desc && desc.classList.remove('has-error');
    }
    // Step 5: name + phone
    if (n === 5) {
      let ok = true;
      ['full_name','phone'].forEach(id => {
        const el = form.querySelector('#' + id);
        if (el && !el.value.trim()) { el.classList.add('has-error'); if (ok) el.focus(); ok = false; }
        else if (el) el.classList.remove('has-error');
      });
      return ok;
    }
    return true;
  }

  next.addEventListener('click', () => { if (validateStep(step)) showStep(step + 1); });
  prev.addEventListener('click', () => showStep(step - 1));

  // file handling
  const drop = document.getElementById('file-drop');
  const fileInput = document.getElementById('attachments');
  const fileList = document.getElementById('file-list');
  let dt = new DataTransfer();

  function syncFiles() { if (fileInput) fileInput.files = dt.files; renderFiles(); }
  function renderFiles() {
    if (!fileList) return;
    fileList.innerHTML = '';
    Array.from(dt.files).forEach((f, idx) => {
      const item = document.createElement('div');
      item.className = 'file-item';
      item.innerHTML = '<span class="file-item-name">' + escapeHtml(f.name) + ' <small style="color:#888">(' + Math.round(f.size/1024) + ' KB)</small></span>';
      const btn = document.createElement('button');
      btn.type = 'button'; btn.className = 'file-remove'; btn.textContent = '✕';
      btn.addEventListener('click', () => { removeFile(idx); });
      item.appendChild(btn);
      fileList.appendChild(item);
    });
  }
  function removeFile(idx) {
    const next = new DataTransfer();
    Array.from(dt.files).forEach((f,i) => { if (i !== idx) next.items.add(f); });
    dt = next; syncFiles();
  }
  function addFiles(files) {
    Array.from(files).forEach(f => {
      if (dt.files.length >= 10) return;
      if (f.size > 5 * 1024 * 1024) return;
      dt.items.add(f);
    });
    syncFiles();
  }
  if (drop && fileInput) {
    drop.addEventListener('click', (e) => { if (e.target !== fileInput) fileInput.click(); });
    drop.addEventListener('dragover', (e) => { e.preventDefault(); drop.classList.add('dragover'); });
    drop.addEventListener('dragleave', () => drop.classList.remove('dragover'));
    drop.addEventListener('drop', (e) => { e.preventDefault(); drop.classList.remove('dragover'); addFiles(e.dataTransfer.files); });
    fileInput.addEventListener('change', () => { addFiles(fileInput.files); fileInput.value = ''; });
  }

  function escapeHtml(s) { return (s||'').replace(/[&<>"]/g, m => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;'}[m])); }
  function val(id) { const el = form.querySelector('#' + id); return el ? el.value.trim() : ''; }
  function labelFor(selectId) {
    const el = form.querySelector('#' + selectId);
    if (!el) return '';
    const opt = el.options[el.selectedIndex];
    return opt ? opt.textContent.trim() : '';
  }

  function buildReview() {
    const container = document.getElementById('review-content');
    if (!container) return;
    const services = Array.from(form.querySelectorAll('input[name="services[]"]:checked')).map(i => {
      const t = i.closest('.choice-card')?.querySelector('.choice-card-title');
      return t ? t.textContent.trim() : i.value;
    });
    const budgetUnknown = form.querySelector('#budget_unknown')?.checked;
    const bmin = val('budget_min'), bmax = val('budget_max');
    let budget = budgetUnknown ? (i18n.budgetUnknown || 'À définir') : '';
    if (!budgetUnknown) {
      if (bmin || bmax) budget = (bmin || '?') + ' - ' + (bmax || '?') + ' ?';
      else budget = (i18n.budgetUnknown || '—');
    }
    const files = Array.from(dt.files).map(f => f.name);
    const blocks = [
      [i18n.reviewServices || 'Services', services.join(', ') || '—'],
      [i18n.reviewLocation || 'Localisation', [val('address'), val('city'), labelFor('governorate')].filter(Boolean).join(', ') || '—'],
      [i18n.reviewDetails || 'Détails', [labelFor('building_type'), labelFor('property_status'), val('surface_m2') ? (val('surface_m2') + ' m²') : '', val('description')].filter(Boolean).join('\n')],
      [i18n.reviewBudget || 'Budget', budget],
      [i18n.reviewContact || 'Contact', [val('full_name'), val('phone'), val('email'), labelFor('preferred_contact')].filter(Boolean).join('\n')],
      [i18n.reviewFiles || 'Fichiers', files.length ? files.join('\n') : (i18n.noFiles || '—')],
    ];
    container.innerHTML = blocks.map(b => '<div class="review-block"><span class="review-label">' + escapeHtml(b[0]) + '</span><div class="review-value">' + escapeHtml(b[1]) + '</div></div>').join('');
  }

  // budget unknown toggle
  const bu = form.querySelector('#budget_unknown');
  const bmin = form.querySelector('#budget_min');
  const bmax = form.querySelector('#budget_max');
  function syncBudget() {
    const dis = bu && bu.checked;
    [bmin,bmax].forEach(el => { if (el) { el.disabled = !!dis; el.style.opacity = dis ? '0.5' : ''; } });
  }
  if (bu) { bu.addEventListener('change', syncBudget); syncBudget(); }

  showStep(1);
})();
