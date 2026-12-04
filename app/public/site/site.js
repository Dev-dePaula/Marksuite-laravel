// Landing MarkSuite: cabeçalho, revelar ao rolar, filtros por categoria e barra de compra fixa.
(function () {
  var nav = document.getElementById('nav');
  var sbuy = document.getElementById('sbuy');
  function onScroll() {
    var y = window.scrollY || 0;
    if (nav) nav.classList.toggle('solid', y > 30);
    if (sbuy) sbuy.classList.toggle('on', y > 520);
  }
  window.addEventListener('scroll', onScroll, { passive: true });
  onScroll();

  var els = document.querySelectorAll('.reveal');
  if ('IntersectionObserver' in window) {
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (e) { if (e.isIntersecting) { e.target.classList.add('in'); io.unobserve(e.target); } });
    }, { threshold: 0.12 });
    els.forEach(function (el) { io.observe(el); });
  } else {
    els.forEach(function (el) { el.classList.add('in'); });
  }

  var fil = document.querySelectorAll('.fil');
  fil.forEach(function (b) {
    b.addEventListener('click', function () {
      fil.forEach(function (x) { x.classList.remove('on'); });
      b.classList.add('on');
      var f = b.getAttribute('data-f');
      document.querySelectorAll('.mcard[data-cat]').forEach(function (c) {
        c.classList.toggle('hide', f !== 'all' && c.getAttribute('data-cat') !== f);
      });
    });
  });

  // leve inclinação 3D nos cartões (só com rato)
  if (window.matchMedia && window.matchMedia('(hover:hover)').matches) {
    document.querySelectorAll('.mcard').forEach(function (c) {
      c.addEventListener('mousemove', function (e) {
        var r = c.getBoundingClientRect();
        var x = (e.clientX - r.left) / r.width - 0.5, y = (e.clientY - r.top) / r.height - 0.5;
        c.style.transform = 'translateY(-6px) perspective(700px) rotateX(' + (-y * 4) + 'deg) rotateY(' + (x * 5) + 'deg)';
      });
      c.addEventListener('mouseleave', function () { c.style.transform = ''; });
    });
  }
})();
