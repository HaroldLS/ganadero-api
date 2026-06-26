<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class Animal extends Model
{
    use HasUuids;

    protected $fillable = [
        'finca_id',
        'madre_id',
        'padre_id',
        'numero_arete',
        'nombre',
        'raza',
        'sexo',
        'fecha_nacimiento',
        'peso_nacimiento',
        'estado',
        'foto_url',
        'observaciones',
    ];

    protected $casts = [
        'fecha_nacimiento' => 'date',
    ];

    public function finca()
    {
        return $this->belongsTo(Finca::class);
    }

    public function madre()
    {
        return $this->belongsTo(Animal::class, 'madre_id');
    }

    public function padre()
    {
        return $this->belongsTo(Animal::class, 'padre_id');
    }

    public function crias()
    {
        return $this->hasMany(Animal::class, 'madre_id');
    }

    public function pesajes()
    {
        return $this->hasMany(Pesaje::class);
    }

    public function vacunaciones()
    {
        return $this->hasMany(Vacunacion::class);
    }

    public function enfermedades()
    {
        return $this->hasMany(Enfermedad::class);
    }

    public function montas()
    {
        return $this->hasMany(Monta::class, 'hembra_id');
    }

    public function partos()
    {
        return $this->hasMany(Parto::class, 'madre_id');
    }
}