<?php

namespace App\Http\Controllers;

use App\Models\BonDeCommande;
use App\Models\Proforma;
use Illuminate\Http\Request;

class BonDeCommandeController extends Controller
{
    public function index()
    {
        // $bonDeCommandes = BonDeCommande::with(['client', 'proforma'])->latest()->get();
        // return view('bon_de_commandes.index', compact('bonDeCommandes'));

        $commandes = BonDeCommande::with(['client', 'proforma'])
            ->orderBy('created_at', 'desc')
            ->get();
        
        return view('commandes.index', compact('commandes'));
    }

    public function create()
    {
        // Récupérer les proformas validées sans bon de commande
        $proformas = Proforma::where('status', 'valide')
            ->whereDoesntHave('bonDeCommande')
            ->with(['client', 'details'])
            ->get();
            
        return view('bon_de_commandes.create', compact('proformas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'proforma_id' => 'required|exists:proformas,id',
            'conditions_paiement' => 'nullable|string|max:255',
            'date_livraison_prevue' => 'nullable|date|after:today',
            'notes' => 'nullable|string'
        ]);

        $proforma = Proforma::with('details')->findOrFail($request->proforma_id);
        
        // Vérifier si la proforma est valide
        if ($proforma->status !== 'valide') {
            return back()->withErrors(['proforma_id' => 'La proforma doit être validée pour créer un bon de commande.'])->withInput();
        }

        // Vérifier si un bon de commande existe déjà
        if ($proforma->hasBonDeCommande()) {
            return back()->withErrors(['proforma_id' => 'Un bon de commande existe déjà pour cette proforma.'])->withInput();
        }

        // Générer le bon de commande
        $bonDeCommande = $proforma->generateBonDeCommande(
            $request->conditions_paiement,
            $request->date_livraison_prevue
        );

        if ($request->notes) {
            $bonDeCommande->update(['notes' => $request->notes]);
        }

        return redirect()->route('bon_de_commandes.show', $bonDeCommande)
            ->with('success', 'Bon de commande créé avec succès.');
    }

    public function show(BonDeCommande $bon_de_commande)
    {
        $bonDeCommande = $bon_de_commande->load(['client', 'proforma', 'details']);
        return view('bon_de_commandes.show', compact('bonDeCommande'));
    }

    public function edit(BonDeCommande $bon_de_commande)
    {
        $bonDeCommande = $bon_de_commande->load(['client', 'details']);
        return view('bon_de_commandes.edit', compact('bonDeCommande'));
    }

    public function update(Request $request, BonDeCommande $bon_de_commande)
    {
        $request->validate([
            'statut' => 'required|in:en_attente,en_cours,livre,annule',
            'conditions_paiement' => 'nullable|string|max:255',
            'date_livraison_prevue' => 'nullable|date|after:date_commande',
            'notes' => 'nullable|string'
        ]);

        $bon_de_commande->update([
            'statut' => $request->statut,
            'conditions_paiement' => $request->conditions_paiement,
            'date_livraison_prevue' => $request->date_livraison_prevue,
            'notes' => $request->notes
        ]);

        return redirect()->route('bon_de_commandes.index')
            ->with('success', 'Bon de commande mis à jour avec succès.');
    }

    public function destroy(BonDeCommande $bon_de_commande)
    {
        $bon_de_commande->delete();
        return redirect()->route('bon_de_commandes.index')
            ->with('success', 'Bon de commande supprimé avec succès.');
    }

    // Générer un bon de commande manuellement depuis une proforma
    public function createFromProforma(Proforma $proforma)
    {
        if ($proforma->status !== 'valide') {
            return redirect()->route('proformas.index')
                ->with('error', 'La proforma doit être validée pour créer un bon de commande.');
        }

        if ($proforma->hasBonDeCommande()) {
            return redirect()->route('proformas.index')
                ->with('error', 'Un bon de commande existe déjà pour cette proforma.');
        }

        $bonDeCommande = $proforma->generateBonDeCommande();

        return redirect()->route('bon_de_commandes.show', $bonDeCommande)
            ->with('success', 'Bon de commande créé avec succès.');
    }

    // Changer le statut d'un bon de commande
public function updateStatut(Request $request, BonDeCommande $bon_de_commande)
{
    $request->validate([
        'statut' => 'required|in:en_attente,en_cours,livre,annule'
    ]);

    $bon_de_commande->update(['statut' => $request->statut]);

    return redirect()->route('commandes.index')
        ->with('success', 'Statut du bon de commande mis à jour avec succès.');
}
}