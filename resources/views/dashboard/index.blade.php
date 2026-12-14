@extends('layouts.app')

@section('title', 'Dashboard – VOLTA')

@section('content')
@php
  $isAdmin = auth()->check() && (strtolower(auth()->user()->role ?? '') === 'admin' || strtolower(auth()->user()->role ?? '') === 'administrator');
@endphp

<!-- ANTET: salut + selector lună -->
<div class="dash-hero">
  <div class="dash-hero__text">
    <h1 class="dash-hero__title">Bun venit, {{ Auth::check() ? Auth::user()->username : 'User' }}! <span class="dash-hero__wave" aria-hidden="true">👋</span></h1>
    <p class="dash-hero__sub">Iată performanța magazinului Volta pentru <span id="dashMonthLabel">luna selectată</span>.</p>
  </div>
  <label class="dash-month" for="selectLuna">
    @include('partials.line-icon', ['icon' => 'calendar-day'])
    <span class="sr-only">Selectează luna</span>
    <select id="selectLuna" class="dashboard-month-select"></select>
    <svg class="dash-month__chevron" width="16" height="16" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path d="m3 6 5 5 5-5"/></svg>
  </label>
</div>

<!-- KPI PRINCIPALE: valoare, variație față de luna precedentă, evoluție pe ultimele luni -->
<p class="dash-mobile-comparison">Variații față de luna precedentă</p>
<div class="dash-kpis">
  @foreach([
    ['id' => 'vanzari-luna', 'spark' => 'vanzari', 'icon' => 'cart-shopping', 'label' => 'Vânzări fără TVA'],
    ['id' => 'vanzari-cu-tva', 'spark' => 'vanzari_cu_tva', 'icon' => 'layer-group', 'label' => 'Vânzări cu TVA'],
    ['id' => 'profit', 'spark' => 'profit', 'icon' => 'coins', 'label' => 'Profit'],
    ['id' => 'cec-mediu', 'spark' => 'cec', 'icon' => 'receipt', 'label' => 'CEC mediu'],
  ] as $k)
  <div class="card dash-kpi">
    <span class="dash-icon" aria-hidden="true">@include('partials.line-icon', ['icon' => $k['icon']])</span>
    <svg class="dash-spark" data-spark="{{ $k['spark'] }}" viewBox="0 0 120 44" preserveAspectRatio="none" aria-hidden="true"></svg>
    <h4>{{ $k['label'] }}</h4>
    <div class="value" id="{{ $k['id'] }}">-</div>
    <div class="dash-delta" data-delta-for="{{ $k['id'] }}">&nbsp;</div>
  </div>
  @endforeach
</div>

<!-- PLAN -->
<div class="dash-plan-row">
  <div class="card dash-plan{{ $isAdmin ? ' editable-plan' : '' }}"@if($isAdmin) title="Click pentru a seta planul lunar" role="button" tabindex="0" aria-label="Plan luna curentă — click pentru editare"@endif>
    <span class="dash-icon dash-icon--lg" aria-hidden="true">@include('partials.line-icon', ['icon' => 'bullseye'])</span>
    <div class="dash-plan__main">
      <h4>
        Plan luna curentă
        @if($isAdmin)
          <i class="fas fa-pen edit-icon" title="Setează planul pentru orice lună"></i>
        @endif
      </h4>
      <div class="value" id="plan-luna">-</div>
    </div>
    <div class="dash-progress" role="progressbar" aria-label="Progres plan" aria-valuemin="0" aria-valuemax="100" aria-valuenow="0" id="progres-bar">
      <span class="dash-progress__fill" style="width:0%"></span>
    </div>
    <div class="dash-plan__pct">
      <h4>Progres plan</h4>
      <div class="value" id="progres-plan">-</div>
    </div>
  </div>
  <div class="card dash-forecast">
    <span class="dash-icon dash-icon--lg" aria-hidden="true">@include('partials.line-icon', ['icon' => 'chart-line'])</span>
    <div class="dash-plan__main">
      <h4>Prognoză plan</h4>
      <div class="value" id="prognoza-plan">-</div>
    </div>
    <div class="dash-pill" id="prognoza-plan-procent" title="Prognoză plan %">-</div>
  </div>
</div>

<!-- INDICATORI SECUNDARI -->
<div class="dash-tiles" role="group" aria-label="Indicatori operaționali">
  @foreach([
    ['id' => 'vanzari-zi-plan', 'icon' => 'chart-line', 'label' => 'Vânzări/zi (plan)'],
    ['id' => 'diferenta-plan', 'icon' => 'arrow-trend-up', 'label' => 'Diferență față de plan'],
    ['id' => 'comenzi', 'icon' => 'bag-shopping', 'label' => 'Comenzi'],
    ['id' => 'comenzi-zi', 'icon' => 'calendar-day', 'label' => 'Comenzi/zi'],
    ['id' => 'sesiuni', 'icon' => 'users', 'label' => 'Sesiuni'],
    ['id' => 'conversie', 'icon' => 'percent', 'label' => 'Conversie'],
    ['id' => 'total-livrari-luna', 'icon' => 'truck', 'label' => 'Total livrări'],
    ['id' => 'pickup', 'icon' => 'box', 'label' => 'Pickup'],
  ] as $t)
  <div class="card dash-tile">
    <span class="dash-icon dash-icon--sm" aria-hidden="true">@include('partials.line-icon', ['icon' => $t['icon']])</span>
    <h4>{{ $t['label'] }}</h4>
    <div class="value" id="{{ $t['id'] }}">-</div>
  </div>
  @endforeach
</div>

<!-- GRAFICE -->
<div class="charts-grid dash-charts">
  <div class="chart-container chart-panel dash-chart--wide">
    <div class="chart-panel__head">
      <span class="chart-panel__icon" aria-hidden="true">@include('partials.line-icon', ['icon' => 'chart-line'])</span>
      <div class="chart-panel__titles">
        <h2 class="chart-panel__title">Vânzări lunare</h2>
        <p class="chart-panel__subtitle">Plan vs. vânzări reale</p>
      </div>
      <div class="dash-legend" aria-hidden="true">
        <span><i class="dash-legend__dot dash-legend__dot--plan"></i>Plan</span>
        <span><i class="dash-legend__dot dash-legend__dot--real"></i>Vânzări reale</span>
      </div>
    </div>
    <div class="chart-wrapper" title="Click pentru vizualizare mare">
      <canvas id="salesChart"></canvas>
    </div>
  </div>
  <div class="chart-container chart-panel">
    <div class="chart-panel__head">
      <span class="chart-panel__icon" aria-hidden="true">@include('partials.line-icon', ['icon' => 'shopping-cart'])</span>
      <div class="chart-panel__titles">
        <h2 class="chart-panel__title">Comenzi per lună</h2>
        <p class="chart-panel__subtitle">Volum comenzi</p>
      </div>
    </div>
    <div class="chart-wrapper" title="Click pentru vizualizare mare">
      <canvas id="comenziLunarChart"></canvas>
    </div>
  </div>
  <div class="chart-container chart-panel">
    <div class="chart-panel__head">
      <span class="chart-panel__icon chart-panel__icon--coral" aria-hidden="true">@include('partials.line-icon', ['icon' => 'percentage'])</span>
      <div class="chart-panel__titles">
        <h2 class="chart-panel__title">Conversie per lună</h2>
        <p class="chart-panel__subtitle">Comenzi / sesiuni</p>
      </div>
    </div>
    <div class="chart-wrapper" title="Click pentru vizualizare mare">
      <canvas id="conversieLunarChart"></canvas>
    </div>
  </div>
  <div class="chart-container chart-panel dash-chart--wide">
    <div class="chart-panel__head">
      <span class="chart-panel__icon chart-panel__icon--sky" aria-hidden="true">@include('partials.line-icon', ['icon' => 'network-wired'])</span>
      <div class="chart-panel__titles">
        <h2 class="chart-panel__title">Sesiuni per lună</h2>
        <p class="chart-panel__subtitle">Trafic site</p>
      </div>
    </div>
    <div class="chart-wrapper" title="Click pentru vizualizare mare">
      <canvas id="sesiuniChart"></canvas>
    </div>
  </div>
</div>

<div id="dashboard-chart-modal" class="dashboard-chart-modal" aria-hidden="true">
  <div class="dashboard-chart-modal__backdrop" data-close-chart-modal tabindex="-1"></div>
  <div class="dashboard-chart-modal__panel" role="dialog" aria-modal="true" aria-labelledby="dashboard-chart-modal-title">
    <div class="dashboard-chart-modal__head">
      <h3 id="dashboard-chart-modal-title"></h3>
      <button type="button" class="dashboard-chart-modal__close" data-close-chart-modal aria-label="Închide"><svg width="20" height="20" viewBox="0 0 24 24" stroke="currentColor" stroke-linecap="round" stroke-width="2" aria-hidden="true"><path d="M6 6l12 12M18 6 6 18"/></svg></button>
    </div>
    <div class="dashboard-chart-modal__body">
      <div class="dashboard-chart-modal__chart-wrap">
        <canvas id="dashboard-chart-modal-canvas"></canvas>
      </div>
    </div>
  </div>
</div>

@if($isAdmin)
<div id="dashboard-plan-modal" class="dashboard-chart-modal dashboard-plan-modal" aria-hidden="true">
  <div class="dashboard-chart-modal__backdrop" data-close-plan-modal tabindex="-1"></div>
  <div class="dashboard-chart-modal__panel dashboard-plan-modal__panel" role="dialog" aria-modal="true" aria-labelledby="dashboard-plan-modal-title">
    <div class="dashboard-chart-modal__head">
      <h3 id="dashboard-plan-modal-title"><i class="fas fa-bullseye" aria-hidden="true"></i> Plan lunar</h3>
      <button type="button" class="dashboard-chart-modal__close" data-close-plan-modal aria-label="Închide"><svg width="20" height="20" viewBox="0 0 24 24" stroke="currentColor" stroke-linecap="round" stroke-width="2" aria-hidden="true"><path d="M6 6l12 12M18 6 6 18"/></svg></button>
    </div>
    <div class="dashboard-chart-modal__body dashboard-plan-modal__body">
      <p class="dashboard-plan-modal__lead">Alege anul și luna, apoi introdu sau modifică planul de vânzări (MDL).</p>
      <form id="dashboardPlanForm" class="dashboard-plan-form" novalidate>
        <div class="dashboard-plan-form__grid">
          <div class="dashboard-plan-form__field">
            <label for="planEditYear">An</label>
            <select id="planEditYear" class="dashboard-month-select" required></select>
          </div>
          <div class="dashboard-plan-form__field">
            <label for="planEditMonth">Luna</label>
            <select id="planEditMonth" class="dashboard-month-select" required></select>
          </div>
          <div class="dashboard-plan-form__field dashboard-plan-form__field--wide">
            <label for="planEditValoare">Plan (MDL)</label>
            <input type="number" id="planEditValoare" class="dashboard-plan-form__input" min="0" step="0.01" required placeholder="0">
          </div>
        </div>
        <p class="dashboard-plan-form__hint" id="planEditHint" aria-live="polite"></p>
        <div class="dashboard-plan-form__actions">
          <button type="button" class="btn secondary" data-close-plan-modal>Anulează</button>
          <button type="submit" class="btn primary" id="planEditSaveBtn">
            <i class="fas fa-save" aria-hidden="true"></i> Salvează planul
          </button>
        </div>
      </form>
    </div>
  </div>
</div>
@endif
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// ---------------- UTILITARE ---------------- 
const dashNumber = new Intl.NumberFormat('ro-RO');
const dashReducedMotion = matchMedia('(prefers-reduced-motion: reduce)');

function formatNumber(val) {
  return dashNumber.format(val || 0);
}

// Textul real rămâne disponibil la copiere și cititoarelor de ecran.
function animateMetric(node, from, to) {
  if (dashReducedMotion.matches || !Number.isFinite(to) || !Number.isFinite(from) || from === to) return;
  const start = () => {
    if (!node.isConnected) return;
    const begin = performance.now();
    function tick(now) {
      if (!node.isConnected) return;
      const t = Math.min(1, Math.max(0, (now - begin) / 540));
      if (t === 1 || dashReducedMotion.matches) {
        node.removeAttribute('data-count');
        return;
      }
      node.dataset.count = formatNumber(Math.round(to + (from - to) * (1 - t) ** 3));
      requestAnimationFrame(tick);
    }
    tick(begin);
  };
  const loader = document.querySelector('#volta-loader[open]');
  if (loader) loader.addEventListener('close', start, { once: true });
  else start();
}

