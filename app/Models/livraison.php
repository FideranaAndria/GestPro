<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Livraison extends Model
{
    use HasFactory;

    protected $fillable = [
        'client_id',
        'date_livraison',
        'adresse_livraison',
        'statut',
        'notes',
        'bon_de_livraison_id'
    ];

    protected $casts = [
        'date_livraison' => 'date'
    ];

    // Relations
    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    public function bonDeLivraison()
    {
        return $this->belongsTo(BonDeLivraison::class, 'bon_de_livraison_id');
    }

    // Méthode pour générer un Bon de Livraison
    public function genererBonDeLivraison()
    {
        // Vérifier si un BL existe déjà
        if ($this->bonDeLivraison) {
            return $this->bonDeLivraison;
        }

        // Vérifier que la livraison est bien "livrée"
        if ($this->statut !== 'livre') {
            throw new \Exception('Seules les livraisons avec statut "livre" peuvent générer un BL');
        }

        // Générer le numéro de BL
        $numeroBL = $this->genererNumeroBL();

        // Créer le Bon de Livraison
        $bonDeLivraison = BonDeLivraison::create([
            'numero_bl' => $numeroBL,
            'date_bl' => now(),
            'client_id' => $this->client_id,
            'livraison_id' => $this->id,
            'adresse_livraison' => $this->adresse_livraison,
            'statut' => 'en_preparation',
            'notes' => "Généré automatiquement depuis la livraison #{$this->id}\n" . ($this->notes ?? '')
        ]);

        // Lier la livraison au BL
        $this->update(['bon_de_livraison_id' => $bonDeLivraison->id]);

        // Ajouter des détails par défaut (à adapter selon vos besoins)
        $this->ajouterDetailsParDefaut($bonDeLivraison);

        return $bonDeLivraison;
    }

    private function genererNumeroBL()
    {
        $annee = date('Y');
        $mois = date('m');
        $count = BonDeLivraison::whereYear('created_at', $annee)
            ->whereMonth('created_at', $mois)
            ->count() + 1;

        return "BL-{$annee}{$mois}-" . str_pad($count, 4, '0', STR_PAD_LEFT);
    }

    private function ajouterDetailsParDefaut($bonDeLivraison)
    {
        // Exemple de détail par défaut
        $bonDeLivraison->details()->create([
            'designation' => 'Livraison de marchandises',
            'description' => 'Livraison selon bon de commande associé',
            'quantite' => 1,
            'unite' => 'lot',
            'prix_unitaire' => 0,
            'montant_ht' => 0
        ]);

        // Mettre à jour le total
        $bonDeLivraison->update([
            'montant_total' => $bonDeLivraison->calculerTotal()
        ]);
    }
}