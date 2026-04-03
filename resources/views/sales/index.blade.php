@extends('layouts.master')

@section('title', 'Ventes')

@section('content')
<div class="sales-index-page py-4">
  @include('components.flash')

  <div class="sales-index-hero card border-0 shadow-sm overflow-hidden mb-4">
    <div class="card-body p-4 p-lg-5">
      <div class="d-flex flex-column flex-xl-row justify-content-between align-items-xl-center gap-4">
        <div>
          <span class="sales-index-hero__eyebrow">Ventes</span>
          <h1 class="sales-index-hero__title mb-2">Pilotage des ventes</h1>
          <p class="sales-index-hero__text mb-0">Recherche, filtres de paiement et livraison, puis accès rapide au détail de chaque vente.</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
          <a href="{{ route('sales.create') }}" class="btn btn-light btn-lg">
            <i class="bi bi-plus-circle me-1"></i> Nouvelle vente
          </a>
          @can('view reports')
            <a href="{{ route('sales.export') }}" class="btn btn-outline-light btn-lg">
              <i class="bi bi-download me-1"></i> Exporter CSV
            </a>
          @endcan
        </div>
      </div>
    </div>
  </div>

  <form method="GET" action="{{ route('sales.index') }}" class="card border-0 shadow-sm mb-4">
    <div class="card-body p-4">
      <div class="row g-3 align-items-end">
        <div class="col-xl-4">
          <label for="sales-q" class="form-label fw-semibold">Recherche</label>
          <div class="input-group input-group-lg">
            <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
            <input
              type="text"
              id="sales-q"
              name="q"
              value="{{ $q }}"
              class="form-control"
              placeholder="Code vente ou client"
            >
          </div>
        </div>
        <div class="col-md-4 col-xl-2">
          <label for="sales-status" class="form-label fw-semibold">Paiement</label>
          <select id="sales-status" name="status" class="form-select form-select-lg">
            <option value="">Tous</option>
            <option value="en_attente" @selected($status === 'en_attente')>En attente</option>
            <option value="partiellement_payee" @selected($status === 'partiellement_payee')>Partiellement payée</option>
            <option value="payee" @selected($status === 'payee')>Payée</option>
            <option value="livree" @selected($status === 'livree')>Livrée</option>
          </select>
        </div>
        <div class="col-md-4 col-xl-2">
          <label for="sales-delivery" class="form-label fw-semibold">Livraison</label>
          <select id="sales-delivery" name="delivery" class="form-select form-select-lg">
            <option value="">Toutes</option>
            <option value="en_attente" @selected($delivery === 'en_attente')>En attente</option>
            <option value="en_cours" @selected($delivery === 'en_cours')>En cours</option>
            <option value="livree" @selected($delivery === 'livree')>Livrée</option>
          </select>
        </div>
        <div class="col-md-4 col-xl-2">
          <label for="sales-per-page" class="form-label fw-semibold">Pagination</label>
          <select id="sales-per-page" name="per_page" class="form-select form-select-lg">
            @foreach($allowed as $size)
              <option value="{{ $size }}" @selected((int) $perPage === (int) $size)>{{ $size }} / page</option>
            @endforeach
          </select>
        </div>
        <div class="col-xl-2">
          <div class="d-grid gap-2">
            <button type="submit" class="btn btn-primary btn-lg">
              <i class="bi bi-funnel me-1"></i> Filtrer
            </button>
            <a href="{{ route('sales.index') }}" class="btn btn-outline-secondary">Réinitialiser</a>
          </div>
        </div>
      </div>
    </div>
  </form>

  <div class="sales-index-summary mb-4">
    <div class="sales-index-summary__item">
      <span>Résultats</span>
      <strong>{{ $sales->total() }}</strong>
    </div>
    <div class="sales-index-summary__item">
      <span>Page</span>
      <strong>{{ $sales->currentPage() }} / {{ max(1, $sales->lastPage()) }}</strong>
    </div>
    <div class="sales-index-summary__item">
      <span>Par page</span>
      <strong>{{ $sales->perPage() }}</strong>
    </div>
  </div>

  <div class="card border-0 shadow-sm">
    <div class="card-body p-0">
      <div class="table-responsive">
        <table class="table sales-list-table align-middle mb-0">
          <thead>
            <tr>
              <th>Vente</th>
              <th>Client</th>
              <th>Date</th>
              <th>Paiement</th>
              <th>Livraison</th>
              <th class="text-end">Total</th>
              <th class="text-end">Payé</th>
              <th class="text-end">Reste</th>
              <th class="text-end"></th>
            </tr>
          </thead>
          <tbody>
            @forelse($sales as $sale)
              @php
                $totalQty = (int) $sale->items->sum('qty');
                $deliveredQty = (int) $sale->items->sum('delivered_qty');
                $deliveryState = $totalQty === 0 ? 'en_attente' : ($deliveredQty === 0 ? 'en_attente' : ($deliveredQty < $totalQty ? 'en_cours' : 'livree'));
                $paidAmount = (float) ($sale->payments->sum('amount'));
                $remainingAmount = max(0, (float) ($sale->total_ttc ?? 0) - $paidAmount);
              @endphp
              <tr>
                <td>
                  <a href="{{ route('sales.show', $sale) }}" class="sales-list-table__code">{{ $sale->code }}</a>
                </td>
                <td>
                  <div class="fw-semibold">{{ optional($sale->client)->name ?? 'Client non renseigné' }}</div>
                </td>
                <td>{{ optional($sale->sold_at)->format('d/m/Y') }}</td>
                <td>@include('components.status-badge', ['value' => $sale->status])</td>
                <td>@include('components.status-badge', ['value' => $deliveryState])</td>
                <td class="text-end fw-semibold">{{ number_format((float) $sale->total_ttc, 2, ',', ' ') }} GNF</td>
                <td class="text-end text-success fw-semibold">{{ number_format($paidAmount, 2, ',', ' ') }} GNF</td>
                <td class="text-end text-danger fw-semibold">{{ number_format($remainingAmount, 2, ',', ' ') }} GNF</td>
                <td class="text-end">
                  <a href="{{ route('sales.show', $sale) }}" class="btn btn-sm btn-outline-secondary">Détails</a>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="9" class="text-center py-5">
                  <div class="empty-state">
                    <i class="bi bi-receipt-cutoff"></i>
                    <strong>Aucune vente trouvée</strong>
                    <span>Essaie un autre filtre ou crée une nouvelle vente.</span>
                  </div>
                </td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
    @if($sales->hasPages())
      <div class="card-footer bg-white d-flex justify-content-end">
        {{ $sales->links() }}
      </div>
    @endif
  </div>
