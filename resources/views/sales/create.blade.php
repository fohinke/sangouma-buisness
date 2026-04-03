@extends('layouts.master')

@section('title', 'Nouvelle vente')

@php
    $selectedClient = old('client_id');
    $oldItems = old('items', []);
    $clientMap = $clients->mapWithKeys(function ($client) {
        return [
            $client->id => [
                'id' => $client->id,
                'name' => $client->name,
                'phone' => $client->phone,
                'email' => $client->email,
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
                'price' => (float) $product->sale_price,
                'stock' => (int) $product->stock,
            ],
        ];
    });
@endphp

@section('content')
<div class="sales-create-page py-4">
  @include('components.flash')

  <div class="sales-hero card border-0 shadow-sm overflow-hidden mb-4">
    <div class="card-body p-4 p-lg-5">
      <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-4">
        <div>
          <span class="sales-hero__eyebrow">Ventes</span>
          <h1 class="sales-hero__title mb-2">Nouvelle vente</h1>
          <p class="sales-hero__text mb-0">Recherche à gauche, panier à droite. Le flux est pensé pour sélectionner vite et encaisser sans détour.</p>
        </div>
        <div class="sales-hero__badge">
          <span class="sales-hero__badge-label">Produits disponibles</span>
          <strong>{{ $products->count() }}</strong>
        </div>
      </div>
    </div>
  </div>

  <form method="POST" action="{{ route('sales.store') }}" id="sale-create-form">
    @csrf
    <input type="hidden" name="client_id" id="sale-client-id" value="{{ $selectedClient }}">

    <div class="card border-0 shadow-sm mb-4">
      <div class="card-body p-4">
        <div class="section-heading mb-4">
          <span class="section-heading__icon"><i class="bi bi-person-check"></i></span>
          <div>
            <h2 class="section-heading__title mb-1">Client</h2>
            <p class="section-heading__text mb-0">Recherche par nom, téléphone ou email, puis sélection directe.</p>
          </div>
        </div>

        <div class="row g-4 align-items-start">
          <div class="col-xl-6">
            <label for="sale-client-search" class="form-label fw-semibold">Rechercher un client</label>
            <div class="d-flex gap-2">
              <input
                type="text"
                id="sale-client-search"
                class="form-control form-control-lg"
                placeholder="Tape un nom, un email ou un numéro"
                autocomplete="off"
              >
              <button type="button" class="btn btn-outline-primary px-4" data-bs-toggle="modal" data-bs-target="#quickClientModal">
                <i class="bi bi-person-plus me-1"></i> Nouveau
              </button>
            </div>
          </div>
          <div class="col-xl-6">
            <label for="sale-notes" class="form-label fw-semibold">Notes</label>
            <textarea name="notes" id="sale-notes" rows="3" class="form-control" placeholder="Informations complémentaires sur la vente">{{ old('notes') }}</textarea>
          </div>
          <div class="col-12">
            <label class="form-label fw-semibold">Résultats</label>
            <div id="sale-client-results" class="client-results @error('client_id') is-invalid @enderror"></div>
            @error('client_id')
              <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
          </div>
        </div>
      </div>
    </div>

    <div class="row g-4 sales-workspace">
      <div class="col-xl-6">
        <div class="card border-0 shadow-sm sales-catalog-card">
          <div class="card-body p-4">
            <div class="section-heading mb-4">
              <span class="section-heading__icon"><i class="bi bi-search"></i></span>
              <div>
                <h2 class="section-heading__title mb-1">Produits</h2>
                <p class="section-heading__text mb-0">Cherche un produit puis clique sur son résultat pour l’ajouter au panier.</p>
              </div>
            </div>

            <div class="mb-3">
              <label for="sale-product-search" class="form-label fw-semibold">Rechercher un produit</label>
              <input
                type="text"
                id="sale-product-search"
                class="form-control form-control-lg"
                placeholder="Tape un nom ou une référence"
                autocomplete="off"
              >
            </div>

            <div>
              <label class="form-label fw-semibold">Résultats</label>
              <div id="sale-product-results" class="product-results"></div>
            </div>
          </div>
        </div>
      </div>

      <div class="col-xl-6">
        <div class="card border-0 shadow-sm sales-cart-card">
          <div class="card-body p-4">
            <div class="section-heading mb-4">
              <span class="section-heading__icon"><i class="bi bi-cart3"></i></span>
              <div>
                <h2 class="section-heading__title mb-1">Panier</h2>
                <p class="section-heading__text mb-0">Ajuste les quantités et les prix, puis valide la vente.</p>
              </div>
            </div>

            <div class="cart-summary mb-4">
              <div class="cart-summary__item">
                <span>Client</span>
                <strong id="selected-client-label">{{ $selectedClient ? (($clientMap[$selectedClient]['name'] ?? 'Client')) : 'Aucun' }}</strong>
              </div>
              <div class="cart-summary__item">
                <span>Articles</span>
                <strong id="sale-items-count">{{ count($oldItems) }}</strong>
              </div>
              <div class="cart-summary__item">
                <span>Total</span>
                <strong id="sale-total-side">0,00 GNF</strong>
              </div>
            </div>

            @if($errors->has('items'))
              <div class="alert alert-danger py-2 px-3">{{ $errors->first('items') }}</div>
            @endif

            <div class="cart-table-wrap">
              <div class="table-responsive">
                <table class="table align-middle sales-items-table mb-0">
                  <thead>
                    <tr>
                      <th>Produit</th>
                      <th style="width: 110px;">Qté</th>
                      <th style="width: 150px;">PU</th>
                      <th style="width: 150px;">Sous-total</th>
                      <th style="width: 60px;"></th>
                    </tr>
                  </thead>
                  <tbody id="sale-items-body">
                    @foreach($oldItems as $index => $item)
                      @php
                        $productId = (int) ($item['product_id'] ?? 0);
                        $product = $products->firstWhere('id', $productId);
                        $name = $product?->name ?? 'Produit';
                        $stock = (int) ($product?->stock ?? 0);
                        $qty = max(1, (int) ($item['qty'] ?? 1));
                        $unitPrice = (float) ($item['unit_price'] ?? ($product?->sale_price ?? 0));
                      @endphp
                      <tr data-product-id="{{ $productId }}">
                        <td>
                          <div class="fw-semibold">{{ $name }}</div>
                          <div class="small text-muted">Stock disponible: {{ $stock }}</div>
                          <input type="hidden" name="items[{{ $index }}][product_id]" value="{{ $productId }}">
                          @error("items.$index.product_id")
                            <div class="text-danger small mt-1">{{ $message }}</div>
                          @enderror
                        </td>
                        <td>
                          <input type="number" min="1" max="{{ max($stock, 1) }}" name="items[{{ $index }}][qty]" value="{{ $qty }}" class="form-control item-qty @error("items.$index.qty") is-invalid @enderror" required>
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
                        <td>
                          <div class="item-subtotal fw-semibold">{{ number_format($qty * $unitPrice, 2, ',', ' ') }}</div>
                        </td>
                        <td class="text-end">
                          <button type="button" class="btn btn-outline-danger btn-sm remove-sale-item">
                            <i class="bi bi-trash"></i>
                          </button>
                        </td>
                      </tr>
                    @endforeach
                  </tbody>
                  <tfoot>
                    <tr>
                      <td colspan="3" class="text-end fw-semibold">Total</td>
                      <td><span id="sale-total" class="fs-5 fw-bold">0,00</span></td>
                      <td></td>
                    </tr>
                  </tfoot>
                </table>
              </div>
            </div>

            <div class="d-grid d-sm-flex gap-2 mt-4">
              <button type="submit" class="btn btn-primary btn-lg flex-fill">
                <i class="bi bi-check2-circle me-1"></i> Enregistrer la vente
              </button>
              <a href="{{ route('sales.index') }}" class="btn btn-outline-secondary btn-lg flex-fill">Annuler</a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </form>
