<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Resena extends Model
{
    protected $table = 'resenas';

    protected $fillable = [
        'libro_id',
        'comentario',
        'puntuacion'
    ];

    protected $casts = [
        'puntuacion' => 'integer'
    ];

    // Una reseña pertenece a un libro
    public function libro(): BelongsTo
    {
        return $this->belongsTo(Libro::class);
    }
}