<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Funció per crear la taula pivot 'autor_llibre'.
     * Aquesta taula estableix la relació molts a molts entre els autors i els llibres.
     * Cada registre d'aquesta taula representa un autor associat a un llibre específic.
     * La taula conté dues claus foranes: 'llibre_id' i 'autor_id', que fan referència a les taules 'llibres' i 'autors' respectivament.
     * Les restriccions de cascada asseguren que si un llibre o un autor és eliminat, les associacions corresponents també esborren automàticament.
     * A més, si un llibre o un autor és actualitzat, les associacions es mantenen consistents gràcies a la restricció de cascada en l'actualització.
     * També s'estableix una restricció d'unicitat per evitar duplicats, assegurant que un autor no pugui estar associat al mateix llibre més d'una vegada.
     */
    public function up(): void
    {
        Schema::create('autor_llibre', function (Blueprint $table) {
            //clave forana de libro
            $table->foreignId('llibre_id')
                ->constrained('llibres')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();
            
            //clave forana de autor
            $table->foreignId('autor_id')
                ->constrained('autors')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();

            $table->unique(['llibre_id', 'autor_id']); // Evita duplicats
        });
    }

    /**
     * Funció per eliminar la taula pivot 'autor_llibre' en cas de revertir la migració.
     * Aquesta funció assegura que la taula esborri correctament totes les seves
     * dades i relacions amb altres taules, mantenint la integritat de la base de dades.
     */
    public function down(): void
    {
        Schema::dropIfExists('autor_llibre');
    }
};
