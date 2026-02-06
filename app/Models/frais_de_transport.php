<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class frais_de_transport extends Model
{
    use HasFactory;
    protected $fillable = ['code','libllé']; // Permet d'ajouter en masse

    // Si la table a un autre nom que 'souches', tu peux spécifier le nom exact de la table :
    protected $table = 'frais_de_transport';
}

