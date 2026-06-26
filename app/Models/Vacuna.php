<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class Vacuna extends Model
{
    use HasUuids;

    protected $fillable = [
        'nombre',
        'descripcion',
        'intervalo_dias',
        'activo',
    ];

    public function vacunaciones()
    {
        return $this->hasMany(Vacunacion::class);
    }
}