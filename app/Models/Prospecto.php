<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use App\Models\User;

class Prospecto extends Model
{
    protected $fillable = [
        'nombre', 'apellido1', 'apellido2', 'email',
        'telefono', 'tel_referencia', 'tipo_zona',
        'medio_enterado', 'status', 'nota', 'id_asesor',
        'genero_id', 'carrera_id', 'preparatoria_id', 'preparatoria_otro', 'modalidad_id',
    ];

    protected $appends = ['genero', 'carrera', 'preparatoria', 'modalidad', 'ultimo_intento'];

    public function asesor()
    {
        // Ahora User::class ya será reconocido
        return $this->belongsTo(User::class, 'id_asesor');
    }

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

    public function bitacoras(): HasMany
    {
        return $this->hasMany(Bitacora::class);
    }

    public function ultimaBitacora(): HasOne
    {
        return $this->hasOne(Bitacora::class)->latestOfMany();
    }

    public function scopeUrgente($query)
    {
        return $query->whereIn('status', ['sin-contacto', 'en-comunicacion', 'en-seguimiento'])
            ->where('created_at', '<=', now()->subDays(10));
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

    protected function ultimoIntento(): Attribute
    {
        return Attribute::get(fn () => $this->ultimaBitacora
            ? $this->ultimaBitacora->created_at->diffForHumans()
            : 'Ninguno (Nuevo)');
    }
}
