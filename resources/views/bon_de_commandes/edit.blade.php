@extends('layouts.app')
@section('content')
<div class="container">
    <h1>Editer le bon de commande</h1>
    <form action="{{ route('bon_de_commandes.update', $bonDeCommande->id) }}" method="POST">
        @csrf @method('PUT')
        <div class="form-group">
            <label>Proforma</label>
            <select name="proforma_id" class="form-control" required>
                @foreach($proformas as $proforma)
                    <option value="{{ $proforma->id }}" {{ $proforma->id == $bonDeCommande->proforma_id ? 'selected' : '' }}>
                        {{ $proforma->id }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="form-group">
            <label>Date</label>
            <input type="date" name="date" value="{{ $bonDeCommande->date }}" class="form-control" required>
        </div>
        <div class="form-group">
            <label>Status</label>
            <input type="text" name="status" value="{{ $bonDeCommande->status }}" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-success mt-2">Mettre à jour</button>
    </form>
</div>
@endsection
