@extends('layouts.app')
@section('content')
<div class="container">
    <h1>Factures</h1>
    <a href="{{ route('factures.create') }}" class="btn btn-primary mb-3">Ajouter une facture</a>
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    <table class="table table-bordered">
        <thead>
            <tr><th>ID</th><th>Bon de livraison</th><th>Date</th><th>Montant total</th><th>Actions</th></tr>
        </thead>
        <tbody>
            @foreach($factures as $facture)
            <tr>
                <td>{{ $facture->id }}</td>
                <td>{{ $facture->bonDeLivraison->id }}</td>
                <td>{{ $facture->date }}</td>
                <td>{{ $facture->montant_total }}</td>
                <td>
                    <a href="{{ route('factures.edit', $facture->id) }}" class="btn btn-warning btn-sm">Editer</a>
                    <form action="{{ route('factures.destroy', $facture->id) }}" method="POST" style="display:inline;">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Êtes-vous sûr ?')">Supprimer</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
