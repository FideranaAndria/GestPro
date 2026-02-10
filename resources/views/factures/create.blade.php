@extends('layouts.app')
@section('content')
<div class="container">
    <h1>Ajouter une facture</h1>
    <form action="{{ route('factures.store') }}" method="POST">
        @csrf
        <div class="form-group">
            <label>Bon de livraison</label>
            <select name="bon_de_livraison_id" class="form-control" required>
                <option value="">-- Sélectionner --</option>
                @foreach($bons as $bon)
                    <option value="{{ $bon->id }}">{{ $bon->id }}</option>
                @endforeach
            </select>
        </div>
        <div class="form-group">
            <label>Date</label>
            <input type="date" name="date" class="form-control" required>
        </div>
        <div class="form-group">
            <label>Montant total</label>
            <input type="number" step="0.01" name="montant_total" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-success mt-2">Enregistrer</button>
    </form>
</div>
@endsection
