@extends('layouts.master')

@section('title', 'Dashboard')

@php
    $salesMonth = (float) ($kpis['sales_month'] ?? 0);
    $purchasesMonth = (float) ($kpis['purchases_month'] ?? 0);
    $paymentsReceived = (float) ($kpis['payments_received'] ?? 0);
    $lowStockCount = (int) ($kpis['low_stock_count'] ?? 0);
@endphp

@section('content')
<div class="dashboard-page py-4">
  <div class="dashboard-hero card border-0 shadow-sm overflow-hidden mb-4">
    <div class="card-body p-4 p-lg-5">
      <div class="d-flex flex-column flex-xl-row justify-content-between align-items-xl-center gap-4">
        <div>
          <span class="dashboard-hero__eyebrow">Pilotage</span>
          <h1 class="dashboard-hero__title mb-2">Tableau de bord</h1>
          <p class="dashboard-hero__text mb-0">Vue rapide sur les ventes, les achats, les paiements reçus et la pression sur le stock.</p>
        </div>
        <div class="dashboard-hero__meta">
          <span>Mise à jour</span>
          <strong>{{ now()->format('d/m/Y H:i') }}</strong>
        </div>
      </div>
    </div>
  </div>

  <div class="row g-4 mb-4">
    <div class="col-md-6 col-xl-3">
      <div class="kpi-card kpi-card--sales">
        <div class="kpi-card__icon"><i class="bi bi-cash-stack"></i></div>
        <span class="kpi-card__label">Ventes du mois</span>
        <strong class="kpi-card__value">{{ number_format($salesMonth, 2, ',', ' ') }} GNF</strong>
      </div>
    </div>
    <div class="col-md-6 col-xl-3">
      <div class="kpi-card kpi-card--purchases">
        <div class="kpi-card__icon"><i class="bi bi-bag-check"></i></div>
        <span class="kpi-card__label">Achats du mois</span>
        <strong class="kpi-card__value">{{ number_format($purchasesMonth, 2, ',', ' ') }} GNF</strong>
      </div>
    </div>
    <div class="col-md-6 col-xl-3">
      <div class="kpi-card kpi-card--payments">
        <div class="kpi-card__icon"><i class="bi bi-wallet2"></i></div>
        <span class="kpi-card__label">Paiements reçus</span>
        <strong class="kpi-card__value">{{ number_format($paymentsReceived, 2, ',', ' ') }} GNF</strong>
      </div>
    </div>
    <div class="col-md-6 col-xl-3">
      <div class="kpi-card kpi-card--stock">
        <div class="kpi-card__icon"><i class="bi bi-exclamation-triangle"></i></div>
        <span class="kpi-card__label">Produits en bas stock</span>
        <strong class="kpi-card__value">{{ $lowStockCount }}</strong>
      </div>
    </div>
  </div>

  <div class="row g-4 mb-4">
    <div class="col-xl-8">
      <div class="card border-0 shadow-sm h-100">
        <div class="card-body p-4">
          <div class="section-heading mb-4">
            <span class="section-heading__icon"><i class="bi bi-graph-up-arrow"></i></span>
            <div>
              <h2 class="section-heading__title mb-1">Tendance des ventes</h2>
              <p class="section-heading__text mb-0">Évolution du chiffre d’affaires sur les 30 derniers jours.</p>
            </div>
          </div>
          <div class="chart-shell chart-shell--large">
            <canvas id="salesChart"></canvas>
          </div>
        </div>
      </div>
    </div>
    <div class="col-xl-4">
      <div class="card border-0 shadow-sm h-100">
        <div class="card-body p-4">
          <div class="section-heading mb-4">
            <span class="section-heading__icon"><i class="bi bi-stars"></i></span>
            <div>
              <h2 class="section-heading__title mb-1">Repères rapides</h2>
              <p class="section-heading__text mb-0">Lecture synthétique de la situation commerciale.</p>
            </div>
          </div>

          <div class="insight-list">
            <div class="insight-list__item">
              <span>Écart ventes / achats</span>
              <strong>{{ number_format($salesMonth - $purchasesMonth, 2, ',', ' ') }} GNF</strong>
            </div>
            <div class="insight-list__item">
              <span>Top produits suivis</span>
              <strong>{{ $topProducts->count() }}</strong>
            </div>
            <div class="insight-list__item">
              <span>Jours analysés</span>
              <strong>{{ $salesSeries->count() }}</strong>
            </div>
            <div class="insight-list__item">
              <span>Niveau de vigilance stock</span>
              <strong>{{ $lowStockCount > 0 ? 'Attention' : 'Stable' }}</strong>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="row g-4">
    <div class="col-xl-6">
      <div class="card border-0 shadow-sm h-100">
        <div class="card-body p-4">
          <div class="section-heading mb-4">
            <span class="section-heading__icon"><i class="bi bi-bar-chart"></i></span>
            <div>
              <h2 class="section-heading__title mb-1">Top produits</h2>
              <p class="section-heading__text mb-0">Produits les plus vendus sur la période analysée.</p>
            </div>
          </div>
          <div class="chart-shell">
            <canvas id="topProductsChart"></canvas>
          </div>
        </div>
      </div>
    </div>
    <div class="col-xl-6">
      <div class="card border-0 shadow-sm h-100">
        <div class="card-body p-4">
          <div class="section-heading mb-4">
            <span class="section-heading__icon"><i class="bi bi-list-check"></i></span>
            <div>
              <h2 class="section-heading__title mb-1">Classement rapide</h2>
              <p class="section-heading__text mb-0">Lecture directe des produits moteurs du moment.</p>
            </div>
          </div>

          <div class="ranking-list">
            @forelse($topProducts as $product)
              <div class="ranking-list__item">
                <div class="ranking-list__left">
                  <span class="ranking-list__rank">#{{ $loop->iteration }}</span>
                  <div>
                    <strong class="ranking-list__name">{{ $product->n }}</strong>
                    <span class="ranking-list__meta">Quantité vendue</span>
                  </div>
                </div>
                <strong class="ranking-list__qty">{{ number_format((float) $product->q, 0, ',', ' ') }}</strong>
              </div>
            @empty
              <div class="empty-panel">
                <i class="bi bi-box-seam"></i>
                <span>Aucune donnée produit disponible.</span>
              </div>
            @endforelse
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection

@push('body')
<script>
document.addEventListener('DOMContentLoaded', function () {
  const salesLabels = @json($salesSeries->pluck('d'));
  const salesValues = @json($salesSeries->pluck('t'));

  const salesCanvas = document.getElementById('salesChart');
  if (salesCanvas && window.Chart) {
    new Chart(salesCanvas, {
      type: 'line',
      data: {
        labels: salesLabels,
        datasets: [{
          label: 'Ventes 30 jours',
          data: salesValues,
          borderColor: '#0f766e',
          backgroundColor: 'rgba(15, 118, 110, 0.14)',
          pointBackgroundColor: '#d97706',
          pointBorderColor: '#fff',
          pointBorderWidth: 2,
          pointRadius: 4,
          tension: 0.35,
          fill: true,
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
          legend: { display: false }
        },
        scales: {
          y: {
            beginAtZero: true,
            grid: { color: 'rgba(148, 163, 184, 0.18)' }
          },
          x: {
            grid: { display: false }
          }
        }
      }
    });
  }

  const topLabels = @json($topProducts->pluck('n'));
  const topValues = @json($topProducts->pluck('q'));
  const topCanvas = document.getElementById('topProductsChart');
  if (topCanvas && window.Chart) {
    new Chart(topCanvas, {
      type: 'bar',
      data: {
        labels: topLabels,
        datasets: [{
          label: 'Quantité vendue',
          data: topValues,
          backgroundColor: ['#10233b', '#0f766e', '#d97706', '#2563eb', '#7c3aed'],
          borderRadius: 10,
          borderSkipped: false,
        }]
      },
      options: {
        indexAxis: 'y',
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
          legend: { display: false }
        },
        scales: {
          x: {
            beginAtZero: true,
            grid: { color: 'rgba(148, 163, 184, 0.18)' }
          },
          y: {
            grid: { display: false }
          }
        }
      }
    });
  }
});
</script>
@endpush

