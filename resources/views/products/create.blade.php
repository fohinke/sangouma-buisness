@extends('layouts.master')
@section('title','Nouveau produit')
@section('content')
<div class="container-fluid px-0">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="mb-1"><i class="bi bi-plus-circle"></i> Nouveau produit</h1>
            <p class="text-muted mb-0">Crée un produit avec sa tarification, son stock initial et son image.</p>
        </div>
        <a href="{{ route('products.index') }}" class="btn btn-outline-secondary">Retour à la liste</a>
    </div>

    @include('components.flash')

    <form method="post" action="{{ route('products.store') }}" enctype="multipart/form-data">
        @csrf

        <div class="row g-4">
            <div class="col-lg-8">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-white border-0 pt-4">
                        <h5 class="mb-1">Informations générales</h5>
                        <p class="text-muted small mb-0">La référence est générée automatiquement à la création.</p>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-7">
                                <label class="form-label">Nom du produit</label>
                                <input name="name" class="form-control form-control-lg" value="{{ old('name') }}" placeholder="Ex: Riz 25kg" required>
                                @error('name')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-5">
                                <label class="form-label">Référence</label>
                                <input name="sku" class="form-control" value="{{ $suggestedSku }}" readonly>
                                <div class="form-text">Tu peux laisser cette valeur, elle est déjà prête.</div>
                                @error('sku')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Fournisseur</label>
                                <select name="supplier_id" class="form-select" required>
                                    <option value="">Sélectionner un fournisseur</option>
                                    @foreach($suppliers as $id => $n)
                                        <option value="{{ $id }}" @selected(old('supplier_id') == $id)>{{ $n }}</option>
                                    @endforeach
                                </select>
                                @error('supplier_id')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Stock initial</label>
                                <input type="number" name="stock" class="form-control" value="{{ old('stock', 0) }}" min="0" required>
                                @error('stock')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Stock minimum</label>
                                <input type="number" name="min_stock" class="form-control" value="{{ old('min_stock', 0) }}" min="0">
                                @error('min_stock')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card shadow-sm border-0 mt-4">
                    <div class="card-header bg-white border-0 pt-4">
                        <h5 class="mb-1">Tarification</h5>
                        <p class="text-muted small mb-0">Renseigne les montants d'achat et de vente.</p>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Prix d'achat</label>
                                <div class="input-group">
                                    <input type="number" step="0.01" min="0" name="purchase_price" class="form-control" value="{{ old('purchase_price', 0) }}" required>
                                    <span class="input-group-text">GNF</span>
                                </div>
                                @error('purchase_price')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Prix de vente</label>
                                <div class="input-group">
                                    <input type="number" step="0.01" min="0" name="sale_price" class="form-control" value="{{ old('sale_price', 0) }}" required>
                                    <span class="input-group-text">GNF</span>
                                </div>
                                @error('sale_price')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-white border-0 pt-4">
                        <h5 class="mb-1">Image produit</h5>
                        <p class="text-muted small mb-0">Ajoute une photo claire du produit.</p>
                    </div>
                    <div class="card-body">
                        <div id="image-preview" class="border rounded d-flex align-items-center justify-content-center bg-light text-muted mb-3" style="min-height: 260px;">
                            Aucune image sélectionnée
                        </div>
                        <label class="form-label">Fichier image</label>
                        <input id="product-image-input" type="file" name="image" class="form-control" accept="image/*">
                        <div class="form-text">PNG, JPG, WEBP, max 2 Mo.</div>
                        @error('image')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                    </div>
                </div>

                <div class="card shadow-sm border-0 mt-4">
                    <div class="card-body">
                        <button class="btn btn-primary w-100 mb-2">Enregistrer le produit</button>
                        <a href="{{ route('products.index') }}" class="btn btn-light border w-100">Annuler</a>
                    </div>
                </div>
            </div>
        </div>
    </form>

    @if($errors->any())
      <div class="alert alert-danger mt-4">
        <ul class="mb-0">
          @foreach($errors->all() as $e)
            <li>{{ $e }}</li>
          @endforeach
        </ul>
      </div>
    @endif
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const input = document.getElementById('product-image-input');
    const preview = document.getElementById('image-preview');

    if (!input || !preview) {
        return;
    }

    input.addEventListener('change', function (event) {
        const file = event.target.files && event.target.files[0];

        if (!file) {
            preview.innerHTML = 'Aucune image sélectionnée';
            return;
        }

        const reader = new FileReader();
        reader.onload = function (e) {
            preview.innerHTML = '<img src="' + e.target.result + '" alt="Aperçu image" class="img-fluid rounded" style="max-height: 260px; object-fit: contain;">';
        };
        reader.readAsDataURL(file);
    });
});
</script>
@endsection