function getThemeBrand() {
  try {
    const v = getComputedStyle(document.documentElement).getPropertyValue('--brand').trim();
    return v || '#FFEE00';
  } catch (e) {
    return '#FFEE00';
  }
}

// ---------------- ASPECT (culori temă, luni scurte, sparkline, variații) ----------------
const LUNI_SCURT = ['Ian', 'Feb', 'Mar', 'Apr', 'Mai', 'Iun', 'Iul', 'Aug', 'Sep', 'Oct', 'Noi', 'Dec'];
const DASH_CHART_MONTHS = 12;
let dashMonthly = [];
let dashKpiRequest = 0;

function cssVar(name, fallback) {
  try {
    const v = getComputedStyle(document.documentElement).getPropertyValue(name).trim();
    return v || fallback;
  } catch (e) {
    return fallback;
  }
}

function dashAccent() {
  return cssVar('--g-accent-solid', getThemeBrand());
}

function dashAccentRgb() {
  return cssVar('--g-accent-rgb', '255, 238, 0');
}

function shortMonthLabel(ym, withYear) {
  const parts = String(ym || '').split('-');
  const m = parseInt(parts[1], 10);
  const name = LUNI_SCURT[m - 1] || ym;
  return withYear ? name + " '" + String(parts[0]).slice(2) : name;
}

function prevMonthKey(ym) {
  const parts = String(ym).split('-');
  const d = new Date(parseInt(parts[0], 10), parseInt(parts[1], 10) - 2, 1);
  return d.getFullYear() + '-' + String(d.getMonth() + 1).padStart(2, '0');
}

/** Zile fără duminici dintr-o lună, ca ZileLucratoare::countExcludingSundays. */
function workdaysInMonth(ym) {
  const parts = String(ym).split('-');
  const y = parseInt(parts[0], 10);
  const m = parseInt(parts[1], 10);
  const last = new Date(y, m, 0).getDate();
  let n = 0;
  for (let d = 1; d <= last; d++) {
    if (new Date(y, m - 1, d).getDay() !== 0) n++;
  }
  return n;
}

/** Gradient vertical pentru umplerea graficelor (scriptable Chart.js). */
function areaGradient(rgb, top, bottom) {
  return function (context) {
    const chart = context.chart;
    const area = chart.chartArea;
    if (!area) return 'rgba(' + rgb + ',' + top + ')';
    const g = chart.ctx.createLinearGradient(0, area.top, 0, area.bottom);
    g.addColorStop(0, 'rgba(' + rgb + ',' + top + ')');
    g.addColorStop(.58, 'rgba(' + rgb + ',' + top * .38 + ')');
    g.addColorStop(1, 'rgba(' + rgb + ',' + bottom + ')');
    return g;
  };
}

const SPARK_METRICS = {
  vanzari: { kpi: 'vanzari_luna', perDay: true },
  vanzari_cu_tva: { kpi: 'vanzari_cu_tva', perDay: true },
  profit: { kpi: 'profit', perDay: true },
  cec: { kpi: 'cec_mediu', perDay: false },
};

/** Valoarea lunii pentru sparkline: medie pe zi lucrătoare la sume (luna în curs e parțială), CEC ca atare. */
function monthlyMetric(row, key, selectedYm, kpi) {
  if (key === 'cec') return row.comenzi > 0 ? row.vanzari / row.comenzi : null;
  const total = row[key];
  if (total == null) return null;
  const days = row.luna === selectedYm && kpi && kpi.zile_perioada ? kpi.zile_perioada : workdaysInMonth(row.luna);
  return days > 0 ? total / days : null;
}

function renderSparkline(svg, values, positive) {
  const pts = values.filter(v => v != null && isFinite(v));
  if (pts.length < 2) {
    svg.innerHTML = '';
    return;
  }
  const W = 120, H = 44, pad = 4;
  const min = Math.min.apply(null, pts);
  const max = Math.max.apply(null, pts);
  const span = max - min || 1;
  const step = (W - pad * 2) / (pts.length - 1);
  const xy = pts.map((v, i) => [pad + i * step, H - pad - ((v - min) / span) * (H - pad * 2)]);
  let d = 'M' + xy[0][0].toFixed(1) + ' ' + xy[0][1].toFixed(1);
  for (let i = 1; i < xy.length; i++) {
    const p0 = xy[i - 1], p1 = xy[i];
    const cx = (p0[0] + p1[0]) / 2;
    d += ' C' + cx.toFixed(1) + ' ' + p0[1].toFixed(1) + ' ' + cx.toFixed(1) + ' ' + p1[1].toFixed(1) + ' ' + p1[0].toFixed(1) + ' ' + p1[1].toFixed(1);
  }
  const id = 'sg-' + svg.getAttribute('data-spark');
  const cls = positive ? 'is-up' : 'is-down';
  svg.setAttribute('class', 'dash-spark ' + cls);
  svg.innerHTML =
    '<defs><linearGradient id="' + id + '" x1="0" y1="0" x2="0" y2="1">' +
    '<stop offset="0%" stop-color="currentColor" stop-opacity="0.28"/>' +
    '<stop offset="100%" stop-color="currentColor" stop-opacity="0"/></linearGradient></defs>' +
    '<path d="' + d + ' L' + xy[xy.length - 1][0].toFixed(1) + ' ' + H + ' L' + xy[0][0].toFixed(1) + ' ' + H + ' Z" fill="url(#' + id + ')"/>' +
    '<path d="' + d + '" fill="none" pathLength="1" stroke="currentColor" stroke-width="2" stroke-linecap="round" vector-effect="non-scaling-stroke"/>';
}

function formatPct(v) {
  return new Intl.NumberFormat('ro-RO', { minimumFractionDigits: 1, maximumFractionDigits: 1 }).format(v);
}