@push('styles')
<style>
  .dashboard-hero {
    background:
      radial-gradient(circle at top right, rgba(255, 255, 255, 0.32), transparent 30%),
      linear-gradient(135deg, #10233b 0%, #0f766e 55%, #d97706 100%);
    color: #fff;
  }

  .dashboard-hero__eyebrow {
    display: inline-block;
    padding: .35rem .75rem;
    border-radius: 999px;
    background: rgba(255, 255, 255, 0.16);
    font-size: .78rem;
    font-weight: 700;
    letter-spacing: .08em;
    text-transform: uppercase;
  }

  .dashboard-hero__title {
    font-size: clamp(2rem, 3vw, 2.8rem);
    font-weight: 800;
  }

  .dashboard-hero__text {
    color: rgba(255, 255, 255, 0.84);
  }

  .dashboard-hero__meta {
    min-width: 180px;
    padding: 1rem 1.1rem;
    border-radius: 1.1rem;
    background: rgba(10, 16, 29, 0.2);
    text-align: center;
  }

  .dashboard-hero__meta span {
    display: block;
    margin-bottom: .25rem;
    color: rgba(255, 255, 255, 0.7);
    font-size: .84rem;
  }

  .dashboard-hero__meta strong {
    font-size: 1.1rem;
  }

  .kpi-card {
    height: 100%;
    padding: 1.25rem;
    border-radius: 1.25rem;
    border: 1px solid #dbe4ee;
    box-shadow: 0 12px 28px rgba(15, 23, 42, 0.06);
  }

  .kpi-card--sales {
    background: linear-gradient(135deg, #eff6ff, #dbeafe);
  }

  .kpi-card--purchases {
    background: linear-gradient(135deg, #fff7ed, #ffedd5);
  }

  .kpi-card--payments {
    background: linear-gradient(135deg, #ecfeff, #d1fae5);
  }

  .kpi-card--stock {
    background: linear-gradient(135deg, #fff1f2, #ffe4e6);
  }

  .kpi-card__icon {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 3rem;
    height: 3rem;
    margin-bottom: 1rem;
    border-radius: 1rem;
    background: rgba(255, 255, 255, 0.75);
    color: #0f172a;
    font-size: 1.2rem;
  }

  .kpi-card__label {
    display: block;
    margin-bottom: .5rem;
    color: #475569;
    font-size: .84rem;
    text-transform: uppercase;
    letter-spacing: .05em;
  }

  .kpi-card__value {
    color: #0f172a;
    font-size: 1.45rem;
    line-height: 1.2;
  }

  .section-heading {
    display: flex;
    gap: 1rem;
    align-items: flex-start;
  }

  .section-heading__icon {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 3rem;
    height: 3rem;
    border-radius: 1rem;
    background: linear-gradient(135deg, #eff6ff, #d1fae5);
    color: #0f172a;
    font-size: 1.15rem;
  }

  .section-heading__title {
    font-size: 1.1rem;
    font-weight: 800;
    color: #0f172a;
  }

  .section-heading__text {
    color: #64748b;
  }

  .chart-shell {
    height: 320px;
    padding: 1rem;
    border: 1px solid #e2e8f0;
    border-radius: 1.2rem;
    background: linear-gradient(135deg, #ffffff, #f8fafc);
  }

  .chart-shell--large {
    height: 360px;
  }

  .insight-list,
  .ranking-list {
    display: grid;
    gap: .85rem;
  }

  .insight-list__item,
  .ranking-list__item {
    display: flex;
    justify-content: space-between;
    gap: 1rem;
    padding: 1rem 1.05rem;
    border-radius: 1rem;
    border: 1px solid #dbe4ee;
    background: linear-gradient(135deg, #ffffff, #f8fafc);
  }

  .ranking-list__left {
    display: flex;
    align-items: center;
    gap: .9rem;
  }

  .ranking-list__rank {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 2rem;
    height: 2rem;
    border-radius: 999px;
    background: #10233b;
    color: #fff;
    font-size: .85rem;
    font-weight: 700;
  }

  .ranking-list__name {
    display: block;
    color: #0f172a;
  }

  .ranking-list__meta {
    display: block;
    color: #64748b;
    font-size: .88rem;
  }

  .ranking-list__qty {
    color: #0f766e;
    font-size: 1.1rem;
  }

  .empty-panel {
    display: flex;
    align-items: center;
    gap: .75rem;
    padding: 1rem 1.05rem;
    border-radius: 1rem;
    background: #f8fafc;
    border: 1px dashed #cbd5e1;
    color: #64748b;
  }

  @media (max-width: 767.98px) {
    .chart-shell,
    .chart-shell--large {
      height: 280px;
    }

    .ranking-list__item,
    .insight-list__item {
      flex-direction: column;
      align-items: flex-start;
    }
  }
</style>
@endpush
