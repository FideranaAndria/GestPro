@extends('layouts.dashboard')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3">Gestion des Proformas</h1>
    <a href="{{ route('proformas.create') }}" class="btn btn-primary">
        <i class="fas fa-plus"></i> Nouvelle Proforma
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
                        <th>N° Proforma</th>
                        <th>Client</th>
                        <th>Date</th>
                        <th>Statut</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($proformas as $proforma)
                    <tr>
                        <td>PRO-{{ str_pad($proforma->id, 4, '0', STR_PAD_LEFT) }}</td>
                        <td>{{ $proforma->client->Nom ?? 'N/A' }}</td>
                        <td>{{ \Carbon\Carbon::parse($proforma->date)->format('d/m/Y') }}</td>
                        <td>
                            <div class="btn-group" role="group">
                                <button type="button" 
                                        class="btn btn-sm {{ $proforma->status == 'en_attente' ? 'btn-warning' : 'btn-outline-warning' }}"
                                        onclick="updateStatus({{ $proforma->id }}, 'en_attente')">
                                    En attente
                                </button>
                                <button type="button" 
                                        class="btn btn-sm {{ $proforma->status == 'valide' ? 'btn-success' : 'btn-outline-success' }}"
                                        onclick="updateStatus({{ $proforma->id }}, 'valide')">
                                    Validé
                                </button>
                                <button type="button" 
                                        class="btn btn-sm {{ $proforma->status == 'refuse' ? 'btn-danger' : 'btn-outline-danger' }}"
                                        onclick="updateStatus({{ $proforma->id }}, 'refuse')">
                                    Refusé
                                </button>
                            </div>
                        </td>
                        <td>
                            <a href="{{ route('proformas.edit', $proforma) }}" class="btn btn-sm btn-warning" title="Modifier">
                                <i class="fas fa-edit"></i>
                            </a>
                            <a href="{{ route('proforma_details.index', $proforma) }}" class="btn btn-sm btn-info" title="Détails">
                                <i class="fas fa-list"></i>
                            </a>
                            
                            <!-- Bouton pour créer BL si proforma est validée -->
                            <!-- @if($proforma->status == 'valide')
                                <a href="{{ route('bon-de-livraisons.create-from-proforma', $proforma) }}" 
                                   class="btn btn-sm btn-success" title="Créer BL"
                                   onclick="return confirm('Créer un bon de livraison depuis cette proforma ?')">
                                    <i class="fas fa-truck"></i>
                                </a>
                            @endif -->
                            
                            <form action="{{ route('proformas.destroy', $proforma) }}" method="POST" class="d-inline">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Êtes-vous sûr?')" title="Supprimer">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        
        @if($proformas->isEmpty())
        <div class="text-center py-4">
            <p class="text-muted">Aucune proforma trouvée</p>
            <a href="{{ route('proformas.create') }}" class="btn btn-primary">Créer la première proforma</a>
        </div>
        @endif
    </div>
</div>

<!-- Formulaire caché pour changer le statut -->
<form id="statusForm" method="POST" style="display: none;">
    @csrf
    @method('PUT')
    <input type="hidden" name="status" id="statusInput">
</form>


<script>
javascript
function updateStatus(proformaId, status) {
    if (confirm('Voulez-vous vraiment changer le statut de cette proforma?')) {
        const form = document.getElementById('statusForm');
        // Utilisez le nom de route Laravel
        form.action = "{{ route('proformas.updateStatus', ':id') }}".replace(':id', proformaId);
        document.getElementById('statusInput').value = status;
        form.submit();
    }
}
</script>
@endsection