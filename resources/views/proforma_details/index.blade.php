@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3">Détail de la Proforma</h1>
        <div>
            <a href="{{ route('proforma_details.create', $proforma->id) }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> Ajouter un Article
            </a>
            <a href="{{ route('proformas.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Retour
            </a>
            <button onclick="window.print()" class="btn btn-info">
                <i class="fas fa-print"></i> Imprimer
            </button>
            @if($proforma->status == 'valide' && !$proforma->hasBonDeCommande())
               <a href="{{ route('proformas.generate-bon-commande', $proforma) }}" class="btn btn-success" 
                  onclick="return confirm('Générer un bon de commande à partir de cette proforma?')">
                 <i class="fas fa-file-contract"></i> Générer Bon de Commande
                </a>
            @endif
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Carte principale style facture -->
    <div class="card shadow-lg border-0">
        <div class="card-header bg-dark text-white py-3">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <h4 class="mb-0"><i class="fas fa-file-invoice"></i> PROFORMA</h4>
                    <small class="text-light">Référence: PRO-{{ str_pad($proforma->id, 4, '0', STR_PAD_LEFT) }}</small>
                </div>
                <div class="col-md-6 text-end">
                    <span class="badge bg-{{ $proforma->status == 'valide' ? 'success' : ($proforma->status == 'refuse' ? 'danger' : 'warning') }} fs-6">
                        {{ strtoupper($proforma->status) }}
                    </span>
                </div>
            </div>
        </div>

        <div class="card-body">
            <div class="row mb-4">
                <div class="col-md-12">
                    <div class="border p-3 rounded">
                        <div class="row">
                            <div class="col-md-6 border-end">
                                <h6 class="border-bottom pb-2"><i class="fas fa-user me-2"></i>INFORMATIONS CLIENT</h6>
                                <div class="mt-2">
                                    <strong>Nom:</strong> {{ $proforma->client->Nom ?? 'N/A' }}<br>
                                    <strong>Email:</strong> {{ $proforma->client->Email ?? 'N/A' }}<br>
                                    <strong>Contact:</strong> {{ $proforma->client->Contact ?? 'N/A' }}<br>
                                    <strong>Adresse:</strong> {{ $proforma->client->Adresse ?? 'N/A' }}
                                </div>
                            </div>
                            
                            <!-- Informations Entreprise -->
                            <div class="col-md-6">
                                <h6 class="border-bottom pb-2"><i class="fas fa-building me-2"></i>INFORMATIONS ENTREPRISE</h6>
                                <div class="mt-2">
                                    <strong>NIF:</strong> {{ $proforma->client->nif ?? 'Non renseigné' }}<br>
                                    <strong>STAT:</strong> {{ $proforma->client->stat ?? 'Non renseigné' }}<br>
                                    <strong>Référence:</strong> PRO-{{ str_pad($proforma->id, 4, '0', STR_PAD_LEFT) }}<br>
                                    <strong>Date:</strong> {{ \Carbon\Carbon::parse($proforma->date)->format('d/m/Y') }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tableau des articles -->
            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead class="table-primary">
                        <tr>
                            <th width="5%">#</th>
                            <th width="25%">DÉSIGNATION</th>
                            <th width="35%">DESCRIPTION</th>
                            <th width="10%" class="text-center">QUANTITÉ</th>
                            <th width="15%" class="text-end">PRIX UNITAIRE</th>
                            <th width="15%" class="text-end">TOTAL</th>
                            <th width="10%" class="text-center">ACTIONS</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($details as $detail)
                        <tr>
                            <td class="text-center">{{ $loop->iteration }}</td>
                            <td class="fw-bold">{{ $detail->article }}</td> <!-- Changé de $detail->designation à $detail->article -->
                            <td>{{ $detail->description ?? '-' }}</td>
                            <td class="text-center">{{ $detail->quantite }}</td>
                            <td class="text-end">{{ number_format($detail->prix_unitaire, 2, ',', ' ') }} MGA</td> <!-- Changé de $detail->prix à $detail->prix_unitaire -->
                            <td class="text-end fw-bold">{{ number_format($detail->quantite * $detail->prix_unitaire, 2, ',', ' ') }} MGA</td> <!-- Changé ici aussi -->
                            <td class="text-center">
                                <div class="btn-group btn-group-sm">
                                    <a href="{{ route('proforma_details.edit', $detail->id) }}" class="btn btn-outline-warning" title="Modifier">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('proforma_details.destroy', $detail->id) }}" method="POST" class="d-inline">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger" onclick="return confirm('Supprimer cet article?')" title="Supprimer">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach

                        @if($details->isEmpty())
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">
                                <i class="fas fa-inbox fa-2x mb-2"></i><br>
                                Aucun article ajouté à cette proforma
                            </td>
                        </tr>
                        @endif
                    </tbody>
                    <tfoot class="table-active">
                        <tr>
                            <td colspan="5" class="text-end fw-bold fs-6">SOUS-TOTAL:</td>
                            <td class="text-end fw-bold fs-6">{{ number_format($total, 2, ',', ' ') }} MGA</td>
                            <td></td>
                        </tr>
                        <tr>
                            <td colspan="5" class="text-end fw-bold fs-6">TVA (20%):</td>
                            <td class="text-end fw-bold fs-6">{{ number_format($total * 0.2, 2, ',', ' ') }} MGA</td>
                            <td></td>
                        </tr>
                        <tr class="table-success">
                            <td colspan="5" class="text-end fw-bold fs-5">TOTAL GÉNÉRAL:</td>
                            <td class="text-end fw-bold fs-5">{{ number_format($total * 1.2, 2, ',', ' ') }} MGA</td>
                            <td></td>
                        </tr>
                    </tfoot>
                </table>
            </div>

            <!-- Notes et conditions -->
            <div class="row mt-4">
                <div class="col-md-12">
                    <div class="border p-3 rounded">
                        <h6 class="border-bottom pb-2"><i class="fas fa-sticky-note me-2"></i>CONDITIONS ET NOTES</h6>
                        <small class="text-muted">
                            • Validité de l'offre: 30 jours<br>
                            • Délai de livraison: À convenir<br>
                            • Mode de paiement: 50% à la commande, 50% à la livraison<br>
                            • Garantie: 12 mois
                        </small>
                    </div>
                </div>
            </div>
        </div>

        <div class="card-footer bg-light">
            <div class="row">
                <div class="col-md-6">
                    <small class="text-muted">
                        <i class="fas fa-clock me-1"></i>Créé le: {{ $proforma->created_at->format('d/m/Y H:i') }}
                    </small>
                </div>
                <div class="col-md-6 text-end">
                    <small class="text-muted">
                        Document généré par Gestion Commerciale
                    </small>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
@media print {
    .btn, .card-footer, .alert {
        display: none !important;
    }
    .card {
        border: none !important;
        box-shadow: none !important;
    }
}
</style>
@endsection