<!DOCTYPE html>
@php
  $uiTheme = 'dark';
@endphp
<html lang="ro" data-theme="{{ $uiTheme }}">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover" />
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>@yield('title', 'Datele mele – VOLTA STATS')</title>
  <link rel="icon" type="image/png" href="{{ asset('images/volta-logo.png') }}">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Noto+Sans:wght@400;500;600;700&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ url('css/style.css') }}"/>
  <link rel="stylesheet" href="{{ url('css/operatori.css') }}?v={{ @filemtime(public_path('css/operatori.css')) ?: 0 }}">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr@4.6.13/dist/flatpickr.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr@4.6.13/dist/plugins/monthSelect/style.css">
  <link rel="stylesheet" href="{{ asset('css/volta-date-inputs.css') }}">
  @stack('styles')
  @include('partials.theme-assets')
  <link rel="stylesheet" href="{{ asset('css/operator-glass.css') }}?v={{ filemtime(public_path('css/operator-glass.css')) }}">
</head>
<body class="operator-portal">
  @include('partials.volta-loader')
  <div class="operator-app">
    <nav class="operator-nav" aria-label="Navigare principală">
      <div class="operator-nav-inner">
        <a href="{{ route('datele-mele') }}" class="operator-nav-brand">
          <span class="operator-nav-mark">
            <img src="{{ asset('images/volta-logo.png') }}" alt="" width="40" height="40" decoding="async">
          </span>
          <span class="operator-nav-wordmark">
            <span class="operator-nav-wordmark-volta">VOLTA</span>
            <span class="operator-nav-wordmark-stats">STATS</span>
          </span>
        </a>
        <div class="operator-nav-links">
          <a href="{{ route('datele-mele') }}" class="{{ request()->routeIs('datele-mele') ? 'active' : '' }}" title="Datele mele" @if(request()->routeIs('datele-mele')) aria-current="page" @endif>
            @include('partials.line-icon', ['icon' => 'chart-bar'])<span>Datele mele</span>
          </a>
          <a href="{{ route('livrari') }}" class="{{ request()->routeIs('livrari*') ? 'active' : '' }}" title="Livrări" @if(request()->routeIs('livrari*')) aria-current="page" @endif>
            @include('partials.line-icon', ['icon' => 'truck'])<span>Livrări</span>
          </a>
          <a href="{{ route('setari') }}" class="{{ request()->routeIs('setari') ? 'active' : '' }}" title="Setări" @if(request()->routeIs('setari')) aria-current="page" @endif>
            @include('partials.line-icon', ['icon' => 'cog'])<span>Setări</span>
          </a>
        </div>
        <div class="operator-nav-right">
          <div class="operator-user">
            <div class="operator-user-avatar" aria-hidden="true">{{ Auth::check() ? mb_strtoupper(mb_substr(Auth::user()->username, 0, 1)) : 'U' }}</div>
            <div class="operator-user-info">
              <div class="operator-user-name">{{ Auth::check() ? Auth::user()->username : 'User' }}</div>
              <div class="operator-user-role">{{ Auth::check() ? (Auth::user()->role ?? 'Operator') : '' }}</div>
            </div>
          </div>
          <div class="operator-logout">
            <form action="{{ route('logout') }}" method="post">
              @csrf
              <button type="submit"><i class="fas fa-sign-out-alt" aria-hidden="true"></i> Ieși</button>
            </form>
          </div>
        </div>
      </div>
    </nav>
    <main class="operator-main" id="operator-main">
      @yield('content')
    </main>
  </div>
  @if(request()->routeIs('livrari'))
  <script src="https://cdn.jsdelivr.net/npm/exceljs@4.4.0/dist/exceljs.min.js"></script>
  <script src="{{ asset('js/excel-export-exceljs.js') }}?v={{ filemtime(public_path('js/excel-export-exceljs.js')) }}"></script>
  @endif
  <script src="{{ asset('js/volta-chart-theme.js') }}"></script>
  <script src="https://cdn.jsdelivr.net/npm/flatpickr@4.6.13/dist/flatpickr.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/flatpickr@4.6.13/dist/l10n/ro.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/flatpickr@4.6.13/dist/plugins/monthSelect/index.js"></script>
  <script src="{{ asset('js/volta-date-inputs.js') }}"></script>
  @stack('scripts')
</body>
</html>
