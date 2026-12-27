<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Medida extends Model
{
    protected $fillable = [
        'user_id',
        'tipo',
        'izq_pulgar',
        'izq_indice',
        'izq_corazon',
        'izq_anular',
        'izq_menique',
        'der_pulgar',
        'der_indice',
        'der_corazon',
        'der_anular',
        'der_menique',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
