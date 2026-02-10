@extends('layouts.app')
@section('content')
<div class="container">
    <h1>Ajouter un bon de livraison</h1>
    <form action="{{ route('bon_de_livraisons.store') }}" method="POST">
        @csrf
        <div class="form-group">
            <label>Livraison</label>
            <select name="livraison_id" class="form-control" required>
                <option value="">-- Sélectionner --</option>
                @foreach($livraisons as $livraison)
                    <option value="{{ $livraison->id }}">{{ $livraison->id }}</option>
                @endforeach
            </select>
        </div>
        <div class="form-group">
            <label>Date</label>
            <input type="date" name="date" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-success mt-2">Enregistrer</button>
    </form>
   <select name="client_id" id="client_id" class="form-select" required 
        onchange="loadValidProformas(this.value)">
    <option value="">Sélectionner un client</option>
    @foreach($clients as $client)
        @php
            $validProformasCount = $client->proformas
                ->where('statut', 'valide')
                ->whereNull('bon_de_livraison_id') // si colonne existe
                ->count();
        @endphp
        
        <option value="{{ $client->id }}"
                data-valid-count="{{ $validProformasCount }}">
            {{ $client->Nom }}
            @if($validProformasCount > 0)
                <span class="text-success">
                    ({{ $validProformasCount }} proforma(s) valide(s))
                </span>
            @endif
        </option>
    @endforeach
</select>
</div>
@endsection
