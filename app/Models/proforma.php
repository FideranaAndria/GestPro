<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Proforma extends Model
{
    use HasFactory;

    protected $fillable = ['id', 'client_id', 'date', 'status'];

    public function client()
    {
        return $this->belongsTo(Client::class);
    }
      public function getNumeroFormateAttribute()
    {
        return $this->numero ?? 'PRO-' . str_pad($this->id, 5, '0', STR_PAD_LEFT);
    }
 public function getTotalAttribute()
    {
        // Si une colonne de total existe, utilise-la
        if (\Schema::hasColumn($this->getTable(), 'montant_total')) {
            return $this->montant_total;
        } elseif (\Schema::hasColumn($this->getTable(), 'total')) {
            return $this->total;
        } elseif (\Schema::hasColumn($this->getTable(), 'montant')) {
            return $this->montant;
        }
    }
     public function getTotalFormateAttribute()
    {
        return number_format($this->total, 2, ',', ' ') . ' Ar';
    }
    
      public function getDateFormateeAttribute()
    {
        return $this->date 
            ? \Carbon\Carbon::parse($this->date)->format('d/m/Y')
            : 'Non définie';
    }

    public function details()
    {
        return $this->hasMany(ProformaDetail::class);
        
    }

    public function bonDeCommande()
    {
        return $this->hasOne(BonDeCommande::class);
    }

    public function hasBonDeCommande()
    {
        return $this->bonDeCommande()->exists();
    }

    // Observer pour générer automatiquement un bon de commande
    protected static function booted()
    {
        static::updated(function ($proforma) {
            // Si la proforma passe au statut "valide" et n'a pas encore de bon de commande
            if ($proforma->status === 'valide' && !$proforma->hasBonDeCommande()) {
                $proforma->generateBonDeCommande();
            }
            
            // Si la proforma passe à "en_attente" ou "refuse" et a un bon de commande, le supprimer
            if (in_array($proforma->status, ['en_attente', 'refuse']) && $proforma->hasBonDeCommande()) {
                $proforma->bonDeCommande->delete();
            }
        });
    }

    public function generateBonDeCommande($conditionsPaiement = null, $dateLivraison = null)
    {
        // Calcul du total HT
        $totalHT = $this->details->sum(function($detail) {
            return $detail->quantite * $detail->prix_unitaire;
        });

        $tauxTVA = 0.20;
        $tva = $totalHT * $tauxTVA;
        $totalTTC = $totalHT * (1 + $tauxTVA);

        // Création du bon de commande
        $bonDeCommande = BonDeCommande::create([
            'numero_bon_commande' => BonDeCommande::generateNumero(),
            'proforma_id' => $this->id,
            'client_id' => $this->client_id,
            'date_commande' => now(),
            'montant_ht' => $totalHT,
            'tva' => $tva,
            'montant_ttc' => $totalTTC,
            'statut' => 'en_attente',
            'notes' => "Généré automatiquement depuis la proforma PRO-" . str_pad($this->id, 4, '0', STR_PAD_LEFT),
            'conditions_paiement' => $conditionsPaiement ?? "50% à la commande, 50% à la livraison",
            'date_livraison_prevue' => $dateLivraison ?? now()->addDays(15)
        ]);

        // Copier les détails
          foreach ($this->details as $proformaDetail) {
        BonDeCommandeDetail::create([
            'bon_de_commande_id' => $bonDeCommande->id,
            'article' => $proformaDetail->article,           // ← Copié depuis proforma_details
            'description' => $proformaDetail->description,   // ← Copié depuis proforma_details
            'quantite' => $proformaDetail->quantite,         // ← Copié depuis proforma_details
            'prix_unitaire' => $proformaDetail->prix_unitaire, // ← Copié depuis proforma_details
            'sous_total' => $proformaDetail->quantite * $proformaDetail->prix_unitaire
        ]);
    }

        return $bonDeCommande;
    }
    // Dans App\Models\Proforma.php
public function bonDeLivraison()
{
    return $this->hasOne(\App\Models\BonDeLivraison::class);
     return $this->hasOne(BonDeLivraison::class);
}
}