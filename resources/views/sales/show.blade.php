@extends('layouts.master')

@section('title', 'Vente ' . $sale->code)

@php
    $total = (float) ($sale->total_ttc ?? 0);
    $paidAmount = (float) $paid;
    $remainingAmount = (float) $balance;
    $totalQty = (int) $sale->items->sum('qty');
    $deliveredQty = (int) $sale->items->sum('delivered_qty');
    $deliveryState = $totalQty === 0 ? 'en_attente' : ($deliveredQty === 0 ? 'en_attente' : ($deliveredQty < $totalQty ? 'en_cours' : 'livree'));
    $payments = $sale->payments->sortByDesc('paid_at');
    $remainingDelivery = (int) $sale->items->sum(fn ($item) => max(0, $item->qty - (int) $item->delivered_qty));
@endphp

@section('content')
<div class="sale-show-page py-4">
  @include('components.flash')

  <div class="sale-hero card border-0 shadow-sm overflow-hidden mb-4">
    <div class="card-body p-4 p-lg-5">
      <div class="d-flex flex-column flex-xl-row justify-content-between gap-4">
        <div>
          <span class="sale-hero__eyebrow">Vente</span>
          <h1 class="sale-hero__title mb-2">{{ $sale->code }}</h1>
          <p class="sale-hero__text mb-0">
            {{ optional($sale->client)->name ?? 'Client non renseigné' }}
            ·
            {{ optional($sale->sold_at)->format('d/m/Y') }}
          </p>
        </div>
        <div class="sale-hero__actions">
          <a class="btn btn-light" href="{{ route('sales.invoice', $sale) }}">
            <i class="bi bi-filetype-pdf me-1"></i> Facture
          </a>
          <a class="btn btn-outline-light" href="{{ route('sales.delivery-note', $sale) }}">
            <i class="bi bi-truck me-1"></i> Bon de livraison
          </a>
          @can('manage sales')
          @if($canCancel ?? false)
            <form method="post" action="{{ route('sales.cancel', $sale) }}">
              @csrf
              <button class="btn btn-outline-danger bg-white" onclick="return confirm('Annuler cette vente ?');">
                <i class="bi bi-x-circle me-1"></i> Annuler
              </button>
            </form>
          @endif
          @endcan
        </div>
      </div>
    </div>
  </div>

  <div class="row g-4 mb-4">
    <div class="col-md-6 col-xl-3">
      <div class="metric-card metric-card--neutral">
        <span class="metric-card__label">Total TTC</span>
        <strong class="metric-card__value">{{ number_format($total, 2, ',', ' ') }} GNF</strong>
      </div>
    </div>
    <div class="col-md-6 col-xl-3">
      <div class="metric-card metric-card--success">
        <span class="metric-card__label">Payé</span>
        <strong class="metric-card__value">{{ number_format($paidAmount, 2, ',', ' ') }} GNF</strong>
      </div>
    </div>
    <div class="col-md-6 col-xl-3">
      <div class="metric-card metric-card--danger">
        <span class="metric-card__label">Reste</span>
        <strong class="metric-card__value">{{ number_format($remainingAmount, 2, ',', ' ') }} GNF</strong>
      </div>
    </div>
    <div class="col-md-6 col-xl-3">
      <div class="metric-card metric-card--info">
        <span class="metric-card__label">Livré</span>
        <strong class="metric-card__value">{{ $deliveredQty }} / {{ $totalQty }}</strong>
      </div>
    </div>
  </div>

  <div class="row g-4 mb-4">
    <div class="col-xl-8">
      <div class="card border-0 shadow-sm">
        <div class="card-body p-4">
          <div class="section-heading mb-4">
            <span class="section-heading__icon"><i class="bi bi-info-circle"></i></span>
            <div>
              <h2 class="section-heading__title mb-1">Informations générales</h2>
              <p class="section-heading__text mb-0">Vue d’ensemble du client, du statut de paiement et de la livraison.</p>
            </div>
          </div>

          <div class="info-grid">
            <div class="info-tile">
              <span class="info-tile__label">Client</span>
              <strong class="info-tile__value">{{ optional($sale->client)->name ?? 'Client non renseigné' }}</strong>
            </div>
            <div class="info-tile">
              <span class="info-tile__label">Date</span>
              <strong class="info-tile__value">{{ optional($sale->sold_at)->format('d/m/Y') }}</strong>
            </div>
            <div class="info-tile">
              <span class="info-tile__label">Paiement</span>
              <strong class="info-tile__value">@include('components.status-badge', ['value' => $sale->status])</strong>
            </div>
            <div class="info-tile">
              <span class="info-tile__label">Livraison</span>
              <strong class="info-tile__value">@include('components.status-badge', ['value' => $deliveryState])</strong>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="col-xl-4">
      <div class="card border-0 shadow-sm h-100">
        <div class="card-body p-4">
          <div class="section-heading mb-4">
            <span class="section-heading__icon"><i class="bi bi-clipboard-data"></i></span>
            <div>
              <h2 class="section-heading__title mb-1">Synthèse</h2>
              <p class="section-heading__text mb-0">Repères rapides avant paiement ou livraison.</p>
            </div>
          </div>

          <div class="summary-list">
            <div class="summary-list__item">
              <span>Articles</span>
              <strong>{{ $sale->items->count() }}</strong>
            </div>
            <div class="summary-list__item">
              <span>Quantité totale</span>
              <strong>{{ $totalQty }}</strong>
            </div>
            <div class="summary-list__item">
              <span>Quantité restante à livrer</span>
              <strong>{{ $remainingDelivery }}</strong>
            </div>
            <div class="summary-list__item">
              <span>Nombre de paiements</span>
              <strong>{{ $payments->count() }}</strong>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="row g-4">
    <div class="col-xl-7">
      <div class="card border-0 shadow-sm">
        <div class="card-body p-4">
          <div class="section-heading mb-4">
            <span class="section-heading__icon"><i class="bi bi-bag"></i></span>
            <div>
              <h2 class="section-heading__title mb-1">Articles</h2>
              <p class="section-heading__text mb-0">Détail de chaque produit vendu, livré et facturé.</p>
            </div>
          </div>

          <div class="table-shell">
            <div class="table-responsive">
              <table class="table sale-items-table align-middle mb-0">
                <thead>
                  <tr>
                    <th>Produit</th>
                    <th class="text-end">Qté</th>
                    <th class="text-end">Livré</th>
                    <th class="text-end">PU</th>
                    <th class="text-end">Sous-total</th>
                  </tr>
                </thead>
                <tbody>
                  @foreach($sale->items as $item)
                    <tr>
                      <td>
                        @if(optional($item->product)->image_url)
                          <div class="mb-2">
                            <button
                              type="button"
                              class="sale-show-thumb-button"
                              data-image-src="{{ $item->product->image_url }}"
                              data-image-title="{{ optional($item->product)->name ?? 'Produit' }}">
                              <img src="{{ $item->product->image_url }}" alt="{{ optional($item->product)->name ?? 'Produit' }}" class="sale-show-thumb">
                            </button>
                          </div>
                        @endif
                        <div class="fw-semibold">{{ optional($item->product)->name ?? 'Produit supprimé' }}</div>
                        <div class="small text-muted">Réf. {{ optional($item->product)->sku ?? '-' }}</div>
                      </td>
                      <td class="text-end">{{ $item->qty }}</td>
                      <td class="text-end">{{ $item->delivered_qty }}</td>
                      <td class="text-end">{{ number_format((float) $item->unit_price, 2, ',', ' ') }} GNF</td>
                      <td class="text-end fw-semibold">{{ number_format((float) $item->subtotal, 2, ',', ' ') }} GNF</td>
                    </tr>
                  @endforeach
                </tbody>
                <tfoot>
                  <tr>
                    <td colspan="4" class="text-end fw-semibold">Total</td>
                    <td class="text-end fw-semibold">{{ number_format($total, 2, ',', ' ') }} GNF</td>
                  </tr>
                </tfoot>
              </table>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="col-xl-5 d-flex flex-column gap-4">
      <div class="card border-0 shadow-sm">
        <div class="card-body p-4">
          <div class="section-heading mb-4">
            <span class="section-heading__icon"><i class="bi bi-cash-coin"></i></span>
            <div>
              <h2 class="section-heading__title mb-1">Paiements</h2>
              <p class="section-heading__text mb-0">Encaissement et historique de paiement de cette vente.</p>
            </div>
          </div>

          <div class="payment-stats mb-3">
            <div class="payment-stats__item">
              <span>Payé</span>
              <strong>{{ number_format($paidAmount, 2, ',', ' ') }} GNF</strong>
            </div>
            <div class="payment-stats__item">
              <span>Reste</span>
              <strong>{{ number_format($remainingAmount, 2, ',', ' ') }} GNF</strong>
            </div>
          </div>

          @can('process payments')
          @if($remainingAmount > 0)
            <form id="sale-payment-form" method="post" action="{{ route('sales.payments.store', $sale) }}" class="row g-3 mb-4">
              @csrf
              <div class="col-md-6">
                <label class="form-label">Montant</label>
                <input id="sale-amount" type="text" inputmode="decimal" name="amount" class="form-control amount-input" data-money-helper="sale-amount-helper" placeholder="Montant" required max="{{ $remainingAmount }}">
                <div class="form-text text-muted" id="sale-amount-helper"></div>
              </div>
              <div class="col-md-6">
                <label class="form-label">Date</label>
                <input type="date" name="paid_at" class="form-control" value="{{ now()->format('Y-m-d') }}" required>
              </div>
              <div class="col-md-6">
                <label class="form-label">Méthode</label>
                <input name="method" class="form-control" placeholder="Méthode">
              </div>
              <div class="col-md-6">
                <label class="form-label">Notes</label>
                <input name="notes" class="form-control" placeholder="Notes">
              </div>
              <div class="col-12">
                <small id="saleAmountError" class="text-danger d-none">
                  Montant supérieur au reste à payer ({{ number_format($remainingAmount, 2, ',', ' ') }} GNF).
                </small>
              </div>
              <div class="col-12 d-grid">
                <button id="sale-payment-submit" class="btn btn-primary">
                  <i class="bi bi-plus-circle me-1"></i> Ajouter un paiement
                </button>
              </div>
            </form>
          @endif
          @endcan

          @if($payments->isEmpty())
            <div class="empty-panel">
              <i class="bi bi-wallet2"></i>
              <span>Aucun paiement enregistré.</span>
            </div>
          @else
            <div class="history-list">
              @foreach($payments as $payment)
                <div class="history-list__item">
                  <div>
                    <div class="fw-semibold">{{ optional($payment->paid_at)->format('d/m/Y') }}</div>
                    <div class="small text-muted">{{ $payment->method ?? 'Méthode non renseignée' }}</div>
                  </div>
                  <div class="text-end">
                    <div class="fw-semibold text-success">{{ number_format((float) $payment->amount, 2, ',', ' ') }} GNF</div>
                    <div class="small text-muted">{{ $payment->notes ?: 'Sans note' }}</div>
                  </div>
                </div>
              @endforeach
            </div>
          @endif
        </div>
      </div>

      <div class="card border-0 shadow-sm">
        <div class="card-body p-4">
          <div class="section-heading mb-4">
            <span class="section-heading__icon"><i class="bi bi-truck"></i></span>
            <div>
              <h2 class="section-heading__title mb-1">Livraison</h2>
              <p class="section-heading__text mb-0">Déclare les quantités expédiées et finalise la livraison.</p>
            </div>
          </div>

          @can('manage sales')
          @if($remainingDelivery > 0)
            <form method="post" action="{{ route('sales.deliver', $sale) }}">
              @csrf
              <div class="delivery-list mb-3">
                @foreach($sale->items as $item)
                  @php $remaining = max(0, $item->qty - (int) $item->delivered_qty); @endphp
                  <div class="delivery-list__item">
                    <div>
                      <div class="fw-semibold">{{ optional($item->product)->name ?? 'Produit supprimé' }}</div>
                      <div class="small text-muted">Reste à livrer: {{ $remaining }}</div>
                    </div>
                    <div class="delivery-list__controls">
                      <input type="hidden" name="items[{{ $loop->index }}][item_id]" value="{{ $item->id }}">
                      <input type="number" name="items[{{ $loop->index }}][qty]" class="form-control" min="0" max="{{ $remaining }}" value="0">
                    </div>
                  </div>
                @endforeach
              </div>

              <div class="row g-3 mb-3">
                <div class="col-md-6">
                  <label class="form-label">Date</label>
                  <input type="date" name="delivered_at" class="form-control" value="{{ now()->format('Y-m-d') }}">
                </div>
                <div class="col-md-6">
                  <label class="form-label">Transporteur</label>
                  <input name="carrier" class="form-control" placeholder="Transporteur">
                </div>
              </div>

              <div class="d-grid">
                <button class="btn btn-primary">
                  <i class="bi bi-check2-circle me-1"></i> Enregistrer la livraison
                </button>
              </div>
            </form>
          @else
            <div class="empty-panel empty-panel--success">
              <i class="bi bi-check2-circle"></i>
              <span>Livraison terminée.</span>
            </div>
          @endif
          @endcan
        </div>
      </div>
    </div>
  </div>
