<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class Parto extends Model
{
    use HasUuids;

    protected $fillable = [
        'monta_id',
        'madre_id',
        'fecha_parto',
        'num_crias',
        'tipo_parto',
        'estado_madre',
        'peso_cria',
        'observaciones',
    ];

    protected $casts = [
        'fecha_parto' => 'date',
        'peso_cria' => 'decimal:2',
    ];

    public function monta()
    {
        return $this->belongsTo(Monta::class);
    }

    public function madre()
    {
        return $this->belongsTo(Animal::class, 'madre_id');
    }
}