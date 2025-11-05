<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Paso extends Model
{
     use HasFactory;
    protected $fillable = ['receta_id', 'nombre', 'descripcion'];

    public function receta()
    {
        return $this->belongsTo(Receta::class);
    }
}
