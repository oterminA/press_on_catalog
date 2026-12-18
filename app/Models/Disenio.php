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
        'precioBase',
        'imagen',
        'es_stock',
        'stock_disponible',
        'forma_id',
        'largo_id',
        'talle_id',
    ];

    protected function casts(): array
    {
        return [
            'es_stock' => 'boolean',
        ];
    }

    public function forma()
    {
        return $this->belongsTo(Forma::class);
    }

    public function largo()
    {
        return $this->belongsTo(Largo::class);
    }

    public function talle()
    {
        return $this->belongsTo(Talle::class);
    }

    public function categorias()
    {
        return $this->belongsToMany(Categoria::class);
    }

    public function urlImagen(?string $ruta): ?string
    {
        if ($ruta === null || $ruta === '') {
            return null;
        }

        return asset($ruta);
    }
}
