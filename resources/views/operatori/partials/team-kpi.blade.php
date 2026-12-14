<section class="operator-team-kpi" aria-label="Rezultatele echipei">
  <div class="operator-team-kpi-header">
    <div class="operator-team-kpi-heading">
      <h2>Rezultatele echipei</h2>
    </div>
    <span class="operator-team-kpi-badge" id="operator-kpi-month-label">{{ $lunaCurentaLabel }}</span>
  </div>
  <div class="kpi-grid operator-team-kpi-grid">
    <div class="card">
      @include('partials.line-icon', ['icon' => 'cart-shopping'])
      <h4>Vânzări fără TVA</h4>
      <div class="value" id="operator-vanzari-luna">-</div>
    </div>
    <div class="card">
      @include('partials.line-icon', ['icon' => 'bullseye'])
      <h4>Plan luna curentă</h4>
      <div class="value" id="operator-plan-luna">-</div>
    </div>
    <div class="card">
      @include('partials.line-icon', ['icon' => 'percent'])
      <h4>Progres plan</h4>
      <div class="value" id="operator-progres-plan">-</div>
    </div>
    <div class="card">
      @include('partials.line-icon', ['icon' => 'chart-line'])
      <h4>Prognoză plan</h4>
      <div class="value" id="operator-prognoza-plan">-</div>
    </div>
  </div>
</section>
