<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes; 

class Disenio extends Model
{
     use SoftDeletes;

    protected $fillable = [
        'nombre',
        'descripcion',
        'precioBase'
    ];

    public function categorias(){
        return $this-> hasMany(Categoria::class);
    }
}
