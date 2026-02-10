@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow">
                <div class="card-header bg-warning text-dark">
                    <h5 class="mb-0"><i class="fas fa-edit"></i> Modifier la Livraison</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('livraisons.update', $livraison->id) }}" method="POST">
                        @csrf @method('PUT')
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="client_id" class="form-label">Client *</label>
                                <select name="client_id" id="client_id" class="form-control @error('client_id') is-invalid @enderror" required>
                                    <option value="">-- Sélectionner un client --</option>
                                    @foreach($clients as $client)
                                        <option value="{{ $client->id }}" {{ old('client_id', $livraison->client_id) == $client->id ? 'selected' : '' }}>
                                            {{ $client->Nom }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('client_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="date_livraison" class="form-label">Date Livraison *</label>
                                <input type="date" class="form-control @error('date_livraison') is-invalid @enderror" 
                                       id="date_livraison" name="date_livraison" value="{{ old('date_livraison', $livraison->date_livraison) }}" required>
                                @error('date_livraison')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="adresse_livraison" class="form-label">Adresse de Livraison *</label>
                            <textarea class="form-control @error('adresse_livraison') is-invalid @enderror" 
                                      id="adresse_livraison" name="adresse_livraison" rows="3" required>{{ old('adresse_livraison', $livraison->adresse_livraison) }}</textarea>
                            @error('adresse_livraison')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="mb-3">
                            <label for="statut" class="form-label">Statut *</label>
                            <select name="statut" id="statut" class="form-control @error('statut') is-invalid @enderror" required>
                                <option value="en_preparation" {{ old('statut', $livraison->statut) == 'en_preparation' ? 'selected' : '' }}>En préparation</option>
                                <option value="expedie" {{ old('statut', $livraison->statut) == 'expedie' ? 'selected' : '' }}>Expédié</option>
                                <option value="livre" {{ old('statut', $livraison->statut) == 'livre' ? 'selected' : '' }}>Livré</option>
                                <option value="annule" {{ old('statut', $livraison->statut) == 'annule' ? 'selected' : '' }}>Annulé</option>
                            </select>
                            @error('statut')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="mb-3">
                            <label for="notes" class="form-label">Notes</label>
                            <textarea class="form-control @error('notes') is-invalid @enderror" 
                                      id="notes" name="notes" rows="2">{{ old('notes', $livraison->notes) }}</textarea>
                            @error('notes')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <a href="{{ route('livraisons.index') }}" class="btn btn-secondary me-md-2">Annuler</a>
                            <button type="submit" class="btn btn-warning">Mettre à jour</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection