<?php

namespace App\Observers;

use App\Models\Livraison;
use Illuminate\Support\Facades\Log;

class LivraisonObserver
{
    public function updated(Livraison $livraison)
    {
        // Vérifier si le statut a changé et est maintenant "livre"
        if ($livraison->wasChanged('statut') && $livraison->statut === 'livre') {
            $this->genererBonDeLivraisonAutomatique($livraison);
        }
    }

    private function genererBonDeLivraisonAutomatique(Livraison $livraison)
    {
        try {
            Log::info('Tentative de génération automatique de BL pour livraison #' . $livraison->id);

            // Vérifier si un BL existe déjà
            if ($livraison->bon_de_livraison_id) {
                Log::info('BL existe déjà pour livraison #' . $livraison->id);
                return;
            }

            // Générer le BL
            $bonDeLivraison = $livraison->genererBonDeLivraison();

            Log::info('BL généré avec succès: ' . $bonDeLivraison->numero_bl . ' pour livraison #' . $livraison->id);

        } catch (\Exception $e) {
            Log::error('Erreur génération BL automatique pour livraison #' . $livraison->id . ': ' . $e->getMessage());
        }
    }
}