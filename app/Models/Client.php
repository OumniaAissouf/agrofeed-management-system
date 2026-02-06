<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Client extends Model
{
    protected $fillable = ['code_client', 'nom_client', 'parent_id'];

    // Relation pour récupérer les sous-clients
    public function sousClients()
    {
        return $this->hasMany(Client::class, 'parent_id');
    }
}
