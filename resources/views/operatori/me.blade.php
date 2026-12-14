@extends('layouts.operator')

@section('title', 'Datele mele – VOLTA STATS')

@section('content')
@if(session('success'))
<div class="operator-me-flash operator-me-flash--success">
  <i class="fas fa-check-circle" aria-hidden="true"></i>
  <span>{{ session('success') }}</span>
</div>
@endif

@php
  $luniNumeKpi = [
    1 => 'Ianuarie', 2 => 'Februarie', 3 => 'Martie', 4 => 'Aprilie',
    5 => 'Mai', 6 => 'Iunie', 7 => 'Iulie', 8 => 'August',
    9 => 'Septembrie', 10 => 'Octombrie', 11 => 'Noiembrie', 12 => 'Decembrie',
  ];
  $lunaCurentaKpi = now()->format('Y-m');
  $lunaCurentaLabel = ($luniNumeKpi[(int) now()->format('n')] ?? '') . ' ' . now()->format('Y');
@endphp

@if($date)
  @php
    $lunaCurenta = $lunaCurentaKpi;
    $lunaCurentaData = $vanzariLunare1c->firstWhere('luna', $lunaCurenta);
    $heroCover = (isset($operatorRecord) && $operatorRecord && $operatorRecord->photo_coperta_url)
      ? $operatorRecord->photo_coperta_url
      : null;
    $heroAvatar = (isset($operatorRecord) && $operatorRecord && $operatorRecord->photo_profil_url)
      ? $operatorRecord->photo_profil_url
      : null;
    $cecMediuTotal = (int) $date['nr_comenzi'] > 0 ? $date['vanzari_fara_tva'] / (int) $date['nr_comenzi'] : 0;
    $primaLunaCuVanzari = $vanzariLunare1c->min('luna');
    $stagiu = $primaLunaCuVanzari
      ? \Carbon\Carbon::createFromFormat('Y-m', $primaLunaCuVanzari)->startOfMonth()->diff(now())
      : null;
    $stagiuLabel = $stagiu ? ($stagiu->y > 0 ? $stagiu->y . ' ani ' : '') . $stagiu->m . ' luni' : '—';

    $monthStats = [
      ['icon' => 'fa-shopping-cart', 'accent' => 'blue', 'label' => 'Vânzări (fără TVA)', 'value' => ($lunaCurentaData ? number_format($lunaCurentaData->vanzari_luna, 2, ',', '.') : '0,00') . ' MDL'],
      ['icon' => 'fa-trophy', 'accent' => 'green', 'label' => 'Profit', 'value' => ($lunaCurentaData ? number_format($lunaCurentaData->profit, 2, ',', '.') : '0,00') . ' MDL'],
      ['icon' => 'fa-list', 'accent' => 'brand', 'label' => 'Comenzi', 'value' => (string) ($lunaCurentaData ? (int) $lunaCurentaData->comenzi : 0)],
      ['icon' => 'fa-truck', 'accent' => 'orange', 'label' => 'Livrări', 'value' => (string) ($nrLivrariLunaCurenta ?? 0)],
      ['icon' => 'fa-store', 'accent' => 'violet', 'label' => 'Pick-up', 'value' => (string) ($pickupLunaCurenta ?? 0)],
    ];

    $totalStats = [
      ['accent' => 'blue', 'label' => 'Vânzări fără TVA', 'value' => number_format($date['vanzari_fara_tva'], 2, ',', '.') . ' MDL'],
      ['accent' => 'slate', 'label' => 'Vânzări cu TVA', 'value' => number_format($date['vanzari_cu_tva'], 2, ',', '.') . ' MDL'],
      ['accent' => 'green', 'label' => 'Profit', 'value' => number_format($date['profit'], 2, ',', '.') . ' MDL'],
      ['accent' => 'brand', 'label' => 'Comenzi', 'value' => number_format($date['nr_comenzi'], 0, ',', '.')],
      ['accent' => 'orange', 'label' => 'Livrări (total)', 'value' => number_format($nrLivrariTotal ?? 0, 0, ',', '.')],
      ['accent' => 'violet', 'label' => 'Pick-up (total)', 'value' => number_format($pickupTotal ?? 0, 0, ',', '.')],
      ['accent' => 'slate', 'label' => 'CEC mediu', 'value' => number_format($cecMediuTotal, 2, ',', '.') . ' MDL'],
      ['accent' => 'slate', 'label' => 'Stagiu', 'value' => $stagiuLabel],
      ['accent' => 'slate', 'label' => 'Poziție în top vânzări', 'value' => $pozitieTopVanzari ? '#' . $pozitieTopVanzari : '—'],
    ];
  @endphp

  <section class="operator-me-page">
    <header class="operator-me-hero @if($heroCover) operator-me-hero--with-cover @endif" @if($heroCover) style="background-image: url('{{ $heroCover }}');" @endif>
      <div class="operator-me-hero__overlay"></div>
      <div class="operator-me-hero__identity">
        @if($heroAvatar)
          <div class="operator-me-avatar" style="background-image: url('{{ $heroAvatar }}');"></div>
        @else
          <div class="operator-me-avatar operator-me-avatar--initial">{{ mb_strtoupper(mb_substr($date['nume'], 0, 1)) }}</div>
        @endif
        <div class="operator-me-hero__copy">
          <h1 class="operator-me-title">{{ $date['nume'] }}</h1>
          <div class="operator-me-hero__badges">
            <span class="operator-me-badge">Datele mele</span>
            @if(isset($operatorRecord) && $operatorRecord)
            <a href="{{ route('setari') }}#poze" class="operator-me-link">@include('partials.line-icon', ['icon'=>'cog']) Schimbă pozele</a>
            @endif
          </div>
        </div>
      </div>
      @include('operatori.partials.hero-plan-bonus', ['plan' => $planIndividual ?? null, 'bonus' => $bonusVanzari ?? null])
    </header>

    @include('operatori.partials.team-kpi')
    <div class="operator-me-grid">
      <aside class="operator-me-sidebar">
        <article class="operator-me-card">
          <h2 class="operator-me-card__title"><i class="fas fa-calendar-check" aria-hidden="true"></i> Luna curentă</h2>
          <div class="operator-me-stat-list">
            @foreach($monthStats as $s)
              <div class="operator-me-stat operator-me-stat--{{ $s['accent'] }}">
                <span class="operator-me-stat__icon"><i class="fas {{ $s['icon'] }}" aria-hidden="true"></i></span>
                <div class="operator-me-stat__content">
                  <span class="operator-me-stat__label">{{ $s['label'] }}</span>
                  <strong class="operator-me-stat__value">{{ $s['value'] }}</strong>
                </div>
              </div>
            @endforeach
          </div>
        </article>
      </aside>

      <div class="operator-me-main">
        <article class="operator-me-card">
          <h2 class="operator-me-card__title"><i class="fas fa-chart-line" aria-hidden="true"></i> Statistici totale</h2>
          <div class="operator-me-totals-grid">
            @foreach($totalStats as $s)
              <div class="operator-me-total operator-me-total--{{ $s['accent'] }}">
                <span class="operator-me-total__label">{{ $s['label'] }}</span>
                <strong class="operator-me-total__value">{{ $s['value'] }}</strong>
              </div>
            @endforeach
          </div>
        </article>

        @if($vanzariLunare1c->count() > 0)
        <article class="operator-me-card">
          <h2 class="operator-me-card__title"><i class="fas fa-wave-square" aria-hidden="true"></i> Vânzări lunare fără TVA</h2>
          <div class="operator-me-chart-wrap">
            <canvas id="operatorSales" role="img" aria-label="Vânzări lunare fără TVA, în MDL. Valorile sunt în tabelul următor."></canvas>
          </div>
        </article>

        <article class="operator-me-card">
          <h2 class="operator-me-card__title"><i class="fas fa-calendar-alt" aria-hidden="true"></i> Istoric lunar</h2>
          @php $arePlan = $vanzariLunare1c->contains(fn ($l) => ($l->plan_individual ?? null) !== null); @endphp
          <div class="operator-me-table-wrap">
            <table class="operator-me-table">
              <thead>
                <tr>
                  <th>Lună</th>
                  <th>Comenzi</th>
                  <th>Vânzări (fără TVA)</th>
                  <th>Profit</th>
                  <th>Bonus ({{ \App\Support\BonusVanzari::procentLabel() }})</th>
                  @if($arePlan)
                  <th>Plan</th>
                  <th>Îndeplinire</th>
                  @endif
                </tr>
              </thead>
              <tbody>
                @foreach($vanzariLunare1c as $luna)
                <tr>
                  <td>{{ $luna->luna_label }}</td>
                  <td data-label="Comenzi">{{ $luna->comenzi }}</td>
                  <td data-label="Vânzări (fără TVA)">{{ number_format($luna->vanzari_luna, 2, ',', '.') }} MDL</td>
                  <td data-label="Profit" class="operator-me-table__profit">{{ number_format($luna->profit, 2, ',', '.') }} MDL</td>
                  <td data-label="Bonus ({{ \App\Support\BonusVanzari::procentLabel() }})">{{ number_format($luna->bonus ?? 0, 2, ',', '.') }} MDL</td>
                  @if($arePlan)
                  <td data-label="Plan">{{ $luna->plan_individual !== null ? number_format($luna->plan_individual, 2, ',', '.') . ' MDL' : '—' }}</td>
                  <td data-label="Îndeplinire">@include('operatori.partials.plan-pct', ['pct' => $luna->indeplinire_plan])</td>
                  @endif
                </tr>
                @endforeach
              </tbody>
            </table>
          </div>
        </article>
        @endif
      </div>
    </div>
  </section>

  @if($vanzariLunare1c->count() > 0)
  @include('operatori.partials.sales-chart')
  @endif
