<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BonDeLivraisonDetail extends Model
{
    use HasFactory;

    protected $fillable = [
        'bon_de_livraison_id',
        'designation',
        'description',
        'quantite',
        'unite',
        'prix_unitaire',
        'montant_ht'
    ];

    protected $casts = [
        'prix_unitaire' => 'decimal:2',
        'montant_ht' => 'decimal:2',
        'quantite' => 'integer'
    ];

    // Relation avec le bon de livraison
    public function bonDeLivraison()
    {
        return $this->belongsTo(BonDeLivraison::class);
    }

    // Calcul automatique du montant HT
    protected static function boot()
    {
        parent::boot();

        static::saving(function ($detail) {
            $detail->montant_ht = $detail->quantite * $detail->prix_unitaire;
        });
    }
}