@extends('layouts.app')
@section('content')
<div class="container">
    <h1>Bons de livraison</h1>
    <a href="{{ route('bon_de_livraisons.create') }}" class="btn btn-primary mb-3">Ajouter un bon de livraison</a>
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    <table class="table table-bordered">
        <thead>
            <tr><th>ID</th><th>Livraison</th><th>Date</th><th>Actions</th></tr>
        </thead>
        <tbody>
            @foreach($bons as $bon)
            <tr>
                <td>{{ $bon->id }}</td>
                <td>{{ $bon->livraison->id }}</td>
                <td>{{ $bon->date }}<@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3">Bons de Livraison</h1>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card shadow">
        <div class="card-body">
            @if($bonDeLivraisons->count() > 0)
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>N° BL</th>
                            <th>Date</th>
                            <th>Client</th>
                            <th>Livraison</th>
                            <th>Statut</th>
                            <th>Total</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($bonDeLivraisons as $bl)
                        <tr>
                            <td>{{ $bl->numero_bl }}</td>
                            <td>{{ \Carbon\Carbon::parse($bl->date_bl)->format('d/m/Y') }}</td>
                            <td>{{ $bl->client->Nom ?? 'N/A' }}</td>
                            <td>
                                @if($bl->livraison)
                                    LIV-{{ str_pad($bl->livraison->id, 4, '0', STR_PAD_LEFT) }}
                                @else
                                    -
                                @endif
                            </td>
                            <td>
                                <span class="badge bg-{{ $bl->statut_couleur }}">
                                    {{ $bl->statut }}
                                </span>
                            </td>
                            <td>{{ number_format($bl->montant_total, 2, ',', ' ') }} Ar</td>
                            <td>
                                <a href="{{ route('bon_de_livraisons.show', $bl) }}" 
                                   class="btn btn-sm btn-info">
                                    <i class="fas fa-eye"></i>
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @else
            <div class="text-center py-4">
                <p class="text-muted">Aucun Bon de Livraison</p>
            </div>
            @endif
        </div>
    </div>
</div>
<!-- Dans ton modal existant -->
<div class="modal-body">
    <div class="mb-3">
        <label for="proforma_id" class="form-label">Sélectionner une proforma</label>
        <select name="proforma_id" id="proforma_id" class="form-select" required
                onchange="previewProformaDetails(this.value)">
            <option value="">Sélectionner...</option>
            @foreach($proformas as $proforma)
                <option value="{{ $proforma->id }}"
                        data-montant="{{ $proforma->montant_total }}">
                    Proforma #{{ $proforma->numero }} - 
                    {{ $proforma->client->Nom ?? 'Client' }} - 
                    {{ \Carbon\Carbon::parse($proforma->date)->format('d/m/Y') }}
                </option>
            @endforeach
        </select>
        <div class="form-text">
            Sélectionnez une proforma pour importer automatiquement ses articles.
        </div>
    </div>
    
    <!-- Aperçu des articles -->
    <div class="alert alert-info" id="proformaPreview" style="display: none;">
        <h6>Articles qui seront importés :</h6>
        <div id="articlesList"></div>
        <hr>
        <strong>Total : <span id="totalMontant"></span> Ar</strong>
    </div>
</div>

@push('scripts')
<script>
function previewProformaDetails(proformaId) {
    if (!proformaId) {
        $('#proformaPreview').hide();
        return;
    }

    $.ajax({
        url: '{{ route("proformas.details", "") }}/' + proformaId,
        type: 'GET',
        success: function(data) {
            const articlesList = $('#articlesList');
            articlesList.empty();
            
            data.details.forEach(function(detail, index) {
                articlesList.append(`
                    <div class="mb-2">
                        <strong>${detail.article}</strong><br>
                        <small class="text-muted">
                            ${detail.quantite} x ${detail.prix_unitaire.toLocaleString('fr-FR')} Ar = 
                            ${detail.sous_total.toLocaleString('fr-FR')} Ar
                        </small>
                    </div>
                `);
            });

            $('#totalMontant').text(data.montant_total.toLocaleString('fr-FR'));
            $('#proformaPreview').show();
        }
    });
}
</script>
@endpush
@endsection/td>
                <td>
                    <a href="{{ route('bon_de_livraisons.edit', $bon->id) }}" class="btn btn-warning btn-sm">Editer</a>
                    <form action="{{ route('bon_de_livraisons.destroy', $bon->id) }}" method="POST" style="display:inline;">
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
