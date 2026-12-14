<!DOCTYPE html>
@php
  $uiTheme = \App\Support\UiTheme::current();
@endphp
<html lang="ro" data-theme="{{ $uiTheme }}">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover" />
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>@yield('title', 'Dashboard – VOLTA')</title>
  <link rel="icon" type="image/png" href="{{ asset('images/volta-logo.png') }}">
  <script>
    (function() {
      try {
        var collapsed = localStorage.getItem('volta.sidebar.collapsed') === '1';
        document.documentElement.classList.toggle('sidebar-collapsed', collapsed);
      } catch (e) {}
      document.documentElement.classList.add('preload-sidebar-state');
    })();
  </script>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Noto+Sans:wght@400;500;600;700&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet">
  @php $styleCssVersion = @filemtime(public_path('css/style.css')) ?: 0; @endphp
  <link rel="stylesheet" href="{{ asset('css/style.css') }}?v={{ $styleCssVersion }}"/>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  @if(request()->routeIs('mobile.analytics*', 'mobile.crashes*', 'mobile.feedback*', 'mobile.problems', 'aplicatia-volta', 'voltachat'))
    <link rel="stylesheet" href="{{ asset('css/mobile-analytics.css') }}?v={{ @filemtime(public_path('css/mobile-analytics.css')) ?: 0 }}">
  @endif
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr@4.6.13/dist/flatpickr.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr@4.6.13/dist/plugins/monthSelect/style.css">
  <link rel="stylesheet" href="{{ asset('css/volta-date-inputs.css') }}">
  @stack('styles')
  @include('partials.theme-assets')
  <link rel="stylesheet" href="{{ asset('css/shell-v2.css') }}?v={{ @filemtime(public_path('css/shell-v2.css')) ?: 0 }}">
  <style>
    @view-transition { navigation: auto; }
    @media (prefers-reduced-motion: reduce) {
      ::view-transition-group(*), ::view-transition-old(*), ::view-transition-new(*) { animation: none; }
    }
  </style>
