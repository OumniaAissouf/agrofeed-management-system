<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Bande extends Model
{
    use HasFactory;

    protected $fillable = [
        'client_id',
        'souche_id',
        'eleveur_id',
        'effectif',
        'date_debut',
        'quantite_bande',
        'fin_bande',
        "version",
        "consommation_id",
        'type',
        'lino',
    ];
// In Bande.php model

    // Relation avec le modèle Client
    public function client()
    {
        return $this->belongsTo(Client::class);
    }
    public function consommation()
    {
        return $this->belongsTo(consommation::class,"consommation_id");
    }
    // Relation avec le modèle Souche
    public function souche()
    {
        return $this->belongsTo(Souch::class);
    }

    // Relation avec le modèle Eleveur
    public function eleveur()
    {
        return $this->belongsTo(Eleveur::class);
    }

    // Relation avec le modèle Row
    public function rows()
{
    return $this->hasMany(Row::class, 'bande_id');
}
    public function recalculateQuantite()
{
    $this->quantite_bande = $this->rows->sum('quantite');
    $this->save();
}

// In Bande model
public function calculateQuantiteBande()
{
    $quantite_bande = 0;
    foreach ($this->rows as $row) {
        $quantite_bande += $row->effectif * $row->consommation;
    }

    return $quantite_bande;
}

}
