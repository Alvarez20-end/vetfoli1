<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Dueno extends Model
{
    use HasFactory;

    protected $fillable = [
        'nombre',
        'apellidos',
        'telefono',
        'direccion',
        'correo',
    ];

    public function mascotas()
    {
        return $this->hasMany(Mascota::class);
    }
}
