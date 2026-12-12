<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Support\Str;

class Libro extends Model
{
    protected $table = 'libros';

    protected $fillable = [
        'titulo',
        'autor',
        'genero',
        'precio',
        'stock'
    ];

    protected $casts = [
        'precio' => 'decimal:2',
        'stock' => 'integer'
    ];

    // RELACIÓN: Un libro puede tener muchas reseñas
    public function resenas(): HasMany
    {
        return $this->hasMany(Resena::class);
    }

    // SCOPE: Buscar libros por género
    public function scopeGenero(Builder $query, string $genero): Builder
    {
        return $query->where('genero', $genero);
    }

    // SCOPE: Buscar libros por precio máximo
    public function scopePrecioMaximo(Builder $query, float $precio): Builder
    {
        return $query->where('precio', '<=', $precio);
    }

    // MUTATOR: Eliminar espacios innecesarios del título al guardarlo
    protected function titulo(): Attribute
    {
        return Attribute::make(
            set: fn (string $value) => trim($value)
        );
    }

    // ACCESSOR: Mostrar el título en mayúsculas al consultarlo
    protected function tituloEnMayusculas(): Attribute
    {
        return Attribute::make(
            get: fn () => Str::upper($this->titulo)
        );
    }
}