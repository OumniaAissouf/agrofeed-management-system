<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Souch extends Model
{
    use HasFactory;

    protected $fillable = ['souch']; // Permet d'ajouter en masse

    // Si la table a un autre nom que 'souches', tu peux spécifier le nom exact de la table :
    protected $table = 'souch';
}
