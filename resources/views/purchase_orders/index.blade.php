@extends('layouts.master')

@section('title', 'Commandes fournisseurs')

@section('content')
<div class="purchase-orders-page py-4">
  @include('components.flash')

  <div class="purchase-orders-hero card border-0 shadow-sm overflow-hidden mb-4">
    <div class="card-body p-4 p-lg-5">
      <div class="d-flex flex-column flex-xl-row justify-content-between align-items-xl-center gap-4">
        <div>
          <span class="purchase-orders-hero__eyebrow">Achats</span>
          <h1 class="purchase-orders-hero__title mb-2">Commandes fournisseurs</h1>
          <p class="purchase-orders-hero__text mb-0">Recherche, filtrage et suivi des commandes, paiements et réceptions depuis une seule vue.</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
          @can('view reports')
            <a href="{{ route('purchase-orders.export') }}" class="btn btn-outline-light btn-lg">
              <i class="bi bi-download me-1"></i> Exporter CSV
            </a>
          @endcan
          <a href="{{ route('purchase-orders.create') }}" class="btn btn-light btn-lg">
            <i class="bi bi-plus-circle me-1"></i> Nouvelle commande
          </a>
        </div>
      </div>
    </div>
  </div>

  <form method="GET" action="{{ route('purchase-orders.index') }}" class="card border-0 shadow-sm mb-4">
    <div class="card-body p-4">
      <div class="row g-3 align-items-end">
        <div class="col-xl-4">
          <label for="po-q" class="form-label fw-semibold">Recherche</label>
          <div class="input-group input-group-lg">
            <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
            <input
              type="text"
              id="po-q"
              name="q"
              value="{{ $q }}"
              class="form-control"
              placeholder="Code commande ou fournisseur"
            >
          </div>
        </div>
        <div class="col-md-4 col-xl-2">
          <label for="po-status" class="form-label fw-semibold">Statut commande</label>
          <select id="po-status" name="status" class="form-select form-select-lg">
            <option value="">Tous</option>
            <option value="en_attente" @selected($status === 'en_attente')>En attente</option>
            <option value="payee" @selected($status === 'payee')>Payée</option>
            <option value="livree" @selected($status === 'livree')>Réceptionnée</option>
          </select>
        </div>
        <div class="col-md-4 col-xl-2">
          <label for="po-delivery" class="form-label fw-semibold">Réception</label>
          <select id="po-delivery" name="delivery" class="form-select form-select-lg">
            <option value="">Toutes</option>
            <option value="en_attente" @selected($delivery === 'en_attente')>En attente</option>
            <option value="en_cours" @selected($delivery === 'en_cours')>En cours</option>
            <option value="livree" @selected($delivery === 'livree')>Réceptionnée</option>
          </select>
        </div>
        <div class="col-md-4 col-xl-2">
          <label for="po-per-page" class="form-label fw-semibold">Pagination</label>
          <select id="po-per-page" name="per_page" class="form-select form-select-lg">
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
            <a href="{{ route('purchase-orders.index') }}" class="btn btn-outline-secondary">Réinitialiser</a>
          </div>
        </div>
      </div>
    </div>
  </form>

  <div class="purchase-orders-summary mb-4">
    <div class="purchase-orders-summary__item">
      <span>Résultats</span>
      <strong>{{ $orders->total() }}</strong>
    </div>
    <div class="purchase-orders-summary__item">
      <span>Page</span>
      <strong>{{ $orders->currentPage() }} / {{ max(1, $orders->lastPage()) }}</strong>
    </div>
    <div class="purchase-orders-summary__item">
      <span>Par page</span>
      <strong>{{ $orders->perPage() }}</strong>
    </div>
  </div>

  <div class="card border-0 shadow-sm">
    <div class="card-body p-0">
      <div class="table-responsive">
        <table class="table purchase-orders-table align-middle mb-0">
          <thead>
            <tr>
              <th>Commande</th>
              <th>Fournisseur</th>
              <th>Date</th>
              <th>Statut</th>
              <th>Réception</th>
              <th class="text-end">Total TTC</th>
              <th class="text-end"></th>
            </tr>
          </thead>
          <tbody>
            @forelse($orders as $order)
              @php
                $totalQty = (int) $order->items->sum('qty');
                $receivedQty = (int) $order->items->sum('received_qty');
                $deliveryState = $totalQty === 0 ? 'en_attente' : ($receivedQty === 0 ? 'en_attente' : ($receivedQty < $totalQty ? 'en_cours' : 'livree'));
                $isLate = $order->ordered_at && $order->status === 'en_attente' && $order->ordered_at->lt(now()->subDays(15));
                $orderStatusForBadge = $isLate ? 'en_retard' : $order->status;
              @endphp
              <tr>
                <td>
                  <a href="{{ route('purchase-orders.show', $order) }}" class="purchase-orders-table__code">{{ $order->code }}</a>
                </td>
                <td>
                  <div class="fw-semibold">{{ optional($order->supplier)->name ?? 'Fournisseur non renseigné' }}</div>
                </td>
                <td>{{ optional($order->ordered_at)->format('d/m/Y') }}</td>
                <td>@include('components.status-badge', ['value' => $orderStatusForBadge])</td>
                <td>@include('components.status-badge', ['value' => $deliveryState])</td>
                <td class="text-end fw-semibold">{{ number_format((float) $order->total_ttc, 2, ',', ' ') }} GNF</td>
                <td class="text-end">
                  <a href="{{ route('purchase-orders.show', $order) }}" class="btn btn-sm btn-outline-secondary">Détails</a>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="7" class="text-center py-5">
                  <div class="empty-state">
                    <i class="bi bi-bag-x"></i>
                    <strong>Aucune commande trouvée</strong>
                    <span>Essaie un autre filtre ou crée une nouvelle commande.</span>
                  </div>
                </td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
    @if($orders->hasPages())
      <div class="card-footer bg-white d-flex justify-content-end">
        {{ $orders->links() }}
      </div>
    @endif
  </div>
