@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3">Bon de Livraison #{{ $bonDeLivraison->numero_bl }}</h1>
        <div>
            @if(!$bonDeLivraison->proforma_id && $bonDeLivraison->statut !== 'annulé')
                <!-- Bouton pour lier une proforma si ce n'est pas déjà fait -->
                <button class="btn btn-outline-primary btn-sm me-2" data-bs-toggle="modal" data-bs-target="#linkProformaModal">
                    <i class="fas fa-link"></i> Lier une proforma
                </button>
            @endif
            <a href="{{ route('livraisons.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Retour
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="card shadow mb-4">
                <div class="card-header bg-white">
                    <h5 class="mb-0">Informations du BL</h5>
                </div>
                <div class="card-body">
                    <table class="table table-bordered">
                        <tr>
                            <th style="width: 30%">N° BL:</th>
                            <td>{{ $bonDeLivraison->numero_bl }}</td>
                        </tr>
                        <tr>
                            <th>Date:</th>
                            <td>{{ \Carbon\Carbon::parse($bonDeLivraison->date_bl)->format('d/m/Y') }}</td>
                        </tr>
                        <tr>
                            <th>Client:</th>
                            <td>{{ $bonDeLivraison->client->Nom ?? 'N/A' }}</td>
                        </tr>
                        <tr>
                           <th>Proforma source:</th>
<td>
    @isset($bonDeLivraison->proforma)
        <a href="{{ route('proformas.show', $bonDeLivraison->proforma) }}">
            Proforma #{{ optional($bonDeLivraison->proforma)->numero ?? 
                         'PRO-' . str_pad(optional($bonDeLivraison->proforma)->id, 4, '0', STR_PAD_LEFT) }}
        </a>
    @else
        <span class="text-muted">Aucune proforma associée</span>
    @endisset
</td>
                        </tr>
                        <tr>
                            <th>Livraison associée:</th>
                            <td>
                                @if($bonDeLivraison->livraison)
                                    <a href="{{ route('livraisons.show', $bonDeLivraison->livraison) }}">
                                        LIV-{{ str_pad($bonDeLivraison->livraison->id, 4, '0', STR_PAD_LEFT) }}
                                    </a>
                                @else
                                    -
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>Adresse:</th>
                            <td>{{ $bonDeLivraison->adresse_livraison }}</td>
                        </tr>
                        <tr>
                            <th>Total:</th>
                            <td>{{ number_format($bonDeLivraison->montant_total, 2, ',', ' ') }} Ar</td>
                        </tr>
                        @if($bonDeLivraison->notes)
                        <tr>
                            <th>Notes:</th>
                            <td>{{ $bonDeLivraison->notes }}</td>
                        </tr>
                        @endif
                    </table>

                    <!-- Détails -->
                    <h5 class="mt-4">Articles</h5>
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Désignation</th>
                                <th>Description</th>
                                <th>Quantité</th>
                                <th>Unité</th>
                                <th>Prix Unitaire</th>
                                <th>Montant HT</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($bonDeLivraison->details as $detail)
                            <tr>
                                <td>{{ $detail->designation }}</td>
                                <td>{{ $detail->description ?? '-' }}</td>
                                <td>{{ $detail->quantite }}</td>
                                <td>{{ $detail->unite }}</td>
                                <td>{{ number_format($detail->prix_unitaire, 2, ',', ' ') }} Ar</td>
                                <td>{{ number_format($detail->montant_ht, 2, ',', ' ') }} Ar</td>
                            </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr>
                                <th colspan="5" class="text-end">TOTAL HT:</th>
                                <th>{{ number_format($bonDeLivraison->montant_total, 2, ',', ' ') }} Ar</th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow mb-4">
                <div class="card-header bg-white">
                    <h5 class="mb-0">Actions</h5>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <!-- Bouton pour générer un PDF -->
                        <a href="{{ route('bon-de-livraisons.pdf', $bonDeLivraison) }}" 
                           class="btn btn-primary" target="_blank">
                            <i class="fas fa-print"></i> Imprimer PDF
                        </a>
                        
                        <!-- Bouton pour créer une livraison si non existante -->
                        @if(!$bonDeLivraison->livraison && $bonDeLivraison->statut !== 'annulé')
                        <a href="{{ route('livraisons.create-from-bl', $bonDeLivraison) }}" 
                           class="btn btn-success">
                            <i class="fas fa-truck"></i> Créer Livraison
                        </a>
                        @endif

                        <!-- Supprimer le BL -->
                        <form action="{{ route('bon_de_livraisons.destroy', $bonDeLivraison) }}" 
                              method="POST"
                              onsubmit="return confirm('Supprimer ce Bon de Livraison ?');">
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
@php
    //dd($proformas);
