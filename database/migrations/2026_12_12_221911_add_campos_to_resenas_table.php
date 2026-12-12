<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('resenas', function (Blueprint $table) {

            // Relacionamos cada reseña con un libro
            $table->foreignId('libro_id')
                ->constrained('libros')
                ->cascadeOnDelete();

            // Añadimos el comentario y la puntuación
            $table->text('comentario');
            $table->unsignedTinyInteger('puntuacion');
        });
    }

    public function down(): void
    {
        Schema::table('resenas', function (Blueprint $table) {

            // Eliminamos la relación y los campos añadidos
            $table->dropConstrainedForeignId('libro_id');
            $table->dropColumn(['comentario', 'puntuacion']);
        });
    }
};