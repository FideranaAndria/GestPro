<?php

namespace App\Http\Controllers;

use App\Models\Paiement;
use App\Models\Client; // IMPORTATION DE LA CLASSE Client
use Illuminate\Http\Request;

class PaiementController extends Controller
{
    public function index()
    {
        $paiements = Paiement::with('client')->get();
        return view('paiements.index', compact('paiements'));
    }

    public function create()
    {
        $clients = Client::all();
        return view('paiements.create', compact('clients'));
    }

    public function show(Paiement $paiement)
    {
        return view('paiements.show', compact('paiement'));
    }

    public function edit(Paiement $paiement)
    {
        $clients = Client::all();
        return view('paiements.edit', compact('paiement', 'clients'));
    }

    public function destroy(Paiement $paiement)
    {
        $paiement->delete();
        return redirect()->route('paiements.index')->with('success', 'Paiement supprimé avec succès.');
    }
    public function store(Request $request)
{
    $request->validate([
        'client_id' => 'required|exists:clients,id',
        'montant' => 'required|numeric|min:0',
        'date_paiement' => 'required|date',
        'methode_paiement' => 'required|in:especes,carte,virement,cheque',
        'statut' => 'required|in:en_attente,paye,annule,partiel', // ← Changé ici
    ]);

    Paiement::create($request->all());
    return redirect()->route('paiements.index')->with('success', 'Paiement ajouté avec succès.');
}

public function update(Request $request, Paiement $paiement)
{
    $request->validate([
        'client_id' => 'required|exists:clients,id',
        'montant' => 'required|numeric|min:0',
        'date_paiement' => 'required|date',
        'methode_paiement' => 'required|in:especes,carte,virement,cheque',
        'statut' => 'required|in:en_attente,paye,annule,partiel', // ← Changé ici aussi
    ]);

    $paiement->update($request->all());
    return redirect()->route('paiements.index')->with('success', 'Paiement mis à jour avec succès.');
}
}