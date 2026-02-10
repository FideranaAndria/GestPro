<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Client extends Model
{
    use HasFactory;

    protected $fillable = [
        'Nom', 
        'Email', 
        'Contact', 
        'Adresse',
        'nif',     
        'stat'     
    ];

    public function proformas()
    {
        return $this->hasMany(Proforma::class);
    }

    public function paiements()
    {
        return $this->hasMany(Paiement::class);
    }
}