</div>

<div class="modal fade" id="quickClientModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 shadow-lg">
      <div class="modal-header border-0 pb-0">
        <div>
          <h2 class="modal-title fs-4 fw-bold mb-1">Nouveau client</h2>
          <p class="text-muted mb-0">Ajoute rapidement un client sans quitter la vente.</p>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
      </div>
      <div class="modal-body pt-3">
        <form id="quick-client-form" class="row g-3">
          <div class="col-12">
            <label for="quick-client-name" class="form-label fw-semibold">Nom</label>
            <input type="text" id="quick-client-name" name="name" class="form-control" required>
            <div class="invalid-feedback" data-error-for="name"></div>
          </div>
          <div class="col-md-6">
            <label for="quick-client-phone" class="form-label fw-semibold">Téléphone</label>
            <input type="text" id="quick-client-phone" name="phone" class="form-control" required>
            <div class="invalid-feedback" data-error-for="phone"></div>
          </div>
          <div class="col-md-6">
            <label for="quick-client-email" class="form-label fw-semibold">Email</label>
            <input type="text" id="quick-client-email" name="email" class="form-control">
            <div class="invalid-feedback" data-error-for="email"></div>
          </div>
          <div class="col-12">
            <label for="quick-client-address" class="form-label fw-semibold">Adresse</label>
            <input type="text" id="quick-client-address" name="address" class="form-control">
            <div class="invalid-feedback" data-error-for="address"></div>
          </div>
          <div class="col-12">
            <label for="quick-client-notes" class="form-label fw-semibold">Notes</label>
            <textarea id="quick-client-notes" name="notes" rows="3" class="form-control"></textarea>
            <div class="invalid-feedback" data-error-for="notes"></div>
          </div>
          <div class="col-12">
            <div id="quick-client-feedback" class="small"></div>
          </div>
        </form>
      </div>
      <div class="modal-footer border-0 pt-0">
        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Annuler</button>
        <button type="button" class="btn btn-primary" id="quick-client-submit">
          <i class="bi bi-check2-circle me-1"></i> Créer le client
        </button>
      </div>
    </div>
  </div>
</div>

<script>
  document.addEventListener('DOMContentLoaded', function () {
    const clientSearch = document.getElementById('sale-client-search');
    const clientIdInput = document.getElementById('sale-client-id');
    const clientResults = document.getElementById('sale-client-results');
    const selectedClientLabel = document.getElementById('selected-client-label');
    const quickClientModalEl = document.getElementById('quickClientModal');
    const quickClientModal = quickClientModalEl ? new bootstrap.Modal(quickClientModalEl) : null;
    const quickClientForm = document.getElementById('quick-client-form');
    const quickClientSubmit = document.getElementById('quick-client-submit');
    const quickClientFeedback = document.getElementById('quick-client-feedback');

    const productSearch = document.getElementById('sale-product-search');
    const productResults = document.getElementById('sale-product-results');
    const itemsBody = document.getElementById('sale-items-body');
    const totalLabel = document.getElementById('sale-total');
    const totalSideLabel = document.getElementById('sale-total-side');
    const itemsCountLabel = document.getElementById('sale-items-count');

    const clients = Object.values(@json($clientMap));
    const products = @json($productMap->values()->keyBy('id'));
    let nextIndex = {{ count($oldItems) }};

    const formatMoney = function (value) {
      return Number(value || 0).toLocaleString('fr-FR', {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2
      });
    };

    const clearQuickClientErrors = function () {
      quickClientForm.querySelectorAll('.form-control').forEach(function (input) {
        input.classList.remove('is-invalid');
      });
      quickClientForm.querySelectorAll('[data-error-for]').forEach(function (node) {
        node.textContent = '';
      });
      quickClientFeedback.className = 'small';
      quickClientFeedback.textContent = '';
    };

    const renderClientResults = function () {
      const term = (clientSearch.value || '').trim().toLowerCase();
      const currentValue = String(clientIdInput.value || '');
      const filteredClients = clients.filter(function (client) {
        if (!term) {
          return true;
        }

        return [client.name, client.phone, client.email]
          .filter(Boolean)
          .some(function (value) {
            return String(value).toLowerCase().includes(term);
          });
      });

      clientResults.innerHTML = '';

      if (!filteredClients.length) {
        clientResults.innerHTML = '<div class="client-results__empty">Aucun client trouvé.</div>';
        return;
      }

      filteredClients.forEach(function (client) {
        const button = document.createElement('button');
        button.type = 'button';
        button.className = 'client-result' + (String(client.id) === currentValue ? ' is-selected' : '');
        button.innerHTML = `
          <span class="client-result__name">${client.name}</span>
          <span class="client-result__meta">${client.phone || 'Sans téléphone'}${client.email ? ' · ' + client.email : ''}</span>
        `;
        button.addEventListener('click', function () {
          clientIdInput.value = client.id;
          clientSearch.value = client.name;
          selectedClientLabel.textContent = client.name;
          quickClientFeedback.textContent = '';
          renderClientResults();
        });
        clientResults.appendChild(button);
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
            <span class="product-result__meta">${product.sku ? 'Réf: ' + product.sku + ' · ' : ''}Stock: ${product.stock} · Prix: ${formatMoney(product.price)} GNF</span>
          </span>
        `;
        button.addEventListener('click', function () {
          addProduct(product.id);
        });
        productResults.appendChild(button);
      });
    };

    const updateClientSummary = function () {
      const currentValue = String(clientIdInput.value || '');
      const selectedClient = clients.find(function (client) {
        return String(client.id) === currentValue;
      });

      selectedClientLabel.textContent = selectedClient ? selectedClient.name : 'Aucun';
    };

    const updateTotals = function () {
      let total = 0;
      const rows = itemsBody.querySelectorAll('tr');

      rows.forEach(function (row) {
        const qtyInput = row.querySelector('.item-qty');
        const priceInput = row.querySelector('.item-price');
        const subtotalLabel = row.querySelector('.item-subtotal');

        const qty = Number(qtyInput.value || 0);
        const price = Number(priceInput.value || 0);
        const subtotal = qty * price;

        subtotalLabel.textContent = formatMoney(subtotal);
        total += subtotal;
      });

      totalLabel.textContent = formatMoney(total);
      totalSideLabel.textContent = formatMoney(total) + ' GNF';
      itemsCountLabel.textContent = rows.length;
    };

    const bindRow = function (row) {
      const qtyInput = row.querySelector('.item-qty');
      const priceInput = row.querySelector('.item-price');
      const removeButton = row.querySelector('.remove-sale-item');

      qtyInput.addEventListener('input', updateTotals);
      priceInput.addEventListener('input', updateTotals);

      removeButton.addEventListener('click', function () {
        row.remove();
        updateTotals();
      });
    };

    const createRow = function (product) {
      const row = document.createElement('tr');
      row.dataset.productId = product.id;
      row.innerHTML = `
        <td>
          <div class="fw-semibold">${product.name}</div>
          <div class="small text-muted">Stock disponible: ${product.stock}</div>
          <input type="hidden" name="items[${nextIndex}][product_id]" value="${product.id}">
        </td>
        <td>
          <input type="number" min="1" max="${Math.max(product.stock, 1)}" name="items[${nextIndex}][qty]" value="1" class="form-control item-qty" required>
        </td>
        <td>
          <input type="number" min="0" step="0.01" name="items[${nextIndex}][unit_price]" value="${product.price}" class="form-control item-price" required>
        </td>
        <td>
          <div class="item-subtotal fw-semibold">${formatMoney(product.price)}</div>
        </td>
        <td class="text-end">
          <button type="button" class="btn btn-outline-danger btn-sm remove-sale-item">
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

    const appendClient = function (client) {
      const exists = clients.some(function (existingClient) {
        return String(existingClient.id) === String(client.id);
      });

      if (!exists) {
        clients.unshift(client);
      }

      clientIdInput.value = client.id;
      clientSearch.value = client.name;
      selectedClientLabel.textContent = client.name;
      renderClientResults();
      updateClientSummary();
    };

    const submitQuickClient = async function () {
      clearQuickClientErrors();
      quickClientSubmit.disabled = true;
      quickClientSubmit.innerHTML = '<span class="spinner-border spinner-border-sm me-2" aria-hidden="true"></span>Création...';

      try {
        const response = await fetch('{{ route('sales.quick-clients.store') }}', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
          },
          body: JSON.stringify(Object.fromEntries(new FormData(quickClientForm).entries())),
        });

        const payload = await response.json();

        if (!response.ok) {
          if (payload.errors) {
            Object.entries(payload.errors).forEach(function ([field, messages]) {
              const input = quickClientForm.querySelector('[name="' + field + '"]');
              const error = quickClientForm.querySelector('[data-error-for="' + field + '"]');
              if (input) {
                input.classList.add('is-invalid');
              }
              if (error) {
                error.textContent = messages[0];
              }
            });
          }

          quickClientFeedback.className = 'small text-danger';
          quickClientFeedback.textContent = payload.message || 'Impossible de créer le client.';
          return;
        }

        appendClient(payload.client);
        quickClientForm.reset();
        quickClientFeedback.className = 'small text-success';
        quickClientFeedback.textContent = payload.message || 'Client créé.';
        quickClientModal.hide();
      } catch (error) {
        quickClientFeedback.className = 'small text-danger';
        quickClientFeedback.textContent = 'Une erreur réseau est survenue.';
      } finally {
        quickClientSubmit.disabled = false;
        quickClientSubmit.innerHTML = '<i class="bi bi-check2-circle me-1"></i> Créer le client';
      }
    };

    clientSearch.addEventListener('input', function () {
      if (!clientSearch.value.trim()) {
        clientIdInput.value = '';
        updateClientSummary();
      }

      renderClientResults();
    });

    productSearch.addEventListener('input', renderProductResults);
    quickClientSubmit.addEventListener('click', submitQuickClient);

    quickClientForm.addEventListener('submit', function (event) {
      event.preventDefault();
      submitQuickClient();
    });

    quickClientModalEl.addEventListener('hidden.bs.modal', function () {
      clearQuickClientErrors();
      quickClientForm.reset();
    });

    itemsBody.querySelectorAll('tr').forEach(bindRow);

    if (clientIdInput.value) {
      const selectedClient = clients.find(function (client) {
        return String(client.id) === String(clientIdInput.value);
      });

      if (selectedClient && !clientSearch.value.trim()) {
        clientSearch.value = selectedClient.name;
      }
    }

    renderClientResults();
    renderProductResults();
    updateClientSummary();
    updateTotals();
  });
</script>

<style>
  .sales-hero {
    background:
      radial-gradient(circle at top right, rgba(255, 255, 255, 0.35), transparent 32%),
      linear-gradient(135deg, #15314b 0%, #0f766e 55%, #d97706 100%);
    color: #fff;
  }

  .sales-hero__eyebrow {
    display: inline-block;
    padding: .35rem .75rem;
    border-radius: 999px;
    background: rgba(255, 255, 255, 0.16);
    font-size: .78rem;
    font-weight: 700;
    letter-spacing: .08em;
    text-transform: uppercase;
  }

  .sales-hero__title {
    font-size: clamp(2rem, 3vw, 2.8rem);
    font-weight: 800;
  }

  .sales-hero__text {
    max-width: 680px;
    color: rgba(255, 255, 255, 0.86);
  }

  .sales-hero__badge {
    min-width: 190px;
    padding: 1rem 1.2rem;
    border-radius: 1.25rem;
    background: rgba(10, 16, 29, 0.22);
    backdrop-filter: blur(8px);
    text-align: center;
  }

  .sales-hero__badge-label {
    display: block;
    margin-bottom: .35rem;
    font-size: .85rem;
    color: rgba(255, 255, 255, 0.74);
  }

  .sales-hero__badge strong {
    font-size: 2rem;
    line-height: 1;
  }

  .section-heading {
    display: flex;
    align-items: flex-start;
    gap: 1rem;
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
    font-size: 1.2rem;
  }

  .section-heading__title {
    font-size: 1.1rem;
    font-weight: 800;
    color: #0f172a;
  }

  .section-heading__text {
    color: #64748b;
  }

  .sales-catalog-card,
  .sales-cart-card {
    min-height: 100%;
  }

  .cart-summary {
    display: grid;
    gap: .8rem;
    margin-bottom: 1rem;
  }

  .cart-summary__item {
    display: flex;
    justify-content: space-between;
    gap: 1rem;
    padding: 1rem 1.15rem;
    border-radius: 1rem;
    background: linear-gradient(135deg, #f8fafc, #eef2ff);
    border: 1px solid #dbe4ee;
    color: #475569;
  }

  .cart-summary__item strong {
    color: #0f172a;
    text-align: right;
  }

  .cart-table-wrap {
    border: 1px solid #e2e8f0;
    border-radius: 1.2rem;
    overflow: hidden;
    background: #fff;
  }

  .sales-items-table thead th {
    font-size: .82rem;
    color: #64748b;
    text-transform: uppercase;
    letter-spacing: .06em;
    border-bottom-width: 1px;
    background: #f8fafc;
  }

  .sales-items-table tbody tr:last-child td {
    border-bottom: 0;
  }

  .client-results,
  .product-results {
    display: grid;
    gap: .75rem;
    min-height: 4.5rem;
  }

  .client-result,
  .product-result {
    width: 100%;
    border: 1px solid #dbe4ee;
    border-radius: 1rem;
    text-align: left;
    transition: transform .18s ease, border-color .18s ease, box-shadow .18s ease;
  }

  .client-result {
    display: flex;
    flex-direction: column;
    align-items: flex-start;
    gap: .2rem;
    padding: 1rem 1.1rem;
    background: #fff;
  }

  .client-result:hover {
    transform: translateY(-1px);
    border-color: #38bdf8;
    box-shadow: 0 12px 24px rgba(15, 23, 42, 0.08);
  }

  .client-result.is-selected {
    border-color: #0f766e;
    background: linear-gradient(135deg, #ecfeff, #f0fdf4);
    box-shadow: 0 12px 28px rgba(15, 118, 110, 0.12);
  }

  .client-result__name,
  .product-result__name {
    font-weight: 700;
    color: #0f172a;
  }

  .client-result__meta,
  .client-results__empty,
  .product-result__meta,
  .product-results__empty {
    color: #64748b;
    font-size: .92rem;
  }

  .client-results__empty,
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
    display: block;
    min-width: 0;
    flex: 1;
  }

  .product-result__media {
    flex: 0 0 auto;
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
    overflow: hidden;
  }

  .product-result__placeholder {
    color: #64748b;
    font-size: 1.1rem;
  }

  @media (min-width: 1200px) {
    .sales-workspace {
      align-items: stretch;
    }

    .sales-cart-card .card-body,
    .sales-catalog-card .card-body {
      min-height: 100%;
    }
  }
</style>
@endsection
