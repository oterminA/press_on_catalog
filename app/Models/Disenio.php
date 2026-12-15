<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Disenio extends Model
{
    protected $fillable = [
        'nombre',
        'descripcion',
        'precioBase'
    ];

    public function categorias(){
        return $this-> hasMany(Categoria::class);
    }
}
