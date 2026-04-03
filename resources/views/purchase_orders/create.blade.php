@extends('layouts.master')

@section('title', 'Nouvelle commande fournisseur')

@php
    $selectedSupplier = old('supplier_id');
    $oldItems = old('items', []);
    $supplierMap = $suppliers->mapWithKeys(function ($supplier) {
        return [
            $supplier->id => [
                'id' => $supplier->id,
                'name' => $supplier->name,
                'phone' => $supplier->phone,
                'email' => $supplier->email,
            ],
        ];
    });
    $productMap = $products->mapWithKeys(function ($product) {
        return [
            $product->id => [
                'id' => $product->id,
                'name' => $product->name,
                'sku' => $product->sku,
                'image_url' => $product->image_url,
                'price' => (float) $product->purchase_price,
                'stock' => (int) $product->stock,
            ],
        ];
    });
@endphp

@section('content')
<div class="purchase-create-page py-4">
  @include('components.flash')

  <div class="purchase-hero card border-0 shadow-sm overflow-hidden mb-4">
    <div class="card-body p-4 p-lg-5">
      <div class="d-flex flex-column flex-xl-row justify-content-between align-items-xl-center gap-4">
        <div>
          <span class="purchase-hero__eyebrow">Achats</span>
          <h1 class="purchase-hero__title mb-2">Nouvelle commande fournisseur</h1>
          <p class="purchase-hero__text mb-0">Sélectionne le fournisseur, ajoute les produits et prépare la commande sans dépendance Livewire.</p>
        </div>
        <div class="purchase-hero__meta">
          <span>Produits disponibles</span>
          <strong>{{ $products->count() }}</strong>
        </div>
      </div>
    </div>
  </div>

  <form method="POST" action="{{ route('purchase-orders.store') }}">
    @csrf
    <input type="hidden" name="supplier_id" id="po-supplier-id" value="{{ $selectedSupplier }}">

    <div class="card border-0 shadow-sm mb-4">
      <div class="card-body p-4">
        <div class="section-heading mb-4">
          <span class="section-heading__icon"><i class="bi bi-truck"></i></span>
          <div>
            <h2 class="section-heading__title mb-1">Fournisseur</h2>
            <p class="section-heading__text mb-0">Recherche locale par nom, téléphone ou email, avec création rapide en modale.</p>
          </div>
        </div>

        <div class="row g-4 align-items-start">
          <div class="col-xl-6">
            <label for="po-supplier-search" class="form-label fw-semibold">Rechercher un fournisseur</label>
            <div class="d-flex gap-2">
              <input
                type="text"
                id="po-supplier-search"
                class="form-control form-control-lg"
                placeholder="Tape un nom, un email ou un numéro"
                autocomplete="off"
              >
              <button type="button" class="btn btn-outline-primary px-4" data-bs-toggle="modal" data-bs-target="#quickSupplierModal">
                <i class="bi bi-person-plus me-1"></i> Nouveau
              </button>
            </div>
          </div>
          <div class="col-xl-6">
            <label for="po-notes" class="form-label fw-semibold">Notes</label>
            <textarea name="notes" id="po-notes" rows="3" class="form-control" placeholder="Informations complémentaires sur la commande">{{ old('notes') }}</textarea>
          </div>
          <div class="col-12">
            <label class="form-label fw-semibold">Résultats</label>
            <div id="po-supplier-results" class="entity-results @error('supplier_id') is-invalid @enderror"></div>
            @error('supplier_id')
              <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
          </div>
        </div>
      </div>
    </div>

    <div class="row g-4 purchase-workspace">
      <div class="col-xl-6">
        <div class="card border-0 shadow-sm h-100">
          <div class="card-body p-4">
            <div class="section-heading mb-4">
              <span class="section-heading__icon"><i class="bi bi-search"></i></span>
              <div>
                <h2 class="section-heading__title mb-1">Produits</h2>
                <p class="section-heading__text mb-0">Cherche un produit puis clique dessus pour l’ajouter à la commande.</p>
              </div>
            </div>

            <div class="mb-3">
              <label for="po-product-search" class="form-label fw-semibold">Rechercher un produit</label>
              <input
                type="text"
                id="po-product-search"
                class="form-control form-control-lg"
                placeholder="Tape un nom ou une référence"
                autocomplete="off"
              >
            </div>

            <div>
              <label class="form-label fw-semibold">Résultats</label>
              <div id="po-product-results" class="product-results"></div>
            </div>
          </div>
        </div>
      </div>

      <div class="col-xl-6">
        <div class="card border-0 shadow-sm h-100">
          <div class="card-body p-4">
            <div class="section-heading mb-4">
              <span class="section-heading__icon"><i class="bi bi-cart3"></i></span>
              <div>
                <h2 class="section-heading__title mb-1">Commande</h2>
                <p class="section-heading__text mb-0">Ajuste les quantités et les prix d’achat avant validation.</p>
              </div>
            </div>

            <div class="order-summary mb-4">
              <div class="order-summary__item">
                <span>Fournisseur</span>
                <strong id="selected-supplier-label">{{ $selectedSupplier ? (($supplierMap[$selectedSupplier]['name'] ?? 'Fournisseur')) : 'Aucun' }}</strong>
              </div>
              <div class="order-summary__item">
                <span>Articles</span>
                <strong id="po-items-count">{{ count($oldItems) }}</strong>
              </div>
              <div class="order-summary__item">
                <span>Total</span>
                <strong id="po-total-side">0,00 GNF</strong>
              </div>
            </div>

            @if($errors->has('items'))
              <div class="alert alert-danger py-2 px-3">{{ $errors->first('items') }}</div>
            @endif

            <div class="table-shell">
              <div class="table-responsive">
                <table class="table align-middle order-items-table mb-0">
                  <thead>
                    <tr>
                      <th>Produit</th>
                      <th style="width: 110px;">Qté</th>
                      <th style="width: 150px;">PU achat</th>
                      <th style="width: 150px;">Sous-total</th>
                      <th style="width: 60px;"></th>
                    </tr>
                  </thead>
                  <tbody id="po-items-body">
                    @foreach($oldItems as $index => $item)
                      @php
                        $productId = (int) ($item['product_id'] ?? 0);
                        $product = $products->firstWhere('id', $productId);
                        $name = $product?->name ?? 'Produit';
                        $qty = max(1, (int) ($item['qty'] ?? 1));
                        $unitPrice = (float) ($item['unit_price'] ?? ($product?->purchase_price ?? 0));
                      @endphp
                      <tr data-product-id="{{ $productId }}">
                        <td>
                          <div class="d-flex align-items-center gap-3">
                            @if($product?->image_url)
                              <img src="{{ $product->image_url }}" alt="{{ $name }}" class="order-item-thumb">
                            @else
                              <span class="order-item-thumb order-item-thumb--placeholder">
                                <i class="bi bi-box-seam"></i>
                              </span>
                            @endif
                            <div class="fw-semibold">{{ $name }}</div>
                          </div>
                          <div class="small text-muted">Réf. {{ $product?->sku ?? '-' }}</div>
                          <input type="hidden" name="items[{{ $index }}][product_id]" value="{{ $productId }}">
                        </td>
                        <td>
                          <input type="number" min="1" name="items[{{ $index }}][qty]" value="{{ $qty }}" class="form-control item-qty @error("items.$index.qty") is-invalid @enderror" required>
                          @error("items.$index.qty")
                            <div class="invalid-feedback">{{ $message }}</div>
                          @enderror
                        </td>
                        <td>
                          <input type="number" min="0" step="0.01" name="items[{{ $index }}][unit_price]" value="{{ $unitPrice }}" class="form-control item-price @error("items.$index.unit_price") is-invalid @enderror" required>
                          @error("items.$index.unit_price")
                            <div class="invalid-feedback">{{ $message }}</div>
                          @enderror
                        </td>
                        <td><div class="item-subtotal fw-semibold">{{ number_format($qty * $unitPrice, 2, ',', ' ') }}</div></td>
                        <td class="text-end">
                          <button type="button" class="btn btn-outline-danger btn-sm remove-po-item">
                            <i class="bi bi-trash"></i>
                          </button>
                        </td>
                      </tr>
                    @endforeach
                  </tbody>
                  <tfoot>
                    <tr>
                      <td colspan="3" class="text-end fw-semibold">Total</td>
                      <td><span id="po-total" class="fs-5 fw-bold">0,00</span></td>
                      <td></td>
                    </tr>
                  </tfoot>
                </table>
              </div>
            </div>

            <div class="d-grid d-sm-flex gap-2 mt-4">
              <button type="submit" class="btn btn-primary btn-lg flex-fill">
                <i class="bi bi-check2-circle me-1"></i> Enregistrer la commande
              </button>
              <a href="{{ route('purchase-orders.index') }}" class="btn btn-outline-secondary btn-lg flex-fill">Annuler</a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </form>
