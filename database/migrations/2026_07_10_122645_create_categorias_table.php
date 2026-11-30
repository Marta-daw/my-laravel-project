<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Funció per crear la taula 'categorias' amb les seves columnes i restriccions.
     * Aquesta taula conté informació sobre les categories, incloent el nom de la categoria.
     * La columna 'nombre' és única, assegurant que no hi hagi categories duplicades amb el mateix nom.
     * També s'inclouen les columnes de timestamps per registrar la data de creació i actualització de cada registre.
     * Aquesta taula és essencial per establir relacions amb altres taules, com la taula pivot 'categoria_llibre', que permet associar llibres amb categories específiques.
     * La integritat de les dades es manté a través de les restriccions establertes, garantint que cada categoria sigui identificable de manera única i que les relacions amb altres taules es gestionin correctament.
     * A més, la taula 'categorias' pot ser utilitzada per filtrar llibres segons les seves categories, millorant l'organització i la cerca dins de l'aplicació.
     * Aquesta estructura de dades és fonamental per a la gestió de contingut dins de l'aplicació, permetent als usuaris explorar i descobrir llibres segons les seves preferències de categoria.
     * La creació d'aquesta taula és un pas clau en el desenvolupament de l'aplicació, ja que proporciona una base sòlida per a la gestió de categories i la seva associació amb llibres, facilitant una experiència d'usuari més rica i personalitzada.
     * La taula 'categorias' és un component central en l'estructura de la base de dades, ja que permet establir una jerarquia de classificació per als llibres, millorant la navegació i la descoberta de conting
     */
    public function up(): void
    {
        Schema::create('categorias', function (Blueprint $table) {
            $table->id();
            $table->string('nombre')->unique();
            $table->timestamps();
        });
    }

    /**
     * Funció per eliminar la taula 'categorias' en cas de revertir la migració.
     * Aquesta funció assegura que la taula esborri correctament totes les seves
     * dades i relacions amb altres taules, mantenint la integritat de la base de dades.
     */
    public function down(): void
    {
        Schema::dropIfExists('categorias');
    }
};