</div>
@endsection

@push('styles')
<style>
  .purchase-orders-hero {
    background:
      radial-gradient(circle at top right, rgba(255, 255, 255, 0.3), transparent 32%),
      linear-gradient(135deg, #10233b 0%, #0f766e 55%, #d97706 100%);
    color: #fff;
  }

  .purchase-orders-hero__eyebrow {
    display: inline-block;
    padding: .35rem .75rem;
    border-radius: 999px;
    background: rgba(255, 255, 255, 0.16);
    font-size: .78rem;
    font-weight: 700;
    letter-spacing: .08em;
    text-transform: uppercase;
  }

  .purchase-orders-hero__title {
    font-size: clamp(2rem, 3vw, 2.8rem);
    font-weight: 800;
  }

  .purchase-orders-hero__text {
    color: rgba(255, 255, 255, 0.84);
  }

  .purchase-orders-summary {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
    gap: 1rem;
  }

  .purchase-orders-summary__item {
    padding: 1rem 1.1rem;
    border-radius: 1rem;
    border: 1px solid #dbe4ee;
    background: linear-gradient(135deg, #ffffff, #f8fafc);
    box-shadow: 0 10px 24px rgba(15, 23, 42, 0.04);
  }

  .purchase-orders-summary__item span {
    display: block;
    margin-bottom: .35rem;
    color: #64748b;
    font-size: .84rem;
    text-transform: uppercase;
    letter-spacing: .05em;
  }

  .purchase-orders-summary__item strong {
    color: #0f172a;
    font-size: 1.35rem;
  }

  .purchase-orders-table thead th {
    background: #f8fafc;
    color: #64748b;
    font-size: .82rem;
    text-transform: uppercase;
    letter-spacing: .06em;
  }

  .purchase-orders-table__code {
    color: #0f172a;
    font-weight: 700;
    text-decoration: none;
  }

  .purchase-orders-table__code:hover {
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