</div>

<div class="modal fade" id="quickSupplierModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 shadow-lg">
      <div class="modal-header border-0 pb-0">
        <div>
          <h2 class="modal-title fs-4 fw-bold mb-1">Nouveau fournisseur</h2>
          <p class="text-muted mb-0">Ajoute rapidement un fournisseur sans quitter la commande.</p>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
      </div>
      <div class="modal-body pt-3">
        <form id="quick-supplier-form" class="row g-3">
          <div class="col-12">
            <label class="form-label fw-semibold">Nom</label>
            <input type="text" name="name" class="form-control" required>
            <div class="invalid-feedback" data-error-for="name"></div>
          </div>
          <div class="col-md-6">
            <label class="form-label fw-semibold">Téléphone</label>
            <input type="text" name="phone" class="form-control" required>
            <div class="invalid-feedback" data-error-for="phone"></div>
          </div>
          <div class="col-md-6">
            <label class="form-label fw-semibold">Email</label>
            <input type="text" name="email" class="form-control">
            <div class="invalid-feedback" data-error-for="email"></div>
          </div>
          <div class="col-12">
            <label class="form-label fw-semibold">Adresse</label>
            <input type="text" name="address" class="form-control">
            <div class="invalid-feedback" data-error-for="address"></div>
          </div>
          <div class="col-12">
            <label class="form-label fw-semibold">Notes</label>
            <textarea name="notes" rows="3" class="form-control"></textarea>
            <div class="invalid-feedback" data-error-for="notes"></div>
          </div>
          <div class="col-12">
            <div id="quick-supplier-feedback" class="small"></div>
          </div>
        </form>
      </div>
      <div class="modal-footer border-0 pt-0">
        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Annuler</button>
        <button type="button" class="btn btn-primary" id="quick-supplier-submit">
          <i class="bi bi-check2-circle me-1"></i> Créer le fournisseur
        </button>
      </div>
    </div>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
  const supplierSearch = document.getElementById('po-supplier-search');
  const supplierIdInput = document.getElementById('po-supplier-id');
  const supplierResults = document.getElementById('po-supplier-results');
  const selectedSupplierLabel = document.getElementById('selected-supplier-label');
  const quickSupplierModalEl = document.getElementById('quickSupplierModal');
  const quickSupplierModal = quickSupplierModalEl ? new bootstrap.Modal(quickSupplierModalEl) : null;
  const quickSupplierForm = document.getElementById('quick-supplier-form');
  const quickSupplierSubmit = document.getElementById('quick-supplier-submit');
  const quickSupplierFeedback = document.getElementById('quick-supplier-feedback');

  const productSearch = document.getElementById('po-product-search');
  const productResults = document.getElementById('po-product-results');
  const itemsBody = document.getElementById('po-items-body');
  const totalLabel = document.getElementById('po-total');
  const totalSideLabel = document.getElementById('po-total-side');
  const itemsCountLabel = document.getElementById('po-items-count');

  const suppliers = Object.values(@json($supplierMap));
  const products = @json($productMap->values()->keyBy('id'));
  let nextIndex = {{ count($oldItems) }};

  const formatMoney = function (value) {
    return Number(value || 0).toLocaleString('fr-FR', {
      minimumFractionDigits: 2,
      maximumFractionDigits: 2
    });
  };

  const clearSupplierErrors = function () {
    quickSupplierForm.querySelectorAll('.form-control').forEach(function (input) {
      input.classList.remove('is-invalid');
    });
    quickSupplierForm.querySelectorAll('[data-error-for]').forEach(function (node) {
      node.textContent = '';
    });
    quickSupplierFeedback.className = 'small';
    quickSupplierFeedback.textContent = '';
  };

  const renderSupplierResults = function () {
    const term = (supplierSearch.value || '').trim().toLowerCase();
    const currentValue = String(supplierIdInput.value || '');
    const filteredSuppliers = suppliers.filter(function (supplier) {
      if (!term) {
        return true;
      }
      return [supplier.name, supplier.phone, supplier.email]
        .filter(Boolean)
        .some(function (value) {
          return String(value).toLowerCase().includes(term);
        });
    }).slice(0, 6);

    supplierResults.innerHTML = '';

    if (!filteredSuppliers.length) {
      supplierResults.innerHTML = '<div class="entity-results__empty">Aucun fournisseur trouvé.</div>';
      return;
    }

    filteredSuppliers.forEach(function (supplier) {
      const button = document.createElement('button');
      button.type = 'button';
      button.className = 'entity-result' + (String(supplier.id) === currentValue ? ' is-selected' : '');
      button.innerHTML = `
        <span class="entity-result__name">${supplier.name}</span>
        <span class="entity-result__meta">${supplier.phone || 'Sans téléphone'}${supplier.email ? ' · ' + supplier.email : ''}</span>
      `;
      button.addEventListener('click', function () {
        supplierIdInput.value = supplier.id;
        supplierSearch.value = supplier.name;
        selectedSupplierLabel.textContent = supplier.name;
        renderSupplierResults();
      });
      supplierResults.appendChild(button);
    });
  };

  const renderProductResults = function () {
    const term = (productSearch.value || '').trim().toLowerCase();
    const filteredProducts = Object.values(products).filter(function (product) {
      if (!term) {
        return true;
      }
      return [product.name, product.sku, String(product.id)]
        .filter(Boolean)
        .some(function (value) {
          return String(value).toLowerCase().includes(term);
        });
    });

    productResults.innerHTML = '';

    if (!filteredProducts.length) {
      productResults.innerHTML = '<div class="product-results__empty">Aucun produit trouvé.</div>';
      return;
    }

    filteredProducts.forEach(function (product) {
      const button = document.createElement('button');
      button.type = 'button';
      button.className = 'product-result';
      button.innerHTML = `
        <span class="product-result__media">
          ${product.image_url ? `<img src="${product.image_url}" alt="${product.name}" class="product-result__image">` : '<span class="product-result__placeholder"><i class="bi bi-box-seam"></i></span>'}
        </span>
        <span class="product-result__content">
          <span class="product-result__name">${product.name}</span>
          <span class="product-result__meta">${product.sku ? 'Réf: ' + product.sku + ' · ' : ''}Stock: ${product.stock} · Achat: ${formatMoney(product.price)} GNF</span>
        </span>
      `;
      button.addEventListener('click', function () {
        addProduct(product.id);
      });
      productResults.appendChild(button);
    });
  };

  const updateSupplierSummary = function () {
    const currentValue = String(supplierIdInput.value || '');
    const selectedSupplier = suppliers.find(function (supplier) {
      return String(supplier.id) === currentValue;
    });
    selectedSupplierLabel.textContent = selectedSupplier ? selectedSupplier.name : 'Aucun';
  };

  const updateTotals = function () {
    let total = 0;
    const rows = itemsBody.querySelectorAll('tr');

    rows.forEach(function (row) {
      const qtyInput = row.querySelector('.item-qty');
      const priceInput = row.querySelector('.item-price');
      const subtotalLabel = row.querySelector('.item-subtotal');
      const subtotal = Number(qtyInput.value || 0) * Number(priceInput.value || 0);

      subtotalLabel.textContent = formatMoney(subtotal);
      total += subtotal;
    });

    totalLabel.textContent = formatMoney(total);
    totalSideLabel.textContent = formatMoney(total) + ' GNF';
    itemsCountLabel.textContent = rows.length;
  };

  const bindRow = function (row) {
    row.querySelector('.item-qty').addEventListener('input', updateTotals);
    row.querySelector('.item-price').addEventListener('input', updateTotals);
    row.querySelector('.remove-po-item').addEventListener('click', function () {
      row.remove();
      updateTotals();
    });
  };

  const createRow = function (product) {
    const row = document.createElement('tr');
    row.dataset.productId = product.id;
    row.innerHTML = `
      <td>
        <div class="d-flex align-items-center gap-3">
          ${product.image_url
            ? `<img src="${product.image_url}" alt="${product.name}" class="order-item-thumb">`
            : `<span class="order-item-thumb order-item-thumb--placeholder"><i class="bi bi-box-seam"></i></span>`}
          <div class="fw-semibold">${product.name}</div>
        </div>
        <div class="small text-muted">Réf. ${product.sku || '-'}</div>
        <input type="hidden" name="items[${nextIndex}][product_id]" value="${product.id}">
      </td>
      <td>
        <input type="number" min="1" name="items[${nextIndex}][qty]" value="1" class="form-control item-qty" required>
      </td>
      <td>
        <input type="number" min="0" step="0.01" name="items[${nextIndex}][unit_price]" value="${product.price}" class="form-control item-price" required>
      </td>
      <td><div class="item-subtotal fw-semibold">${formatMoney(product.price)}</div></td>
      <td class="text-end">
        <button type="button" class="btn btn-outline-danger btn-sm remove-po-item">
          <i class="bi bi-trash"></i>
        </button>
      </td>
    `;
    nextIndex += 1;
    bindRow(row);
    return row;
  };

  const addProduct = function (productId) {
    if (!productId || !products[productId]) {
      return;
    }

    const existingRow = itemsBody.querySelector(`tr[data-product-id="${productId}"]`);
    if (existingRow) {
      const qtyInput = existingRow.querySelector('.item-qty');
      qtyInput.value = Number(qtyInput.value || 0) + 1;
      updateTotals();
      return;
    }

    itemsBody.appendChild(createRow(products[productId]));
    updateTotals();
    productSearch.value = '';
    renderProductResults();
  };

  const appendSupplier = function (supplier) {
    const exists = suppliers.some(function (existingSupplier) {
      return String(existingSupplier.id) === String(supplier.id);
    });
    if (!exists) {
      suppliers.unshift(supplier);
    }
    supplierIdInput.value = supplier.id;
    supplierSearch.value = supplier.name;
    selectedSupplierLabel.textContent = supplier.name;
    renderSupplierResults();
    updateSupplierSummary();
  };

  const submitQuickSupplier = async function () {
    clearSupplierErrors();
    quickSupplierSubmit.disabled = true;
    quickSupplierSubmit.innerHTML = '<span class="spinner-border spinner-border-sm me-2" aria-hidden="true"></span>Création...';

    try {
      const response = await fetch('{{ route('purchase-orders.quick-suppliers.store') }}', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'Accept': 'application/json',
          'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
        },
        body: JSON.stringify(Object.fromEntries(new FormData(quickSupplierForm).entries())),
      });

      const payload = await response.json();

      if (!response.ok) {
        if (payload.errors) {
          Object.entries(payload.errors).forEach(function ([field, messages]) {
            const input = quickSupplierForm.querySelector('[name="' + field + '"]');
            const error = quickSupplierForm.querySelector('[data-error-for="' + field + '"]');
            if (input) input.classList.add('is-invalid');
            if (error) error.textContent = messages[0];
          });
        }
        quickSupplierFeedback.className = 'small text-danger';
        quickSupplierFeedback.textContent = payload.message || 'Impossible de créer le fournisseur.';
        return;
      }

      appendSupplier(payload.supplier);
      quickSupplierForm.reset();
      quickSupplierModal.hide();
    } catch (error) {
      quickSupplierFeedback.className = 'small text-danger';
      quickSupplierFeedback.textContent = 'Une erreur réseau est survenue.';
    } finally {
      quickSupplierSubmit.disabled = false;
      quickSupplierSubmit.innerHTML = '<i class="bi bi-check2-circle me-1"></i> Créer le fournisseur';
    }
  };

  supplierSearch.addEventListener('input', function () {
    if (!supplierSearch.value.trim()) {
      supplierIdInput.value = '';
      updateSupplierSummary();
    }
    renderSupplierResults();
  });
  productSearch.addEventListener('input', renderProductResults);
  quickSupplierSubmit.addEventListener('click', submitQuickSupplier);
  quickSupplierForm.addEventListener('submit', function (event) {
    event.preventDefault();
    submitQuickSupplier();
  });
  quickSupplierModalEl.addEventListener('hidden.bs.modal', function () {
    clearSupplierErrors();
    quickSupplierForm.reset();
  });

  itemsBody.querySelectorAll('tr').forEach(bindRow);

  if (supplierIdInput.value) {
    const selectedSupplier = suppliers.find(function (supplier) {
      return String(supplier.id) === String(supplierIdInput.value);
    });
    if (selectedSupplier && !supplierSearch.value.trim()) {
      supplierSearch.value = selectedSupplier.name;
    }
  }

  renderSupplierResults();
  renderProductResults();
  updateSupplierSummary();
  updateTotals();
});
</script>

