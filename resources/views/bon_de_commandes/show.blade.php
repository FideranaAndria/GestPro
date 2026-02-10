@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3">Bon de Commande N° {{ $bonDeCommande->numero_bon_commande }}</h1>
        <div>
            <a href="{{ route('commandes.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Retour
            </a>
            <button onclick="window.print()" class="btn btn-info">
                <i class="fas fa-print"></i> Imprimer
            </button>
        
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Carte principale style bon de commande -->
    <div class="card shadow-lg border-0" id="printable-area">
        <div class="card-header bg-primary text-white py-3">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <h4 class="mb-0"><i class="fas fa-file-contract"></i> BON DE COMMANDE</h4>
                    <small class="text-light">Référence: {{ $bonDeCommande->numero_bon_commande }}</small>
                </div>
              
            </div>
        </div>

        <div class="card-body">
            <!-- Informations -->
            <div class="row mb-4">
                <div class="col-md-6">
                    <div class="border p-3 rounded">
                        <h6 class="border-bottom pb-2"><i class="fas fa-building me-2"></i>FOURNISSEUR</h6>
                        <div class="mt-2">
                            <strong>NAT PLUS</strong><br>
                            NIF: 3 000 150 743<br>
                            STAT:469 00 11 2009 000 738<br>
                            Adresse: III GS9 Bis Andrefan'Ambohijanahary<br>
                            Téléphone: 034 17 715 00<br>
                            Email: natplus@gmail.com
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="border p-3 rounded">
                        <h6 class="border-bottom pb-2"><i class="fas fa-user me-2"></i>CLIENT</h6>
                        <div class="mt-2">
                            <strong>{{ $bonDeCommande->client->Nom ?? 'N/A' }}</strong><br>
                            {{ $bonDeCommande->client->Adresse ?? 'N/A' }}<br>
                            Contact: {{ $bonDeCommande->client->Contact ?? 'N/A' }}<br>
                            Email: {{ $bonDeCommande->client->Email ?? 'N/A' }}<br>
                            NIF: {{ $bonDeCommande->client->nif ?? 'Non renseigné' }}
                        </div>
                    </div>
                </div>
            </div>

            <!-- Informations bon de commande -->
            <div class="row mb-4">
                <div class="col-md-6">
                    <div class="border p-3 rounded">
                        <h6 class="border-bottom pb-2"><i class="fas fa-info-circle me-2"></i>INFORMATIONS COMMANDE</h6>
                        <div class="mt-2">
                            <strong>N° Bon de Commande:</strong> {{ $bonDeCommande->numero_bon_commande }}<br>
                            <strong>Proforma Référence:</strong> PRO-{{ str_pad($bonDeCommande->proforma_id, 4, '0', STR_PAD_LEFT) }}<br>
                            <strong>Date Commande:</strong> {{ \Carbon\Carbon::parse($bonDeCommande->date_commande)->format('d/m/Y') }}<br>
                            @if($bonDeCommande->date_livraison_prevue)
                            <strong>Livraison Prévue:</strong> {{ \Carbon\Carbon::parse($bonDeCommande->date_livraison_prevue)->format('d/m/Y') }}
                            @endif
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="border p-3 rounded">
                        <h6 class="border-bottom pb-2"><i class="fas fa-money-bill-wave me-2"></i>CONDITIONS</h6>
                        <div class="mt-2">
                            <strong>Conditions de Paiement:</strong><br>
                            {{ $bonDeCommande->conditions_paiement ?? 'À définir' }}<br>
                            <strong>Mode de Livraison:</strong><br>
                            Livraison sur site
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
                            <th width="25%">ARTICLE</th>
                            <th width="30%">DESCRIPTION</th>
                            <th width="10%" class="text-center">QUANTITÉ</th>
                            <th width="15%" class="text-end">PRIX UNITAIRE HT</th>
                            <th width="15%" class="text-end">SOUS-TOTAL HT</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($bonDeCommande->details as $detail)
        <tr>
            <td>{{ $detail->article }}</td>        <!-- ← Depuis proforma_details -->
            <td>{{ $detail->description }}</td>    <!-- ← Depuis proforma_details -->
            <td>{{ $detail->quantite }}</td>       <!-- ← Depuis proforma_details -->
            <td>{{ number_format($detail->prix_unitaire, 2, ',', ' ') }} MGA</td>
            <td>{{ number_format($detail->sous_total, 2, ',', ' ') }} MGA</td>
        </tr>
        @endforeach
                    </tbody>
                    <tfoot class="table-active">
                        <tr>
                            <td colspan="5" class="text-end fw-bold">TOTAL HT:</td>
                            <td class="text-end fw-bold">{{ number_format($bonDeCommande->montant_ht, 2, ',', ' ') }} MGA</td>
                        </tr>
                        <tr>
                            <td colspan="5" class="text-end fw-bold">TVA (20%):</td>
                            <td class="text-end fw-bold">{{ number_format($bonDeCommande->tva, 2, ',', ' ') }} MGA</td>
                        </tr>
                        <tr class="table-success">
                            <td colspan="5" class="text-end fw-bold fs-5">TOTAL TTC:</td>
                            <td class="text-end fw-bold fs-5">{{ number_format($bonDeCommande->montant_ttc, 2, ',', ' ') }} MGA</td>
                        </tr>
                    </tfoot>
                </table>
            </div>

            <!-- Notes et signatures -->
            <div class="row mt-4">
                <div class="col-md-8">
                    <div class="border p-3 rounded">
                        <h6 class="border-bottom pb-2"><i class="fas fa-sticky-note me-2"></i>NOTES</h6>
                        <small class="text-muted">
                            {{ $bonDeCommande->notes ?? 'Aucune note spécifiée.' }}
                        </small>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="border p-3 rounded text-center">
                        <h6 class="border-bottom pb-2">SIGNATURE</h6>
                        <div class="mt-4 pt-4">
                            <p class="text-muted mb-0">Cachet et signature</p>
                            <hr class="my-2">
                            <small class="text-muted">Le Responsable</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card-footer bg-light">
            <div class="row">
                <div class="col-md-6">
                    <small class="text-muted">
                        <i class="fas fa-clock me-1"></i>Créé le: {{ $bonDeCommande->created_at->format('d/m/Y H:i') }}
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
    .btn, .card-footer:last-child, .alert, #printable-area + .card {
        display: none !important;
    }
    .card {
        border: 1px solid #000 !important;
        box-shadow: none !important;
    }
    body {
        background: white !important;
    }
}
</style>
@endsection