@else
  @include('operatori.partials.team-kpi')
  <div class="operator-me-empty">
    <i class="fas fa-database" aria-hidden="true"></i>
    <p class="operator-me-empty__title">Nu există date pentru contul tău</p>
    <p class="operator-me-empty__text">Nume asociat: <strong>{{ $operatorNume ?: '—' }}</strong></p>
    <p class="operator-me-empty__hint">Contactează administratorul pentru a seta rolul „Operator” și numele asociat.</p>
  </div>
@endif

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
  const lunaCurenta = @json($lunaCurentaKpi);

  function formatNumber(val) {
    return new Intl.NumberFormat('ro-RO').format(val || 0);
  }

  function formatValue(value, suffix) {
    const suffixHtml = suffix
      ? '<span class="team-unit">' + suffix + '</span>'
      : '';
    return '<span class="team-number">' + formatNumber(value) + suffixHtml + '</span>';
  }

  async function loadTeamKpi() {
    try {
      const res = await fetch(@json(route('api.kpi')) + '?month=' + encodeURIComponent(lunaCurenta));
      const kpiData = await res.json();
      if (!kpiData.success) return;

      const map = {
        'operator-vanzari-luna': formatValue(kpiData.vanzari_luna || 0, 'MDL'),
        'operator-plan-luna': formatValue(kpiData.plan_luna || 0, 'MDL'),
        'operator-progres-plan': formatValue(kpiData.progres_plan || 0, '%'),
        'operator-prognoza-plan': formatValue(kpiData.prognoza_plan_procent || 0, '%'),
      };

      Object.keys(map).forEach(function(id) {
        const el = document.getElementById(id);
        if (el) el.innerHTML = map[id];
      });
    } catch (e) {
      console.error('Eroare la încărcarea KPI echipă:', e);
    }
  }

  loadTeamKpi();
});
</script>
@endpush
@endsection
