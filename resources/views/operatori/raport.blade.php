@extends('layouts.app')

@section('title', 'Raport operator – ' . ($date['nume'] ?? $operatorNume) . ' – VOLTA')

@section('header-title', ($date ?? [])['nume'] ?? ($operatorNume ?? 'Raport operator'))

@section('content')
<div class="operatori-detail-page operatori-show-page">
  <a href="{{ route('operatori') }}" class="operatori-back">
    <i class="fas fa-arrow-left"></i> Înapoi la Operatori
  </a>

@if($date)
  @php
    $lunaCurenta = now()->format('Y-m');
    $lunaCurentaData = $vanzariLunare1c->firstWhere('luna', $lunaCurenta);
  @endphp

  <div class="operatori-cover operatori-cover--show operatori-profile-hero" @if(isset($operatorRecord) && $operatorRecord && $operatorRecord->photo_coperta_url) style="background-image: url('{{ $operatorRecord->photo_coperta_url }}'); background-size: cover; background-position: center;" @endif>
    <div class="operatori-cover-inner">
      @if(isset($operatorRecord) && $operatorRecord && $operatorRecord->photo_profil_url)
      <div class="operatori-avatar operatori-avatar--img" style="background-image: url('{{ $operatorRecord->photo_profil_url }}');"></div>
      @else
      <div class="operatori-avatar">{{ strtoupper(mb_substr($date['nume'], 0, 1)) }}</div>
      @endif
      <div class="operatori-detail-name-wrap">
        <h1 class="operatori-detail-title">{{ $date['nume'] }}</h1>
        <span class="operatori-profile-subtitle">Rezultate din 1C</span>
      </div>
    </div>
  </div>

  <div class="operatori-detail-grid">
    <div>
      <div class="operatori-sidebar-card">
        <h3 class="operatori-sidebar-title"><i class="fas fa-calendar-check"></i> Luna curentă</h3>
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
        </div>
      </div>
      @if($vanzariLunare1c->count() > 0)
      <div class="operatori-content-card">
        <h2 class="operatori-section-title">Vânzări lunare fără TVA</h2>
        <div class="operatori-chart-wrap"><canvas id="operatorSales" role="img" aria-label="Vânzări lunare fără TVA, în MDL. Valorile sunt în tabelul următor."></canvas></div>
      </div>
      <div class="operatori-content-card">
        <h2 class="operatori-section-title">Vânzări pe luni</h2>
        <div class="operatori-detail-table-wrap">
          <table class="operatori-detail-table operatori-monthly-sales-table">
            <thead>
              <tr>
                <th>Lună</th>
                <th class="tc">Comenzi</th>
                <th class="tc">Vânzări (fără TVA)</th>
                <th class="tc">Cec mediu</th>
                <th class="tc">Profit</th>
              </tr>
            </thead>
            <tbody>
              @foreach($vanzariLunare1c as $luna)
              <tr>
                <td class="operatori-monthly-sales-table__month">{{ $luna->luna_label }}</td>
                <td data-label="Comenzi" class="tc">{{ $luna->comenzi }}</td>
                <td data-label="Vânzări (fără TVA)" class="tc operatori-monthly-sales-table__amount">{{ number_format($luna->vanzari_luna, 2, ',', '.') }} MDL</td>
                <td data-label="Cec mediu" class="tc operatori-monthly-sales-table__amount">{{ number_format($luna->cec_mediu ?? 0, 2, ',', '.') }} MDL</td>
                <td data-label="Profit" class="tc td-profit operatori-monthly-sales-table__amount">{{ number_format($luna->profit, 2, ',', '.') }} MDL</td>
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
  <div class="operatori-detail-empty">
    <i class="fas fa-database"></i>
    <p>Nu există date pentru <strong>{{ $operatorNume ?: '—' }}</strong>.</p>
  </div>
@endif
</div>
@endsection

@push('styles')
<link rel="stylesheet" href="{{ url('css/operatori.css') }}?v={{ @filemtime(public_path('css/operatori.css')) ?: 0 }}">
<link rel="stylesheet" href="{{ asset('css/operator-glass.css') }}?v={{ filemtime(public_path('css/operator-glass.css')) }}">
@endpush
