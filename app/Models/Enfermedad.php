<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class Enfermedad extends Model
{
    use HasUuids;

    protected $fillable = [
        'animal_id',
        'diagnostico',
        'fecha_inicio',
        'fecha_fin',
        'tratamiento',
        'medicamento',
        'costo',
        'veterinario',
        'estado',
        'observaciones',
    ];

    protected $casts = [
        'fecha_inicio' => 'date',
        'fecha_fin' => 'date',
        'costo' => 'decimal:2',
    ];

    public function animal()
    {
        return $this->belongsTo(Animal::class);
    }
}