@extends('layouts.app')

@section('title', 'Profil Operator – VOLTA')

@section('header-title', $operator->nume ?? 'Profil operator')

@push('styles')
<link rel="stylesheet" href="{{ url('css/operatori.css') }}?v={{ @filemtime(public_path('css/operatori.css')) ?: 0 }}">
<link rel="stylesheet" href="{{ asset('css/operator-glass.css') }}?v={{ filemtime(public_path('css/operator-glass.css')) }}">
@endpush

@section('content')
<div class="operatori-detail-page operatori-show-page">
@if(session('success'))
<div class="operatori-alert operatori-alert-success">
  <i class="fas fa-check-circle" aria-hidden="true"></i><span>{{ session('success') }}</span>
</div>
@endif
@if(session('error'))
<div class="operatori-alert operatori-alert-error">
  <i class="fas fa-exclamation-circle" aria-hidden="true"></i><span>{{ session('error') }}</span>
</div>
@endif

<a href="{{ route('operatori') }}" class="operatori-back">
  <i class="fas fa-arrow-left" aria-hidden="true"></i> Înapoi la Operatori
</a>

@if(isset($date) && $date)
  @php
    $lunaCurenta = now()->format('Y-m');
    $lunaCurentaData = $vanzariLunare1c->firstWhere('luna', $lunaCurenta);
    $cecMediuTotal = (int) $date['nr_comenzi'] > 0
      ? $date['vanzari_fara_tva'] / (int) $date['nr_comenzi']
      : 0;
    $primaLunaCuVanzari = $vanzariLunare1c->min('luna');
    $stagiu = $primaLunaCuVanzari
      ? \Carbon\Carbon::createFromFormat('Y-m', $primaLunaCuVanzari)->startOfMonth()->diff(now())
      : null;
    $stagiuLabel = $stagiu
      ? ($stagiu->y > 0 ? $stagiu->y . ' ani ' : '') . $stagiu->m . ' luni'
      : '—';
  @endphp

  <div class="operatori-cover operatori-cover--show operatori-profile-hero" @if($operator->photo_coperta_url) style="background-image: url('{{ $operator->photo_coperta_url }}'); background-size: cover; background-position: center;" @endif>
    <div class="operatori-cover-inner">
      @if($operator->photo_profil_url)
      <div class="operatori-avatar operatori-avatar--img" style="background-image: url('{{ $operator->photo_profil_url }}');"></div>
      @else
      <div class="operatori-avatar" aria-hidden="true">{{ strtoupper(mb_substr($date['nume'], 0, 1)) }}</div>
      @endif
      <div class="operatori-detail-name-wrap">
        <h1 class="operatori-detail-title">{{ $date['nume'] }}</h1>
        <span class="operatori-profile-subtitle">Rezultate din 1C</span>
      </div>
    </div>
    @include('operatori.partials.hero-plan-bonus', ['plan' => $planIndividual ?? null, 'bonus' => $bonusVanzari ?? null])
  </div>

  <div class="operatori-detail-grid">
    <div>
      <div class="operatori-sidebar-card">
        <h3 class="operatori-sidebar-title"><i class="fas fa-calendar-check" aria-hidden="true"></i> Luna curentă</h3>
        <div class="operatori-stat-list">
          <div class="operatori-stat-row">
            <div class="operatori-stat-icon"><i class="fas fa-shopping-cart" aria-hidden="true"></i></div>
            <div class="operatori-stat-row-body">
              <div class="operatori-stat-label">Vânzări (fără TVA)</div>
              <div class="operatori-stat-value">{{ $lunaCurentaData ? number_format($lunaCurentaData->vanzari_luna, 2, ',', '.') : '0,00' }} MDL</div>
            </div>
          </div>
          <div class="operatori-stat-row operatori-stat-row--profit">
            <div class="operatori-stat-icon"><i class="fas fa-trophy" aria-hidden="true"></i></div>
            <div class="operatori-stat-row-body">
              <div class="operatori-stat-label">Profit</div>
              <div class="operatori-stat-value">{{ $lunaCurentaData ? number_format($lunaCurentaData->profit, 2, ',', '.') : '0,00' }} MDL</div>
            </div>
          </div>
          <div class="operatori-stat-row operatori-stat-row--neutral">
            <div class="operatori-stat-icon"><i class="fas fa-list" aria-hidden="true"></i></div>
            <div class="operatori-stat-row-body">
              <div class="operatori-stat-label">Comenzi</div>
              <div class="operatori-stat-value">{{ $lunaCurentaData ? (int) $lunaCurentaData->comenzi : 0 }}</div>
            </div>
          </div>
          <div class="operatori-stat-row operatori-stat-row--delivery">
            <div class="operatori-stat-icon"><i class="fas fa-truck" aria-hidden="true"></i></div>
            <div class="operatori-stat-row-body">
              <div class="operatori-stat-label">Livrări</div>
              <div class="operatori-stat-value operatori-stat-value--delivery">{{ $nrLivrariLunaCurenta ?? 0 }}</div>
            </div>
          </div>
          <div class="operatori-stat-row operatori-stat-row--pickup">
            <div class="operatori-stat-icon"><i class="fas fa-store" aria-hidden="true"></i></div>
            <div class="operatori-stat-row-body">
              <div class="operatori-stat-label">Pick-up</div>
              <div class="operatori-stat-value operatori-stat-value--pickup">{{ $pickupLunaCurenta ?? 0 }}</div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="operatori-main-feed">
      <div class="operatori-content-card">
        <h2 class="operatori-section-title">Statistici totale</h2>
        <div class="operatori-stats-grid">
          <div class="operatori-stat-box">
            <div class="operatori-stat-label">Vânzări fără TVA</div>
            <div class="operatori-stat-value">{{ number_format($date['vanzari_fara_tva'], 2, ',', '.') }} MDL</div>
          </div>
          <div class="operatori-stat-box operatori-stat-box--neutral">
            <div class="operatori-stat-label">Vânzări cu TVA</div>
            <div class="operatori-stat-value">{{ number_format($date['vanzari_cu_tva'], 2, ',', '.') }} MDL</div>
          </div>
          <div class="operatori-stat-box operatori-stat-box--profit">
            <div class="operatori-stat-label">Profit</div>
            <div class="operatori-stat-value">{{ number_format($date['profit'], 2, ',', '.') }} MDL</div>
          </div>
          <div class="operatori-stat-box operatori-stat-box--neutral">
            <div class="operatori-stat-label">Comenzi</div>
            <div class="operatori-stat-value operatori-stat-value--primary">{{ number_format($date['nr_comenzi'], 0, ',', '.') }}</div>
          </div>
          <div class="operatori-stat-box operatori-stat-box--amber">
            <div class="operatori-stat-label">Livrări (total)</div>
            <div class="operatori-stat-value operatori-stat-value--delivery">{{ number_format($nrLivrariTotal ?? 0, 0, ',', '.') }}</div>
          </div>
          <div class="operatori-stat-box operatori-stat-box--violet">
            <div class="operatori-stat-label">Număr pick-up-uri</div>
            <div class="operatori-stat-value operatori-stat-value--pickup">{{ number_format($pickupTotal ?? 0, 0, ',', '.') }}</div>
          </div>
          <div class="operatori-stat-box operatori-stat-box--neutral">
            <div class="operatori-stat-label">CEC mediu</div>
            <div class="operatori-stat-value">{{ number_format($cecMediuTotal, 2, ',', '.') }} MDL</div>
          </div>
          <div class="operatori-stat-box operatori-stat-box--neutral">
            <div class="operatori-stat-label">Stagiu</div>
            <div class="operatori-stat-value">{{ $stagiuLabel }}</div>
          </div>
          <div class="operatori-stat-box operatori-stat-box--neutral">
            <div class="operatori-stat-label">Poziție în top vânzări</div>
            <div class="operatori-stat-value">{{ $pozitieTopVanzari ? '#' . $pozitieTopVanzari : '—' }}</div>
          </div>
        </div>
      </div>

      @if($vanzariLunare1c->count() > 0)
      <div class="operatori-content-card">
        <h2 class="operatori-section-title">Vânzări lunare fără TVA</h2>
        <div class="operatori-chart-wrap"><canvas id="operatorSales" role="img" aria-label="Vânzări lunare fără TVA, în MDL. Valorile sunt în tabelul următor."></canvas></div>
      </div>
      <div class="operatori-content-card">
        <h2 class="operatori-section-title">Vânzări pe luni</h2>
        @php $arePlan = $vanzariLunare1c->contains(fn ($l) => ($l->plan_individual ?? null) !== null); @endphp
        <div class="operatori-table-wrap">
          <table class="operatori-table operatori-monthly-sales-table">
            <thead>
              <tr>
                <th>Lună</th>
                <th class="tc">Comenzi</th>
                <th class="tc">Vânzări (fără TVA)</th>
                <th class="tc">Vânzări (cu TVA)</th>
                <th class="tc">Cec mediu</th>
                <th class="tc">Profit</th>
                <th class="tc">Bonus ({{ \App\Support\BonusVanzari::procentLabel() }})</th>
                @if($arePlan)
                <th class="tc">Plan</th>
                <th class="tc">Îndeplinire</th>
                @endif
              </tr>
            </thead>
            <tbody>
              @foreach($vanzariLunare1c as $luna)
              <tr>
                <td class="operatori-monthly-sales-table__month">{{ $luna->luna_label }}</td>
                <td data-label="Comenzi" class="tc">{{ $luna->comenzi }}</td>
                <td data-label="Vânzări (fără TVA)" class="tc operatori-monthly-sales-table__amount">{{ number_format($luna->vanzari_luna, 2, ',', '.') }} MDL</td>
                <td data-label="Vânzări (cu TVA)" class="tc operatori-monthly-sales-table__amount">{{ number_format($luna->vanzari_cu_tva, 2, ',', '.') }} MDL</td>
                <td data-label="Cec mediu" class="tc operatori-monthly-sales-table__amount">{{ number_format($luna->cec_mediu ?? 0, 2, ',', '.') }} MDL</td>
                <td data-label="Profit" class="tc operatori-profit operatori-monthly-sales-table__amount">{{ number_format($luna->profit, 2, ',', '.') }} MDL</td>
                <td data-label="Bonus ({{ \App\Support\BonusVanzari::procentLabel() }})" class="tc operatori-monthly-sales-table__amount">{{ number_format($luna->bonus ?? 0, 2, ',', '.') }} MDL</td>
                @if($arePlan)
                <td data-label="Plan" class="tc operatori-monthly-sales-table__amount">{{ $luna->plan_individual !== null ? number_format($luna->plan_individual, 2, ',', '.') . ' MDL' : '—' }}</td>
                <td data-label="Îndeplinire" class="tc">@include('operatori.partials.plan-pct', ['pct' => $luna->indeplinire_plan])</td>
                @endif
              </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      </div>
      @endif
    </div>
  </div>

  @if($vanzariLunare1c->count() > 0)
  @include('operatori.partials.sales-chart')
  @endif
@else
  <div class="operatori-card operatori-card-empty" style="margin-top: 20px;">
    <i class="fas fa-database" aria-hidden="true"></i>
    <p>Nu există date pentru acest operator.</p>
    <p class="operatori-empty-hint">Nume: <strong>{{ $operator->nume ?? '—' }}</strong></p>
  </div>
@endif
</div>
@endsection
