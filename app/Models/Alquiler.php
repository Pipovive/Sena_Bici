<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class alquiler extends Model
{
    protected $table = 'alquileres';
    protected $fillable = [
        'usuario_id',
        'bicicleta_id',
        'hora_inicio',
        'hora_final',
        'tiempo_total',
        'valor',
        'estado'
    ];

    public function user () {
        return $this->belongsTo(User::class);
    }

    public function bicicleta () {
        return $this->belongsTo(Bicicleta::class);
    }
}
