<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('libros', function (Blueprint $table) {
            $table->id();
            $table->string('titulo');
            $table->string('autor');
            $table->string('genero');
            $table->decimal('precio', 8, 2);
            $table->unsignedInteger('stock');
            $table->timestamps();
        });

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

    public function down(): void
    {
        Schema::dropIfExists('libros');
    }
};