</div>

<div class="sale-image-viewer" id="saleImageViewer" hidden>
  <div class="sale-image-viewer__backdrop" data-close-sale-image-viewer></div>
  <div class="sale-image-viewer__dialog" role="dialog" aria-modal="true" aria-labelledby="saleImageViewerTitle">
    <button type="button" class="sale-image-viewer__close" aria-label="Fermer" data-close-sale-image-viewer>
      <i class="bi bi-x-lg"></i>
    </button>
    <div class="sale-image-viewer__body">
      <img src="" alt="" id="saleImageViewerImg" class="sale-image-viewer__img">
    </div>
    <div class="sale-image-viewer__footer">
      <div class="fw-semibold" id="saleImageViewerTitle"></div>
    </div>
  </div>
</div>
@endsection

@push('body')
<script>
document.addEventListener('DOMContentLoaded', function () {
  const form = document.getElementById('sale-payment-form');
  if (form) {
    const amount = form.querySelector('input[name="amount"]');
    const helper = document.getElementById('sale-amount-helper');
    const submit = document.getElementById('sale-payment-submit');
    const max = parseFloat(amount.getAttribute('max') || '0');
    const err = document.getElementById('saleAmountError');

    const validate = function () {
      const raw = String(amount.value || '').replace(/\s+/g, '').replace(',', '.').replace(/[^0-9.-]/g, '');
      const value = parseFloat(raw || '0');
      const invalid = value > max;
      amount.classList.toggle('is-invalid', invalid);
      if (err) err.classList.toggle('d-none', !invalid);
      if (submit) submit.disabled = invalid;
    };

    const formatMoney = function (value) {
      if (value === undefined || value === null) return '';
      const cleaned = String(value).replace(/\s+/g, '').replace(',', '.').replace(/[^0-9.-]/g, '');
      const number = parseFloat(cleaned);
      if (isNaN(number)) return '';
      return number.toLocaleString('fr-FR', { minimumFractionDigits: 2, maximumFractionDigits: 2 }) + ' GNF';
    };

    const handleInput = function () {
      if (helper) helper.textContent = formatMoney(amount.value);
      validate();
    };

    amount.addEventListener('input', handleInput);
    handleInput();
  }

  const viewer = document.getElementById('saleImageViewer');
  const viewerImg = document.getElementById('saleImageViewerImg');
  const viewerTitle = document.getElementById('saleImageViewerTitle');
  const thumbButtons = document.querySelectorAll('.sale-show-thumb-button');

  const closeViewer = function () {
    if (!viewer) return;
    viewer.hidden = true;
    document.body.classList.remove('sale-image-viewer-open');
    if (viewerImg) {
      viewerImg.src = '';
      viewerImg.alt = '';
    }
    if (viewerTitle) {
      viewerTitle.textContent = '';
    }
  };

  thumbButtons.forEach(function (button) {
    button.addEventListener('click', function () {
      if (!viewer || !viewerImg || !viewerTitle) return;
      viewerImg.src = button.dataset.imageSrc || '';
      viewerImg.alt = button.dataset.imageTitle || 'Image produit';
      viewerTitle.textContent = button.dataset.imageTitle || 'Image produit';
      viewer.hidden = false;
      document.body.classList.add('sale-image-viewer-open');
    });
  });

  viewer?.querySelectorAll('[data-close-sale-image-viewer]').forEach(function (node) {
    node.addEventListener('click', closeViewer);
  });

  document.addEventListener('keydown', function (event) {
    if (event.key === 'Escape' && viewer && !viewer.hidden) {
      closeViewer();
    }
  });
});
</script>
@endpush

