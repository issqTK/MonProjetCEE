<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Eligibilite extends Model
{
    protected $fillable = [
        'type',
        'surface',
        'chauffage',
        'nom',
        'prenom',
        'telephone',
        'email',
        'adresse',
        'email_sent'
    ];
}
