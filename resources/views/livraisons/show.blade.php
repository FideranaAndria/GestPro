@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3">Détails de la Livraison</h1>
        <a href="{{ route('livraisons.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Retour
        </a>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="card shadow mb-4">
                <div class="card-header bg-white">
                    <h5 class="mb-0">Informations de la Livraison</h5>
                </div>
                <div class="card-body">
                    <table class="table table-bordered">
                        <tr>
                            <th style="width: 30%">Référence:</th>
                            <td>LIV-{{ str_pad($livraison->id, 4, '0', STR_PAD_LEFT) }}</td>
                        </tr>
                        <tr>
                            <th>Client:</th>
                            <td>{{ $livraison->client->Nom ?? 'N/A' }}</td>
                        </tr>
                        <tr>
                            <th>Date de livraison:</th>
                            <td>{{ \Carbon\Carbon::parse($livraison->date_livraison)->format('d/m/Y') }}</td>
                        </tr>
                        <tr>
                            <th>Adresse:</th>
                            <td>{{ $livraison->adresse_livraison }}</td>
                        </tr>
                        <tr>
                            <th>Statut:</th>
                            <td>
                                <span class="badge bg-{{ $livraison->statut == 'livre' ? 'success' : ($livraison->statut == 'annule' ? 'danger' : 'warning') }}">
                                    {{ $livraison->statut }}
                                </span>
                            </td>
                        </tr>
                        @if($livraison->notes)
                        <tr>
                            <th>Notes:</th>
                            <td>{{ $livraison->notes }}</td>
                        </tr>
                        @endif
                    </table>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow">
                <div class="card-header bg-white">
                    <h5 class="mb-0">Actions</h5>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="{{ route('livraisons.edit', $livraison) }}" class="btn btn-warning">
                            <i class="fas fa-edit"></i> Modifier
                        </a>
                        
                        @if($livraison->statut === 'livre' && !$livraison->bon_de_livraison_id)
                            <form action="{{ route('livraisons.generer-bon-de-livraison', $livraison) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-success w-100">
                                    <i class="fas fa-file-invoice"></i> Générer Bon de Livraison
                                </button>
                            </form>
                        @elseif($livraison->bon_de_livraison_id)
                            <a href="{{ route('bon-de-livraisons.show', $livraison->bon_de_livraison_id) }}" class="btn btn-info">
                                <i class="fas fa-eye"></i> Voir Bon de Livraison
                            </a>
                            <a href="{{ route('bon-de-livraisons.pdf', $livraison->bon_de_livraison_id) }}" class="btn btn-secondary">
                                <i class="fas fa-print"></i> Imprimer BL
                            </a>
                        @endif
                        
                        <form action="{{ route('livraisons.destroy', $livraison) }}" method="POST" 
                              onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette livraison ?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger w-100">
                                <i class="fas fa-trash"></i> Supprimer
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection