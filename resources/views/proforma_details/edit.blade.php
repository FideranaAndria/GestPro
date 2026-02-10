@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow">
                <div class="card-header bg-warning text-dark">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0"><i class="fas fa-edit"></i> Modifier l'Article</h5>
                        <span class="badge bg-light text-dark">Proforma #{{ $proformaDetail->proforma_id }}</span>
                    </div>
                </div>
                <div class="card-body">
                    <form action="{{ route('proforma_details.update', $proformaDetail->id) }}" method="POST">
                        @csrf @method('PUT')
                        
                        <div class="mb-3">
                            <label for="article" class="form-label">Désignation de l'article *</label>
                            <input type="text" class="form-control @error('article') is-invalid @enderror" 
                                   id="article" name="article" value="{{ old('article', $proformaDetail->article) }}" required>
                            @error('article')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="mb-3">
                            <label for="description" class="form-label">Description</label>
                            <textarea class="form-control @error('description') is-invalid @enderror" 
                                      id="description" name="description" rows="3">{{ old('description', $proformaDetail->description) }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="quantite" class="form-label">Quantité *</label>
                                <input type="number" class="form-control @error('quantite') is-invalid @enderror" 
                                       id="quantite" name="quantite" value="{{ old('quantite', $proformaDetail->quantite) }}" min="1" required>
                                @error('quantite')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="prix_unitaire" class="form-label">Prix Unitaire (€) *</label>
                                <input type="number" step="0.01" class="form-control @error('prix_unitaire') is-invalid @enderror" 
                                       id="prix_unitaire" name="prix_unitaire" value="{{ old('prix_unitaire', $proformaDetail->prix_unitaire) }}" required>
                                @error('prix_unitaire')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <a href="{{ route('proforma_details.index', $proformaDetail->proforma_id) }}" class="btn btn-secondary me-md-2">
                                <i class="fas fa-times"></i> Annuler
                            </a>
                            <button type="submit" class="btn btn-warning">
                                <i class="fas fa-save"></i> Mettre à jour
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection