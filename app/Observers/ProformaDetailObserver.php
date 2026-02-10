<?php

namespace App\Observers;

use App\Models\ProformaDetail;
use App\Models\BonDeCommande;

class ProformaDetailObserver
{
    // Quand un détail de proforma est mis à jour
    public function updated(ProformaDetail $proformaDetail)
    {
        // Si la proforma parente a un bon de commande
        if ($proformaDetail->proforma && $proformaDetail->proforma->bonDeCommande) {
            $bonDeCommande = $proformaDetail->proforma->bonDeCommande;
            
            // Trouver le détail correspondant dans le bon de commande
            $bonDetail = $bonDeCommande->details()
                ->where('article', $proformaDetail->article)
                ->where('description', $proformaDetail->description)
                ->first();
            
            if ($bonDetail) {
                // Mettre à jour les valeurs
                $bonDetail->update([
                    'quantite' => $proformaDetail->quantite,
                    'prix_unitaire' => $proformaDetail->prix_unitaire,
                    'sous_total' => $proformaDetail->quantite * $proformaDetail->prix_unitaire
                ]);
                
                // Recalculer le total du bon de commande
                $this->recalculateBonDeCommandeTotal($bonDeCommande);
            }
        }
    }
    
    // Quand un détail de proforma est supprimé
    public function deleted(ProformaDetail $proformaDetail)
    {
        if ($proformaDetail->proforma && $proformaDetail->proforma->bonDeCommande) {
            $bonDeCommande = $proformaDetail->proforma->bonDeCommande;
            
            // Supprimer le détail correspondant dans le bon de commande
            $bonDeCommande->details()
                ->where('article', $proformaDetail->article)
                ->where('description', $proformaDetail->description)
                ->delete();
                
            // Recalculer le total
            $this->recalculateBonDeCommandeTotal($bonDeCommande);
        }
    }
    
    private function recalculateBonDeCommandeTotal($bonDeCommande)
    {
        $totalHT = $bonDeCommande->details->sum('sous_total');
        $tva = $totalHT * 0.20;
        
        $bonDeCommande->update([
            'montant_ht' => $totalHT,
            'tva' => $tva,
            'montant_ttc' => $totalHT * 1.20
        ]);
    }
}