/** Variația față de luna precedentă: pe medie/zi lucrătoare la sume (comparabil și cu luna în curs), direct la CEC. */
function renderDeltas(kpi, prevKpi, selectedYm) {
  const order = [
    ['vanzari-luna', 'vanzari'],
    ['vanzari-cu-tva', 'vanzari_cu_tva'],
    ['profit', 'profit'],
    ['cec-mediu', 'cec'],
  ];
  order.forEach(function (pair) {
    const el = document.querySelector('[data-delta-for="' + pair[0] + '"]');
    const svg = document.querySelector('svg[data-spark="' + pair[1] + '"]');
    const meta = SPARK_METRICS[pair[1]];
    let pct = null;
    if (prevKpi) {
      const cur = Number(kpi[meta.kpi] ?? (pair[1] === 'cec' ? kpi.valoare_medie : 0)) || 0;
      const prev = Number(prevKpi[meta.kpi] ?? (pair[1] === 'cec' ? prevKpi.valoare_medie : 0)) || 0;
      if (meta.perDay) {
        const dc = Number(kpi.zile_perioada) || 0;
        const dp = Number(prevKpi.zile_perioada) || 0;
        if (dc > 0 && dp > 0 && prev > 0) pct = ((cur / dc) / (prev / dp) - 1) * 100;
      } else if (prev > 0) {
        pct = (cur / prev - 1) * 100;
      }
    }
    const up = pct === null ? true : pct >= 0;
    if (el) {
      if (pct === null) {
        el.innerHTML = '<span class="dash-delta__note">Fără date<span class="dash-comparison-text"> pentru luna precedentă</span></span>';
        el.className = 'dash-delta';
        el.removeAttribute('title');
      } else {
        el.className = 'dash-delta ' + (up ? 'is-up' : 'is-down');
        el.innerHTML = '<span class="dash-delta__val"><i class="fas fa-caret-' + (up ? 'up' : 'down') + '" aria-hidden="true"></i>' +
          (up ? '+' : '−') + formatPct(Math.abs(pct)) + '%</span><span class="dash-comparison-text"> vs. luna precedentă</span>';
        el.title = meta.perDay ? 'Comparat pe medie pe zi lucrătoare (fără duminici), ca luna în curs să fie comparabilă' : 'Comparat cu CEC-ul mediu al lunii precedente';
      }
    }
    if (svg) {
      const idx = dashMonthly.findIndex(r => r.luna === selectedYm);
      const rows = idx >= 0 ? dashMonthly.slice(Math.max(0, idx - 7), idx + 1) : [];
      renderSparkline(svg, rows.map(r => monthlyMetric(r, pair[1], selectedYm, kpi)), up);
    }
  });
}

// ---------------- CHARTS OBJECT ---------------- 
const charts = {};

// ---------------- DESTROY CHART ---------------- 
function destroyChart(chartId) {
  if (charts[chartId] && charts[chartId].instance) {
    charts[chartId].instance.destroy();
    charts[chartId].instance = null;
  }
}

// ---------------- MODAL GRAFIC MARE (click pe canvas) ---------------- 
let dashboardModalChart = null;

// Copiem configurația declarativă, păstrând funcțiile Chart.js (gradiente, etichete).
function cloneChartConfig(value) {
  if (Array.isArray(value)) return value.map(cloneChartConfig);
  if (value && Object.getPrototypeOf(value) === Object.prototype) {
    return Object.fromEntries(Object.entries(value).map(([key, item]) => [key, cloneChartConfig(item)]));
  }
  return value;
}

const dashGuide = {
  id: 'voltaGuide',
  beforeDatasetsDraw(chart) {
    const point = chart.getActiveElements()[0];
    if (!point) return;
    const { ctx, chartArea } = chart;
    ctx.save();
    ctx.strokeStyle = 'rgba(235,242,255,.38)';
    ctx.setLineDash([3, 4]);
    ctx.beginPath();
    ctx.moveTo(point.element.x, chartArea.top);
    ctx.lineTo(point.element.x, chartArea.bottom);
    ctx.stroke();
    ctx.restore();
  }
};

function optionsWithExpandToModal(title, baseOpts) {
  const o = { ...baseOpts };
  o.onClick = function (evt, elements, chart) {
    openChartExpandModal(title, chart);
  };
  return o;
}

function openChartExpandModal(title, sourceChart) {
  const modal = document.getElementById("dashboard-chart-modal");
  const titleEl = document.getElementById("dashboard-chart-modal-title");
  const canvas = document.getElementById("dashboard-chart-modal-canvas");
  if (!modal || !canvas || !sourceChart) return;

  if (titleEl) titleEl.textContent = title || "Grafic";

  if (dashboardModalChart) {
    dashboardModalChart.destroy();
    dashboardModalChart = null;
  }

  let dataCopy;
  let optionsCopy;
  try {
    dataCopy = cloneChartConfig(sourceChart.config.data);
    optionsCopy = cloneChartConfig(sourceChart.config.options);
  } catch (err) {
    console.error("Modal grafic: nu s-au putut clona datele", err);
    return;
  }

  optionsCopy.maintainAspectRatio = false;
  optionsCopy.onClick = null;

  modal.classList.add("is-open");
  modal.setAttribute("aria-hidden", "false");
  document.body.style.overflow = "hidden";

  const ctx = canvas.getContext("2d");
  const spec = { data: dataCopy, options: optionsCopy, plugins: [dashGuide] };
  const rootType = sourceChart.config && sourceChart.config.type;
  if (rootType) spec.type = rootType;
  dashboardModalChart = new Chart(ctx, spec);

  requestAnimationFrame(function () {
    if (dashboardModalChart) dashboardModalChart.resize();
  });
}

function closeDashboardChartModal() {
  const modal = document.getElementById("dashboard-chart-modal");
  if (dashboardModalChart) {
    dashboardModalChart.destroy();
    dashboardModalChart = null;
  }
  if (modal) {
    modal.classList.remove("is-open");
    modal.setAttribute("aria-hidden", "true");
  }
  document.body.style.overflow = "";
}

