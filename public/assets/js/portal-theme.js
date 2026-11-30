/* Public-only theme preference; run before styles to avoid a flash. */
(function () {
  'use strict';
  var root = document.documentElement, key = 'igua.portal.theme', mode = 'auto';
  var media = window.matchMedia('(prefers-color-scheme: dark)');
  function valid(value) { return ['auto', 'light', 'dark'].indexOf(value) !== -1; }
  try { var saved = localStorage.getItem(key); if (valid(saved)) mode = saved; } catch (_) {}
  function apply() {
    var dark = mode === 'dark' || (mode === 'auto' && media.matches);
    root.dataset.portalTheme = dark ? 'dark' : 'light';
    var meta = document.querySelector('meta[name="theme-color"]');
    if (meta) meta.content = dark ? '#101827' : '#ffffff';
    var select = document.getElementById('portalTheme');
    if (select) select.value = mode;
  }
  apply();
  if (media.addEventListener) media.addEventListener('change', apply);
  else if (media.addListener) media.addListener(apply);
  document.addEventListener('DOMContentLoaded', function () {
    var select = document.getElementById('portalTheme');
    if (!select) return;
    select.closest('.portal-theme-control').hidden = false;
    apply();
    select.addEventListener('change', function () {
      if (!valid(select.value)) return;
      mode = select.value;
      try { localStorage.setItem(key, mode); } catch (_) {}
      apply();
    });
  });
  window.addEventListener('storage', function (event) {
    if (event.key === key || event.key === null) { mode = valid(event.newValue) ? event.newValue : 'auto'; apply(); }
  });
})();
