<?php

namespace App\Http\Controllers;

use App\Models\BonDeLivraison;
use App\Models\Livraison;
use Illuminate\Http\Request;
use App\Models\Proforma;
use App\Models\Client;
use App\Models\BonDeLivraisonDetail;

class BonDeLivraisonController extends Controller
{
    public function index()
    {
        $bonDeLivraisons = BonDeLivraison::with(['client', 'livraison'])
            ->orderBy('created_at', 'desc')
            ->paginate(20);
        
        return view('bon_de_livraisons.index', compact('bonDeLivraisons'));
    }
    
    // Dans BonDeLivraisonController.php
public function create()
{
    // Filtrer les clients qui ont des proformas VALIDES
    $clients = Client::whereHas('proformas', function($query) {
        $query->where('statut', 'valide')  // ou 'confirmé', 'approuvé'
              ->whereDoesntHave('bonDeLivraison'); // Optionnel: non déjà liées
    })->get();
    
    // Ou si vous voulez tous les clients mais avec indication
    $clients = Client::with(['proformas' => function($query) {
        $query->where('statut', 'valide')
              ->whereDoesntHave('bonDeLivraison');
    }])->get();
    
    return view('bon_de_livraisons.create', compact('clients'));
}
    
public function store(Request $request)
{
    $request->validate([
        'proforma_id' => 'required|exists:proformas,id',
        'numero_bl' => 'required|unique:bon_de_livraisons',
        'date_bl' => 'required|date',
        'adresse_livraison' => 'required|string',
    ]);

    $proforma = Proforma::with('details')->findOrFail($request->proforma_id);

    // Calcule le total depuis les détails
    $total = $proforma->details->sum(function($detail) {
        return $detail->quantite * $detail->prix_unitaire;
    });

    // Créer le bon de livraison
    $bonDeLivraison = BonDeLivraison::create([
        'numero_bl' => $request->numero_bl,
        'date_bl' => $request->date_bl,
        'client_id' => $proforma->client_id,
        'proforma_id' => $proforma->id,
        'adresse_livraison' => $request->adresse_livraison,
        'montant_total' => $total,
        'notes' => $request->notes,
        'statut' => 'en_attente',
    ]);

    // Copier les articles de la proforma
    foreach ($proforma->details as $detail) {
        BonDeLivraisonDetail::create([
            'bon_de_livraison_id' => $bonDeLivraison->id,
            'designation' => $detail->article,           // ← 'article' devient 'designation'
            'description' => $detail->description,
            'quantite' => $detail->quantite,
            'unite' => $detail->unite ?? 'unité',
            'prix_unitaire' => $detail->prix_unitaire,
            'montant_ht' => $detail->quantite * $detail->prix_unitaire,
        ]);
    }

    return redirect()->route('bon_de_livraisons.show', $bonDeLivraison)
        ->with('success', 'Bon de livraison créé avec succès.');
}
  public function show(BonDeLivraison $bonDeLivraison)
{
    $bonDeLivraison->load(['client', 'livraison', 'details', 'proforma.details']);
    
    // ASSUREZ-VOUS que le montant est calculé
    if ($bonDeLivraison->montant_total == 0 || $bonDeLivraison->montant_total == null) {
        // Calculez directement sur le bon de livraison
        $bonDeLivraison->montant_total = $bonDeLivraison->details->sum(function($detail) {
            return $detail->quantite * $detail->prix_unitaire;
        });
    }
    
    // Pour les proformas
    $proformas = Proforma::with(['client', 'bonDeLivraison', 'details'])
        ->where('status', 'valide')
        ->where(function($query) use ($bonDeLivraison) {
            $query->whereDoesntHave('bonDeLivraison')
                  ->orWhereHas('bonDeLivraison', function($q) use ($bonDeLivraison) {
                      $q->where('id', $bonDeLivraison->id);
                  });
        })
        ->orderBy('created_at', 'desc')
        ->get();
    
    return view('bon_de_livraisons.show', compact('bonDeLivraison', 'proformas'));
}
  public function createFromProforma(Proforma $proforma)
{
    $lastBL = BonDeLivraison::orderBy('id', 'desc')->first();
    $nextNumber = $lastBL ? intval(substr($lastBL->numero_bl, 3)) + 1 : 1;
    
    // Calcule le total
    $total = $proforma->details->sum(function($detail) {
        return $detail->quantite * $detail->prix_unitaire;
    });
    
    $bonDeLivraison = BonDeLivraison::create([
        'client_id' => $proforma->client_id,
        'proforma_id' => $proforma->id,
        'date_bl' => now(),
        'numero_bl' => 'BL-' . str_pad($nextNumber, 4, '0', STR_PAD_LEFT),
        'adresse_livraison' => $proforma->client->adresse ?? 'Adresse à définir',
        'notes' => 'Généré depuis la proforma #' . $proforma->numero . ($proforma->reference ? ' - ' . $proforma->reference : ''),
        'montant_total' => $total,
        'statut' => 'en_attente',
    ]);
    
    // Copier les articles
    foreach ($proforma->details as $detail) {
        BonDeLivraisonDetail::create([
            'bon_de_livraison_id' => $bonDeLivraison->id,
            'designation' => $detail->article,           // ← 'article' devient 'designation'
            'description' => $detail->description,
            'quantite' => $detail->quantite,
            'unite' => $detail->unite ?? 'unité',
            'prix_unitaire' => $detail->prix_unitaire,
            'montant_ht' => $detail->quantite * $detail->prix_unitaire,
        ]);
    }
    
    return redirect()->route('bon_de_livraisons.show', $bonDeLivraison)
        ->with('success', 'Bon de livraison créé à partir de la proforma #' . $proforma->numero);
}
    