</head>
<body>
  @include('partials.volta-loader')
  <div class="app">
    <!-- SIDEBAR -->
    <aside class="sidebar" id="sidebar" aria-label="Meniu principal">
      @php
        $isMobileModule = request()->routeIs('mobile.analytics*', 'mobile.crashes*', 'mobile.feedback*', 'mobile.problems');
        $canAccessMobileModule = auth()->check()
          && auth()->user()->isDev()
          && !auth()->user()->isAdmin()
          && !auth()->user()->isOperator();
        $mobileQuery = request()->only(['start', 'end']);
      @endphp
      <button type="button" class="logo" id="sidebarLogoToggle" aria-label="Restrânge meniul lateral">
        <img src="{{ asset('images/volta-logo.png') }}" alt="VOLTA Logo" class="logo-mark">
        <h1>VOLTA STATS</h1>
        <svg class="drawer-close" aria-hidden="true" width="22" height="22" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M6 6l12 12M18 6 6 18"/></svg>
      </button>
      <nav class="nav">
        @if(auth()->check() && auth()->user()->isOperator())
        <a aria-label="Datele mele" href="{{ route('datele-mele') }}" class="{{ request()->routeIs('datele-mele') ? 'active' : '' }}">
          @include('partials.line-icon', ['icon' => 'chart-bar'])<span class="txt">Datele mele</span>
        </a>
        <a aria-label="Livrări" href="{{ route('livrari') }}" class="{{ request()->routeIs('livrari*') ? 'active' : '' }}">
          @include('partials.line-icon', ['icon' => 'truck'])<span class="txt">Livrări</span>
        </a>
        <a aria-label="Setări" href="{{ route('setari') }}" class="{{ request()->routeIs('setari*') ? 'active' : '' }}">
          @include('partials.line-icon', ['icon' => 'cog'])<span class="txt">Setări</span>
        </a>
        @elseif($isMobileModule && $canAccessMobileModule)
        <a aria-label="Magazin" href="{{ route('mobile.analytics', $mobileQuery) }}" class="{{ request()->routeIs('mobile.analytics') ? 'active' : '' }}">
          @include('partials.line-icon', ['icon' => 'store'])<span class="txt">Magazin</span>
        </a>
        <a data-short="Activitate" aria-label="Folosirea aplicației" href="{{ route('mobile.analytics.events', $mobileQuery) }}" class="{{ request()->routeIs('mobile.analytics.events') || request()->routeIs('mobile.analytics.pages', 'mobile.analytics.event-types', 'mobile.analytics.banners', 'mobile.analytics.recent-events') ? 'active' : '' }}">
          @include('partials.line-icon', ['icon' => 'mobile-screen-button'])<span class="txt">Folosirea aplicației</span>
        </a>
        <a data-short="Comenzi" aria-label="Drum spre comandă" href="{{ route('mobile.analytics.funnels', $mobileQuery) }}" class="{{ request()->routeIs('mobile.analytics.funnels') || request()->routeIs('mobile.analytics.abandon') ? 'active' : '' }}">
          @include('partials.line-icon', ['icon' => 'filter-circle-dollar'])<span class="txt">Drum spre comandă</span>
        </a>
        <a aria-label="Probleme" href="{{ route('mobile.problems', $mobileQuery) }}" class="{{ request()->routeIs('mobile.problems', 'mobile.crashes*', 'mobile.feedback*') ? 'active' : '' }}">
          @include('partials.line-icon', ['icon' => 'bug'])<span class="txt">Probleme</span>
        </a>
        @else
        <a aria-label="Acasă" href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
          @include('partials.line-icon', ['icon' => 'home'])<span class="txt">Acasă</span>
        </a>
        <a aria-label="Rapoarte" href="{{ route('rapoarte') }}" class="{{ request()->routeIs('rapoarte', 'rapoarte.comparare') ? 'active' : '' }}">
          @include('partials.line-icon', ['icon' => 'chart-line'])<span class="txt">Rapoarte</span>
        </a>
        <a aria-label="Istoric" href="{{ route('istoric') }}" class="{{ request()->routeIs('istoric') ? 'active' : '' }}">
          @include('partials.line-icon', ['icon' => 'history'])<span class="txt">Istoric</span>
        </a>
        <a aria-label="Operatori" href="{{ route('operatori') }}" class="{{ request()->routeIs('operatori*') ? 'active' : '' }}">
          @include('partials.line-icon', ['icon' => 'users'])<span class="txt">Operatori</span>
        </a>
        <a aria-label="Livrări" href="{{ route('livrari') }}" class="{{ request()->routeIs('livrari*') ? 'active' : '' }}">
          @include('partials.line-icon', ['icon' => 'truck'])<span class="txt">Livrări</span>
        </a>
        <a aria-label="Trafic" href="{{ route('trafic') }}" class="{{ request()->routeIs('trafic*') ? 'active' : '' }}">
          @include('partials.line-icon', ['icon' => 'network-wired'])<span class="txt">Trafic</span>
        </a>
        <a aria-label="Setări" href="{{ route('setari') }}" class="{{ request()->routeIs('setari*') ? 'active' : '' }}">
          @include('partials.line-icon', ['icon' => 'cog'])<span class="txt">Setări</span>
        </a>
        @if(auth()->check() && auth()->user()->isAdmin())
        <a aria-label="Raport lunar" href="{{ route('rapoarte.raport-lunar') }}" class="{{ request()->routeIs('rapoarte.raport-lunar') ? 'active' : '' }}">
          @include('partials.line-icon', ['icon' => 'file-contract'])<span class="txt">Raport lunar</span>
        </a>
        @endif
        @if(auth()->check() && auth()->user()->isDev())
        <a aria-label="Dev" href="{{ route('dev-mode.panel') }}" class="{{ request()->routeIs('dev-mode.*') ? 'active' : '' }}">
          @include('partials.line-icon', ['icon' => 'code'])<span class="txt">Dev</span>
        </a>
        <a aria-label="Utilizatori" href="{{ route('users.index') }}" class="{{ request()->routeIs('users*') ? 'active' : '' }}">
          @include('partials.line-icon', ['icon' => 'user-shield'])<span class="txt">Utilizatori</span>
        </a>
        @endif
        @if(auth()->check() && (auth()->user()->isAdmin() || auth()->user()->isDev()))
        <h3 class="nav-section">Aplicații</h3>
        <a aria-label="Aplicația Volta" href="{{ route('aplicatia-volta') }}" class="{{ request()->routeIs('aplicatia-volta') ? 'active' : '' }}">
          @include('partials.line-icon', ['icon' => 'mobile-screen-button'])<span class="txt">Aplicația Volta</span>
        </a>
        <a aria-label="VoltaChat" href="{{ route('voltachat') }}" class="{{ request()->routeIs('voltachat') ? 'active' : '' }}">
          @include('partials.line-icon', ['icon' => 'comments'])<span class="txt">VoltaChat</span>
        </a>
        @endif
        @endif
      </nav>

      <div class="logout-container">
        @if($canAccessMobileModule)
        <a
          href="{{ $isMobileModule ? route('dashboard') : route('mobile.analytics', $mobileQuery) }}"
          class="sidebar-mobile-entry {{ $isMobileModule ? 'sidebar-mobile-entry--back' : 'sidebar-mobile-entry--mobile' }}"
        >
          <i class="fas {{ $isMobileModule ? 'fa-arrow-left' : 'fa-mobile-screen-button' }}"></i>
          <span>{{ $isMobileModule ? 'Înapoi la Dashboard' : 'Volta App' }}</span>
        </a>
        @endif
        @php
          $sidebarUser = auth()->user();
          $sidebarName = $sidebarUser ? ($sidebarUser->username ?? 'User') : 'User';
          $sidebarRole = $sidebarUser ? ucfirst((string) ($sidebarUser->role ?? 'User')) : 'User';
        @endphp
        <div class="sidebar-user" id="sidebarUser">
          <button type="button" class="sidebar-user__toggle" id="sidebarUserToggle" aria-expanded="false" aria-controls="sidebarUserMenu" title="{{ $sidebarName }}">
            <span class="sidebar-user__avatar" aria-hidden="true">{{ mb_strtoupper(mb_substr($sidebarName, 0, 1)) }}</span>
            <span class="sidebar-user__meta">
              <span class="sidebar-user__name">{{ $sidebarName }}</span>
              <span class="sidebar-user__role">{{ $sidebarRole }}</span>
            </span>
            <i class="fas fa-chevron-down sidebar-user__chevron" aria-hidden="true"></i>
          </button>
          <div class="sidebar-user__menu" id="sidebarUserMenu" hidden>
            <a href="{{ route('setari') }}" class="sidebar-user__item"><i class="fas fa-cog" aria-hidden="true"></i> Setări</a>
            <form action="{{ route('logout') }}" method="post">
              @csrf
              <button type="submit" class="sidebar-user__item sidebar-user__item--danger">
                <i class="fas fa-sign-out-alt" aria-hidden="true"></i> Ieși din cont
              </button>
            </form>
          </div>
        </div>
      </div>
    </aside>

    <!-- OVERLAY pentru mobile -->
    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <!-- MAIN -->
    <section class="main">
      <!-- Top bar fixă pentru mobile -->
      <div class="top-bar" id="topBar">
        <div class="top-bar-content">
          <button class="hamburger" id="hamburgerBtn" aria-controls="sidebar" aria-expanded="false" aria-label="Deschide meniul">
            <span class="bar"></span>
          </button>
          <div class="top-bar-brand">
            <img src="{{ asset('images/volta-logo.png') }}" alt="VOLTA Logo" class="top-bar-logo">
            <h2 class="top-bar-title">VOLTA STATS</h2>
          </div>
          <a class="mobile-account" href="{{ route('setari') }}" aria-label="Setări pentru {{ $sidebarName }}">
            {{ mb_strtoupper(mb_substr($sidebarName, 0, 1)) }}
          </a>
        </div>
      </div>

      <!-- TOPBAR - Datele mele și Volta App (Acasă își desenează propriul antet). Utilizatorul stă în sidebar. -->
      @if(request()->routeIs('datele-mele') || request()->routeIs('mobile.analytics*', 'mobile.crashes*', 'mobile.feedback*', 'mobile.problems'))
      <div class="header">
        <h1>@yield('header-title', request()->routeIs('datele-mele') ? 'Datele mele' : 'Volta App')</h1>
      </div>
      @endif

      <!-- CONTENT -->
      <div class="content">
        @yield('content')
      </div>
    </section>
    <nav class="mobile-dock" aria-label="Acces rapid">
      <button type="button" aria-controls="sidebar" aria-expanded="false">
        <svg width="22" height="22" viewBox="0 0 24 24" stroke="currentColor" stroke-linecap="round" stroke-width="2" aria-hidden="true"><path d="M3 6h18M3 12h18M3 18h12"/></svg>
        Meniu
      </button>
    </nav>
  </div>

  @if(request()->routeIs('operatori', 'livrari', 'istoric', 'rapoarte.comparare', 'rapoarte.raport-lunar'))
  <script src="https://cdn.jsdelivr.net/npm/exceljs@4.4.0/dist/exceljs.min.js"></script>
  <script src="{{ asset('js/excel-export-exceljs.js') }}?v={{ filemtime(public_path('js/excel-export-exceljs.js')) }}"></script>
  @endif
  <script src="{{ asset('js/volta-chart-theme.js') }}"></script>
  <script src="https://cdn.jsdelivr.net/npm/flatpickr@4.6.13/dist/flatpickr.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/flatpickr@4.6.13/dist/l10n/ro.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/flatpickr@4.6.13/dist/plugins/monthSelect/index.js"></script>
  <script src="{{ asset('js/volta-date-inputs.js') }}"></script>
  @stack('scripts')
  <script>
    // Suprimă erorile de la extensiile browserului
    window.addEventListener('error', function(e) {
      if (e.message && e.message.includes('message channel closed')) {
        e.preventDefault();
        return false;
      }
    });

    // Suprimă erorile de promise rejection pentru mesaje asincrone
    window.addEventListener('unhandledrejection', function(e) {
      if (e.reason && e.reason.message && e.reason.message.includes('message channel closed')) {
        e.preventDefault();
        return false;
      }
    });

    // Toggle sidebar pentru mobile
    document.addEventListener('DOMContentLoaded', function() {
      const hamburgerBtn = document.getElementById('hamburgerBtn');
      const sidebar = document.getElementById('sidebar');
      const overlay = document.getElementById('sidebarOverlay');
      const logoToggle = document.getElementById('sidebarLogoToggle');
      const collapseStorageKey = 'volta.sidebar.collapsed';
      
      const compact = matchMedia('(max-width: 1100px)');
      const main = document.querySelector('.app > .main');
      const dock = document.querySelector('.mobile-dock');
      const menuButton = dock.querySelector('button');
      let opener;

      // Refolosim destinațiile permise rolului curent, inclusiv filtrele din URL.
      const links = Array.from(sidebar.querySelectorAll('.nav a'));
      for (const link of links.slice(0, 4)) {
        const shortcut = link.cloneNode(true);
        if (link.dataset.short) shortcut.querySelector('.txt').textContent = link.dataset.short;
        if (link.classList.contains('active')) shortcut.setAttribute('aria-current', 'page');
        dock.insertBefore(shortcut, menuButton);
      }
      menuButton.classList.toggle('active', !dock.querySelector('a.active'));
      document.documentElement.classList.add('has-mobile-dock');

      function setDrawer(open, trigger) {
        const wasOpen = sidebar.classList.contains('open');
        sidebar.classList.toggle('open', open);
        overlay.classList.toggle('active', open);
        document.documentElement.classList.toggle('drawer-open', open);
        sidebar.inert = compact.matches && !open;
        main.inert = dock.inert = open;
        for (const button of [hamburgerBtn, menuButton]) {
          button.setAttribute('aria-expanded', String(open));
        }
        if (open) {
          opener = trigger;
          logoToggle.focus({preventScroll: true});
        } else if (wasOpen && opener?.getClientRects().length) {
          opener.focus({preventScroll: true});
        }
      }

      function syncNavigation() {
        setDrawer(false);
        let collapsed = false;
        try { collapsed = !compact.matches && localStorage.getItem(collapseStorageKey) === '1'; } catch {}
        for (const el of [document.body, document.documentElement]) {
          el.classList.toggle('sidebar-collapsed', collapsed);
        }
        logoToggle.setAttribute('aria-label', compact.matches ? 'Închide meniul' :
          collapsed ? 'Extinde meniul lateral' : 'Restrânge meniul lateral');
      }

      syncNavigation();
      compact.addEventListener('change', syncNavigation);
      logoToggle.addEventListener('click', () => {
        if (compact.matches) return setDrawer(false);
        const collapsed = !document.body.classList.contains('sidebar-collapsed');
        for (const el of [document.body, document.documentElement]) {
          el.classList.toggle('sidebar-collapsed', collapsed);
        }
        logoToggle.setAttribute('aria-label', collapsed ? 'Extinde meniul lateral' : 'Restrânge meniul lateral');
        try { localStorage.setItem(collapseStorageKey, collapsed ? '1' : '0'); } catch {}
      });
      for (const button of [hamburgerBtn, menuButton]) {
        button.addEventListener('click', () => setDrawer(true, button));
      }
      overlay.addEventListener('click', () => setDrawer(false));
      sidebar.addEventListener('click', event => {
        if (compact.matches && event.target.closest('a')) setDrawer(false);
      });
      document.addEventListener('keydown', event => {
        if (event.key === 'Escape' && sidebar.classList.contains('open') && userMenu.hidden) {
          setDrawer(false);
        }
      });

      const userToggle = document.getElementById('sidebarUserToggle');
      const userMenu = document.getElementById('sidebarUserMenu');
      if (userToggle && userMenu) {
        const setUserMenu = (open) => {
          userMenu.hidden = !open;
          userToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
          userToggle.parentElement.classList.toggle('is-open', open);
        };
        userToggle.addEventListener('click', function(e) {
          e.stopPropagation();
          setUserMenu(userMenu.hidden);
        });
        document.addEventListener('click', function(e) {
          if (!userMenu.hidden && !userToggle.parentElement.contains(e.target)) setUserMenu(false);
        });
        document.addEventListener('keydown', function(e) {
          if (e.key === 'Escape' && !userMenu.hidden) {
            setUserMenu(false);
            userToggle.focus();
          }
        });
      }

      window.requestAnimationFrame(function() {
        window.requestAnimationFrame(function() {
          document.documentElement.classList.remove('preload-sidebar-state');
        });
      });
    });

  </script>
</body>
</html>
