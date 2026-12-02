<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Modalidad extends Model
{
    use SoftDeletes;

    protected $table = 'modalidades';

    protected $fillable = [
        'nombre',
    ];

    public function carrerasDisponibles(): BelongsToMany
    {
        return $this->belongsToMany(Carrera::class, 'carrera_modalidad_disponible', 'modalidad_opcion_id', 'carrera_opcion_id');
    }
}
