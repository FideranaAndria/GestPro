<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BonDeCommandeDetail extends Model
{
    use HasFactory;

    protected $table = 'bon_de_commande_details';
    
    protected $fillable = [
        'bon_de_commande_id',
        'article',        // ← Lié à proforma_details.article
        'description',    // ← Lié à proforma_details.description
        'quantite',       // ← Lié à proforma_details.quantite
        'prix_unitaire',  // ← Lié à proforma_details.prix_unitaire
        'sous_total'
    ];

    protected $casts = [
        'prix_unitaire' => 'decimal:2',
        'sous_total' => 'decimal:2'
    ];

    public function bonDeCommande()
    {
        return $this->belongsTo(BonDeCommande::class);
    }

    // Relation vers la proforma d'origine (optionnel)
    public function proformaDetail()
    {
        return $this->belongsTo(ProformaDetail::class, 'article', 'article')
            ->where('description', $this->description)
            ->where('quantite', $this->quantite);
    }
}