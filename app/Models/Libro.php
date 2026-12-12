<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Builder;

class Libro extends Model
{
    // Buscar libros por género
public function scopeGenero(Builder $query, string $genero): Builder
{
    return $query->where('genero', $genero);
}

// Buscar libros por precio máximo
public function scopePrecioMaximo(Builder $query, float $precio): Builder
{
    return $query->where('precio', '<=', $precio);
}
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