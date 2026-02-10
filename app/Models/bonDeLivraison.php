<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BonDeLivraison extends Model
{
    use HasFactory;

    protected $fillable = [
        'client_id',
        'livraison_id',
        'proforma_id',
        'date_bl',
        'numero_bl',
        'adresse_livraison',
        'notes',
        'montant_total',
        'statut'
    ];

    protected $casts = [
        'date_bl' => 'date',
        'montant_total' => 'decimal:2'
    ];

    // Relations
    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    public function livraison()
    {
        return $this->belongsTo(Livraison::class);
    }
// Dans app/Models/BonDeLivraison.php
public function details()
{
    return $this->hasMany(BonDeLivraisonDetail::class, 'bon_de_livraison_id');
    
    return $this->hasMany(BonDeLivraisonDetail::class);
}

    // Accessor pour la couleur du statut
    public function getStatutCouleurAttribute()
    {
        return match($this->statut) {
            'en_attente' => 'warning',
            'partiel' => 'info',
            'livré' => 'success',
            'annulé' => 'danger',
            default => 'secondary'
        };
    }

    // Relation avec proforma (si nécessaire)
    public function proforma()
    {
        return $this->belongsTo(Proforma::class);
    }

    // Mutateur pour le statut
    public function setStatutAttribute($value)
    {
        // Tronquer à 20 caractères si nécessaire
        $this->attributes['statut'] = substr($value, 0, 20);
    }

    // Méthode pour calculer le total
    public function calculerTotal()
    {
        return $this->details->sum('montant_ht');
    }
}