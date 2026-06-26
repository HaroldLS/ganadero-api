<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class Vacunacion extends Model
{
    use HasUuids;

    protected $fillable = [
        'animal_id',
        'vacuna_id',
        'fecha_aplicacion',
        'proxima_fecha',
        'lote',
        'aplicado_por',
        'dosis',
        'unidad_dosis',
        'costo',
        'observaciones',
    ];

    protected $casts = [
        'fecha_aplicacion' => 'date',
        'proxima_fecha' => 'date',
        'costo' => 'decimal:2',
    ];

    public function animal()
    {
        return $this->belongsTo(Animal::class);
    }

    public function vacuna()
    {
        return $this->belongsTo(Vacuna::class);
    }
}