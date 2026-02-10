<?php

namespace App\Http\Controllers;

use App\Models\BonDeCommande;
use Illuminate\Http\Request;

class CommandeController extends Controller
{
    public function index()
{
    $commandes = BonDeCommande::whereHas('proforma', function($query) {
            $query->where('status', 'valide');
        })
        ->with([
            'client',
            'proforma', // Charger la proforma
            'proforma.details' // Charger les détails de la proforma
        ])
        ->orderBy('created_at', 'desc')
        ->get();
    
    return view('pages.commandes', compact('commandes'));
}
}