<dialog class="volta-loader" aria-labelledby="volta-loader-label" id="volta-loader">
  <div class="volta-loader__mark" aria-hidden="true">
    <img src="{{ asset('images/volta-logo.png') }}" width="45" height="53" alt="">
  </div>
  <strong>Volta Stats</strong>
  <span id="volta-loader-label" role="status">Se încarcă…</span>
</dialog>
<script>
  (() => {
    const loader = document.getElementById('volta-loader');
    if (typeof loader.showModal !== 'function') return;
    const show = setTimeout(() => loader.showModal(), 180);
    const fallback = setTimeout(finish, 6500);

    function finish() {
      clearTimeout(show);
      clearTimeout(fallback);
      if (!loader.open || loader.classList.contains('is-leaving')) return;
      if (matchMedia('(prefers-reduced-motion: reduce)').matches) {
        loader.close();
        return;
      }
      loader.classList.add('is-leaving');
      setTimeout(() => loader.close(), 200);
    }

    const ready = @json(request()->routeIs('dashboard') ? 'volta:dashboard-ready' : 'DOMContentLoaded');
    document.addEventListener(ready, finish, { once: true });
    window.addEventListener('pagehide', () => {
      clearTimeout(show);
      clearTimeout(fallback);
      loader.close();
    }, { once: true });
  })();
</script>
