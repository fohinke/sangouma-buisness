@extends('layouts.master')
@section('title','Modifier produit')
@section('content')
<div class="container-fluid px-0">
    <div class="row g-4 align-items-stretch mb-4">
        <div class="col-lg-8">
            <div class="p-4 p-lg-5 rounded-4 text-white shadow-sm" style="background: linear-gradient(135deg, #402218 0%, #7a3b2e 55%, #c05a2b 100%);">
                <div class="d-flex justify-content-between align-items-start gap-3 flex-wrap">
                    <div>
                        <div class="text-uppercase small fw-semibold opacity-75 mb-2">Catalogue produit</div>
                        <h1 class="display-6 fw-bold mb-2"><i class="bi bi-pencil-square me-2"></i>Modifier produit</h1>
                        <p class="mb-0 opacity-75">Mets à jour les informations de <strong>{{ $product->name }}</strong>, ses prix, son stock et son image.</p>
                    </div>
                    <div class="rounded-4 d-inline-flex align-items-center justify-content-center" style="width: 72px; height: 72px; background: rgba(255,255,255,.12);">
                        <i class="bi bi-box-seam fs-1"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body p-4 d-flex flex-column justify-content-between">
                    <div>
                        <div class="text-uppercase small text-muted fw-semibold mb-2">Produit ciblé</div>
                        <h5 class="fw-bold mb-2">{{ $product->name }}</h5>
                        <div class="text-muted mb-2">Référence: <span class="fw-semibold text-dark">{{ $product->sku }}</span></div>
                        <div class="text-muted">Revois surtout le prix de vente, le stock et l’image avant validation.</div>
                    </div>
                    <a href="{{ route('products.index') }}" class="btn btn-outline-dark mt-4">Retour à la liste</a>
                </div>
            </div>
        </div>
    </div>

    @include('components.flash')

    <form method="post" action="{{ route('products.update', $product) }}" enctype="multipart/form-data">
        @csrf
        @method('put')

        <div class="row g-4">
            <div class="col-lg-8">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-white border-0 pt-4">
                        <h5 class="mb-1">Informations générales</h5>
                        <p class="text-muted small mb-0">Actualise l’identité du produit et son rattachement fournisseur.</p>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-7">
                                <label class="form-label">Nom du produit</label>
                                <input name="name" class="form-control form-control-lg" value="{{ old('name', $product->name) }}" placeholder="Ex: Riz 25kg" required>
                                @error('name')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-5">
                                <label class="form-label">Référence</label>
                                <input name="sku" class="form-control" value="{{ old('sku', $product->sku) }}" required>
                                <div class="form-text">La référence peut être ajustée si nécessaire.</div>
                                @error('sku')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Fournisseur</label>
                                <select name="supplier_id" class="form-select" required>
                                    <option value="">Sélectionner un fournisseur</option>
                                    @foreach($suppliers as $id => $n)
                                        <option value="{{ $id }}" @selected(old('supplier_id', $product->supplier_id) == $id)>{{ $n }}</option>
                                    @endforeach
                                </select>
                                @error('supplier_id')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Stock actuel</label>
                                <input type="number" name="stock" class="form-control" value="{{ old('stock', $product->stock) }}" min="0" required>
                                @error('stock')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Stock minimum</label>
                                <input type="number" name="min_stock" class="form-control" value="{{ old('min_stock', $product->min_stock) }}" min="0">
                                @error('min_stock')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card shadow-sm border-0 mt-4">
                    <div class="card-header bg-white border-0 pt-4">
                        <h5 class="mb-1">Tarification</h5>
                        <p class="text-muted small mb-0">Mets à jour les montants selon la stratégie commerciale actuelle.</p>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Prix d'achat</label>
                                <div class="input-group">
                                    <input type="number" step="0.01" min="0" name="purchase_price" class="form-control" value="{{ old('purchase_price', $product->purchase_price) }}" required>
                                    <span class="input-group-text">GNF</span>
                                </div>
                                @error('purchase_price')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Prix de vente</label>
                                <div class="input-group">
                                    <input type="number" step="0.01" min="0" name="sale_price" class="form-control" value="{{ old('sale_price', $product->sale_price) }}" required>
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
                        <p class="text-muted small mb-0">Remplace l’image actuelle ou garde-la si elle est déjà bonne.</p>
                    </div>
                    <div class="card-body">
                        <div id="image-preview" class="border rounded d-flex align-items-center justify-content-center bg-light text-muted mb-3 overflow-hidden" style="min-height: 260px;">
                            @if($product->image_url)
                                <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="img-fluid rounded" style="max-height: 260px; object-fit: contain;">
                            @else
                                Aucune image disponible
                            @endif
                        </div>
                        <label class="form-label">Nouvelle image</label>
                        <input id="product-image-input" type="file" name="image" class="form-control" accept="image/*">
                        <div class="form-text">PNG, JPG, WEBP, max 2 Mo.</div>
                        @error('image')<div class="text-danger small mt-1">{{ $message }}</div>@enderror

                        @if($product->image_url)
                            <div class="form-check mt-3">
                                <input class="form-check-input" type="checkbox" name="remove_image" value="1" id="remove_image">
                                <label class="form-check-label" for="remove_image">Supprimer l'image actuelle</label>
                            </div>
                        @endif
                    </div>
                </div>

                <div class="card shadow-sm border-0 mt-4">
                    <div class="card-body">
                        <button class="btn btn-primary w-100 mb-2">Enregistrer les modifications</button>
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
