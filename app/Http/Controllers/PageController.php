<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Proforma;
use App\Models\Paiement;
use Illuminate\Http\Request;
use App\Models\BonDeCommande; 

class PageController extends Controller
{
public function accueil()
{
    $data = [
        'totalClients' => Client::count(),
        'totalProformas' => Proforma::count(),
        'totalCommandes' => BonDeCommande::count(),
        'paiementsEnAttente' => Paiement::where('statut', 'en attente')->count(),
        'recentProformas' => Proforma::with('client')->latest()->take(5)->get(),
        'recentClients' => Client::latest()->take(5)->get(),
    ];
    
    return view('pages.accueil', $data);
}

    public function commandes()
    {
        return view('pages.commandes');
    }

    public function paiement()
    {
        return view('pages.paiement');
    }
}