// ---------------- INIT CHART ---------------- 
function initChart(chartId, label, color="#FFEE00") {
  const canvas = document.getElementById(chartId);
  if(!canvas) return;
  const ctx = canvas.getContext("2d");
  const isM = window.innerWidth <= 768;
  const fill = color.length === 7 ? color + "1A" : color;
  const baseOptsRaw = typeof VoltaChartTheme !== "undefined"
    ? VoltaChartTheme.cartesianDefaults({
        plugins: {
          legend: { display: true, position: "top" },
          tooltip: Object.assign({}, VoltaChartTheme.tooltip(), { titleColor: VoltaChartTheme.colors.brand }),
        },
      })
    : {
        responsive: true,
        plugins: {
          legend: { display: true, labels: { color: "#fff", font: { size: isM ? 10 : 12 } } },
          tooltip: { backgroundColor: "rgba(31,41,55,0.95)", titleColor: getThemeBrand(), bodyColor: "#fff", borderColor: "#475569", borderWidth: 1, padding: 12, cornerRadius: 10 },
        },
        scales: {
          x: { ticks: { color: "#e2e8f0", font: { size: isM ? 9 : 11 } }, grid: { color: "rgba(148,163,184,0.12)", drawBorder: false } },
          y: { ticks: { color: "#e2e8f0", font: { size: isM ? 9 : 11 } }, grid: { color: "rgba(148,163,184,0.12)", drawBorder: false }, beginAtZero: true },
        },
      };
  const baseOpts = optionsWithExpandToModal(label + " – vizualizare mare", baseOptsRaw);
  const chartInstance = new Chart(ctx, {
    type: "line",
    data: {
      labels: [],
      datasets: [{
        label,
        data: [],
        borderColor: color,
        backgroundColor: fill,
        tension: 0.15,
        borderWidth: 2,
        pointRadius: isM ? 2 : 3,
        pointHoverRadius: isM ? 4 : 5,
        pointBackgroundColor: color,
        pointBorderColor: "#E2E8F0",
        pointBorderWidth: 1,
        fill: true,
      }],
    },
    options: baseOpts,
  });
  charts[chartId] = { instance: chartInstance };
}

// ---------------- LOAD KPI + CHART LUNAR ---------------- 
let selectLunaListenerAdded = false;