@push('styles')
<style>
  .purchase-hero {
    background:
      radial-gradient(circle at top right, rgba(255, 255, 255, 0.3), transparent 32%),
      linear-gradient(135deg, #10233b 0%, #0f766e 55%, #d97706 100%);
    color: #fff;
  }

  .purchase-hero__eyebrow {
    display: inline-block;
    padding: .35rem .75rem;
    border-radius: 999px;
    background: rgba(255, 255, 255, 0.16);
    font-size: .78rem;
    font-weight: 700;
    letter-spacing: .08em;
    text-transform: uppercase;
  }

  .purchase-hero__title {
    font-size: clamp(2rem, 3vw, 2.7rem);
    font-weight: 800;
  }

  .purchase-hero__text {
    color: rgba(255, 255, 255, 0.84);
  }

  .purchase-hero__meta {
    min-width: 170px;
    padding: 1rem 1.1rem;
    border-radius: 1rem;
    background: rgba(10, 16, 29, 0.22);
    text-align: center;
  }

  .purchase-hero__meta span {
    display: block;
    margin-bottom: .25rem;
    color: rgba(255, 255, 255, 0.72);
    font-size: .84rem;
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

  .entity-results,
  .product-results {
    display: grid;
    gap: .75rem;
    min-height: 4.5rem;
  }

  .entity-result,
  .product-result {
    width: 100%;
    border: 1px solid #dbe4ee;
    border-radius: 1rem;
    text-align: left;
    transition: transform .18s ease, border-color .18s ease, box-shadow .18s ease;
  }

  .entity-result {
    display: flex;
    flex-direction: column;
    gap: .2rem;
    padding: 1rem 1.1rem;
    background: #fff;
  }

  .entity-result:hover {
    transform: translateY(-1px);
    border-color: #38bdf8;
    box-shadow: 0 12px 24px rgba(15, 23, 42, 0.08);
  }

  .entity-result.is-selected {
    border-color: #0f766e;
    background: linear-gradient(135deg, #ecfeff, #f0fdf4);
  }

  .entity-result__name,
  .product-result__name {
    font-weight: 700;
    color: #0f172a;
  }

  .entity-result__meta,
  .entity-results__empty,
  .product-result__meta,
  .product-results__empty {
    color: #64748b;
    font-size: .92rem;
  }

  .entity-results__empty,
  .product-results__empty {
    padding: 1rem 1.1rem;
    border: 1px dashed #cbd5e1;
    border-radius: 1rem;
    background: #f8fafc;
  }

  .product-result {
    display: flex;
    align-items: center;
    gap: .9rem;
    padding: 1rem 1.1rem;
    background: linear-gradient(135deg, #ffffff, #f8fafc);
  }

  .product-result:hover {
    transform: translateY(-1px);
    border-color: #f59e0b;
    box-shadow: 0 12px 24px rgba(15, 23, 42, 0.08);
  }

  .product-result__content {
    flex: 1;
    min-width: 0;
  }

  .product-result__image,
  .product-result__placeholder {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 56px;
    height: 56px;
    border-radius: 1rem;
    background: #e2e8f0;
    object-fit: cover;
  }

  .product-result__placeholder {
    color: #64748b;
    font-size: 1.1rem;
  }

  .order-item-thumb {
    width: 52px;
    height: 52px;
    border-radius: 1rem;
    object-fit: cover;
    background: #e2e8f0;
    flex: 0 0 auto;
  }

  .order-item-thumb--placeholder {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    color: #64748b;
    font-size: 1rem;
  }

  .order-summary {
    display: grid;
    gap: .8rem;
  }

  .order-summary__item {
    display: flex;
    justify-content: space-between;
    gap: 1rem;
    padding: .95rem 1rem;
    border-radius: 1rem;
    border: 1px solid #dbe4ee;
    background: linear-gradient(135deg, #ffffff, #f8fafc);
  }

  .table-shell {
    border: 1px solid #e2e8f0;
    border-radius: 1.2rem;
    overflow: hidden;
  }

  .order-items-table thead th,
  .order-items-table tfoot td {
    background: #f8fafc;
  }
</style>
@endpush
@endsection
