<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Carrera extends Model
{
    use SoftDeletes;

    protected $table = 'carreras';

    protected $fillable = [
        'nombre',
    ];

    public function modalidadesDisponibles(): BelongsToMany
    {
        return $this->belongsToMany(Modalidad::class, 'carrera_modalidad_disponible', 'carrera_opcion_id', 'modalidad_opcion_id');
    }
}
