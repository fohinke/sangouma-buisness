@extends('layouts.master')

@section('title', 'Ajouter un credit')

@php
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
@endphp

@section('content')
@include('components.flash')

<div class="container-fluid px-0">
  <div class="row g-4">
    <div class="col-12">
      <div class="card border-0 shadow-sm overflow-hidden">
        <div class="card-body p-0">
          <div class="row g-0 align-items-stretch">
            <div class="col-xl-8">
              <div class="p-3 p-lg-4 text-white h-100" style="background: linear-gradient(135deg, #1e1b4b 0%, #1d4ed8 55%, #38bdf8 100%);">
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
                  <div class="d-flex align-items-center gap-3">
                    <div class="rounded-4 d-inline-flex align-items-center justify-content-center flex-shrink-0" style="width: 52px; height: 52px; background: rgba(255,255,255,.16);">
                      <i class="bi bi-wallet2 fs-4"></i>
                    </div>
                    <div>
                      <span class="badge rounded-pill text-bg-light text-primary mb-1">Credits clients</span>
                      <h1 class="h4 mb-1 fw-bold">Ajouter un credit exceptionnel</h1>
                      <p class="mb-0 text-white-50 small">Selectionnez le client puis saisissez le montant.</p>
                    </div>
                  </div>

                  <a href="{{ route('client-credits.index') }}" class="btn btn-light btn-sm text-primary fw-semibold">
                    <i class="bi bi-arrow-left me-1"></i> Retour a la liste
                  </a>
                </div>
              </div>
            </div>

            <div class="col-xl-4 bg-light">
              <div class="p-3 p-lg-4 h-100 d-flex flex-column justify-content-center">
                <div class="small text-uppercase fw-semibold text-primary mb-2">Points de controle</div>
                <div class="small text-muted mb-1">Le client doit etre selectionne avant l'enregistrement.</div>
                <div class="small text-muted mb-1">Le montant est normalise automatiquement.</div>
                <div class="small text-muted">La date du credit peut etre ajustee si besoin.</div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="col-12">
      <form method="post" action="{{ route('client-credits.store') }}">
        @csrf

        <div class="row g-4">
          <div class="col-xl-8">
            <div class="card border-0 shadow-sm">
              <div class="card-body p-4 p-lg-5">
                <div class="d-flex align-items-center justify-content-between mb-4">
                  <div>
                    <div class="text-uppercase small fw-semibold text-primary mb-1">Saisie</div>
                    <h2 class="h4 mb-0 fw-bold">Informations du credit</h2>
                  </div>
                  <div class="rounded-pill px-3 py-2 bg-primary-subtle text-primary small fw-semibold">
                    Formulaire principal
                  </div>
                </div>

                <div class="row g-4">
                  <div class="col-md-6">
                    <div class="d-flex align-items-center justify-content-between gap-3 mb-2">
                      <label class="form-label fw-semibold mb-0">Client</label>
                      <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#quickClientModal">
                        <i class="bi bi-person-plus me-1"></i> Nouveau client
                      </button>
                    </div>
                    <input type="hidden" name="client_id" id="client_id_field" value="{{ old('client_id') }}">
                    <div class="rounded-4 border p-3 bg-light-subtle">
                      <input
                        type="text"
                        id="client-search-input"
                        class="form-control form-control-lg"
                        placeholder="Chercher un client par nom, telephone ou email"
                        autocomplete="off">
                      <div id="client-search-results" class="client-results mt-3"></div>
                    </div>
                    <div id="selected-client-box" class="alert alert-info py-2 px-3 d-flex justify-content-between align-items-center mb-0 mt-3 d-none">
                      <span class="fw-semibold" id="selected-client-name"></span>
                      <button type="button" class="btn btn-sm btn-outline-secondary" id="reset-client">Changer</button>
                    </div>
                    @error('client_id')<div class="text-danger small mt-2">{{ $message }}</div>@enderror
                  </div>

                  <div class="col-md-3">
                    <label class="form-label fw-semibold">Montant (GNF)</label>
                    <input
                      type="text"
                      inputmode="decimal"
                      name="amount"
                      id="amount-create"
                      data-money-helper="amount-helper-create"
                      class="form-control form-control-lg amount-input"
                      required
                      value="{{ old('amount') }}"
                      placeholder="0">
                    <div class="form-text text-muted" id="amount-helper-create">Le montant est mis en forme automatiquement.</div>
                    @error('amount')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                  </div>

                  <div class="col-md-3">
                    <label class="form-label fw-semibold">Date credit</label>
                    <input
                      type="datetime-local"
                      name="credited_at"
                      class="form-control form-control-lg"
                      value="{{ old('credited_at') ?? now()->format('Y-m-d\TH:i') }}">
                    @error('credited_at')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                  </div>

                  <div class="col-md-4">
                    <label class="form-label fw-semibold">Methode</label>
                    <input
                      type="text"
                      name="method"
                      class="form-control form-control-lg"
                      value="{{ old('method') }}"
                      placeholder="Optionnel">
                    @error('method')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                  </div>

                  <div class="col-12">
                    <label class="form-label fw-semibold">Notes</label>
                    <textarea name="notes" class="form-control" rows="5" placeholder="Ajoutez ici les precisions utiles sur ce credit.">{{ old('notes') }}</textarea>
                    @error('notes')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                  </div>
                </div>

                @if($errors->any())
                  <div class="alert alert-danger mt-4 mb-0">
                    <div class="fw-semibold mb-2">Le formulaire contient des erreurs</div>
                    <ul class="mb-0 ps-3">
                      @foreach($errors->all() as $e)
                        <li>{{ $e }}</li>
                      @endforeach
                    </ul>
                  </div>
                @endif
              </div>
            </div>
          </div>

          <div class="col-xl-4">
            <div class="card border-0 shadow-sm sticky-top" style="top: 96px;">
              <div class="card-body p-4">
                <div class="text-uppercase small fw-semibold text-primary mb-1">Validation</div>
                <h2 class="h4 fw-bold mb-3">Pret a enregistrer</h2>
                <p class="text-muted mb-4">Verifiez la selection du client et le montant avant de valider.</p>

                <div class="rounded-4 bg-light p-3 mb-4">
                  <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="text-muted">Date proposee</span>
                    <strong>{{ now()->format('d/m/Y') }}</strong>
                  </div>
                  <div class="d-flex align-items-center justify-content-between">
                    <span class="text-muted">Etat</span>
                    <span class="badge text-bg-success">Pret</span>
                  </div>
                </div>

                <div class="rounded-4 border p-3 mb-4">
                  <div class="small text-uppercase text-muted mb-2">Conseil</div>
                  <div class="small text-muted">
                    Si le client n'existe pas encore, cree-le depuis la recherche puis finalise le credit dans le meme ecran.
                  </div>
                </div>

                <div class="d-grid gap-2">
                  <button class="btn btn-primary btn-lg">
                    <i class="bi bi-check2-circle me-1"></i> Enregistrer le credit
                  </button>
                  <a href="{{ route('client-credits.index') }}" class="btn btn-outline-secondary btn-lg">
                    Annuler
                  </a>
                </div>
              </div>
            </div>
          </div>
        </div>
      </form>
    </div>
  </div>
