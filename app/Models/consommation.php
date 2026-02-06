<?php

// app/Models/Consommation.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class consommation extends Model
{
    use HasFactory;
protected $table="consommation";
    protected $fillable = ['Souch', 'type', 'Version', 'De', 'à', 'consommation'];

    public function souch()
    {
        return $this->belongsTo(Souch::class, 'Souch');
    }

    public function type()
    {
        return $this->belongsTo(Type::class, 'type'); // Vérifiez que le modèle Type existe
    }
    public function client()
{
    return $this->belongsTo(Client::class);
}
public function bande()
{
    return $this->belongsTo(Bande::class, 'bande_id');
}

}
