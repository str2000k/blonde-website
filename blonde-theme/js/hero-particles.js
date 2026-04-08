// Hero Particles
(function() {
  if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
  var container = document.getElementById('particles');
  if (!container) return;
  var count = window.innerWidth > 768 ? 40 : 15;
  for (var i = 0; i < count; i++) {
    var p = document.createElement('div');
    p.className = 'particle';
    var size = 1 + Math.random() * 3;
    var opacity = 0.15 + Math.random() * 0.35;
    var duration = 8 + Math.random() * 12;
    p.style.left = Math.random() * 100 + '%';
    p.style.width = size + 'px';
    p.style.height = size + 'px';
    p.style.animationDelay = Math.random() * duration + 's';
    p.style.animationDuration = duration + 's';
    p.style.setProperty('--p-opacity', opacity);
    container.appendChild(p);
  }
})();
