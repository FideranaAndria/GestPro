@extends('layouts.app')
@section('content')
<div class="container">
    <h1>Bons de commande</h1>
    <a href="{{ route('bon_de_commandes.create') }}" class="btn btn-primary mb-3">Ajouter</a>
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    <table class="table table-bordered">
        <thead>
            <tr><th>ID</th><th>Proforma</th><th>Date</th><th>Status</th><th>Actions</th></tr>
        </thead>
        <tbody>
            @foreach($bons as $bon)
            <tr>
                <td>{{ $bon->id }}</td>
                <td>{{ $bon->proforma->id }}</td>
                <td>{{ $bon->date }}</td>
                <td>{{ $bon->status }}</td>
                <td>
                    <a href="{{ route('bon_de_commandes.edit', $bon->id) }}" class="btn btn-warning btn-sm">Editer</a>
                    <form action="{{ route('bon_de_commandes.destroy', $bon->id) }}" method="POST" style="display:inline;">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Êtes-vous sûr ?')">Supprimer</button>
                    </form>
                </td>
                <td class="fw-bold text-success">
    {{ $commande->total_ttc_from_proforma_formatted }}
</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
