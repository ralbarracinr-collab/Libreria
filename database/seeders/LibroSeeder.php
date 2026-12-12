<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LibroSeeder extends Seeder
{
    public function run(): void
    {
        // Borramos los libros anteriores para evitar duplicados
        DB::table('libros')->delete();

        // Insertamos los seis libros en la tabla
        DB::table('libros')->insert([
            [
                'titulo' => 'El nombre del viento',
                'autor' => 'Patrick Rothfuss',
                'genero' => 'Fantasía',
                'precio' => 24.95,
                'stock' => 12,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'titulo' => 'Dune',
                'autor' => 'Frank Herbert',
                'genero' => 'Ciencia ficción',
                'precio' => 19.50,
                'stock' => 8,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'titulo' => '1984',
                'autor' => 'George Orwell',
                'genero' => 'Distopía',
                'precio' => 15.99,
                'stock' => 20,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'titulo' => 'La sombra del viento',
                'autor' => 'Carlos Ruiz Zafón',
                'genero' => 'Misterio',
                'precio' => 21.00,
                'stock' => 5,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'titulo' => 'Harry Potter y la piedra filosofal',
                'autor' => 'J.K. Rowling',
                'genero' => 'Fantasía',
                'precio' => 18.75,
                'stock' => 15,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'titulo' => 'Los pilares de la Tierra',
                'autor' => 'Ken Follett',
                'genero' => 'Novela histórica',
                'precio' => 22.90,
                'stock' => 7,
                'created_at' => now(),
                'updated_at' => now()
            ]
        ]);
    }
}