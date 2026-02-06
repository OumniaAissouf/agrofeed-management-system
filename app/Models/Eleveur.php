<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Eleveur extends Model
{
    use HasFactory;

    // Nom de la table associée au modèle
    protected $table = 'eleveurs';

    // Les champs qui peuvent être remplis via un formulaire (mass assignment)
    protected $fillable = [
        'client_id',
        'code_eleveur',
        'ferme',
        'adresse',
        'tel',
        'fax',
        'code_postal',
        'commune',
        'type_transport',
        'gestion_stock',
        'KILOM',
        'gestion_bandes',
        'mode_livraison',
        'modifiable_dans_le_bascule',
        'facturation',
        'forfait',
        'duree_forfait'
    ];

    // Si tu n'utilises pas les champs 'created_at' et 'updated_at'
    public $timestamps = true;

    // Relation avec le modèle Client (si un eleveur appartient à un client)
    public function client()
    {
        return $this->belongsTo(Client::class);
    }
    public function frais_de_transport()
    {
        return $this->belongsTo(frais_de_transport::class);
    }
}
