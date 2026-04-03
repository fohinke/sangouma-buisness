@extends('layouts.master')

@section('title', 'Nouveau depot bancaire')

@section('content')
@include('components.flash')

<div class="container-fluid px-0">
  <div class="row g-4">
    <div class="col-12">
      <div class="card border-0 shadow-sm overflow-hidden">
        <div class="card-body p-0">
          <div class="row g-0 align-items-stretch">
            <div class="col-xl-8">
              <div class="p-4 text-white h-100" style="background: linear-gradient(135deg, #0f172a 0%, #1d4ed8 55%, #38bdf8 100%);">
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
                  <div class="d-flex align-items-center gap-3">
                    <div class="rounded-4 d-inline-flex align-items-center justify-content-center flex-shrink-0" style="width: 58px; height: 58px; background: rgba(255,255,255,.16);">
                      <i class="bi bi-bank2 fs-3"></i>
                    </div>
                    <div>
                      <span class="badge rounded-pill text-bg-light text-primary mb-2">Tresorerie</span>
                      <h1 class="h3 mb-1 fw-bold">Nouveau depot bancaire</h1>
                      <p class="mb-0 text-white-50">Saisissez le versement sans quitter le premier écran.</p>
                    </div>
                  </div>

                  <div class="d-flex flex-wrap gap-2">
                    <span class="badge rounded-pill px-3 py-2" style="background: rgba(255,255,255,.14);">Montant</span>
                    <span class="badge rounded-pill px-3 py-2" style="background: rgba(255,255,255,.14);">Banque</span>
                    <span class="badge rounded-pill px-3 py-2" style="background: rgba(255,255,255,.14);">Date</span>
                  </div>
                </div>
              </div>
            </div>

            <div class="col-xl-4 bg-light">
              <div class="p-4 h-100 d-flex flex-column justify-content-center">
                <div class="small text-uppercase fw-semibold text-primary mb-2">Accès rapide</div>
                <div class="d-flex flex-wrap gap-2">
                  <a href="{{ route('bank-deposits.index') }}" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left me-1"></i> Liste des depots
                  </a>
                  <span class="badge text-bg-success align-self-center">Pret a saisir</span>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="col-12">
      <form method="post" action="{{ route('bank-deposits.store') }}">
        @csrf

        <div class="row g-4">
          <div class="col-xl-8">
            <div class="card border-0 shadow-sm">
              <div class="card-body p-4 p-lg-5">
                <div class="d-flex align-items-center justify-content-between mb-4">
                  <div>
                    <div class="text-uppercase small fw-semibold text-primary mb-1">Informations principales</div>
                    <h2 class="h4 mb-0 fw-bold">Details du depot</h2>
                  </div>
                  <div class="rounded-pill px-3 py-2 bg-primary-subtle text-primary small fw-semibold">
                    Champs essentiels
                  </div>
                </div>

                <div class="row g-4">
                  <div class="col-md-4">
                    <label class="form-label fw-semibold">Reference</label>
                    <input type="text" name="reference" class="form-control form-control-lg" value="{{ old('reference') }}" placeholder="Optionnel">
                    <div class="form-text">Ex: DEP-20260331-001</div>
                    @error('reference')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                  </div>

                  <div class="col-md-4">
                    <label class="form-label fw-semibold">Banque</label>
                    <input type="text" name="bank_name" class="form-control form-control-lg" required value="{{ old('bank_name') }}" placeholder="Nom de la banque">
                    @error('bank_name')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                  </div>

                  <div class="col-md-4">
                    <label class="form-label fw-semibold">Compte</label>
                    <input type="text" name="account_number" class="form-control form-control-lg" value="{{ old('account_number') }}" placeholder="Optionnel">
                    @error('account_number')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                  </div>

                  <div class="col-md-4">
                    <label class="form-label fw-semibold">Montant (GNF)</label>
                    <input
                      type="text"
                      name="amount"
                      inputmode="decimal"
                      data-money-helper="deposit-amount-helper"
                      class="form-control form-control-lg amount-input"
                      required
                      value="{{ old('amount') }}"
                      placeholder="0">
                    <div class="form-text text-muted" id="deposit-amount-helper">Le montant sera formaté automatiquement.</div>
                    @error('amount')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                  </div>

                  <div class="col-md-4">
                    <label class="form-label fw-semibold">Date depot</label>
                    <input
                      type="datetime-local"
                      name="deposited_at"
                      class="form-control form-control-lg"
                      value="{{ old('deposited_at') ?? now()->format('Y-m-d\\TH:i') }}">
                    @error('deposited_at')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                  </div>

                  <div class="col-md-4">
                    <label class="form-label fw-semibold">Methode</label>
                    <input type="text" name="method" class="form-control form-control-lg" value="{{ old('method') }}" placeholder="Virement, espece, cheque...">
                    @error('method')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                  </div>

                  <div class="col-12">
                    <label class="form-label fw-semibold">Notes</label>
                    <textarea name="notes" class="form-control" rows="5" placeholder="Ajoutez ici toute precision utile sur le depot.">{{ old('notes') }}</textarea>
                    @error('notes')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                  </div>
                </div>
              </div>
            </div>
          </div>

          <div class="col-xl-4">
            <div class="card border-0 shadow-sm sticky-top" style="top: 96px;">
              <div class="card-body p-4">
                <div class="text-uppercase small fw-semibold text-primary mb-1">Validation</div>
                <h2 class="h4 fw-bold mb-3">Pret a enregistrer</h2>
                <p class="text-muted mb-4">Verifiez les informations ci-dessous puis enregistrez le depot bancaire.</p>

                <div class="rounded-4 bg-light p-3 mb-4">
                  <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="text-muted">Date proposee</span>
                    <strong>{{ now()->format('d/m/Y') }}</strong>
                  </div>
                  <div class="d-flex align-items-center justify-content-between">
                    <span class="text-muted">Statut</span>
                    <span class="badge text-bg-success">Pret a saisir</span>
                  </div>
                </div>

                <div class="rounded-4 border p-3 mb-4">
                  <div class="small text-uppercase text-muted mb-2">Bonnes pratiques</div>
                  <div class="small text-muted">
                    Ajoutez une reference pour le rapprochement bancaire, puis utilisez les notes pour préciser l'origine du depot.
                  </div>
                </div>

                <div class="d-grid gap-2">
                  <button class="btn btn-primary btn-lg">
                    <i class="bi bi-check2-circle me-1"></i> Enregistrer le depot
                  </button>
                  <a href="{{ route('bank-deposits.index') }}" class="btn btn-outline-secondary btn-lg">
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
@endsection
