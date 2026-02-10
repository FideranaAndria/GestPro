<?php

namespace App\Http\Controllers;

use App\Models\Proforma;
use App\Models\Client;
use Illuminate\Http\Request;

class ProformaController extends Controller
{
    public function index()
    {
        $proformas = Proforma::with('client')->get();
        return view('proformas.index', compact('proformas'));
    }

    public function create()
    {
        $clients = Client::all();
        return view('proformas.create', compact('clients'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'client_id' => 'required|exists:clients,id',
            'date' => 'required|date',
        ]);

        Proforma::create([
            'client_id' => $request->client_id,
            'date' => $request->date,
            'status' => 'en_attente'
        ]);

        return redirect()->route('proformas.index')->with('success', 'Proforma ajoutée avec succès.');
    }

    public function edit(Proforma $proforma)
    {
        $clients = Client::all();
        return view('proformas.edit', compact('proforma', 'clients'));
    }

    public function update(Request $request, Proforma $proforma)
    {
        $request->validate([
            'client_id' => 'required|exists:clients,id',
            'date' => 'required|date',
        ]);

        $proforma->update([
            'client_id' => $request->client_id,
            'date' => $request->date
        ]);

        return redirect()->route('proformas.index')->with('success', 'Proforma mise à jour avec succès.');
    }

    // CETTE MÉTHODE DOIT EXISTER
   public function updateStatus(Request $request, $id)  // Note: $id, pas Proforma $proforma
{
    $request->validate([
        'status' => 'required|in:en_attente,valide,refuse'
    ]);

    $proforma = Proforma::findOrFail($id);  // Trouver par ID
    $proforma->update(['status' => $request->status]);

    return redirect()->route('proformas.index')
        ->with('success', 'Statut de la proforma mis à jour avec succès.');
}

    public function destroy(Proforma $proforma)
    {
        $proforma->delete();
        return redirect()->route('proformas.index')->with('success', 'Proforma supprimée avec succès.');
    }
public function details(Proforma $proforma)
{
    // Charge les détails et le client
    $proforma->load(['details', 'client']);
    
    // Vérifie si des détails existent
    if ($proforma->details->isEmpty()) {
        return response()->json([
            'success' => false,
            'message' => 'Aucun article dans cette proforma',
            'details' => []
        ]);
    }
    
    // Calcule le montant total
    $total = $proforma->details->sum(function($detail) {
        return $detail->quantite * $detail->prix_unitaire;
    });
    
    return response()->json([
        'success' => true,
        'details' => $proforma->details->map(function($detail) {
            return [
                'id' => $detail->id,
                'article' => $detail->article,           // ← 'article' pas 'designation'
                'description' => $detail->description,
                'quantite' => $detail->quantite,
                'unite' => $detail->unite ?? 'unité',
                'prix_unitaire' => $detail->prix_unitaire, // ← 'prix_unitaire' pas 'prix'
                'sous_total' => $detail->quantite * $detail->prix_unitaire // Calcule le sous-total
            ];
        }),
        'montant_total' => $total,
        'client' => $proforma->client->Nom ?? 'Client inconnu'
    ]);
}

    public function getDetails(Proforma $proforma)
{
    return response()->json([
        'success' => true,
        'details' => $proforma->details->map(function($detail) {
            return [
                'article' => $detail->article,
                'description' => $detail->description,
                'quantite' => $detail->quantite,
                'unite' => $detail->unite,
                'prix_unitaire' => $detail->prix_unitaire,
                'sous_total' => $detail->sous_total
            ];
        }),
        'montant_total' => $proforma->montant_total
    ]);
    
}
// Dans ProformaController
public function ajaxDetails(Proforma $proforma)
{
    try {
        // Charger les relations nécessaires
        $proforma->load(['details', 'client']);
        
        // Si pas de détails, retourner tableau vide
        if (!$proforma->details || $proforma->details->isEmpty()) {
            return response()->json([
                'success' => true,
                'details' => [],
                'montant_total' => (float) ($proforma->montant_total ?? 0),
                'client' => $proforma->client->Nom ?? 'N/A'
            ]);
        }
        
        // Formater les détails
        $formattedDetails = $proforma->details->map(function ($detail) {
            return [
                'article' => $detail->designation ?? ($detail->produit->designation ?? 'Article'),
                'description' => $detail->description ?? ($detail->produit->description ?? null),
                'quantite' => (int) $detail->quantite,
                'unite' => $detail->unite ?? ($detail->produit->unite ?? 'unité'),
                'prix_unitaire' => (float) ($detail->prix_unitaire ?? 0),
                'sous_total' => (float) ($detail->montant_ht ?? ($detail->quantite * ($detail->prix_unitaire ?? 0))),
            ];
        });
        
        return response()->json([
            'success' => true,
            'details' => $formattedDetails,
            'montant_total' => (float) ($proforma->montant_total ?? $formattedDetails->sum('sous_total')),
            'client' => $proforma->client->Nom ?? ($proforma->client->name ?? 'N/A')
        ]);
        
    } catch (\Exception $e) {
        \Log::error('Erreur dans ajaxDetails:', [
            'proforma_id' => $proforma->id,
            'error' => $e->getMessage(),
            'trace' => $e->getTraceAsString()
        ]);
        
        return response()->json([
            'success' => false,
            'message' => 'Erreur technique: ' . $e->getMessage(),
            'details' => []
        ], 500);
    }
}
}
