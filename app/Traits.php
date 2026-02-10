<?php

namespace App\Traits;

trait GeneratesBonDeLivraison
{
    public function genererBonDeLivraison()
    {
        // Vérifier si la livraison peut générer un BL
        if (!$this->canGenerateBonDeLivraison()) {
            throw new \Exception('Impossible de générer un bon de livraison.');
        }

        // Créer le bon de livraison
        $bonDeLivraison = $this->createBonDeLivraisonRecord();

        // Copier les articles
        $this->copyArticles($bonDeLivraison);

        // Mettre à jour le statut
        $this->update(['bon_de_livraison_id' => $bonDeLivraison->id]);

        // Retourner le bon de livraison
        return $bonDeLivraison;
    }

    protected function canGenerateBonDeLivraison()
    {
        return $this->statut === 'livree' && !$this->bon_de_livraison_id;
    }

    protected function createBonDeLivraisonRecord()
    {
        return \App\Models\BonDeLivraison::create([
            'numero_bl' => $this->generateNumeroBL(),
            'date_bl' => now(),
            'client_id' => $this->client_id,
            'proforma_id' => $this->getRelatedProformaId(),
            'bon_de_commande_id' => $this->getRelatedCommandeId(),
            'adresse_livraison' => $this->adresse_livraison,
            'notes' => $this->generateNotes(),
            'statut' => 'en_preparation',
            'transporteur' => $this->transporteur ?? null,
            'frais_transport' => $this->frais_transport ?? 0
        ]);
    }

    protected function generateNumeroBL()
    {
        $count = \App\Models\BonDeLivraison::count() + 1;
        return 'BL-' . date('Ymd') . '-' . str_pad($count, 3, '0', STR_PAD_LEFT);
    }

    protected function getRelatedProformaId()
    {
        // Logique pour trouver la proforma associée
        return \App\Models\Proforma::where('client_id', $this->client_id)
            ->where('statut', 'valide')
            ->latest()
            ->value('id');
    }

    protected function getRelatedCommandeId()
    {
        // Logique pour trouver la commande associée
        return \App\Models\BonDeCommande::where('client_id', $this->client_id)
            ->where('statut', 'confirme')
            ->latest()
            ->value('id');
    }

    protected function generateNotes()
    {
        $notes = [];
        if ($this->notes) {
            $notes[] = $this->notes;
        }
        $notes[] = "Généré automatiquement depuis la livraison #{$this->id}";
        
        return implode("\n", $notes);
    }

    protected function copyArticles($bonDeLivraison)
    {
        // Copier depuis la proforma
        $proforma = \App\Models\Proforma::find($this->getRelatedProformaId());
        
        if ($proforma) {
            foreach ($proforma->details as $detail) {
                $bonDeLivraison->details()->create([
                    'designation' => $detail->designation,
                    'description' => $detail->description,
                    'quantite' => $detail->quantite,
                    'unite' => $detail->unite,
                    'prix_unitaire' => $detail->prix_unitaire,
                    'montant_ht' => $detail->quantite * $detail->prix_unitaire
                ]);
            }
        }
    }
}