@endphp
<!-- Modal pour lier une proforma -->
@if(!$bonDeLivraison->proforma_id && $bonDeLivraison->statut !== 'annulé')

<div class="modal fade" id="linkProformaModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Lier une proforma</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('bon-de-livraisons.link-proforma', $bonDeLivraison) }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="proforma_id" class="form-label">Sélectionner une proforma *</label>
                       <select name="proforma_id" id="proforma_id" class="form-select" required>
                            <option value="">-- Choisir une proforma --</option>
                           @forelse($proformas as $proforma)
    <option value="{{ $proforma->id }}"
            data-client="{{ $proforma->client->Nom ?? 'N/A' }}"
            data-montant="{{ $proforma->montant_total ?? 0 }}">
        @php
            // Formatage intelligent
            $numero = $proforma->numero ?? ('REF-' . str_pad($proforma->id, 4, '0', STR_PAD_LEFT));
            $client = $proforma->client->Nom ?? ($proforma->client->name ?? 'Client');
            $date = $proforma->date 
                ? \Carbon\Carbon::parse($proforma->date)->format('d/m/Y') 
                : 'Sans date';
            $montant = $proforma->montant_total > 0 
                ? number_format($proforma->montant_total, 2, ',', ' ') . ' Ar' 
                : 'Montant à calculer';
        @endphp
        {{ $numero }} | {{ $client }} | {{ $date }} | {{ $montant }}
    </option>
@empty
    <option value="" disabled>⚠️ Aucune proforma disponible</option>
@endforelse

                        </select>
                        <div class="form-text">
                            Sélectionnez une proforma pour importer automatiquement ses articles dans ce bon de livraison.
                        </div>
                    </div>

                    <!-- Aperçu des articles qui seront importés -->
                    <div class="card mt-3 d-none" id="proformaPreview">
                        <div class="card-header bg-light">
                            <h6 class="mb-0">
                                <i class="fas fa-list"></i> Articles à importer
                                <span class="badge bg-primary float-end" id="articlesCount">0 article(s)</span>
                            </h6>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-sm table-hover mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th width="25%">Article</th>
                                            <th width="35%">Description</th>
                                            <th width="10%" class="text-center">Qté</th>
                                            <th width="15%" class="text-end">Prix unit.</th>
                                            <th width="15%" class="text-end">Sous-total</th>
                                        </tr>
                                    </thead>
                                    <tbody id="articlesTableBody">
                                        <!-- Les articles seront chargés ici -->
                                    </tbody>
                                    <tfoot class="table-light">
                                        <tr>
                                            <th colspan="4" class="text-end">TOTAL :</th>
                                            <th class="text-end" id="totalAmount">0,00 Ar</th>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                        </div>
                    </div>

                    <!-- Message d'information -->
                    <div class="alert alert-info mt-3" id="noProformaSelected">
                        <i class="fas fa-info-circle"></i> Sélectionnez une proforma pour voir les articles à importer.
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-primary" id="linkButton" disabled>
                        <i class="fas fa-link"></i> Lier et importer les articles
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif
@endsection