  public function getProformaDetails(Proforma $proforma)
{
    $details = $proforma->details()->with('article')->get();
    
    $formatted = $details->map(function($detail) {
        return [
            'article' => $detail->article->designation ?? $detail->designation,
            'description' => $detail->article->description ?? $detail->description,
            'quantite' => $detail->quantite,
            'unite' => $detail->unite,
            'prix_unitaire' => (float) $detail->prix_unitaire,
            'sous_total' => (float) $detail->sous_total,
        ];
    });

    return response()->json([
        'success' => true,
        'details' => $formatted,
        'montant_total' => (float) $proforma->montant_total
    ]);
}
    
public function linkProforma(Request $request, BonDeLivraison $bonDeLivraison)
{
    $request->validate([
        'proforma_id' => 'required|exists:proformas,id'
    ]);

    $proforma = Proforma::with('details')->findOrFail($request->proforma_id);
    
    // DEBUG
    \Log::info('=== LIAISON PROFORMA ===', [
        'bon_id' => $bonDeLivraison->id,
        'ancien_proforma_id' => $bonDeLivraison->proforma_id,
        'nouveau_proforma_id' => $proforma->id
    ]);
    
    // 1. D'ABORD mettre à jour la relation
    $bonDeLivraison->proforma_id = $proforma->id;
    $bonDeLivraison->save();  // IMPORTANT: save() pas update()
    
    // 2. Ensuite importer les articles (optionnel si déjà fait)
    if ($bonDeLivraison->details->count() === 0) {
        foreach ($proforma->details as $detail) {
            BonDeLivraisonDetail::create([
                'bon_de_livraison_id' => $bonDeLivraison->id,
                'designation' => $detail->designation ?? 'Article',
                'description' => $detail->description,
                'quantite' => $detail->quantite,
                'unite' => $detail->unite ?? 'unité',
                'prix_unitaire' => $detail->prix_unitaire,
                'montant_ht' => $detail->montant_ht ?? ($detail->quantite * $detail->prix_unitaire)
            ]);
        }
    }
    
    // 3. Recharger les relations
    $bonDeLivraison->refresh();  // IMPORTANT: recharger depuis la base
    
    \Log::info('=== LIAISON TERMINÉE ===', [
        'bon_id' => $bonDeLivraison->id,
        'proforma_id' => $bonDeLivraison->proforma_id,
        'proforma_verif' => $bonDeLivraison->proforma ? 'OUI' : 'NON'
    ]);
    
    return redirect()->route('bon_de_livraisons.show', $bonDeLivraison)
        ->with('success', 'Proforma #' . $proforma->id . ' liée avec succès!')
        ->with('linked_proforma_id', $proforma->id);  // Envoyer l'ID en session
}
    
    // Version temporaire sans DomPDF
   public function generatePdf(BonDeLivraison $bonDeLivraison)
{
    $bonDeLivraison->load(['client', 'details', 'proforma']);
    
    // Calculez le total
    $totalHT = $bonDeLivraison->details->sum('montant_ht');
    
    return view('bon_de_livraisons.pdf', [
        'bonDeLivraison' => $bonDeLivraison,
        'totalHT' => $totalHT
    ]);
}
    
    public function destroy(BonDeLivraison $bonDeLivraison)
    {
        if ($bonDeLivraison->livraison) {
            $bonDeLivraison->livraison->update(['bon_de_livraison_id' => null]);
        }
        
        $bonDeLivraison->delete();
        
        return redirect()->route('bon-de-livraisons.index')
            ->with('success', 'Bon de Livraison supprimé avec succès.');
    }
}