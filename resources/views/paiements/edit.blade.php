@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow">
                <div class="card-header bg-warning text-dark">
                    <h5 class="mb-0"><i class="fas fa-edit"></i> Modifier le Paiement</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('paiements.update', $paiement->id) }}" method="POST">
                        @csrf @method('PUT')
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="client_id" class="form-label">Client *</label>
                                <select name="client_id" id="client_id" class="form-control @error('client_id') is-invalid @enderror" required>
                                    <option value="">-- Sélectionner un client --</option>
                                    @foreach($clients as $client)
                                        <option value="{{ $client->id }}" {{ old('client_id', $paiement->client_id) == $client->id ? 'selected' : '' }}>
                                            {{ $client->Nom }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('client_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="montant" class="form-label">Montant *</label>
                                <input type="number" step="0.01" class="form-control @error('montant') is-invalid @enderror" 
                                       id="montant" name="montant" value="{{ old('montant', $paiement->montant) }}" required>
                                @error('montant')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="date_paiement" class="form-label">Date Paiement *</label>
                                <input type="date" class="form-control @error('date_paiement') is-invalid @enderror" 
                                       id="date_paiement" name="date_paiement" value="{{ old('date_paiement', $paiement->date_paiement) }}" required>
                                @error('date_paiement')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="methode_paiement" class="form-label">Méthode *</label>
                                <select name="methode_paiement" id="methode_paiement" class="form-control @error('methode_paiement') is-invalid @enderror" required>
                                    <option value="especes" {{ old('methode_paiement', $paiement->methode_paiement) == 'especes' ? 'selected' : '' }}>Espèces</option>
                                    <option value="carte" {{ old('methode_paiement', $paiement->methode_paiement) == 'carte' ? 'selected' : '' }}>Carte Bancaire</option>
                                    <option value="virement" {{ old('methode_paiement', $paiement->methode_paiement) == 'virement' ? 'selected' : '' }}>Virement</option>
                                    <option value="cheque" {{ old('methode_paiement', $paiement->methode_paiement) == 'cheque' ? 'selected' : '' }}>Chèque</option>
                                </select>
                                @error('methode_paiement')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                      <div class="mb-3">
    <label for="statut" class="form-label">Statut</label>
    <select name="statut" id="statut" class="form-select" required>
        <option value="en_attente" {{ old('statut', $paiement->statut ?? '') == 'en_attente' ? 'selected' : '' }}>
            En attente
        </option>
        <option value="paye" {{ old('statut', $paiement->statut ?? '') == 'paye' ? 'selected' : '' }}>
            Payé
        </option>
        <option value="annule" {{ old('statut', $paiement->statut ?? '') == 'annule' ? 'selected' : '' }}>
            Annulé
        </option>
        <option value="partiel" {{ old('statut', $paiement->statut ?? '') == 'partiel' ? 'selected' : '' }}>
            Partiel
        </option>
    </select>
</div>
                        <div class="mb-3">
                            <label for="reference" class="form-label">Référence</label>
                            <input type="text" class="form-control @error('reference') is-invalid @enderror" 
                                   id="reference" name="reference" value="{{ old('reference', $paiement->reference) }}">
                            @error('reference')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="mb-3">
                            <label for="notes" class="form-label">Notes</label>
                            <textarea class="form-control @error('notes') is-invalid @enderror" 
                                      id="notes" name="notes" rows="2">{{ old('notes', $paiement->notes) }}</textarea>
                            @error('notes')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <a href="{{ route('paiements.index') }}" class="btn btn-secondary me-md-2">Annuler</a>
                            <button type="submit" class="btn btn-warning">Mettre à jour</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection