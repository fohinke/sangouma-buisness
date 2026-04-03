@extends('layouts.master')
@section('title','Fournisseurs')

@section('content')
<div>
  <style>
    .supplier-hero {
      background:
        radial-gradient(circle at top right, rgba(255,255,255,.18), transparent 26%),
        linear-gradient(135deg, #0f2238 0%, #15466f 52%, #2f87c9 100%);
    }
    .supplier-stat {
      border: 1px solid rgba(15, 34, 56, .08);
      border-radius: 1.25rem;
      background: linear-gradient(180deg, #ffffff 0%, #f8fbff 100%);
      box-shadow: 0 14px 40px rgba(15, 34, 56, .08);
    }
    .supplier-toolbar {
      border: 1px solid rgba(15, 34, 56, .08);
      border-radius: 1.5rem;
      background: rgba(255,255,255,.92);
      box-shadow: 0 12px 28px rgba(15, 34, 56, .06);
      backdrop-filter: blur(8px);
    }
    .supplier-list {
      border: 1px solid rgba(15, 34, 56, .08);
      border-radius: 1.5rem;
      background: linear-gradient(180deg, #ffffff 0%, #fbfdff 100%);
      box-shadow: 0 18px 45px rgba(15, 34, 56, .08);
      overflow: hidden;
    }
    .supplier-row:hover {
      background: #f7fbff;
    }
    .supplier-avatar {
      width: 52px;
      height: 52px;
      border-radius: 18px;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      font-weight: 800;
      color: #fff;
      letter-spacing: .03em;
      box-shadow: inset 0 1px 0 rgba(255,255,255,.22);
    }
    .supplier-avatar.active {
      background: linear-gradient(135deg, #138a72 0%, #1ec8a5 100%);
    }
    .supplier-avatar.inactive {
      background: linear-gradient(135deg, #6b7280 0%, #a8b0bb 100%);
    }
    .supplier-pill {
      display: inline-flex;
      align-items: center;
      gap: .45rem;
      padding: .45rem .8rem;
      border-radius: 999px;
      font-size: .82rem;
      font-weight: 700;
      line-height: 1;
    }
    .supplier-pill.active {
      color: #0b6b59;
      background: #dff8f1;
    }
    .supplier-pill.inactive {
      color: #5d6672;
      background: #eef1f4;
    }
  </style>

  @include('components.flash')

  <div class="row g-4 align-items-stretch mb-4">
    <div class="col-12 col-xl-7">
      <div class="supplier-hero rounded-4 text-white p-4 p-lg-5 shadow-sm h-100">
        <div class="d-flex justify-content-between align-items-start gap-3 flex-wrap">
          <div>
            <div class="text-uppercase small fw-semibold opacity-75 mb-2">Réseau d'achat</div>
            <h1 class="display-6 fw-bold mb-2"><i class="bi bi-truck me-2"></i>Fournisseurs</h1>
            <p class="mb-0 opacity-75" style="max-width: 42rem;">
              Gère les contacts stratégiques, retrouve les partenaires actifs et garde une base propre pour les commandes.
            </p>
          </div>
          <a href="{{ route('suppliers.create') }}" class="btn btn-light btn-lg rounded-4 shadow-sm px-4">
            <i class="bi bi-plus-circle me-2"></i>Nouveau fournisseur
          </a>
        </div>
      </div>
    </div>

    <div class="col-12 col-md-6 col-xl-2">
      <div class="supplier-stat p-4 h-100">
        <div class="text-uppercase small text-muted fw-semibold mb-2">Total</div>
        <div class="display-6 fw-bold text-dark mb-1">{{ $suppliers->total() }}</div>
        <div class="text-muted">fournisseurs affichés</div>
      </div>
    </div>

    <div class="col-12 col-md-6 col-xl-3">
      <div class="supplier-stat p-4 h-100">
        <div class="text-uppercase small text-muted fw-semibold mb-2">Contrôle</div>
        <div class="fw-bold fs-4 text-dark mb-1">{{ $perPage }} / page</div>
        <div class="text-muted">vue stable et rapide</div>
      </div>
    </div>
  </div>

  <form method="get" action="{{ route('suppliers.index') }}" class="supplier-toolbar p-4 mb-4">
    <div class="row g-3 align-items-end">
      <div class="col-lg-7">
        <label class="form-label small text-muted text-uppercase fw-semibold mb-2">Recherche</label>
        <div class="input-group input-group-lg">
          <span class="input-group-text bg-white border-end-0 rounded-start-4"><i class="bi bi-search"></i></span>
          <input
            type="text"
            name="q"
            class="form-control border-start-0 rounded-end-4"
            placeholder="Nom, téléphone ou email"
            value="{{ $q }}"
          >
        </div>
      </div>
      <div class="col-md-4 col-lg-3">
        <label class="form-label small text-muted text-uppercase fw-semibold mb-2">Affichage</label>
        <select class="form-select form-select-lg rounded-4" name="per_page" onchange="this.form.submit()">
          @foreach($allowedPerPage as $size)
            <option value="{{ $size }}" @selected($perPage === $size)>{{ $size }} / page</option>
          @endforeach
        </select>
      </div>
      <div class="col-md-4 col-lg-1">
        <button class="btn btn-dark btn-lg rounded-4 w-100" type="submit">
          <i class="bi bi-search"></i>
        </button>
      </div>
      <div class="col-md-4 col-lg-1">
        <a href="{{ route('suppliers.index') }}" class="btn btn-light border btn-lg rounded-4 w-100">
          <i class="bi bi-arrow-counterclockwise"></i>
        </a>
      </div>
    </div>
  </form>

  <div class="supplier-list">
    <div class="p-4 border-bottom bg-white d-flex justify-content-between align-items-center gap-3 flex-wrap">
      <div>
        <h5 class="fw-bold mb-1 text-dark">Annuaire fournisseurs</h5>
        <div class="text-muted small">Recherche serveur fiable avec pagination conservée.</div>
      </div>
      <div>{{ $suppliers->links() }}</div>
    </div>

    <div class="table-responsive">
      <table class="table align-middle mb-0">
        <thead style="background:#f5f9fc;">
          <tr>
            <th class="ps-4 py-3 border-0">Nom</th>
            <th class="py-3 border-0">Téléphone</th>
            <th class="py-3 border-0">Email</th>
            <th class="py-3 border-0">Statut</th>
            <th class="pe-4 py-3 border-0 text-end">Actions</th>
          </tr>
        </thead>
        <tbody>
          @forelse($suppliers as $supplier)
            @php
              $raw = strtolower((string) ($supplier->status ?? ''));
              $isActive = $raw === 'active' || $raw === '';
            @endphp
            <tr class="supplier-row">
              <td class="ps-4 py-3">
                <div class="d-flex align-items-center gap-3">
                  <div class="supplier-avatar {{ $isActive ? 'active' : 'inactive' }}">
                    {{ strtoupper(mb_substr($supplier->name, 0, 1)) }}
                  </div>
                  <div>
                    <a href="{{ route('suppliers.show', $supplier) }}" class="fw-bold text-decoration-none text-dark">{{ $supplier->name }}</a>
                    <div class="text-muted small">{{ $supplier->address ?: 'Adresse non renseignée' }}</div>
                  </div>
                </div>
              </td>
              <td class="py-3"><span class="fw-semibold text-dark">{{ $supplier->phone ?: '-' }}</span></td>
              <td class="py-3"><span class="text-muted">{{ $supplier->email ?: '-' }}</span></td>
              <td class="py-3">
                <span class="supplier-pill {{ $isActive ? 'active' : 'inactive' }}">
                  <i class="bi {{ $isActive ? 'bi-check-circle-fill' : 'bi-pause-circle-fill' }}"></i>
                  {{ $isActive ? 'Actif' : 'Inactif' }}
                </span>
              </td>
              <td class="pe-4 py-3 text-end">
                <div class="d-inline-flex align-items-center gap-2">
                  <a href="{{ route('suppliers.show', $supplier) }}" class="btn btn-light border rounded-3" title="Voir">
                    <i class="bi bi-eye"></i>
                  </a>
                  <a href="{{ route('suppliers.edit', $supplier) }}" class="btn btn-outline-secondary rounded-3" title="Modifier">
                    <i class="bi bi-pencil"></i>
                  </a>
                  <form method="post" action="{{ route('suppliers.toggle-status', $supplier) }}" class="d-inline">
                    @csrf
                    <button type="submit" class="btn {{ $isActive ? 'btn-outline-warning' : 'btn-outline-success' }} rounded-3" title="{{ $isActive ? 'Désactiver' : 'Activer' }}">
                      <i class="bi {{ $isActive ? 'bi-toggle-off' : 'bi-toggle-on' }}"></i>
                    </button>
                  </form>
                </div>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="5" class="text-center py-5">
                <div class="d-flex flex-column align-items-center gap-3">
                  <div class="rounded-circle bg-light d-flex align-items-center justify-content-center" style="width:72px;height:72px;">
                    <i class="bi bi-search fs-2 text-muted"></i>
                  </div>
                  <div class="fw-bold fs-5 text-dark">Aucun fournisseur trouvé</div>
                  <div class="text-muted">Essaie avec un autre nom, un autre téléphone ou une autre adresse email.</div>
                </div>
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    <div class="p-4 border-top bg-white d-flex justify-content-between align-items-center gap-3 flex-wrap">
      <div class="text-muted small">{{ $suppliers->total() }} résultats</div>
      <div>{{ $suppliers->links() }}</div>
    </div>
  </div>
</div>
@endsection
