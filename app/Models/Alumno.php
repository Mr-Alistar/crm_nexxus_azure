<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Alumno extends Model
{
    protected $table = 'alumnos';

    protected $fillable = [
        'prospecto_id', 'matricula',
        'nombre', 'apellido1', 'apellido2', 'email',
        'telefono', 'tel_referencia', 'tipo_zona',
        'genero_id', 'carrera_id', 'preparatoria_id', 'preparatoria_otro', 'modalidad_id',
        'id_asesor', 'fecha_inscripcion', 'nota',
    ];

    protected $casts = [
        'fecha_inscripcion' => 'date',
    ];

    protected $appends = ['genero', 'carrera', 'preparatoria', 'modalidad'];

    public function prospecto(): BelongsTo
    {
        return $this->belongsTo(Prospecto::class, 'prospecto_id');
    }

    public function asesor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_asesor');
    }

    public function generoOpcion(): BelongsTo
    {
        // withTrashed: los catálogos usan SoftDeletes; el histórico debe conservar su nombre.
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
