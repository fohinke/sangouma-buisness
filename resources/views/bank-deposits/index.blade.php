@extends('layouts.master')

@section('title', 'Depots bancaires')

@section('content')
@include('components.flash')

<div class="container-fluid px-0">
  <div class="row g-4">
    <div class="col-12">
      <div class="card border-0 shadow-sm overflow-hidden">
        <div class="card-body p-0">
          <div class="row g-0">
            <div class="col-xl-8">
              <div class="p-4 text-white h-100" style="background: linear-gradient(135deg, #0f172a 0%, #14532d 52%, #22c55e 100%);">
                <span class="badge rounded-pill text-bg-light text-success mb-2">Tresorerie</span>
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
                  <div>
                    <h1 class="h3 fw-bold mb-1">Depots bancaires</h1>
                    <p class="mb-0 text-white-50 small">Suivez les versements et filtrez rapidement.</p>
                  </div>

                  <a href="{{ route('bank-deposits.create') }}" class="btn btn-light text-success fw-semibold">
                    <i class="bi bi-plus-circle me-1"></i> Nouveau depot
                  </a>
                </div>
              </div>
            </div>

            <div class="col-xl-4 bg-light">
              <div class="p-4 h-100 d-flex flex-column justify-content-center">
                <div class="small text-uppercase fw-semibold text-success mb-2">Vue rapide</div>
                <div class="text-muted">
                  Total filtre:
                  <strong class="text-dark">{{ number_format((float) $stats['total'], 0, ',', ' ') }} GNF</strong>
                </div>
                <div class="text-muted mt-2">
                  Dernier depot:
                  <strong class="text-dark">
                    {{ $stats['latest'] ? optional($stats['latest']->deposited_at)->format('d/m/Y') : 'Aucun' }}
                  </strong>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="col-12">
      <div class="row g-3">
        <div class="col-md-6 col-xl-3">
          <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
              <div class="small text-uppercase text-muted fw-semibold mb-2">Depots</div>
              <div class="display-6 fw-bold mb-1">{{ number_format((int) $stats['count'], 0, ',', ' ') }}</div>
              <div class="text-muted small">Nombre d'ecritures correspondant au filtre</div>
            </div>
          </div>
        </div>

        <div class="col-md-6 col-xl-3">
          <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
              <div class="small text-uppercase text-muted fw-semibold mb-2">Montant cumule</div>
              <div class="h3 fw-bold mb-1">{{ number_format((float) $stats['total'], 0, ',', ' ') }} GNF</div>
              <div class="text-muted small">Somme des depots visibles</div>
            </div>
          </div>
        </div>

        <div class="col-md-6 col-xl-3">
          <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
              <div class="small text-uppercase text-muted fw-semibold mb-2">Banques</div>
              <div class="display-6 fw-bold mb-1">{{ number_format((int) $stats['banks'], 0, ',', ' ') }}</div>
              <div class="text-muted small">Banques distinctes sur la selection</div>
            </div>
          </div>
        </div>

        <div class="col-md-6 col-xl-3">
          <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
              <div class="small text-uppercase text-muted fw-semibold mb-2">Dernier mouvement</div>
              <div class="h4 fw-bold mb-1">
                {{ $stats['latest'] ? number_format((float) $stats['latest']->amount, 0, ',', ' ') . ' GNF' : 'Aucun' }}
              </div>
              <div class="text-muted small">
                {{ $stats['latest'] ? optional($stats['latest']->deposited_at)->format('d/m/Y H:i') : 'Aucun depot enregistre' }}
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="col-12">
      <div class="card border-0 shadow-sm">
        <div class="card-body p-4">
          <form method="get" action="{{ route('bank-deposits.index') }}">
            <div class="row g-3 align-items-end">
              <div class="col-lg-5">
                <label class="form-label small text-uppercase text-muted fw-semibold">Recherche</label>
                <div class="input-group input-group-lg">
                  <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
                  <input
                    type="text"
                    name="q"
                    value="{{ $q }}"
                    class="form-control"
                    placeholder="Reference, banque, compte, methode ou note">
                </div>
              </div>

              <div class="col-md-3 col-lg-2">
                <label class="form-label small text-uppercase text-muted fw-semibold">Du</label>
                <input type="date" name="from" value="{{ $from }}" class="form-control form-control-lg">
              </div>

              <div class="col-md-3 col-lg-2">
                <label class="form-label small text-uppercase text-muted fw-semibold">Au</label>
                <input type="date" name="to" value="{{ $to }}" class="form-control form-control-lg">
              </div>

              <div class="col-md-2 col-lg-1">
                <label class="form-label small text-uppercase text-muted fw-semibold">Par page</label>
                <select name="per_page" class="form-select form-select-lg">
                  @foreach ($allowed as $option)
                    <option value="{{ $option }}" @selected($perPage === $option)>{{ $option }}</option>
                  @endforeach
                </select>
              </div>

              <div class="col-lg-2 d-grid">
                <button class="btn btn-success btn-lg">
                  <i class="bi bi-funnel me-1"></i> Filtrer
                </button>
              </div>
            </div>
          </form>
        </div>
      </div>
    </div>

    <div class="col-12">
      <div class="card border-0 shadow-sm overflow-hidden">
        <div class="card-header bg-white border-0 p-4 d-flex flex-wrap justify-content-between align-items-center gap-3">
          <div>
            <div class="small text-uppercase text-muted fw-semibold mb-1">Journal des depots</div>
            <div class="text-muted">{{ $deposits->total() }} resultat(s) trouves</div>
          </div>
          <div class="text-muted small">
            Montant cumule:
            <strong class="text-dark">{{ number_format((float) $stats['total'], 0, ',', ' ') }} GNF</strong>
          </div>
        </div>

        @if ($deposits->count())
          <div class="table-responsive">
            <table class="table align-middle mb-0">
              <thead class="table-light">
                <tr>
                  <th class="ps-4">Reference</th>
                  <th>Banque</th>
                  <th>Compte</th>
                  <th class="text-end">Montant</th>
                  <th>Date depot</th>
                  <th>Methode</th>
                  <th class="text-end pe-4">Action</th>
                </tr>
              </thead>
              <tbody>
                @foreach ($deposits as $deposit)
                  <tr>
                    <td class="ps-4">
                      <div class="fw-semibold">{{ $deposit->reference ?: 'Sans reference' }}</div>
                      <div class="small text-muted">Depot #{{ $deposit->id }}</div>
                    </td>
                    <td>
                      <div class="fw-semibold">{{ $deposit->bank_name }}</div>
                      <div class="small text-muted">{{ $deposit->notes ? \Illuminate\Support\Str::limit($deposit->notes, 36) : 'Aucune note' }}</div>
                    </td>
                    <td>{{ $deposit->account_number ?: 'Non renseigne' }}</td>
                    <td class="text-end">
                      <span class="fw-bold text-success">{{ number_format((float) $deposit->amount, 0, ',', ' ') }} GNF</span>
                    </td>
                    <td>{{ optional($deposit->deposited_at)->format('d/m/Y H:i') }}</td>
                    <td>
                      <span class="badge rounded-pill text-bg-light">{{ $deposit->method ?: 'Standard' }}</span>
                    </td>
                    <td class="text-end pe-4">
                      <a href="{{ route('bank-deposits.show', $deposit->id) }}" class="btn btn-sm btn-outline-secondary">
                        <i class="bi bi-eye me-1"></i> Voir
                      </a>
                    </td>
                  </tr>
                @endforeach
              </tbody>
            </table>
          </div>

          <div class="card-footer bg-white border-0 p-4">
            {{ $deposits->links() }}
          </div>
        @else
          <div class="p-5 text-center">
            <div class="rounded-circle bg-light d-inline-flex align-items-center justify-content-center mb-3" style="width: 72px; height: 72px;">
              <i class="bi bi-bank2 fs-2 text-success"></i>
            </div>
            <h2 class="h4 fw-bold">Aucun depot trouve</h2>
            <p class="text-muted mb-4">Ajustez les filtres ou enregistrez un nouveau depot bancaire.</p>
            <a href="{{ route('bank-deposits.create') }}" class="btn btn-success">
              <i class="bi bi-plus-circle me-1"></i> Nouveau depot
            </a>
          </div>
        @endif
      </div>
    </div>
  </div>
</div>
@endsection
