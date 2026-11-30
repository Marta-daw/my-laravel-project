<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Funció per crear la taula 'idiomas'.
     */
    public function up(): void
    {
        Schema::create('idiomas', function (Blueprint $table) {
            $table->id();
            $table->string('idioma')->unique();
            $table->timestamps();
        });
    }

    /**
     * Funció per eliminar la taula 'idiomas' en cas de revertir la migració.
     */
    public function down(): void
    {
        Schema::dropIfExists('idiomas');
    }
};
