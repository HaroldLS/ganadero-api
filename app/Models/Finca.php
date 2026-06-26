<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class Finca extends Model
{
    use HasUuids;

    protected $fillable = [
        'nombre',
        'propietario',
        'ubicacion',
        'telefono',
        'activo',
    ];

    public function animales()
    {
        return $this->hasMany(Animal::class);
    }
}