async function loadVanzariTotale() {
  const selectLuna = document.getElementById("selectLuna");

  try {
    const resLunare = await fetch("{{ route('api.vanzari.lunare') }}");
    const dataLunare = await resLunare.json();
    
    if (!dataLunare.success) {
      const lunaCurenta = new Date().toISOString().slice(0, 7);
      const opt = document.createElement("option");
      opt.value = lunaCurenta;
      opt.textContent = new Date(lunaCurenta + '-01').toLocaleDateString('ro-RO', { month: 'long', year: 'numeric' });
      selectLuna.appendChild(opt);
      selectLuna.value = lunaCurenta;
      await updateKPIandChart(lunaCurenta);
      loadComenziSiConversieLunare();
      return;
    }

    selectLuna.innerHTML = '';

    const luniSortate = [...dataLunare.luni].sort((a, b) => {
      if (b.value > a.value) return 1;
      if (b.value < a.value) return -1;
      return 0;
    });

    luniSortate.forEach((luna) => {
      const opt = document.createElement("option");
      opt.value = luna.value;
      opt.textContent = luna.label;
      selectLuna.appendChild(opt);
    });

    // Grafice: ultimele 12 luni (aceeași sursă ca înainte), în stilul cardurilor de sticlă
    dashMonthly = dataLunare.data || [];
    const chartRows = dashMonthly.slice(-DASH_CHART_MONTHS);
    const multiYear = new Set(chartRows.map(d => String(d.luna).slice(0, 4))).size > 1;
    const labels = chartRows.map(d => shortMonthLabel(d.luna, multiYear));
    const vanzari = chartRows.map(d => d.vanzari);
    const plan = chartRows.map(d => d.plan || null);
    const comenziData = chartRows.map(d => d.comenzi || 0);
    const sesiuniData = chartRows.map(d => d.sesiuni || 0);
    const conversieData = chartRows.map(d => d.conversie || 0);

    const isDashMobile = window.innerWidth <= 768;
    const VCT = typeof VoltaChartTheme !== "undefined" ? VoltaChartTheme : null;
    const accent = dashAccent();
    const accentRgb = dashAccentRgb();
    const violet = "#a78bfa";
    const violetRgb = "167, 139, 250";
    const coralRgb = "251, 113, 133";
    const skyRgb = "125, 180, 255";
    const tickColor = "rgba(203, 213, 225, 0.85)";
    const gridColor = "rgba(148, 163, 184, 0.08)";
    const fontFamily = VCT ? VCT.font : "'Noto Sans', system-ui, sans-serif";
    const compactNumber = new Intl.NumberFormat("ro-RO", { notation: "compact", maximumFractionDigits: 1 });

    function baseOptions(extra) {
      const tip = Object.assign({}, VCT ? VCT.tooltip() : {}, {
        backgroundColor: "rgba(12, 15, 28, 0.94)",
        borderColor: "rgba(" + accentRgb + ", 0.25)",
        titleColor: "#e2e8f0",
        bodyColor: "#f8fafc",
        padding: 12,
        cornerRadius: 12,
        callbacks: {
          title: (items) => items.length ? (chartRows[items[0].dataIndex] || {}).luna_label || items[0].label : "",
          label: (ctx) => " " + ctx.dataset.label + ": " + formatNumber(ctx.parsed.y) + (ctx.dataset.unit || ""),
        },
      });
      return Object.assign({
        responsive: true,
        maintainAspectRatio: false,
        animation: dashReducedMotion.matches ? false : { duration: 650, easing: "easeOutQuart" },
        interaction: { mode: "index", intersect: false },
        layout: { padding: { top: 6, right: 6 } },
        plugins: { legend: { display: false }, tooltip: tip },
        scales: {
          x: {
            grid: { display: false },
            border: { display: false },
            ticks: { color: tickColor, font: { family: fontFamily, size: isDashMobile ? 10 : 12, weight: "500" }, maxRotation: 0, autoSkip: true },
          },
          y: {
            beginAtZero: true,
            border: { display: false },
            grid: { color: gridColor, drawTicks: false },
            ticks: {
              color: tickColor,
              padding: 10,
              maxTicksLimit: 6,
              font: { family: fontFamily, size: isDashMobile ? 10 : 11, weight: "500" },
              callback: (v) => (Math.abs(v) >= 100000 ? compactNumber.format(v) : formatNumber(v)),
            },
          },
        },
      }, extra || {});
    }

    function barDataset(label, data, rgb, unit) {
      const lastIdx = data.length - 1;
      return {
        type: "bar",
        label,
        unit: unit || "",
        data,
        backgroundColor: function (context) {
          const chart = context.chart;
          const area = chart.chartArea;
          const strong = context.dataIndex === lastIdx ? 1 : 0.82;
          if (!area) return "rgba(" + rgb + "," + strong + ")";
          const g = chart.ctx.createLinearGradient(0, area.bottom, 0, area.top);
          g.addColorStop(0, "rgba(" + rgb + "," + (strong * 0.35) + ")");
          g.addColorStop(1, "rgba(" + rgb + "," + strong + ")");
          return g;
        },
        hoverBackgroundColor: "rgba(" + rgb + ", 1)",
        borderWidth: 0,
        borderRadius: { topLeft: 8, topRight: 8, bottomLeft: 2, bottomRight: 2 },
        borderSkipped: false,
        categoryPercentage: 0.62,
        barPercentage: 0.8,
        maxBarThickness: isDashMobile ? 22 : 30,
      };
    }

    const optSales = optionsWithExpandToModal("Vânzări lunare", baseOptions());
    const optComenzi = optionsWithExpandToModal("Comenzi per lună – vizualizare mare", baseOptions());
    const optConversie = optionsWithExpandToModal("Conversie per lună – vizualizare mare", baseOptions());
    const optSesiuni = optionsWithExpandToModal("Sesiuni per lună – vizualizare mare", baseOptions());
    destroyChart("salesChart");
    const ctxSales = document.getElementById("salesChart");
    if (ctxSales) {
      charts["salesChart"] = { instance: new Chart(ctxSales.getContext("2d"), {
        type: "line",
        data: {
          labels,
          datasets: [
            {
              label: "Plan",
              unit: " MDL",
              data: plan,
              borderColor: accent,
              backgroundColor: areaGradient(accentRgb, 0.26, 0.02),
              borderWidth: 2.5,
              borderDash: [7, 6],
              cubicInterpolationMode: "monotone",
              pointRadius: (c) => (c.dataIndex === labels.length - 1 ? 5 : 0),
              pointHoverRadius: 5,
              pointBackgroundColor: accent,
              pointBorderColor: "rgba(" + accentRgb + ", 0.35)",
              pointBorderWidth: 6,
              fill: true,
              spanGaps: true,
              order: 2,
            },
            {
              label: "Realizat",
              unit: " MDL",
              data: vanzari,
              borderColor: violet,
              backgroundColor: areaGradient(violetRgb, 0.34, 0.02),
              borderWidth: 2.5,
              cubicInterpolationMode: "monotone",
              pointRadius: isDashMobile ? 0 : 3,
              pointHoverRadius: 5,
              pointBackgroundColor: violet,
              pointBorderColor: "rgba(" + violetRgb + ", 0.35)",
              pointBorderWidth: (c) => (c.dataIndex === labels.length - 1 ? 6 : 0),
              fill: true,
              order: 1,
            },
          ],
        },
        plugins: [dashGuide],
        options: optSales,
      }) };
    }

    destroyChart("comenziLunarChart");
    const ctxComenzi = document.getElementById("comenziLunarChart");
    if (ctxComenzi) {
      charts["comenziLunarChart"] = { instance: new Chart(ctxComenzi.getContext("2d"), {
        type: "bar",
        data: { labels, datasets: [barDataset("Comenzi", comenziData, accentRgb)] },
        plugins: [dashGuide],
        options: optComenzi,
      }) };
    }

    destroyChart("conversieLunarChart");
    const ctxConversie = document.getElementById("conversieLunarChart");
    if (ctxConversie) {
      charts["conversieLunarChart"] = { instance: new Chart(ctxConversie.getContext("2d"), {
        type: "bar",
        data: { labels, datasets: [barDataset("Conversie", conversieData, coralRgb, " %")] },
        plugins: [dashGuide],
        options: optConversie,
      }) };
    }

    destroyChart("sesiuniChart");
    const ctxSesiuni = document.getElementById("sesiuniChart");
    if (ctxSesiuni) {
      charts["sesiuniChart"] = { instance: new Chart(ctxSesiuni.getContext("2d"), {
        type: "line",
        data: {
          labels,
          datasets: [{
            label: "Sesiuni",
            data: sesiuniData,
            borderColor: "rgb(" + skyRgb + ")",
            backgroundColor: areaGradient(skyRgb, 0.3, 0.02),
            borderWidth: 2.5,
            cubicInterpolationMode: "monotone",
            pointRadius: isDashMobile ? 0 : 3,
            pointHoverRadius: 5,
            pointBackgroundColor: "rgb(" + skyRgb + ")",
            fill: true,
          }],
        },
        plugins: [dashGuide],
        options: optSesiuni,
      }) };
    }

    async function updateKPIandChart(luna) {
      const requestId = ++dashKpiRequest;
      const kpiUrl = `{{ route('api.kpi') }}`;
      const prevPromise = fetch(`${kpiUrl}?month=${prevMonthKey(luna)}`)
        .then(r => r.json())
        .then(d => (d && d.success ? d : null))
        .catch(() => null);
      const resKPI = await fetch(`${kpiUrl}?month=${luna}`);
      const kpiData = await resKPI.json();
      if (requestId !== dashKpiRequest) return;

      if (!kpiData.success) {
        console.error("Eroare la încărcarea KPI:", kpiData.error);
        return;
      }

      const selectEl = document.getElementById("selectLuna");
      const monthLabel = document.getElementById("dashMonthLabel");
      if (monthLabel && selectEl && selectEl.selectedOptions[0]) {
        monthLabel.textContent = selectEl.selectedOptions[0].textContent;
      }

      const planLuna = kpiData.plan_luna || 0;
      const diferentaPlan = kpiData.diferenta_plan || 0;
      const progres = Number(kpiData.progres_plan) || 0;
      const prognozaPct = Number(kpiData.prognoza_plan_procent) || 0;

      function formatValue(value, suffix = '', cls = '') {
        const suffixHtml = suffix ? `<span class="unit">${suffix}</span>` : '';
        return `<span data-value="${Number(value)}" class="num${cls ? ' ' + cls : ''}">${formatNumber(value)}</span>${suffixHtml}`;
      }

      const kpiValues = [
        { id: 'plan-luna', value: formatValue(planLuna, 'MDL'), rawValue: planLuna },
        { id: 'vanzari-luna', value: formatValue(kpiData.vanzari_luna || 0, 'MDL') },
        { id: 'progres-plan', value: formatValue(progres, '%') },
        { id: 'diferenta-plan', value: formatValue(diferentaPlan, 'MDL', diferentaPlan >= 0 ? 'is-pos' : 'is-neg') },
        { id: 'prognoza-plan', value: formatValue(kpiData.prognoza_plan || 0, 'MDL') },
        { id: 'prognoza-plan-procent', value: `<i class="fas fa-caret-${prognozaPct >= 100 ? 'up' : 'down'}" aria-hidden="true"></i> ${formatNumber(prognozaPct)} %` },
        { id: 'vanzari-zi-plan', value: formatValue(kpiData.vanzari_zi_pentru_plan || 0, 'MDL') },
        { id: 'comenzi', value: formatValue(kpiData.comenzi || 0) },
        { id: 'comenzi-zi', value: formatValue(kpiData.comenzi_zi || 0) },
        { id: 'sesiuni', value: formatValue(kpiData.sesiuni || 0) },
        { id: 'conversie', value: formatValue(kpiData.conversie || 0, '%') },
        { id: 'profit', value: formatValue(kpiData.profit || 0, 'MDL') },
        { id: 'vanzari-cu-tva', value: formatValue(kpiData.vanzari_cu_tva || 0, 'MDL') },
        { id: 'cec-mediu', value: formatValue(kpiData.cec_mediu ?? kpiData.valoare_medie ?? 0, 'MDL') },
        { id: 'total-livrari-luna', value: formatValue(kpiData.total_livrari_luna ?? 0) },
        { id: 'pickup', value: formatValue(kpiData.pickup ?? 0) }
      ];

      kpiValues.forEach(kpi => {
        const element = document.getElementById(kpi.id);
        if (element) {
          const previous = Number(element.querySelector('.num')?.dataset.value || 0);
          element.innerHTML = kpi.value;
          const number = element.querySelector('.num');
          if (number && element.closest('.dash-kpi')) {
            animateMetric(number, previous, Number(number.dataset.value));
          }
          // Salvează valoarea brută pentru plan-luna pentru editare
          if (kpi.id === 'plan-luna' && kpi.rawValue !== undefined) {
            element.setAttribute('data-raw-value', kpi.rawValue);
            element.setAttribute('data-current-month', luna);
          }
        }
      });

      const pill = document.getElementById('prognoza-plan-procent');
      if (pill) pill.classList.toggle('is-down', prognozaPct < 100);

      const bar = document.getElementById('progres-bar');
      if (bar) {
        bar.setAttribute('aria-valuenow', String(Math.round(progres)));
        const fill = bar.querySelector('.dash-progress__fill');
        if (fill) fill.style.width = Math.max(0, Math.min(100, progres)) + '%';
      }

      const prevKpi = await prevPromise;
      if (requestId !== dashKpiRequest) return;
      renderDeltas(kpiData, prevKpi, luna);

      // Reinițializează editarea după actualizarea KPI-urilor
      @if(auth()->check() && (strtolower(auth()->user()->role ?? '') === 'admin' || strtolower(auth()->user()->role ?? '') === 'administrator'))
      initPlanEdit();
      @endif
    }

    // Formular plan lunar (toate lunile anului) — doar admini
    @if(auth()->check() && (strtolower(auth()->user()->role ?? '') === 'admin' || strtolower(auth()->user()->role ?? '') === 'administrator'))
    const PLAN_LUNI_RO = [
      'Ianuarie', 'Februarie', 'Martie', 'Aprilie', 'Mai', 'Iunie',
      'Iulie', 'August', 'Septembrie', 'Octombrie', 'Noiembrie', 'Decembrie'
    ];
    const PLAN_YEAR_MIN = 2023;

    function buildPlanMonthKey(year, monthNum) {
      return String(year) + '-' + String(monthNum).padStart(2, '0');
    }

    function parseYm(ym) {
      if (!ym || !/^\d{4}-\d{2}$/.test(ym)) {
        const now = new Date();
        return { year: now.getFullYear(), month: now.getMonth() + 1 };
      }
      const parts = ym.split('-');
      return { year: parseInt(parts[0], 10), month: parseInt(parts[1], 10) };
    }

    function populatePlanYearMonthSelects(defaultYear, defaultMonth) {
      const yearSelect = document.getElementById('planEditYear');
      const monthSelect = document.getElementById('planEditMonth');
      if (!yearSelect || !monthSelect) return;

      const currentYear = new Date().getFullYear();
      yearSelect.innerHTML = '';
      for (let y = currentYear + 1; y >= PLAN_YEAR_MIN; y--) {
        const opt = document.createElement('option');
        opt.value = String(y);
        opt.textContent = String(y);
        yearSelect.appendChild(opt);
      }
      yearSelect.value = String(defaultYear);

      monthSelect.innerHTML = '';
      PLAN_LUNI_RO.forEach(function (name, index) {
        const opt = document.createElement('option');
        opt.value = String(index + 1);
        opt.textContent = name;
        monthSelect.appendChild(opt);
      });
      monthSelect.value = String(defaultMonth);
    }

    async function fetchPlanForForm() {
      const yearSelect = document.getElementById('planEditYear');
      const monthSelect = document.getElementById('planEditMonth');
      const valoareInput = document.getElementById('planEditValoare');
      const hint = document.getElementById('planEditHint');
      if (!yearSelect || !monthSelect || !valoareInput) return;

      const monthKey = buildPlanMonthKey(parseInt(yearSelect.value, 10), parseInt(monthSelect.value, 10));
      if (hint) hint.textContent = 'Se încarcă planul pentru ' + PLAN_LUNI_RO[parseInt(monthSelect.value, 10) - 1] + ' ' + yearSelect.value + '…';

      try {
        const res = await fetch(@json(route('api.kpi.plan.show')) + '?month=' + encodeURIComponent(monthKey));
        const data = await res.json();
        if (!data.success) throw new Error(data.error || 'Nu s-a putut încărca planul.');
        valoareInput.value = data.plan_luna != null ? data.plan_luna : 0;
        if (hint) {
          hint.textContent = data.plan_luna > 0
            ? 'Plan existent: ' + formatNumber(data.plan_luna) + ' MDL'
            : 'Nu există plan setat pentru această lună — poți introduce o valoare nouă.';
        }
      } catch (err) {
        if (hint) hint.textContent = '';
        console.error(err);
        alert('Eroare la încărcarea planului: ' + err.message);
      }
    }

    function openPlanModal() {
      const modal = document.getElementById('dashboard-plan-modal');
      const planValue = document.getElementById('plan-luna');
      const selectLunaEl = document.getElementById('selectLuna');
      if (!modal) return;

      const refYm = (planValue && planValue.getAttribute('data-current-month')) || (selectLunaEl && selectLunaEl.value) || new Date().toISOString().slice(0, 7);
      const parsed = parseYm(refYm);
      const defaultYear = new Date().getFullYear();
      populatePlanYearMonthSelects(defaultYear, parsed.month);

      modal.classList.add('is-open');
      modal.setAttribute('aria-hidden', 'false');
      document.body.style.overflow = 'hidden';
      fetchPlanForForm();
      const valoareInput = document.getElementById('planEditValoare');
      if (valoareInput) valoareInput.focus();
    }

    function closePlanModal() {
      const modal = document.getElementById('dashboard-plan-modal');
      if (!modal) return;
      modal.classList.remove('is-open');
      modal.setAttribute('aria-hidden', 'true');
      document.body.style.overflow = '';
    }

    function initPlanEdit() {
      const planCard = document.querySelector('.editable-plan');
      const modal = document.getElementById('dashboard-plan-modal');
      const form = document.getElementById('dashboardPlanForm');
      const yearSelect = document.getElementById('planEditYear');
      const monthSelect = document.getElementById('planEditMonth');
      if (!planCard || !modal || !form) return;
      if (planCard.dataset.editInitialized === 'true') return;
      planCard.dataset.editInitialized = 'true';

      planCard.addEventListener('click', function () { openPlanModal(); });
      planCard.addEventListener('keydown', function (e) {
        if (e.key === 'Enter' || e.key === ' ') {
          e.preventDefault();
          openPlanModal();
        }
      });

      modal.addEventListener('click', function (e) {
        if (e.target.closest('[data-close-plan-modal]')) closePlanModal();
      });

      document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && modal.classList.contains('is-open')) closePlanModal();
      });

      if (yearSelect) yearSelect.addEventListener('change', fetchPlanForForm);
      if (monthSelect) monthSelect.addEventListener('change', fetchPlanForForm);

      form.addEventListener('submit', async function (e) {
        e.preventDefault();
        const saveBtn = document.getElementById('planEditSaveBtn');
        const valoareInput = document.getElementById('planEditValoare');
        const monthKey = buildPlanMonthKey(parseInt(yearSelect.value, 10), parseInt(monthSelect.value, 10));
        const valoare = parseFloat(valoareInput.value);
        if (Number.isNaN(valoare) || valoare < 0) {
          alert('Introdu o valoare validă (≥ 0).');
          valoareInput.focus();
          return;
        }

        if (saveBtn) saveBtn.disabled = true;
        try {
          const response = await fetch(@json(route('api.kpi.plan.update')), {
            method: 'PUT',
            headers: {
              'Content-Type': 'application/json',
              'X-CSRF-TOKEN': @json(csrf_token())
            },
            body: JSON.stringify({ month: monthKey, valoare: valoare })
          });
          const result = await response.json();
          if (!result.success) throw new Error(result.error || 'Nu s-a putut salva planul.');

          const selectLunaEl = document.getElementById('selectLuna');
          const dashboardMonth = selectLunaEl ? selectLunaEl.value : monthKey;
          if (dashboardMonth === monthKey) {
            await updateKPIandChart(dashboardMonth);
          } else {
            loadVanzariTotale();
          }

          planCard.style.borderColor = '#10B981';
          setTimeout(function () { planCard.style.borderColor = ''; }, 2000);
          closePlanModal();
        } catch (error) {
          alert('Eroare la salvare: ' + error.message);
        } finally {
          if (saveBtn) saveBtn.disabled = false;
        }
      });
    }

    document.addEventListener('DOMContentLoaded', function () {
      setTimeout(initPlanEdit, 500);
    });
    @endif

    if (!selectLunaListenerAdded) {
      selectLuna.addEventListener("change", async () => {
        const luna = selectLuna.value;
        await updateKPIandChart(luna);
      });
      selectLunaListenerAdded = true;
    }

    if (dataLunare.luni.length) {
      const ultimaLuna = dataLunare.luni[dataLunare.luni.length - 1].value;
      selectLuna.value = ultimaLuna;
      await updateKPIandChart(ultimaLuna);
    } else {
      const lunaCurenta = new Date().toISOString().slice(0, 7);
      const opt = document.createElement("option");
      opt.value = lunaCurenta;
      opt.textContent = new Date(lunaCurenta + '-01').toLocaleDateString('ro-RO', { month: 'long', year: 'numeric' });
      selectLuna.appendChild(opt);
      selectLuna.value = lunaCurenta;
      await updateKPIandChart(lunaCurenta);
      loadComenziSiConversieLunare();
    }

  } catch(err) {
    console.error("Eroare la încărcarea datelor:", err);
    const lunaCurenta = new Date().toISOString().slice(0, 7);
    if (selectLuna && !selectLuna.options.length) {
      const opt = document.createElement("option");
      opt.value = lunaCurenta;
      opt.textContent = new Date(lunaCurenta + '-01').toLocaleDateString('ro-RO', { month: 'long', year: 'numeric' });
      selectLuna.appendChild(opt);
      selectLuna.value = lunaCurenta;
      await updateKPIandChart(lunaCurenta);
      loadComenziSiConversieLunare();
    }
  }
}

