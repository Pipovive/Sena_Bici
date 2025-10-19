<?php

namespace App\Models;

use App\Http\Controllers\AlquilerController;
use Illuminate\Database\Eloquent\Model;

class Bicicleta extends Model
{
   protected $fillable = [
    'id',
    'marca',
    'color',
    'precio_alquiler',
    'ubicacion',
    ];

    public function alquiler () {
        return $this->belongsTo(AlquilerController::class);
    }
}