@push('scripts')
<script>
// Version JavaScript natif (sans jQuery)
document.addEventListener('DOMContentLoaded', function() {
    console.log('DOM chargé - Script de liaison proforma');
    
    // Sélection des éléments
    const proformaSelect = document.getElementById('proforma_id');
    const linkButton = document.getElementById('linkButton');
    const proformaPreview = document.getElementById('proformaPreview');
    const noProformaSelected = document.getElementById('noProformaSelected');
    
    // Vérification des éléments
    console.log('Éléments trouvés:', {
        select: proformaSelect ? 'OUI' : 'NON',
        button: linkButton ? 'OUI' : 'NON',
        preview: proformaPreview ? 'OUI' : 'NON'
    });
    
    if (!proformaSelect || !linkButton) {
        console.error('Éléments manquants!');
        return;
    }
    
    // 1. Écouter le changement sur le select
    proformaSelect.addEventListener('change', function() {
        const proformaId = this.value;
        console.log('Proforma sélectionnée ID:', proformaId);
        
        if (!proformaId) {
            // Aucune sélection
            resetPreview();
            return;
        }
        
        // Activer le bouton IMMÉDIATEMENT
        linkButton.disabled = false;
        console.log('✅ Bouton activé (test)');
        
        // Afficher le chargement
        showLoading();
        
        // 2. Appeler l'API AJAX (fetch)
        const url = '{{ route("proformas.ajax-details", ":id") }}'.replace(':id', proformaId);
        console.log('URL AJAX:', url);
        
        fetch(url)
            .then(response => {
                if (!response.ok) {
                    throw new Error('Erreur HTTP: ' + response.status);
                }
                return response.json();
            })
            .then(data => {
                console.log('Données reçues:', data);
                
                if (data.success && data.details && data.details.length > 0) {
                    displayArticles(data.details);
                    // Le bouton est déjà activé
                } else {
                    showNoArticles();
                }
            })
            .catch(error => {
                console.error('Erreur AJAX:', error);
                showError('Erreur de chargement des articles');
            });
    });
    
    // 3. Écouter aussi le clic (fallback)
    proformaSelect.addEventListener('click', function() {
        if (this.value) {
            setTimeout(() => {
                linkButton.disabled = false;
                console.log('🖱️ Bouton activé via clic');
            }, 100);
        }
    });
    
    // 4. Réinitialiser quand le modal est fermé
    const modal = document.getElementById('linkProformaModal');
    if (modal) {
        modal.addEventListener('hidden.bs.modal', function() {
            console.log('Modal fermé');
            resetPreview();
            proformaSelect.value = '';
        });
    }
    
    // Fonctions auxiliaires
    function showLoading() {
        if (proformaPreview) proformaPreview.classList.remove('d-none');
        if (noProformaSelected) noProformaSelected.classList.add('d-none');
        
        const tbody = document.getElementById('articlesTableBody');
        if (tbody) {
            tbody.innerHTML = `
                <tr>
                    <td colspan="6" class="text-center py-4">
                        <div class="spinner-border spinner-border-sm text-primary"></div>
                        Chargement des articles...
                    </td>
                </tr>
            `;
        }
    }
    
    function displayArticles(details) {
        const tbody = document.getElementById('articlesTableBody');
        if (!tbody) return;
        
        let html = '';
        let total = 0;
        
        details.forEach((detail, index) => {
            const sousTotal = detail.sous_total || (detail.prix_unitaire * detail.quantite);
            total += sousTotal;
            
            html += `
                <tr>
                    <td><strong>${detail.article || 'Article ' + (index+1)}</strong></td>
                    <td><small class="text-muted">${detail.description || '-'}</small></td>
                    <td class="text-center">${detail.quantite}</td>
                    <td class="text-center">${detail.unite || 'unité'}</td>
                    <td class="text-end">${formatCurrency(detail.prix_unitaire)}</td>
                    <td class="text-end"><strong>${formatCurrency(sousTotal)}</strong></td>
                </tr>
            `;
        });
        
        tbody.innerHTML = html;
        
        // Mettre à jour les totaux
        const articlesCount = document.getElementById('articlesCount');
        const totalAmount = document.getElementById('totalAmount');
        
        if (articlesCount) articlesCount.textContent = details.length + ' article(s)';
        if (totalAmount) totalAmount.innerHTML = `<strong>${formatCurrency(total)} Ar</strong>`;
    }
    
    function formatCurrency(amount) {
        const num = parseFloat(amount) || 0;
        return num.toLocaleString('fr-FR', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        });
    }
    
    function resetPreview() {
        if (proformaPreview) proformaPreview.classList.add('d-none');
        if (noProformaSelected) noProformaSelected.classList.remove('d-none');
        if (linkButton) linkButton.disabled = true;
    }
    
    function showNoArticles() {
        const tbody = document.getElementById('articlesTableBody');
        if (tbody) {
            tbody.innerHTML = `
                <tr>
                    <td colspan="6" class="text-center py-4 text-muted">
                        <i class="fas fa-exclamation-triangle"></i>
                        Aucun article trouvé dans cette proforma
                    </td>
                </tr>
            `;
        }
    }
    
    function showError(message) {
        const tbody = document.getElementById('articlesTableBody');
        if (tbody) {
            tbody.innerHTML = `
                <tr>
                    <td colspan="6" class="text-center py-4 text-danger">
                        <i class="fas fa-exclamation-circle"></i>
                        ${message}
                    </td>
                </tr>
            `;
        }
    }
    
    // 5. Test : activer le bouton après 1 seconde
    setTimeout(() => {
        console.log('Test d\'activation automatique...');
        if (linkButton) {
            linkButton.disabled = false;
            console.log('⏱️ Bouton activé par timeout');
        }
    }, 1000);
});
</script>
@endpush
