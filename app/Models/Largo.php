<?php
//tablas de catálogo fijo
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Largo extends Model
{
    protected $fillable = ['centimetros'];


        public function disenos()
    {
        return $this->hasMany(Disenio::class);
    }
}
