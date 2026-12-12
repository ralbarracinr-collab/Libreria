<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Libro extends Model
{
    // Un libro puede tener muchas reseñas
public function resenas(): HasMany
{
    return $this->hasMany(Resena::class);
}
    // Indicamos la tabla que utiliza este modelo
    protected $table = 'libros';

    // Campos que se pueden insertar o modificar
    protected $fillable = [
        'titulo',
        'autor',
        'genero',
        'precio',
        'stock'
    ];

    // Indicamos el tipo de dato de algunos campos
    protected $casts = [
        'precio' => 'decimal:2',
        'stock' => 'integer'
    ];
}