@push('styles')
<style>
  .sale-hero {
    background:
      radial-gradient(circle at top right, rgba(255, 255, 255, 0.32), transparent 30%),
      linear-gradient(135deg, #10233b 0%, #0f766e 56%, #d97706 100%);
    color: #fff;
  }

  .sale-hero__eyebrow {
    display: inline-block;
    padding: .35rem .75rem;
    border-radius: 999px;
    background: rgba(255, 255, 255, 0.16);
    font-size: .78rem;
    font-weight: 700;
    letter-spacing: .08em;
    text-transform: uppercase;
  }

  .sale-hero__title {
    font-size: clamp(2rem, 3vw, 2.8rem);
    font-weight: 800;
  }

  .sale-hero__text {
    color: rgba(255, 255, 255, 0.84);
  }

  .sale-hero__actions {
    display: flex;
    flex-wrap: wrap;
    gap: .75rem;
    align-items: flex-start;
  }

  .metric-card {
    height: 100%;
    padding: 1.2rem 1.25rem;
    border-radius: 1.25rem;
    border: 1px solid #dbe4ee;
    background: #fff;
    box-shadow: 0 10px 24px rgba(15, 23, 42, 0.06);
  }

  .metric-card__label {
    display: block;
    margin-bottom: .5rem;
    color: #64748b;
    font-size: .88rem;
    text-transform: uppercase;
    letter-spacing: .05em;
  }

  .metric-card__value {
    font-size: 1.45rem;
    color: #0f172a;
  }

  .metric-card--success {
    background: linear-gradient(135deg, #f0fdf4, #ecfdf5);
  }

  .metric-card--danger {
    background: linear-gradient(135deg, #fff1f2, #fef2f2);
  }

  .metric-card--info {
    background: linear-gradient(135deg, #eff6ff, #ecfeff);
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

  .info-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
    gap: 1rem;
  }

  .info-tile {
    padding: 1rem 1.1rem;
    border: 1px solid #e2e8f0;
    border-radius: 1rem;
    background: #f8fafc;
  }

  .info-tile__label {
    display: block;
    margin-bottom: .45rem;
    font-size: .84rem;
    color: #64748b;
    text-transform: uppercase;
    letter-spacing: .05em;
  }

  .info-tile__value {
    color: #0f172a;
  }

  .summary-list {
    display: grid;
    gap: .8rem;
  }

  .summary-list__item {
    display: flex;
    justify-content: space-between;
    gap: 1rem;
    padding: .95rem 1rem;
    border-radius: 1rem;
    background: linear-gradient(135deg, #ffffff, #f8fafc);
    border: 1px solid #dbe4ee;
    color: #475569;
  }

  .summary-list__item strong {
    color: #0f172a;
  }

  .table-shell {
    border: 1px solid #e2e8f0;
    border-radius: 1.2rem;
    overflow: hidden;
  }

  .sale-items-table thead th,
  .sale-items-table tfoot td {
    background: #f8fafc;
  }

  .sale-items-table thead th {
    font-size: .82rem;
    color: #64748b;
    text-transform: uppercase;
    letter-spacing: .06em;
  }

  .sale-show-thumb-button {
    padding: 0;
    border: 0;
    background: transparent;
    line-height: 0;
    border-radius: 1rem;
  }

  .sale-show-thumb {
    width: 52px;
    height: 52px;
    border-radius: 1rem;
    object-fit: cover;
    background: #e2e8f0;
    flex: 0 0 auto;
  }

  .sale-show-thumb-button:focus-visible {
    outline: 3px solid rgba(59, 130, 246, 0.35);
    outline-offset: 3px;
  }

  .sale-show-thumb--placeholder {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    color: #64748b;
    font-size: 1rem;
  }

  .sale-image-viewer-open {
    overflow: hidden;
  }

  .sale-image-viewer {
    position: fixed;
    inset: 0;
    z-index: 1080;
  }

  .sale-image-viewer__backdrop {
    position: absolute;
    inset: 0;
    background: rgba(15, 23, 42, 0.76);
    backdrop-filter: blur(4px);
  }

  .sale-image-viewer__dialog {
    position: relative;
    z-index: 1;
    max-width: min(92vw, 960px);
    margin: 4vh auto;
    background: #fff;
    border-radius: 1.5rem;
    overflow: hidden;
    box-shadow: 0 30px 80px rgba(15, 23, 42, 0.28);
  }

  .sale-image-viewer__close {
    position: absolute;
    top: 1rem;
    right: 1rem;
    z-index: 2;
    width: 42px;
    height: 42px;
    border: 0;
    border-radius: 999px;
    background: rgba(15, 23, 42, 0.72);
    color: #fff;
  }

  .sale-image-viewer__body {
    padding: 1.25rem;
    background: linear-gradient(135deg, #f8fafc, #e2e8f0);
  }

  .sale-image-viewer__img {
    display: block;
    width: 100%;
    max-height: 72vh;
    object-fit: contain;
    border-radius: 1rem;
    background: #fff;
  }

  .sale-image-viewer__footer {
    padding: 1rem 1.25rem 1.25rem;
  }

  .payment-stats {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: .8rem;
  }

  .payment-stats__item {
    padding: .95rem 1rem;
    border-radius: 1rem;
    border: 1px solid #dbe4ee;
    background: #f8fafc;
  }

  .payment-stats__item span {
    display: block;
    margin-bottom: .35rem;
    color: #64748b;
    font-size: .84rem;
  }

  .payment-stats__item strong {
    color: #0f172a;
  }

  .history-list,
  .delivery-list {
    display: grid;
    gap: .85rem;
  }

  .history-list__item,
  .delivery-list__item {
    display: flex;
    justify-content: space-between;
    gap: 1rem;
    padding: 1rem 1.05rem;
    border-radius: 1rem;
    border: 1px solid #dbe4ee;
    background: linear-gradient(135deg, #ffffff, #f8fafc);
  }

  .delivery-list__controls {
    width: 110px;
    flex: 0 0 auto;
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

  .empty-panel--success {
    background: #f0fdf4;
    border-style: solid;
    border-color: #bbf7d0;
    color: #166534;
  }

  @media (max-width: 767.98px) {
    .sale-hero__actions,
    .history-list__item,
    .delivery-list__item {
      flex-direction: column;
    }

    .payment-stats {
      grid-template-columns: 1fr;
    }

    .delivery-list__controls {
      width: 100%;
    }
  }
</style>
@endpush
