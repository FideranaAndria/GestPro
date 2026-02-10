<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProformaDetail extends Model
{
    use HasFactory;

    protected $fillable = [
        'proforma_id', 
        'article',        // Utiliser 'article' au lieu de 'designation'
        'description', 
        'quantite', 
        'prix_unitaire'   // Utiliser 'prix_unitaire' au lieu de 'prix'
    ];

    public function proforma()
    {
        return $this->belongsTo(Proforma::class);
    }

    // Accessor pour faciliter l'affichage
    public function getDesignationAttribute()
    {
        return $this->article;
    }

    public function getPrixAttribute()
    {
        return $this->prix_unitaire;
    }
    // Dans app/Models/ProformaDetail.php
public function bonDeCommandeDetails()
{
    // Relation optionnelle pour suivre les détails copiés
    return $this->hasMany(BonDeCommandeDetail::class, 'article', 'article')
        ->whereColumn('bon_de_commande_details.description', 'proforma_details.description')
        ->whereColumn('bon_de_commande_details.quantite', 'proforma_details.quantite');
}

}