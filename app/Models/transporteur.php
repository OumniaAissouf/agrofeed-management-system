<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class transporteur extends Model
{
    use HasFactory;
    protected $fillable = ['name','CIN','adresse'];
    protected $table = 'transporteurs';
    public function Vehicule()
    {
        return $this->hasMany(vehicules::class, foreignKey: 'chauffeur');
    }
}
