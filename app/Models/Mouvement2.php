<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Mouvement2 extends Model
{
    use HasFactory;

    // Spécifiez le nom de la table si ce n'est pas "mouvement2s"
    protected $table = 'mouvements2';

    // Les colonnes pouvant être remplies
    protected $fillable = [
        'type_mouvement',
        'commentaire',
        'date',
        'montant',
        'type',
        'numero_facture',
        'exp_sage',
    ];
}
