@extends('layouts.app')
@section('content')
<div class="container">
    <h1>Editer la facture</h1>
    <form action="{{ route('factures.update', $facture->id) }}" method="POST">
        @csrf @method('PUT')
        <div class="form-group">
            <label>Bon de livraison</label>
            <select name="bon_de_livraison_id" class="form-control" required>
                @foreach($bons as $bon)
                    <option value="{{ $bon->id }}" {{ $bon->id == $facture->bon_de_livraison_id ? 'selected' : '' }}>
                        {{ $bon->id }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="form-group">
            <label>Date</label>
            <input type="date" name="date" value="{{ $facture->date }}" class="form-control" required>
        </div>
        <div class="form-group">
            <label>Montant total</label>
            <input type="number" step="0.01" name="montant_total" value="{{ $facture->montant_total }}" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-success mt-2">Mettre à jour</button>
    </form>
</div>
@endsection