</div>

<div class="modal fade" id="quickClientModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 shadow-lg">
      <div class="modal-header border-0 pb-0">
        <div>
          <h2 class="modal-title fs-4 fw-bold mb-1">Nouveau client</h2>
          <p class="text-muted mb-0">Ajoute rapidement un client sans quitter le credit.</p>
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
            <label for="quick-client-phone" class="form-label fw-semibold">Telephone</label>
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
          <i class="bi bi-check2-circle me-1"></i> Creer le client
        </button>
      </div>
    </div>
  </div>
</div>
@endsection

@push('body')
<script>
  document.addEventListener('DOMContentLoaded', function() {
    const input = document.getElementById('client_id_field');
    const searchInput = document.getElementById('client-search-input');
    const resultsBox = document.getElementById('client-search-results');
    const box = document.getElementById('selected-client-box');
    const nameEl = document.getElementById('selected-client-name');
    const resetBtn = document.getElementById('reset-client');
    const quickClientModalEl = document.getElementById('quickClientModal');
    const quickClientModal = quickClientModalEl ? new bootstrap.Modal(quickClientModalEl) : null;
    const quickClientForm = document.getElementById('quick-client-form');
    const quickClientSubmit = document.getElementById('quick-client-submit');
    const quickClientFeedback = document.getElementById('quick-client-feedback');
    const clients = Object.values(@json($clientMap));
    const initialName = @json(optional($clients->firstWhere('id', old('client_id')))->name ?? '');

    if (input && input.value && initialName) {
      nameEl.textContent = initialName;
      box?.classList.remove('d-none');
      if (searchInput) {
        searchInput.value = initialName;
      }
    }

    resetBtn?.addEventListener('click', function () {
      if (input) input.value = '';
      if (searchInput) searchInput.value = '';
      box?.classList.add('d-none');
      nameEl.textContent = '';
      renderClientResults();
    });

    const clearQuickClientErrors = function () {
      quickClientForm?.querySelectorAll('.form-control').forEach(function (field) {
        field.classList.remove('is-invalid');
      });
      quickClientForm?.querySelectorAll('[data-error-for]').forEach(function (node) {
        node.textContent = '';
      });
      if (quickClientFeedback) {
        quickClientFeedback.className = 'small';
        quickClientFeedback.textContent = '';
      }
    };

    const selectClient = function (client) {
      if (input) {
        input.value = client.id || '';
      }

      if (client.name) {
        if (searchInput) {
          searchInput.value = client.name;
        }
        nameEl.textContent = client.name;
        box?.classList.remove('d-none');
      } else {
        box?.classList.add('d-none');
        nameEl.textContent = '';
      }
    };

    const renderClientResults = function () {
      if (!resultsBox) {
        return;
      }

      const term = (searchInput?.value || '').trim().toLowerCase();
      const currentId = String(input?.value || '');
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

      resultsBox.innerHTML = '';

      if (!filteredClients.length) {
        resultsBox.innerHTML = '<div class="client-results__empty">Aucun client trouve.</div>';
        return;
      }

      filteredClients.forEach(function (client) {
        const button = document.createElement('button');
        button.type = 'button';
        button.className = 'client-result' + (String(client.id) === currentId ? ' is-selected' : '');
        button.innerHTML = `
          <span class="client-result__name">${client.name}</span>
          <span class="client-result__meta">${client.phone || 'Sans telephone'}${client.email ? ' · ' + client.email : ''}</span>
        `;
        button.addEventListener('click', function () {
          selectClient(client);
          renderClientResults();
        });
        resultsBox.appendChild(button);
      });
    };

    const submitQuickClient = async function () {
      clearQuickClientErrors();

      if (!quickClientSubmit || !quickClientForm) {
        return;
      }

      quickClientSubmit.disabled = true;
      quickClientSubmit.innerHTML = '<span class="spinner-border spinner-border-sm me-2" aria-hidden="true"></span>Creation...';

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
              const currentInput = quickClientForm.querySelector('[name="' + field + '"]');
              const error = quickClientForm.querySelector('[data-error-for="' + field + '"]');

              if (currentInput) {
                currentInput.classList.add('is-invalid');
              }

              if (error) {
                error.textContent = messages[0];
              }
            });
          }

          quickClientFeedback.className = 'small text-danger';
          quickClientFeedback.textContent = payload.message || 'Impossible de creer le client.';
          return;
        }

        const exists = clients.some(function (client) {
          return String(client.id) === String((payload.client || {}).id);
        });

        if (!exists && payload.client) {
          clients.unshift(payload.client);
        }

        selectClient(payload.client || {});
        renderClientResults();
        quickClientForm.reset();
        quickClientFeedback.className = 'small text-success';
        quickClientFeedback.textContent = payload.message || 'Client cree.';
        quickClientModal?.hide();
      } catch (error) {
        quickClientFeedback.className = 'small text-danger';
        quickClientFeedback.textContent = 'Une erreur reseau est survenue.';
      } finally {
        quickClientSubmit.disabled = false;
        quickClientSubmit.innerHTML = '<i class="bi bi-check2-circle me-1"></i> Creer le client';
      }
    };

    quickClientSubmit?.addEventListener('click', submitQuickClient);

    quickClientForm?.addEventListener('submit', function (event) {
      event.preventDefault();
      submitQuickClient();
    });

    quickClientModalEl?.addEventListener('hidden.bs.modal', function () {
      clearQuickClientErrors();
      quickClientForm?.reset();
    });

    searchInput?.addEventListener('input', function () {
      if (!searchInput.value.trim() && input) {
        input.value = '';
        box?.classList.add('d-none');
        nameEl.textContent = '';
      }

      renderClientResults();
    });

    window.addEventListener('clientSelected', function(event) {
      const detail = event.detail || {};
      selectClient(detail);
      renderClientResults();
    });

    renderClientResults();
  });
</script>
@endpush