</div>
@endsection

@push('styles')
<style>
  .sales-index-hero {
    background:
      radial-gradient(circle at top right, rgba(255, 255, 255, 0.3), transparent 32%),
      linear-gradient(135deg, #10233b 0%, #0f766e 56%, #d97706 100%);
    color: #fff;
  }

  .sales-index-hero__eyebrow {
    display: inline-block;
    padding: .35rem .75rem;
    border-radius: 999px;
    background: rgba(255, 255, 255, 0.16);
    font-size: .78rem;
    font-weight: 700;
    letter-spacing: .08em;
    text-transform: uppercase;
  }

  .sales-index-hero__title {
    font-size: clamp(2rem, 3vw, 2.8rem);
    font-weight: 800;
  }

  .sales-index-hero__text {
    color: rgba(255, 255, 255, 0.84);
  }

  .sales-index-summary {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
    gap: 1rem;
  }

  .sales-index-summary__item {
    padding: 1rem 1.1rem;
    border-radius: 1rem;
    border: 1px solid #dbe4ee;
    background: linear-gradient(135deg, #ffffff, #f8fafc);
    box-shadow: 0 10px 24px rgba(15, 23, 42, 0.04);
  }

  .sales-index-summary__item span {
    display: block;
    margin-bottom: .35rem;
    color: #64748b;
    font-size: .84rem;
    text-transform: uppercase;
    letter-spacing: .05em;
  }

  .sales-index-summary__item strong {
    color: #0f172a;
    font-size: 1.35rem;
  }

  .sales-list-table thead th {
    background: #f8fafc;
    color: #64748b;
    font-size: .82rem;
    text-transform: uppercase;
    letter-spacing: .06em;
  }

  .sales-list-table__code {
    color: #0f172a;
    font-weight: 700;
    text-decoration: none;
  }

  .sales-list-table__code:hover {
    color: #0f766e;
  }

  .empty-state {
    display: inline-flex;
    flex-direction: column;
    align-items: center;
    gap: .65rem;
    color: #64748b;
  }

  .empty-state i {
    font-size: 2rem;
    color: #94a3b8;
  }
</style>
@endpush
