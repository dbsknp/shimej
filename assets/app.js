// Header menu toggle / dropdowns (same behaviour as journal-system)
(function () {
  var t = document.querySelector('.nav-toggle'), m = document.getElementById('menu');
  if (t && m) t.addEventListener('click', function () { var o = m.classList.toggle('open'); t.setAttribute('aria-expanded', o ? 'true' : 'false'); });
  function closeAll(except) {
    document.querySelectorAll('.has-sub.open').forEach(function (x) { if (x !== except) { x.classList.remove('open'); var l = x.firstElementChild; if (l) l.setAttribute('aria-expanded', 'false'); } });
  }
  document.querySelectorAll('.has-sub > a').forEach(function (a) {
    a.addEventListener('click', function (e) {
      var li = a.parentNode, isOpen = li.classList.contains('open');
      if (a.getAttribute('href') === '#') {
        e.preventDefault(); closeAll(li);
        if (isOpen) li.classList.remove('open'); else li.classList.add('open');
        a.setAttribute('aria-expanded', isOpen ? 'false' : 'true');
      } else if (window.innerWidth <= 860 && !isOpen) { e.preventDefault(); li.classList.add('open'); }
    });
  });
  document.addEventListener('click', function (e) { if (!(e.target.closest && e.target.closest('.has-sub'))) closeAll(null); });
})();
