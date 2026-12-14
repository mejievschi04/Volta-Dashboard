@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
  const canvas = document.getElementById('operatorSales');
  if (!canvas || !window.Chart) return;

  const months = @json($vanzariLunare1c->sortBy('luna')->values());
  const theme = window.VoltaChartTheme;
  const amount = new Intl.NumberFormat('ro-RO', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
  const compact = new Intl.NumberFormat('ro-RO', { notation: 'compact', maximumFractionDigits: 1 });
  const options = {
    responsive: true,
    maintainAspectRatio: false,
    interaction: { mode: 'index', intersect: false },
    plugins: {
      legend: { display: false },
      tooltip: { callbacks: { label: ctx => amount.format(ctx.parsed.y) + ' MDL' } }
    },
    scales: {
      x: {
        grid: { display: false },
        ticks: {
          minRotation: 0, maxRotation: 0, maxTicksLimit: 8,
          callback(index) {
            const month = months[index];
            const label = month.luna_label || month.luna;
            return this.chart.width < 600 ? month.luna.slice(5, 7) + '/' + month.luna.slice(2, 4) : label;
          }
        }
      },
      y: { beginAtZero: true, ticks: { maxTicksLimit: 6, callback: value => compact.format(value) } }
    }
  };
  new Chart(canvas, {
    type: 'line',
    data: {
      labels: months.map(month => month.luna_label || month.luna),
      datasets: [{
        label: 'Vânzări fără TVA (MDL)',
        data: months.map(month => Number(month.vanzari_luna)),
        borderColor: theme?.colors.brand || '#ffee00',
        backgroundColor: theme?.colors.brandSoft || 'rgba(255,238,0,.12)',
        fill: true, borderWidth: 2.5, pointRadius: months.length > 16 ? 0 : 3,
        pointHoverRadius: 5, pointHitRadius: 12
      }]
    },
    options: theme ? theme.cartesianDefaults(options) : options
  });
});
</script>
@endpush
