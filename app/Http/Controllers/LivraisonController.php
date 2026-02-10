<?php

namespace App\Http\Controllers;

use App\Models\Livraison;
use App\Models\Client;
use App\Models\BonDeLivraison;
use Illuminate\Http\Request;

class LivraisonController extends Controller
{
    public function index()
    {
        $livraisons = Livraison::with('client')->get();
        return view('livraisons.index', compact('livraisons'));
    }

    public function create()
    {
        $clients = Client::all();
        return view('livraisons.create', compact('clients'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'client_id' => 'required|exists:clients,id',
            'date_livraison' => 'required|date',
            'adresse_livraison' => 'required|string',
            'statut' => 'required|in:en_preparation,expedie,livre,annule',
        ]);

        Livraison::create($request->all());
        return redirect()->route('livraisons.index')->with('success', 'Livraison ajoutée avec succès.');
    }

    public function edit(Livraison $livraison)
    {
        $clients = Client::all();
        return view('livraisons.edit', compact('livraison', 'clients'));
    }

    public function update(Request $request, Livraison $livraison)
    {
        $request->validate([
            'client_id' => 'required|exists:clients,id',
            'date_livraison' => 'required|date',
            'adresse_livraison' => 'required|string',
            'statut' => 'required|in:en_preparation,expedie,livre,annule',
        ]);

        // Récupérer l'ancien statut
        $ancienStatut = $livraison->statut;
        
        // Mettre à jour la livraison
        $livraison->update($request->all());
        
        // Si le statut passe à "livre" et qu'il n'y a pas encore de BL
        if ($request->statut === 'livre' && $ancienStatut !== 'livre' && !$livraison->bon_de_livraison_id) {
            // Générer automatiquement le BL
            $this->genererBonDeLivraisonAutomatique($livraison);
        }
        
        return redirect()->route('livraisons.index')->with('success', 'Livraison mise à jour avec succès.');
    }

    public function destroy(Livraison $livraison)
    {
        $livraison->delete();
        return redirect()->route('livraisons.index')->with('success', 'Livraison supprimée avec succès.');
    }

    public function show(Livraison $livraison)
    {
        $livraison->load('client');
        return view('livraisons.show', compact('livraison'));
    }

    // Méthode pour générer BL manuellement (bouton bleu)
    public function genererBonDeLivraison(Livraison $livraison)
    {
        try {
            // Vérification 1 : Le statut doit être "livre"
            if ($livraison->statut !== 'livre') {
                return redirect()->back()->with('error', 'Seules les livraisons avec statut "livré" peuvent générer un bon de livraison.');
            }
            
            // Vérification 2 : Ne pas avoir déjà un BL
            if ($livraison->bon_de_livraison_id) {
                return redirect()->back()->with('error', 'Un bon de livraison existe déjà pour cette livraison.');
            }
            
            // Génération du numéro de BL
            $lastBL = BonDeLivraison::orderBy('id', 'desc')->first();
            
            $nextNumber = 1;
            if ($lastBL && $lastBL->numero_bl) {
                // Extrait le nombre du numéro BL
                if (preg_match('/BL-(\d+)/', $lastBL->numero_bl, $matches)) {
                    $nextNumber = intval($matches[1]) + 1;
                } elseif (is_numeric($lastBL->numero_bl)) {
                    $nextNumber = intval($lastBL->numero_bl) + 1;
                }
            }
            
            $numeroBL = 'BL-' . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);
            
            // Création du BL
            $bonDeLivraison = BonDeLivraison::create([
                'numero_bl' => $numeroBL,
                'date_bl' => now()->format('Y-m-d'),
                'client_id' => $livraison->client_id,
                'livraison_id' => $livraison->id,
                'adresse_livraison' => $livraison->adresse_livraison,
                'notes' => 'Généré manuellement depuis la livraison',
                'montant_total' => 0.00,
                'statut' => 'en_attente',
            ]);
            
            // Mise à jour de la livraison
            $livraison->update(['bon_de_livraison_id' => $bonDeLivraison->id]);
            
            return redirect()->route('livraisons.index')
                ->with('success', 'Bon de livraison ' . $numeroBL . ' généré avec succès!');
                
        } catch (\Exception $e) {
            \Log::error('Erreur génération BL: ' . $e->getMessage());
            return redirect()->back()
                ->with('error', 'Erreur lors de la génération: ' . $e->getMessage());
        }
    }

    // Méthode pour générer BL automatiquement (appelée dans update())
    private function genererBonDeLivraisonAutomatique(Livraison $livraison)
    {
        try {
            // Génération du numéro de BL
            $lastBL = BonDeLivraison::orderBy('id', 'desc')->first();
            
            $nextNumber = 1;
            if ($lastBL && $lastBL->numero_bl) {
                // Extrait le nombre du numéro BL
                if (preg_match('/BL-(\d+)/', $lastBL->numero_bl, $matches)) {
                    $nextNumber = intval($matches[1]) + 1;
                } elseif (is_numeric($lastBL->numero_bl)) {
                    $nextNumber = intval($lastBL->numero_bl) + 1;
                }
            }
            
            $numeroBL = 'BL-' . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);
            
            // Création du BL
            $bonDeLivraison = BonDeLivraison::create([
                'numero_bl' => $numeroBL,
                'date_bl' => now()->format('Y-m-d'),
                'client_id' => $livraison->client_id,
                'livraison_id' => $livraison->id,
                'adresse_livraison' => $livraison->adresse_livraison,
                'notes' => 'Généré automatiquement lors du passage au statut "livré"',
                'montant_total' => 0.00,
                'statut' => 'en_attente',
            ]);
            
            // Mise à jour de la livraison
            $livraison->update(['bon_de_livraison_id' => $bonDeLivraison->id]);
            
            return $bonDeLivraison;
            
        } catch (\Exception $e) {
            \Log::error('Erreur génération BL automatique: ' . $e->getMessage());
            return null;
        }
    }
}