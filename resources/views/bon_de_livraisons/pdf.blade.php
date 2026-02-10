<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Bon de Livraison - {{ $bonDeLivraison->numero_bl }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; }
        .header { text-align: center; margin-bottom: 30px; }
        .company-info { float: left; width: 50%; }
        .client-info { float: right; width: 50%; text-align: right; }
        .clear { clear: both; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #000; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        .total { text-align: right; font-weight: bold; margin-top: 20px; }
        .footer { margin-top: 50px; font-size: 12px; }
        .signature { margin-top: 100px; }
        .text-right { text-align: right; }
        .mb-3 { margin-bottom: 15px; }
    </style>
</head>
<body>
    <div class="header">
        <h1>BON DE LIVRAISON</h1>
        <h3>N°: {{ $bonDeLivraison->numero_bl }}</h3>
    </div>

    <div class="company-info">
        <h4>{{ config('app.name', 'VOTRE ENTREPRISE') }}</h4>
        <p>{{ config('company.address', 'Adresse de votre entreprise') }}</p>
        <p>Téléphone: {{ config('company.phone', 'XX XX XX XX') }}</p>
        <p>Email: {{ config('company.email', 'contact@entreprise.mg') }}</p>
        @if(config('company.nif'))
            <p>NIF: {{ config('company.nif') }}</p>
        @endif
        @if(config('company.stat'))
            <p>STAT: {{ config('company.stat') }}</p>
        @endif
    </div>

    <div class="client-info">
        <h4>CLIENT</h4>
        <p><strong>{{ $bonDeLivraison->client->Nom ?? 'N/A' }}</strong></p>
        <p>{{ $bonDeLivraison->client->adresse ?? 'Non spécifiée' }}</p>
        @if($bonDeLivraison->client->telephone)
            <p>Tél: {{ $bonDeLivraison->client->telephone }}</p>
        @endif
        @if($bonDeLivraison->client->email)
            <p>Email: {{ $bonDeLivraison->client->email }}</p>
        @endif
        @if($bonDeLivraison->client->nif)
            <p>NIF: {{ $bonDeLivraison->client->nif }}</p>
        @endif
    </div>

    <div class="clear"></div>

    <hr>

    <div class="mb-3">
        <p><strong>Date du BL:</strong> {{ \Carbon\Carbon::parse($bonDeLivraison->date_bl)->format('d/m/Y') }}</p>
        <p><strong>Adresse de livraison:</strong> {{ $bonDeLivraison->adresse_livraison }}</p>
        @if($bonDeLivraison->notes)
            <p><strong>Notes:</strong> {{ $bonDeLivraison->notes }}</p>
        @endif
        @if($bonDeLivraison->proforma)
            <p><strong>Proforma source:</strong> #{{ $bonDeLivraison->proforma->numero }}</p>
        @endif
    </div>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Désignation</th>
                <th>Description</th>
                <th>Quantité</th>
                <th>Unité</th>
                <th class="text-right">Prix Unitaire</th>
                <th class="text-right">Montant HT</th>
            </tr>
        </thead>
        <tbody>
            @foreach($bonDeLivraison->details as $index => $detail)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $detail->designation }}</td>
                <td>{{ $detail->description ?? '-' }}</td>
                <td>{{ $detail->quantite }}</td>
                <td>{{ $detail->unite }}</td>
                <td class="text-right">{{ number_format($detail->prix_unitaire, 2, ',', ' ') }} Ar</td>
                <td class="text-right">{{ number_format($detail->montant_ht, 2, ',', ' ') }} Ar</td>
            </tr>
            @endforeach
        </tbody>
    </table>

   <div class="total">
    <h3>TOTAL HT: {{ number_format($totalHT, 2, ',', ' ') }} Ar</h3>
    <h4>TVA (20%): {{ number_format($totalHT * 0.20, 2, ',', ' ') }} Ar</h4>
    <h4>TOTAL TTC: {{ number_format($totalHT * 1.20, 2, ',', ' ') }} Ar</h4>
</div>
    <div class="signature">
        <div style="float: left; width: 45%;">
            <p>Le Responsable,</p>
            <br><br><br>
            <p>_________________________</p>
            <p>Nom et signature</p>
        </div>
        <div style="float: right; width: 45%;">
            <p>Le client,</p>
            <br><br><br>
            <p>_________________________</p>
            <p>Nom et signature</p>
        </div>
        <div style="clear: both;"></div>
    </div>

    <div class="footer">
        <p>Ce bon de livraison a été généré automatiquement le {{ now()->format('d/m/Y H:i') }}</p>
        @if($bonDeLivraison->livraison)
            <p>Référence livraison: #{{ $bonDeLivraison->livraison->id }}</p>
        @endif
    </div>
    @if(!request()->has('download'))
<script>
    // Imprimer automatiquement
    window.onload = function() {
        setTimeout(function() {
            window.print();
        }, 1000);
    };
    
    // Retour après impression
    window.onafterprint = function() {
        setTimeout(function() {
            window.history.back();
        }, 500);
    };
</script>
@endif
</body>
</html>