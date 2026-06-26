<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class Monta extends Model
{
    use HasUuids;

    protected $fillable = [
        'hembra_id',
        'macho_id',
        'fecha_monta',
        'tipo',
        'fecha_parto_esperado',
        'estado',
        'observaciones',
    ];

    protected $casts = [
        'fecha_monta' => 'date',
        'fecha_parto_esperado' => 'date',
    ];

    public function hembra()
    {
        return $this->belongsTo(Animal::class, 'hembra_id');
    }

    public function macho()
    {
        return $this->belongsTo(Animal::class, 'macho_id');
    }

    public function parto()
    {
        return $this->hasOne(Parto::class);
    }
}