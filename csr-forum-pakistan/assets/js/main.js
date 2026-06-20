/* CSR Forum Pakistan – public JS */
document.addEventListener('DOMContentLoaded', function () {

  /* Ledger count-up on scroll into view */
  var cells = document.querySelectorAll('.ledger-val[data-count]');
  if (cells.length && 'IntersectionObserver' in window) {
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (e) {
        if (e.isIntersecting) { countUp(e.target); io.unobserve(e.target); }
      });
    }, { threshold: 0.4 });
    cells.forEach(function (el) { io.observe(el); });
  }

  function countUp(el) {
    var raw = el.dataset.count;
    var num = raw.match(/[\d,]+/);
    if (!num) return;
    var target = parseInt(num[0].replace(/,/g, ''), 10);
    var suffix = raw.replace(num[0], '');
    var steps = 40, i = 0;
    var t = setInterval(function () {
      i++;
      var v = Math.round(target * (i / steps));
      el.textContent = v.toLocaleString() + suffix;
      if (i >= steps) { el.textContent = raw; clearInterval(t); }
    }, 20);
  }

  /* Auto-dismiss flash alerts after 6 s */
  document.querySelectorAll('.alert-flash').forEach(function (el) {
    setTimeout(function () {
      var a = window.bootstrap && bootstrap.Alert.getOrCreateInstance(el);
      if (a) a.close(); else el.style.opacity = '0';
    }, 6000);
  });

  /* Prevent double-submit */
  document.querySelectorAll('form[data-loading]').forEach(function (form) {
    form.addEventListener('submit', function () {
      var btn = form.querySelector('[type=submit]');
      if (btn) { btn.disabled = true; btn.textContent = form.dataset.loading; }
    });
  });

});
