@extends('layouts.dashboard')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3">Gestion des Livraisons</h1>
    <a href="{{ route('livraisons.create') }}" class="btn btn-primary">
        <i class="fas fa-plus"></i> Nouvelle Livraison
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
                        <th>Date Livraison</th>
                        <th>Adresse</th>
                        <th>Statut</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($livraisons as $livraison)
                    <tr>
                        <td>LIV-{{ str_pad($livraison->id, 4, '0', STR_PAD_LEFT) }}</td>
                        <td>{{ $livraison->client->Nom ?? 'N/A' }}</td>
                        <td>{{ \Carbon\Carbon::parse($livraison->date_livraison)->format('d/m/Y') }}</td>
                        <td>{{ $livraison->adresse_livraison }}</td>
                        <td>
                            <span class="badge bg-{{ $livraison->statut == 'livre' ? 'success' : ($livraison->statut == 'annule' ? 'danger' : 'warning') }}">
                                {{ $livraison->statut }}
                            </span>
                        </td>
                    <td style="white-space: nowrap;">
    <!-- Bouton Modifier -->
    <a href="{{ route('livraisons.edit', $livraison->id) }}" class="btn btn-sm btn-warning">
        <i class="fas fa-edit"></i>
    </a>

    <!-- Bouton BL -->
    @if($livraison->statut === 'livre')
        @if($livraison->bon_de_livraison_id)
            <!-- Bouton VERT -->
            <a href="{{ route('bon_de_livraisons.show', $livraison->bon_de_livraison_id) }}" 
               class="btn btn-sm btn-success">
               <i class="fas fa-file-invoice"></i>
            </a>
        @endif
    @endif

    <!-- Bouton Supprimer -->
    <form action="{{ route('livraisons.destroy', $livraison) }}" method="POST" class="d-inline-block">
        @csrf 
        @method('DELETE')
        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Supprimer ?')">
            <i class="fas fa-trash"></i>
        </button>
    </form>
</td>
                 
 
                  </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        
        @if($livraisons->isEmpty())
        <div class="text-center py-4">
            <p class="text-muted">Aucune livraison trouvée</p>
            <a href="{{ route('livraisons.create') }}" class="btn btn-primary">Créer la première livraison</a>
        </div>
        @endif
    </div>

    <script>
document.addEventListener('DOMContentLoaded', function() {
    // Gestion des boutons "Générer BL"
    document.querySelectorAll('.generer-bl-btn').forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            
            const livraisonId = this.getAttribute('data-livraison-id');
            const url = this.getAttribute('data-url');
            
            if (confirm('Générer un bon de livraison pour la livraison LIV-' + String(livraisonId).padStart(4, '0') + ' ?')) {
                // Afficher un indicateur de chargement
                const originalHTML = this.innerHTML;
                this.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
                this.disabled = true;
                
                // Créer un formulaire dynamique
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = url;
                form.style.display = 'none';
                
                // Ajouter le token CSRF
                const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
                const csrfInput = document.createElement('input');
                csrfInput.type = 'hidden';
                csrfInput.name = '_token';
                csrfInput.value = csrfToken;
                form.appendChild(csrfInput);
                
                // Soumettre le formulaire
                document.body.appendChild(form);
                form.submit();
            }
        });
    });
});
</script>
</div>
@endsection