<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Paiement extends Model
{
    use HasFactory;

    protected $fillable = [
        'client_id',
        'montant',
        'date_paiement',
        'methode_paiement',
        'statut'  // Changez 'status' en 'statut' si c'est le nom réel
    ];

    // Relation avec le client
    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    // Si vous avez un scope local qui utilise 'status', changez-le
    public function scopeEnAttente($query)
    {
        return $query->where('statut', 'en_attente'); // ← 'statut' pas 'status'
    }
}