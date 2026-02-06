<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sous_Client extends Model
{
    use HasFactory;
    protected $table = 'sous_clients';

    protected $fillable = ['sous_client', 'nom_client'];

    // Dans le modèle Sous_client
public function client()
{
    return $this->belongsTo(Client::class, foreignKey: 'nom_client', ownerKey: 'id');
}



}
