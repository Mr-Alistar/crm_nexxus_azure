<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Bitacora extends Model
{
    protected $fillable = [
        'prospecto_id',
        'asesor_id',
        'status',
        'comentario',
        'tipo_contacto'
    ];

    public function prospecto(): BelongsTo
    {
        return $this->belongsTo(Prospecto::class);
    }

    // Relación con el Asesor (User)
    public function asesor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'asesor_id');
    }
}
