@extends('layouts.master')

@section('title', 'Clients')

@section('content')
@include('components.flash')

<div class="container-fluid px-0">
  <div class="row g-4">
    <div class="col-12">
      <div class="card border-0 shadow-sm overflow-hidden">
        <div class="card-body p-0">
          <div class="row g-0">
            <div class="col-xl-8">
              <div class="p-4 text-white h-100" style="background: linear-gradient(135deg, #0f172a 0%, #0f766e 52%, #22c55e 100%);">
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
                  <div>
                    <span class="badge rounded-pill text-bg-light text-success mb-2">Relations clients</span>
                    <h1 class="h3 fw-bold mb-1">Liste des clients</h1>
                    <p class="mb-0 text-white-50 small">Retrouvez vos clients, filtrez-les vite et accedez aux actions principales sans friction.</p>
                  </div>

                  <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('clients.create') }}" class="btn btn-light text-success fw-semibold">
                      <i class="bi bi-person-plus me-1"></i> Nouveau client
                    </a>
                    @can('view reports')
                      <a href="{{ route('clients.export') }}" class="btn btn-outline-light">
                        <i class="bi bi-download me-1"></i> Export CSV
                      </a>
                    @endcan
                  </div>
                </div>
              </div>
            </div>

            <div class="col-xl-4 bg-light">
              <div class="p-4 h-100 d-flex flex-column justify-content-center">
                <div class="small text-uppercase fw-semibold text-success mb-2">Vue rapide</div>
                <div class="text-muted">Clients visibles: <strong class="text-dark">{{ number_format((int) $stats['count'], 0, ',', ' ') }}</strong></div>
                <div class="text-muted mt-2">Avec e-mail: <strong class="text-dark">{{ number_format((int) $stats['with_email'], 0, ',', ' ') }}</strong></div>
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
              <div class="small text-uppercase text-muted fw-semibold mb-2">Total</div>
              <div class="display-6 fw-bold mb-1">{{ number_format((int) $stats['count'], 0, ',', ' ') }}</div>
              <div class="text-muted small">Clients selon le filtre courant</div>
            </div>
          </div>
        </div>
        <div class="col-md-6 col-xl-3">
          <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
              <div class="small text-uppercase text-muted fw-semibold mb-2">Actifs</div>
              <div class="display-6 fw-bold mb-1">{{ number_format((int) $stats['active'], 0, ',', ' ') }}</div>
              <div class="text-muted small">Clients utilisables immediatement</div>
            </div>
          </div>
        </div>
        <div class="col-md-6 col-xl-3">
          <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
              <div class="small text-uppercase text-muted fw-semibold mb-2">Inactifs</div>
              <div class="display-6 fw-bold mb-1">{{ number_format((int) $stats['inactive'], 0, ',', ' ') }}</div>
              <div class="text-muted small">Clients desactives ou archives</div>
            </div>
          </div>
        </div>
        <div class="col-md-6 col-xl-3">
          <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
              <div class="small text-uppercase text-muted fw-semibold mb-2">E-mails</div>
              <div class="display-6 fw-bold mb-1">{{ number_format((int) $stats['with_email'], 0, ',', ' ') }}</div>
              <div class="text-muted small">Fiches avec contact e-mail renseigne</div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="col-12">
      <div class="card border-0 shadow-sm">
        <div class="card-body p-4">
          <form method="get" action="{{ route('clients.index') }}">
            <div class="row g-3 align-items-end">
              <div class="col-lg-6">
                <label class="form-label small text-uppercase text-muted fw-semibold">Recherche</label>
                <div class="input-group input-group-lg">
                  <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
                  <input
                    type="text"
                    name="q"
                    value="{{ $q }}"
                    class="form-control"
                    placeholder="Nom, telephone ou email">
                </div>
              </div>

              <div class="col-md-3 col-lg-2">
                <label class="form-label small text-uppercase text-muted fw-semibold">Statut</label>
                <select name="status" class="form-select form-select-lg">
                  <option value="" @selected($status === '')>Tous</option>
                  <option value="active" @selected($status === 'active')>Actifs</option>
                  <option value="inactive" @selected($status === 'inactive')>Inactifs</option>
                </select>
              </div>

              <div class="col-md-3 col-lg-2">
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
            <div class="small text-uppercase text-muted fw-semibold mb-1">Carnet clients</div>
            <div class="text-muted">{{ $clients->total() }} resultat(s) trouves</div>
          </div>
          <div class="text-muted small">
            Actifs: <strong class="text-dark">{{ number_format((int) $stats['active'], 0, ',', ' ') }}</strong>
          </div>
        </div>

        @if ($clients->count())
          <div class="table-responsive">
            <table class="table align-middle mb-0">
              <thead class="table-light">
                <tr>
                  <th class="ps-4">Client</th>
                  <th>Telephone</th>
                  <th>Email</th>
                  <th>Adresse</th>
                  <th>Statut</th>
                  <th class="text-end pe-4">Actions</th>
                </tr>
              </thead>
              <tbody>
                @foreach ($clients as $client)
                  <tr class="{{ $client->trashed() ? 'table-secondary-subtle' : '' }}">
                    <td class="ps-4">
                      <div class="d-flex align-items-center gap-3">
                        <div class="rounded-circle d-inline-flex align-items-center justify-content-center text-white fw-bold" style="width: 42px; height: 42px; background: linear-gradient(135deg, #0f766e, #22c55e);">
                          {{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($client->name, 0, 1)) }}
                        </div>
                        <div>
                          <a href="{{ route('clients.show', $client) }}" class="fw-semibold text-decoration-none text-dark">{{ $client->name }}</a>
                          <div class="small text-muted">Client #{{ $client->id }}</div>
                        </div>
                      </div>
                    </td>
                    <td>{{ $client->phone ?: 'Non renseigne' }}</td>
                    <td>{{ $client->email ?: 'Non renseigne' }}</td>
                    <td>
                      <span class="text-muted small">{{ $client->address ?: 'Aucune adresse' }}</span>
                    </td>
                    <td>
                      @if ($client->trashed())
                        <span class="badge rounded-pill text-bg-secondary">Inactif</span>
                      @else
                        <span class="badge rounded-pill text-bg-success">Actif</span>
                      @endif
                    </td>
                    <td class="text-end pe-4">
                      <div class="d-inline-flex gap-2">
                        <a href="{{ route('clients.edit', $client) }}" class="btn btn-sm btn-outline-secondary">
                          <i class="bi bi-pencil me-1"></i> Modifier
                        </a>
                        <form method="post" action="{{ route('clients.toggle-status', $client) }}">
                          @csrf
                          <button type="submit" class="btn btn-sm btn-outline-warning">
                            @if ($client->trashed())
                              <i class="bi bi-toggle-on me-1"></i> Activer
                            @else
                              <i class="bi bi-toggle-off me-1"></i> Desactiver
                            @endif
                          </button>
                        </form>
                      </div>
                    </td>
                  </tr>
                @endforeach
              </tbody>
            </table>
          </div>

          <div class="card-footer bg-white border-0 p-4">
            {{ $clients->links() }}
          </div>
        @else
          <div class="p-5 text-center">
            <div class="rounded-circle bg-light d-inline-flex align-items-center justify-content-center mb-3" style="width: 72px; height: 72px;">
              <i class="bi bi-people fs-2 text-success"></i>
            </div>
            <h2 class="h4 fw-bold">Aucun client trouve</h2>
            <p class="text-muted mb-4">Ajustez les filtres ou ajoutez un nouveau client.</p>
            <a href="{{ route('clients.create') }}" class="btn btn-success">
              <i class="bi bi-person-plus me-1"></i> Nouveau client
            </a>
          </div>
        @endif
      </div>
    </div>
  </div>
</div>
@endsection
