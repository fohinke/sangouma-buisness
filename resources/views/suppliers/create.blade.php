@extends('layouts.master')
@section('title','Nouveau fournisseur')
@section('content')
<div class="container-fluid px-0">
    <div class="row g-4 align-items-stretch mb-4">
        <div class="col-lg-8">
            <div class="p-4 p-lg-5 rounded-4 text-white shadow-sm" style="background: linear-gradient(135deg, #16324f 0%, #1d5b8f 55%, #2e86c1 100%);">
                <div class="d-flex justify-content-between align-items-start gap-3 flex-wrap">
                    <div>
                        <div class="text-uppercase small fw-semibold opacity-75 mb-2">Fournisseurs</div>
                        <h1 class="display-6 fw-bold mb-2">Nouveau fournisseur</h1>
                        <p class="mb-0 opacity-75">Ajoute rapidement un partenaire d'achat avec ses coordonnées et ses notes opérationnelles.</p>
                    </div>
                    <div class="rounded-4 d-inline-flex align-items-center justify-content-center" style="width: 72px; height: 72px; background: rgba(255,255,255,.12);">
                        <i class="bi bi-truck fs-1"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4 d-flex flex-column justify-content-between">
                    <div>
                        <div class="text-uppercase small text-muted fw-semibold mb-2">Conseil</div>
                        <h5 class="fw-bold mb-2">Fiche propre</h5>
                        <p class="text-muted mb-0">Un nom clair, un téléphone valide et une adresse utile simplifient les commandes fournisseurs.</p>
                    </div>
                    <a href="{{ route('suppliers.index') }}" class="btn btn-outline-dark mt-4">Retour à la liste</a>
                </div>
            </div>
        </div>
    </div>

    @include('components.flash')

    <form method="post" action="{{ route('suppliers.store') }}">
        @csrf
        <div class="row g-4">
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                    <div class="card-header bg-white border-0 p-4 pb-0">
                        <h4 class="fw-bold mb-1">Informations principales</h4>
                        <p class="text-muted mb-0">Renseigne les champs utiles pour identifier et contacter le fournisseur.</p>
                    </div>
                    <div class="card-body p-4">
                        <div class="row g-4">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Nom</label>
                                <input name="name" class="form-control form-control-lg rounded-3" required value="{{ old('name') }}" placeholder="Ex: ETS Diallo">
                                @error('name')<div class="text-danger small mt-2">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">T&eacute;l&eacute;phone</label>
                                <input name="phone" class="form-control form-control-lg rounded-3" required value="{{ old('phone') }}" placeholder="Ex: +224 620 00 00 00">
                                @error('phone')<div class="text-danger small mt-2">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Email</label>
                                <input type="text" name="email" class="form-control rounded-3" value="{{ old('email') }}" placeholder="Facultatif">
                                @error('email')<div class="text-danger small mt-2">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Adresse</label>
                                <input name="address" class="form-control rounded-3" value="{{ old('address') }}" placeholder="Quartier, ville, repère">
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-semibold">Notes</label>
                                <textarea name="notes" class="form-control rounded-3" rows="5" placeholder="Conditions de livraison, personne à contacter, remarques utiles...">{{ old('notes') }}</textarea>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-body p-4">
                        <div class="text-uppercase small text-muted fw-semibold mb-2">Validation</div>
                        <h5 class="fw-bold mb-3">Avant d'enregistrer</h5>
                        <ul class="list-unstyled text-muted mb-4">
                            <li class="mb-2"><i class="bi bi-check2-circle text-success me-2"></i>Nom du fournisseur</li>
                            <li class="mb-2"><i class="bi bi-check2-circle text-success me-2"></i>Numéro joignable</li>
                            <li><i class="bi bi-check2-circle text-success me-2"></i>Adresse ou note utile</li>
                        </ul>
                        <button class="btn btn-primary btn-lg w-100 rounded-3 mb-2">Enregistrer</button>
                        <a class="btn btn-light border w-100 rounded-3" href="{{ route('suppliers.index') }}">Annuler</a>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection
