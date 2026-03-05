<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Vehiculo;

class Cliente extends Model
{
    use HasFactory;

    protected $fillable = [
        'nombre',
        'apellidos',
        'documento',
        'email',
        'telefono',
    ];

    public function vehiculos()
    {
        return $this->hasMany(Vehiculo::class);
    }
}
