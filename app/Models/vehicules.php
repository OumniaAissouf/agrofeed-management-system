<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class vehicules extends Model
{
    use HasFactory;
    protected $table = 'vehicules'; // Table associée au modèle

    // Champs pouvant être remplis
    protected $fillable = [
        'matricule',
        'proprietaire',
        'tare',
        'capacite',
        'chauffeur_id',
    ];
    public function chauffeur()
{
    return $this->belongsTo(Transporteur::class, 'chauffeur_id');
}


}

