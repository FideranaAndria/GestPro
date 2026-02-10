<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BonDeCommande extends Model
{
    use HasFactory;

    protected $table = 'bon_de_commandes';
    protected $fillable = [
        'numero_bon_commande',
        'proforma_id',
        'client_id',
        'date_commande',
        'montant_ht',
        'tva',
        'montant_ttc',
        'statut',
        'notes',
        'conditions_paiement',
        'date_livraison_prevue'
    ];

    protected $casts = [
        'date_commande' => 'date',
        'date_livraison_prevue' => 'date',
        'montant_ht' => 'decimal:2',
        'tva' => 'decimal:2',
        'montant_ttc' => 'decimal:2'
    ];

    // Relation avec la proforma
    public function proforma()
    {
        return $this->belongsTo(Proforma::class);
    }

    // Relation avec le client
    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    // Relation avec les détails
    public function details()
    {
        return $this->hasMany(BonDeCommandeDetail::class, 'bon_de_commande_id');
    }

    // Scope pour les bons de commande actifs
    public function scopeActif($query)
    {
        return $query->whereIn('statut', ['en_attente', 'en_cours']);
    }

    // Générer le numéro de bon de commande
    public static function generateNumero()
    {
        $date = now()->format('Ymd');
        $last = self::where('numero_bon_commande', 'like', "BC-$date-%")->latest()->first();
        
        $sequence = $last ? (int) substr($last->numero_bon_commande, -4) + 1 : 1;
        
        return "BC-" . $date . "-" . str_pad($sequence, 4, '0', STR_PAD_LEFT);
    }

    // Accesseur pour le statut formaté
    public function getStatutFormattedAttribute()
    {
        $statuts = [
            'en_attente' => 'En attente',
            'en_cours' => 'En cours',
            'livre' => 'Livré',
            'annule' => 'Annulé'
        ];
        
        return $statuts[$this->statut] ?? $this->statut;
    }

    // Accesseur pour la couleur du badge
    public function getStatutCouleurAttribute()
    {
        return match($this->statut) {
            'livre' => 'success',
            'en_cours' => 'info',
            'annule' => 'danger',
            default => 'warning'
        };
    }
    public function getTotalTtcFromProformaAttribute()
{
    if (!$this->proforma || !$this->proforma->details) {
        return 0;
    }
    
    // Calculer le total HT depuis les détails de la proforma
    $totalHT = $this->proforma->details->sum(function($detail) {
        return $detail->quantite * $detail->prix_unitaire;
    });
    
    // Retourner le TTC (HT + 20% TVA)
    return $totalHT * 1.2;
}

public function getTotalTtcFromProformaFormattedAttribute()
{
    return number_format($this->total_ttc_from_proforma, 2, ',', ' ') . ' MGA';
}
}