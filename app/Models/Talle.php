<?php
//tablas de catálogo fijo

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Talle extends Model
{
    protected $fillable = ['nombre'];

    public function disenos()
    {
        return $this->hasMany(Disenio::class);
    }
}
