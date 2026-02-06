<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BC extends Model
{
    use HasFactory;

    // Spécifier le nom de la table
    protected $table = 'T_BC_BLOCAGE';

    // Définir la clé primaire (si elle n'est pas 'id')
    protected $primaryKey = 'ID';

    // Si les colonnes de la table ne suivent pas les conventions de nommage de Laravel, spécifie-les
    protected $fillable = [
        'BC', 'client', 'rep', 'DATES', 'Plafond', 'solde', 'portefeuille',
        'encours', 'mbc', 'Preparations', 'cmd_encours', 'depasement',
        'IMPAYE', 'STATUTS', 'PERSON_AUTORISE', 'chemin'
    ];

    // Si la table ne contient pas de colonnes `created_at` et `updated_at`, spécifie-le
    public $timestamps = false;
}
