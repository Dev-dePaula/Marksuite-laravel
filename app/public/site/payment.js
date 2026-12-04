// Página de pagamento: copiar dados e enviar o comprovativo (sem login; o token vai no endereço).
(function () {
  var root = document.getElementById('pay');
  if (!root) return;
  document.addEventListener('click', function (e) {
    var c = e.target.closest && e.target.closest('[data-copy]');
    if (!c) return;
    var v = c.getAttribute('data-copy');
    if (navigator.clipboard) navigator.clipboard.writeText(v).then(function () { var t = c.textContent; c.textContent = 'Copiado ✓'; setTimeout(function () { c.textContent = t; }, 1400); });
  });
  var input = document.getElementById('proof'), msg = document.getElementById('upMsg');
  if (!input) return;
  function show(m, ok) { msg.textContent = m; msg.hidden = false; msg.className = 'err' + (ok ? ' good' : ''); }
  input.addEventListener('change', function () {
    var f = input.files && input.files[0];
    if (!f) return;
    if (f.size > 5 * 1024 * 1024) return show('O ficheiro excede 5 MB.');
    var fd = new FormData(); fd.append('file', f);
    show('A enviar…', true);
    fetch('/api/public/orders/' + root.getAttribute('data-token') + '/proof', { method: 'POST', headers: { Accept: 'application/json' }, body: fd })
      .then(function (r) { return r.json().catch(function () { return {}; }).then(function (d) { return { ok: r.ok, d: d }; }); })
      .then(function (x) {
        if (x.ok) { show('Comprovativo enviado! A confirmar o seu pagamento…', true); setTimeout(function () { location.reload(); }, 1200); }
        else show(x.d.error || 'Não foi possível enviar. Verifique o formato (PDF, JPG ou PNG).');
      })
      .catch(function () { show('Sem ligação. Tente novamente.'); });
    input.value = '';
  });
})();
