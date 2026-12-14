// Un singur reflex activ, inclusiv pentru cardurile create după încărcarea datelor.
(() => {
  const enabled = matchMedia('(hover: hover) and (pointer: fine) and (prefers-reduced-motion: no-preference) and (prefers-contrast: no-preference)');
  const surfaces = [
    '.card:not(.dash-tile)', '.dash-tiles', '.chart-container', '.ma-kpi', '.ma-card',
    '.operatori-overview-grid', '.operatori-stat-box', '.operator-me-stat',
    '.livrari-overview-card', '.raport-lunar-stat', '.login-box', '.theme-option'
  ].join(',');
  let active, frame;

  function reset() {
    cancelAnimationFrame(frame);
    if (!active) return;
    active.classList.remove('volta-lit');
    active.style.removeProperty('--shine-x');
    active.style.removeProperty('--shine-y');
    active = null;
  }

  function track(event) {
    if (event.pointerType === 'touch') return;
    const card = event.target.closest(surfaces);
    if (card !== active) reset();
    if (!card) return;
    active = card;
    cancelAnimationFrame(frame);
    frame = requestAnimationFrame(() => {
      const rect = card.getBoundingClientRect();
      card.style.setProperty('--shine-x', (event.clientX - rect.left) + 'px');
      card.style.setProperty('--shine-y', (event.clientY - rect.top) + 'px');
      card.classList.add('volta-lit');
    });
  }

  function configure() {
    reset();
    if (enabled.matches) document.addEventListener('pointermove', track, { passive: true });
    else document.removeEventListener('pointermove', track);
  }
  enabled.addEventListener('change', configure);
  configure();
  document.documentElement.addEventListener('pointerleave', reset);
  window.addEventListener('blur', reset);
  window.addEventListener('scroll', reset, { passive: true });
  window.addEventListener('pagehide', reset);
})();
