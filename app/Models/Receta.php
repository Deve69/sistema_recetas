<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Receta extends Model
{
    use HasFactory;
    protected $fillable = ['nombre', 'ingredientes', 'tiempo', 'dificultad','imagen',];

    public function pasos()
    {
        return $this->hasMany(Paso::class);
    }
}