// ---------------- COMENZI ȘI CONVERSIE PER LUNĂ (fallback: grafice goale) ----------------
function loadComenziSiConversieLunare() {
  destroyChart("comenziLunarChart");
  destroyChart("conversieLunarChart");
  destroyChart("sesiuniChart");
  initChart("comenziLunarChart", "Comenzi", getThemeBrand());
  initChart("conversieLunarChart", "Conversie %", "#FB7185");
  initChart("sesiuniChart", "Total sesiuni", "#B4BCCC");
}

// ---------------- DOCUMENT READY ---------------- 
document.addEventListener("DOMContentLoaded", async () => {
  const chartModalEl = document.getElementById("dashboard-chart-modal");
  if (chartModalEl) {
    chartModalEl.addEventListener("click", function (e) {
      if (e.target.closest("[data-close-chart-modal]")) closeDashboardChartModal();
    });
    document.addEventListener("keydown", function (e) {
      if (e.key === "Escape" && chartModalEl.classList.contains("is-open")) closeDashboardChartModal();
    });
  }
  window.addEventListener("resize", function () {
    if (dashboardModalChart) dashboardModalChart.resize();
  });

  try {
    initChart("salesChart", "Vânzări lunare", getThemeBrand());
    initChart("comenziLunarChart", "Comenzi", getThemeBrand());
    initChart("conversieLunarChart", "Conversie %", "#FB7185");
    initChart("sesiuniChart", "Total sesiuni", "#B4BCCC");

    await loadVanzariTotale();
  } finally {
    document.dispatchEvent(new Event('volta:dashboard-ready'));
  }
});
</script>
@endpush

