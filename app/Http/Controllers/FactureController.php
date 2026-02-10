<?php

namespace App\Http\Controllers;

use App\Models\Facture;
use App\Models\BonDeLivraison;
use Illuminate\Http\Request;

class FactureController extends Controller
{
    public function index()
    {
        $factures = Facture::with('bonDeLivraison')->get();
        return view('factures.index', compact('factures'));
    }

    public function create()
    {
        $bons = BonDeLivraison::all();
        return view('factures.create', compact('bons'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id' => 'required',
            'bon_de_livraison_id' => 'required|exists:bon_de_livraisons,id',
            'reference_facture' => 'required',
            'date' => 'required|date',
            'montant' => 'required|numeric',
        ]);

        Facture::create($request->all());
        return redirect()->route('factures.index')->with('success', 'Facture ajoutée.');
    }

    public function edit(Facture $facture)
    {
        $bons = BonDeLivraison::all();
        return view('factures.edit', compact('facture', 'bons'));
    }

    public function update(Request $request, Facture $facture)
    {
        $request->validate([
            'id' => 'required',
            'bon_de_livraison_id' => 'required|exists:bon_de_livraisons,id',
            'reference_facture' => 'required',
            'date' => 'required|date',
            'montant' => 'required|numeric'
        ]);

        $facture->update($request->all());
        return redirect()->route('factures.index')->with('success', 'Facture mise à jour.');
    }

    public function destroy(Facture $facture)
    {
        $facture->delete();
        return redirect()->route('factures.index')->with('success', 'Facture supprimée.');
    }
}
