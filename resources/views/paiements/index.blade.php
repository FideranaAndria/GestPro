@extends('layouts.dashboard')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3">Gestion des Paiements</h1>
    <a href="{{ route('paiements.create') }}" class="btn btn-primary">
        <i class="fas fa-plus"></i> Nouveau Paiement
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="card shadow">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>Référence</th>
                        <th>Client</th>
                        <th>Montant</th>
                        <th>Date Paiement</th>
                        <th>Méthode</th>
                        <th>Statut</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($paiements as $paiement)
                    <tr>
                        <td>PAY-{{ str_pad($paiement->id, 4, '0', STR_PAD_LEFT) }}</td>
                        <td>{{ $paiement->client->Nom ?? 'N/A' }}</td>
                        <td>{{ number_format($paiement->montant, 2, ',', ' ') }} MGA</td>
                        <td>{{ \Carbon\Carbon::parse($paiement->date_paiement)->format('d/m/Y') }}</td>
                        <td>
                            <span class="badge bg-secondary">{{ $paiement->methode_paiement }}</span>
                        </td>
                        <td>
                            <span class="badge bg-{{ $paiement->statut == 'paye' ? 'success' : ($paiement->statut == 'annule' ? 'danger' : 'warning') }}">
                                {{ $paiement->statut }}
                            </span>
                        </td>
                        <td>
                            <a href="{{ route('paiements.edit', $paiement->id) }}" class="btn btn-sm btn-warning">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('paiements.destroy', $paiement->id) }}" method="POST" class="d-inline">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Êtes-vous sûr?')">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        
        @if($paiements->isEmpty())
        <div class="text-center py-4">
            <p class="text-muted">Aucun paiement trouvé</p>
            <a href="{{ route('paiements.create') }}" class="btn btn-primary">Enregistrer le premier paiement</a>
        </div>
        @endif
    </div>
</div>
@endsection