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
    .supplier-row {
      transition: background-color .2s ease, transform .2s ease;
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
    .supplier-name {
      color: #11263c;
      font-weight: 700;
    }
    .supplier-subline {
      color: #6b7b8d;
      font-size: .92rem;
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
    .supplier-action {
      width: 38px;
      height: 38px;
      border-radius: 12px;
      display: inline-flex;
      align-items: center;
      justify-content: center;
    }
    .supplier-empty {
      padding: 4rem 1.5rem;
    }
  </style>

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
        <div class="text-muted">vue dense et rapide à parcourir</div>
      </div>
    </div>
  </div>

  <div class="supplier-toolbar p-4 mb-4">
    <div class="row g-3 align-items-end">
      <div class="col-lg-7">
        <label class="form-label small text-muted text-uppercase fw-semibold mb-2">Recherche intelligente</label>
        <div class="input-group input-group-lg">
          <span class="input-group-text bg-white border-end-0 rounded-start-4"><i class="bi bi-search"></i></span>
          <input
            type="text"
            class="form-control border-start-0 rounded-end-4"
            placeholder="Nom, t&eacute;l&eacute;phone ou email"
            wire:model.live.debounce.300ms="search"
          >
        </div>
      </div>
      <div class="col-md-6 col-lg-3">
        <label class="form-label small text-muted text-uppercase fw-semibold mb-2">Affichage</label>
        <select class="form-select form-select-lg rounded-4" wire:model.live="perPage">
          <option value="10">10 / page</option>
          <option value="15">15 / page</option>
          <option value="25">25 / page</option>
          <option value="50">50 / page</option>
        </select>
      </div>
      <div class="col-md-6 col-lg-2">
        <label class="form-label small text-muted text-uppercase fw-semibold mb-2">Résultats</label>
        <div class="rounded-4 border bg-white text-center fw-bold fs-5 py-3">{{ $suppliers->total() }}</div>
      </div>
    </div>
  </div>

  <div class="supplier-list">
    <div class="p-4 border-bottom bg-white d-flex justify-content-between align-items-center gap-3 flex-wrap">
      <div>
        <h5 class="fw-bold mb-1 text-dark">Annuaire fournisseurs</h5>
        <div class="text-muted small">Tri par nom, téléphone ou email directement depuis l'en-tête.</div>
      </div>
      <div>{{ $suppliers->links() }}</div>
    </div>

    <div class="table-responsive">
      <table class="table align-middle mb-0">
        <thead style="background:#f5f9fc;">
          <tr>
            <th class="ps-4 py-3 border-0" role="button" wire:click="sortBy('name')">
              Nom
              @if($sortField==='name')
                <i class="bi bi-caret-{{ $sortDirection==='asc' ? 'up' : 'down' }}-fill text-muted"></i>
              @endif
            </th>
            <th class="py-3 border-0" role="button" wire:click="sortBy('phone')">
              T&eacute;l&eacute;phone
              @if($sortField==='phone')
                <i class="bi bi-caret-{{ $sortDirection==='asc' ? 'up' : 'down' }}-fill text-muted"></i>
              @endif
            </th>
            <th class="py-3 border-0" role="button" wire:click="sortBy('email')">
              Email
              @if($sortField==='email')
                <i class="bi bi-caret-{{ $sortDirection==='asc' ? 'up' : 'down' }}-fill text-muted"></i>
              @endif
            </th>
            <th class="py-3 border-0">Statut</th>
            <th class="pe-4 py-3 border-0 text-end">Actions</th>
          </tr>
        </thead>
        <tbody>
          @forelse($suppliers as $s)
            @php
              $raw = strtolower((string) ($s->status ?? ''));
              $isActive = $raw === 'active' || $raw === '';
            @endphp
            <tr class="supplier-row">
              <td class="ps-4 py-3">
                <div class="d-flex align-items-center gap-3">
                  <div class="supplier-avatar {{ $isActive ? 'active' : 'inactive' }}">
                    {{ strtoupper(mb_substr($s->name, 0, 1)) }}
                  </div>
                  <div>
                    <a href="{{ route('suppliers.show', $s) }}" class="supplier-name text-decoration-none">{{ $s->name }}</a>
                    <div class="supplier-subline">{{ $s->address ?: 'Adresse non renseignée' }}</div>
                  </div>
                </div>
              </td>
              <td class="py-3">
                <div class="fw-semibold text-dark">{{ $s->phone ?: '-' }}</div>
              </td>
              <td class="py-3">
                <div class="text-muted">{{ $s->email ?: '-' }}</div>
              </td>
              <td class="py-3">
                <span class="supplier-pill {{ $isActive ? 'active' : 'inactive' }}">
                  <i class="bi {{ $isActive ? 'bi-check-circle-fill' : 'bi-pause-circle-fill' }}"></i>
                  {{ $isActive ? 'Actif' : 'Inactif' }}
                </span>
              </td>
              <td class="pe-4 py-3 text-end">
                <div class="d-inline-flex align-items-center gap-2">
                  <a href="{{ route('suppliers.show', $s) }}" class="btn btn-light border supplier-action" title="Voir">
                    <i class="bi bi-eye"></i>
                  </a>
                  <a href="{{ route('suppliers.edit', $s) }}" class="btn btn-outline-secondary supplier-action" title="Modifier">
                    <i class="bi bi-pencil"></i>
                  </a>
                  <button
                    type="button"
                    class="btn {{ $isActive ? 'btn-outline-warning' : 'btn-outline-success' }} supplier-action"
                    wire:click="toggleStatus({{ $s->id }})"
                    title="{{ $isActive ? 'D&eacute;sactiver' : 'Activer' }}"
                  >
                    <i class="bi {{ $isActive ? 'bi-toggle-off' : 'bi-toggle-on' }}"></i>
                  </button>
                </div>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="5" class="supplier-empty text-center">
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
      <div class="text-muted small">{{ $suppliers->total() }} r&eacute;sultats</div>
      <div>{{ $suppliers->links() }}</div>
    </div>
  </div>
</div>
