@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3">Créer un Bon de Commande</h1>
        <a href="{{ route('bon_de_commandes.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Retour
        </a>
    </div>

    <div class="card shadow">
        <div class="card-body">
            <form action="{{ route('bon_de_commandes.store') }}" method="POST">
                @csrf
                
                <div class="mb-3">
                    <label for="proforma_id" class="form-label">Sélectionner une Proforma Validée</label>
                    <select class="form-select @error('proforma_id') is-invalid @enderror" id="proforma_id" name="proforma_id" required>
                        <option value="">Choisir une proforma...</option>
                        @foreach($proformas as $proforma)
                        <option value="{{ $proforma->id }}">
                            PRO-{{ str_pad($proforma->id, 4, '0', STR_PAD_LEFT) }} - 
                            {{ $proforma->client->Nom ?? 'N/A' }} - 
                            {{ \Carbon\Carbon::parse($proforma->date)->format('d/m/Y') }} -
                            Total: {{ number_format($proforma->details->sum(fn($d) => $d->quantite * $d->prix_unitaire) * 1.2, 2, ',', ' ') }} MGA
                        </option>
                        @endforeach
                    </select>
                    @error('proforma_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="conditions_paiement" class="form-label">Conditions de Paiement</label>
                        <input type="text" class="form-control" id="conditions_paiement" name="conditions_paiement" 
                               placeholder="Ex: 50% à la commande, 50% à la livraison">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="date_livraison_prevue" class="form-label">Date de Livraison Prévue</label>
                        <input type="date" class="form-control" id="date_livraison_prevue" name="date_livraison_prevue"
                               min="{{ date('Y-m-d', strtotime('+1 day')) }}">
                    </div>
                </div>

                <div class="mb-3">
                    <label for="notes" class="form-label">Notes (optionnel)</label>
                    <textarea class="form-control" id="notes" name="notes" rows="3" placeholder="Ajouter des notes spécifiques pour ce bon de commande..."></textarea>
                </div>

                <div class="alert alert-info">
                    <i class="fas fa-info-circle"></i> Le bon de commande sera automatiquement généré à partir des détails de la proforma sélectionnée.
                </div>

                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-check"></i> Créer le Bon de Commande
                </button>
            </form>
        </div>
    </div>
</div>
@endsection