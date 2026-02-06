<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Row extends Model
{
    use HasFactory;

    // Définir la table associée si ce n'est pas 'rows'
    protected $table = 'rows';

    // Définir les attributs qui peuvent être assignés en masse
    protected $fillable = [
        'bande_id',
        'type',
        'consommation',
        'effectif',
        'quantite',
        'date_debut',
        'date_fin',
        'de',
        'a',
        'qteliv',
    ];

    // Définir les attributs qui peuvent être castés
    protected $casts = [
        'quantite' => 'float',
        'consommation' => 'float',
        'effectif' => 'integer',
        'date_debut' => 'string',
        'date_fin' => 'string',
    ];

    // Vous pouvez définir d'autres relations si nécessaire, comme les relations avec la table 'bandes'
    public function bande()
    {
        return $this->belongsTo(Bande::class, 'bande_id');
    }
    // Row model
public function client()
{
    return $this->belongsTo(Client::class); // assuming client is a related model
}

}
