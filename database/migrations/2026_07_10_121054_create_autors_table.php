<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Funció per crear la taula 'autors'.
     */
    public function up(): void
    {
        Schema::create('autors', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->string('apellido_1');
            $table->string('apellido_2')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Funció per eliminar la taula 'autors' en cas de revertir la migració.
     */
    public function down(): void
    {
        Schema::dropIfExists('autors');
    }
};
