<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class Pesaje extends Model
{
    use HasUuids;

    protected $fillable = [
        'animal_id',
        'peso_kg',
        'fecha_pesaje',
        'observaciones',
    ];

    protected $casts = [
        'fecha_pesaje' => 'date',
        'peso_kg' => 'decimal:2',
    ];

    public function animal()
    {
        return $this->belongsTo(Animal::class);
    }
}