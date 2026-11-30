<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Funció per crear la taula 'llibres' amb les seves columnes i restriccions.
     * Aquesta taula conté informació sobre els llibres, incloent el títol, el nombre de pàgines,
     * la sinopsi, l'idioma, l'estat de lectura, la puntuació i la portada.
     * També s'estableix una relació amb la taula 'idiomas' a través de la clau forana 'idioma_id'.
     * La puntuació és un camp opcional que pot ser nul i ha de estar entre 0 i 5 si s'assigna un valor.
     * La portada és un camp opcional que pot contenir una URL a la imatge de la portada del llibre.
     */
    public function up(): void
    {
        Schema::create('llibres', function (Blueprint $table) {
            $table->id();
            $table->string('titulo');
            $table->integer('paginas')->min(1);
            $table->longText('sinopsis');
            $table->foreignId('idioma_id')->constrained('idiomas')->restrictOnDelete();
            $table->enum('leido', ['si', 'no', 'en_proceso'])->default('no');
            $table->unsignedTinyInteger('puntuacion')->nullable();
            //$table->check('puntuacion BETWEEN 0 AND 5');
            $table->longText('portada')->nullable();
            $table->timestamps();
        });

        // Restricción de puntuación CHECK para un rango entre 0 y 5 (ambos incluidos)
        // DB::statement('ALTER TABLE llibres ADD CONSTRAINT check_puntuacion CHECK (puntuacion BETWEEN 0 AND 5)');
    }

    /**
     * Funció per eliminar la taula 'llibres' en cas de revertir la migració.
     * Aquesta funció assegura que la taula esborri correctament totes les seves
     * dades i relacions amb altres taules, mantenint la integritat de la base de dades.
     */
    public function down(): void
    {
        Schema::dropIfExists('llibres');
    }
};
