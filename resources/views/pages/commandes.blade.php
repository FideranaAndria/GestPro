@extends('layouts.dashboard')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3">Gestion des Commandes</h1>
    <div class="alert alert-info py-2">
        <i class="fas fa-info-circle me-2"></i>
        Seuls les bons de commande des proformas validées sont affichés ici.
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card shadow">
            <div class="card-header bg-info text-white">
                <h5 class="mb-0"><i class="fas fa-shopping-cart"></i> Liste des Bons de Commande</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>N° Bon de Commande</th>
                                <th>Client</th>
                                <th>Date</th>
                                <th>Proforma</th>
                                <th>Montant TTC</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($commandes as $commande)
                            <tr>
                                <td class="fw-bold">{{ $commande->numero_bon_commande }}</td>
                                <td>{{ $commande->client->Nom ?? 'N/A' }}</td>
                                <td>{{ \Carbon\Carbon::parse($commande->date_commande)->format('d/m/Y') }}</td>
                                <td>
                                    <span class="badge bg-secondary">
                                        PRO-{{ str_pad($commande->proforma_id, 4, '0', STR_PAD_LEFT) }}
                                    </span>
                                </td>
                               <td class="fw-bold text-success">
                                 @if($commande->proforma && $commande->proforma->details->count() > 0)
                                      @php
                                         // Calculer le total HT depuis les détails de la proforma
                                         $totalHT = $commande->proforma->details->sum(function($detail) {
                                         return $detail->quantite * $detail->prix_unitaire;
                                          });
            
                                         // Calculer le TTC (HT + 20% TVA)
                                          $totalTTC = $totalHT * 1.2;
                                     @endphp
                                          {{ number_format($totalTTC, 2, ',', ' ') }} MGA
                                  @else
                                      0,00 MGA
                                  @endif
                               </td>
                                
                                <td>
                                    <!-- Bouton pour voir le bon de commande -->
                                    <a href="{{ route('bon_de_commandes.show', $commande->id) }}" 
                                       class="btn btn-sm btn-info" 
                                       title="Voir le bon de commande">
                                        <i class="fas fa-eye"></i> Voir
                                    </a>
                                        </ul>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted py-4">
                                    <div class="py-3">
                                        <i class="fas fa-file-invoice fa-3x text-muted mb-3"></i>
                                        <h5>Aucun bon de commande disponible</h5>
                                        <p class="small">
                                            Validez une proforma pour générer automatiquement un bon de commande.<br>
                                            Les proformas en attente ou refusées n'apparaîtront pas ici.
                                        </p>
                                        <a href="{{ route('proformas.index') }}" class="btn btn-primary mt-2">
                                            <i class="fas fa-list"></i> Voir les Proformas
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

@if(session('success'))
<script>
    // Afficher une notification toast
    document.addEventListener('DOMContentLoaded', function() {
        toastr.success("{{ session('success') }}");
    });
</script>
@endif
@endsection