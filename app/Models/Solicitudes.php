<?php

namespace App\Models; // <--- DEBE SER ESTO

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Solicitudes extends Model
{
    use HasFactory;

    protected $table = 'solicitudes';

    protected $fillable = [
        'nombre', 'apellido1', 'apellido2', 'email',
        'telefono', 'tel_referencia', 'tipo_zona',
        'medio_enterado', 'nota',
        'genero_id', 'carrera_id', 'preparatoria_id', 'preparatoria_otro', 'modalidad_id',
    ];

    protected $appends = ['genero', 'carrera', 'preparatoria', 'modalidad'];

    public function generoOpcion(): BelongsTo
    {
        // withTrashed: si la opción fue eliminada desde /catalogs, el registro
        // histórico debe seguir mostrando su nombre (los 4 catálogos usan SoftDeletes).
        return $this->belongsTo(Genero::class, 'genero_id')->withTrashed();
    }

    public function carreraOpcion(): BelongsTo
    {
        return $this->belongsTo(Carrera::class, 'carrera_id')->withTrashed();
    }

    public function preparatoriaOpcion(): BelongsTo
    {
        return $this->belongsTo(Preparatoria::class, 'preparatoria_id')->withTrashed();
    }

    public function modalidadOpcion(): BelongsTo
    {
        return $this->belongsTo(Modalidad::class, 'modalidad_id')->withTrashed();
    }

    protected function genero(): Attribute
    {
        return Attribute::get(fn () => $this->generoOpcion?->nombre);
    }

    protected function carrera(): Attribute
    {
        return Attribute::get(fn () => $this->carreraOpcion?->nombre);
    }

    protected function preparatoria(): Attribute
    {
        return Attribute::get(fn () => $this->preparatoriaOpcion?->nombre ?? $this->preparatoria_otro);
    }

    protected function modalidad(): Attribute
    {
        return Attribute::get(fn () => $this->modalidadOpcion?->nombre);
    }
}
