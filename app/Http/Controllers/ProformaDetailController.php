<?php

namespace App\Http\Controllers;

use App\Models\ProformaDetail;
use App\Models\Proforma;
use Illuminate\Http\Request;

class ProformaDetailController extends Controller
{
    public function index(Proforma $proforma)
    {
        $proforma->load(['client', 'details']);
        $details = $proforma->details;
        
        // Calcul du total
        $total = $details->sum(function($detail) {
            return $detail->quantite * $detail->prix_unitaire;
        });

        return view('proforma_details.index', compact('proforma', 'details', 'total'));
    }

    public function create(Proforma $proforma)
    {
        return view('proforma_details.create', compact('proforma'));
    }

    public function store(Request $request, Proforma $proforma)
    {
        $request->validate([
            'article' => 'required|string|max:255',
            'description' => 'nullable|string',
            'quantite' => 'required|integer|min:1',
            'prix_unitaire' => 'required|numeric|min:0'
        ]);

        ProformaDetail::create([
            'proforma_id' => $proforma->id,
            'article' => $request->article,        // Utiliser 'article' au lieu de 'designation'
            'description' => $request->description,
            'quantite' => $request->quantite,
            'prix_unitaire' => $request->prix_unitaire // Utiliser 'prix_unitaire' au lieu de 'prix'
        ]);

        return redirect()->route('proforma_details.index', $proforma)
            ->with('success', 'Article ajouté avec succès.');
    }

    public function edit(ProformaDetail $proformaDetail)
    {
        return view('proforma_details.edit', compact('proformaDetail'));
    }

    public function update(Request $request, ProformaDetail $proformaDetail)
    {
        $request->validate([
            'article' => 'required|string|max:255',
            'description' => 'nullable|string',
            'quantite' => 'required|integer|min:1',
            'prix_unitaire' => 'required|numeric|min:0'
        ]);

        $proformaDetail->update([
            'article' => $request->article,
            'description' => $request->description,
            'quantite' => $request->quantite,
            'prix_unitaire' => $request->prix_unitaire
        ]);

        return redirect()->route('proforma_details.index', $proformaDetail->proforma_id)
            ->with('success', 'Article modifié avec succès.');
    }

    public function destroy(ProformaDetail $proformaDetail)
    {
        $proformaId = $proformaDetail->proforma_id;
        $proformaDetail->delete();

        return redirect()->route('proforma_details.index', $proformaId)
            ->with('success', 'Article supprimé avec succès.');
    }
}