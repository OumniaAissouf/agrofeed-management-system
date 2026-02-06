<?php

// app/Models/Type.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TYPE extends Model
{
    use HasFactory;
    protected $table="types_consommation";
    protected $fillable = ['name'];

    public function consommations()
    {
        return $this->hasMany(Consommation::class, 'type'); // Relation inverse
    }
}
