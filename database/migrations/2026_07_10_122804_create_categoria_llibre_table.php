<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Funció per crear la taula pivot 'categoria_llibre' amb les seves columnes i restriccions.
     * Aquesta taula serveix per establir una relació molts a molts entre llibres i categories.
     * Cada registre d'aquesta taula representa una categoria associada a un llibre específic.
     * Les claus foranes 'llibre_id' i 'categoria_id' fan referència a les taules 'llibres' i 'categorias' respectivament.
     * Les restriccions de cascada asseguren que si un llibre o una categoria és eliminada, les associacions corresponents també esborren automàticament.
     * A més, si un llibre o una categoria és actualitzada, les associacions es mantenen consistents gràcies a la restricció de cascada en l'actualització.
     * La columna 'categoria_id' pot ser nul·la, permetent que un llibre no estigui associat a cap categoria.
     * L'índex únic sobre les columnes 'llibre_id' i 'categoria_id' evita duplicats, assegurant que un llibre no pugui estar associat a la mateixa categoria més d'una vegada.
     */
    public function up(): void
    {
        Schema::create('categoria_llibre', function (Blueprint $table) {
            //clave forana de libro
            $table->foreignId('llibre_id')
                ->constrained('llibres')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();
            
            //clave forana de categoria
            $table->foreignId('categoria_id')
                ->nullable() // Permet que el llibre es quedi sense categoria
                ->constrained('categorias')
                ->nullOnDelete() // Si s'esborra la categoria, posa aquest camp a NULL
                ->cascadeOnUpdate();

            $table->unique(['llibre_id', 'categoria_id']); // Evita duplicats
        });
    }

    /**
     * Funció per eliminar la taula pivot 'categoria_llibre' en cas de revertir la migració.
     * Aquesta funció assegura que la taula esborri correctament totes les seves
     * dades i relacions amb altres taules, mantenint la integritat de la base de dades.
     */
    public function down(): void
    {
        Schema::dropIfExists('categoria_llibre');
    }
};
