{
  const burger = document.querySelector('.burger'), nav = document.getElementById('nav');
  if (burger && nav) burger.addEventListener('click', () => burger.setAttribute('aria-expanded', nav.classList.toggle('open')));

  const box = document.querySelector('.form'), form = box && box.querySelector('form');
  if (form) {
    const T = JSON.parse(document.getElementById('i18n').textContent);
    const desc = form.querySelector('#desc'), descLbl = form.querySelector('label[for=desc] span'), send = form.querySelector('button[type=submit] span');
    const setType = v => { const b = v === 'quote'; desc.placeholder = b ? T.ph_b : T.ph_a; descLbl.textContent = b ? T.desc_b : T.desc_a; send.textContent = b ? T.send_b : T.send_a; };
    const fromHash = () => { const h = location.hash.slice(1); if (h === 'quote' || h === 'consult') { form.querySelector(`input[value=${h}]`).checked = true; setType(h); } };
    form.querySelectorAll('input[name=type]').forEach(r => r.addEventListener('change', () => setType(r.value)));
    fromHash(); window.addEventListener('hashchange', fromHash);

    const input = form.querySelector('#files'), list = form.querySelector('.files'), ferr = form.querySelector('#ferr'), clear = form.querySelector('.clear');
    const OK = /\.(jpe?g|png|pdf|dwg|dxf)$/i;
    const esc = s => s.replace(/[&<>"']/g, c => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
    input.addEventListener('change', () => {
      const msgs = [], keep = new DataTransfer();
      for (const f of input.files) {
        if (keep.items.length >= 5) { msgs.push(T.err_count); break; }
        if (!OK.test(f.name)) { msgs.push(T.err_type + f.name); continue; }
        if (f.size > 10 * 1048576) { msgs.push(T.err_size + f.name); continue; }
        keep.items.add(f);
      }
      input.files = keep.files;
      ferr.textContent = msgs.join(' / ');
      list.innerHTML = [...input.files].map(f => `<li><span>${esc(f.name)}</span><small>${(f.size / 1048576).toFixed(1)} MB</small></li>`).join('');
      clear.hidden = !input.files.length;
    });
    clear.addEventListener('click', () => { input.value = ''; list.innerHTML = ''; ferr.textContent = ''; clear.hidden = true; });

    const check = (id, ok) => { form.querySelector('#' + id).closest('.f').classList.toggle('bad', !ok); return ok; };
    form.addEventListener('submit', e => {
      const v = id => form.querySelector('#' + id).value.trim();
      const ok = [check('name', !!v('name')), check('email', /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v('email'))), check('desc', !!v('desc'))];
      if (ok.includes(false)) { e.preventDefault(); form.querySelector('.f.bad input, .f.bad textarea').focus(); return; }
      form.querySelector('button[type=submit]').disabled = true;
    });
    if (box.classList.contains('sent')) box.querySelector('.ok h3').focus();
  }
}
