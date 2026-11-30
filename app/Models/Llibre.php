<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Storage;

/**
 * classe Llibre on es defineixen les propietats de la taula llibres
 * i les relacions corresponents amb les taules idiomas, categorias i autors
 */
class Llibre extends Model
{
    use HasFactory;

    //Afegim l'atribut portada_url a la llista d'atributs que es poden accedir com a propietats del model
    protected $appends = ['portada_url'];
    
    //Definim el nom de la taula
    protected $table = 'llibres';

    //Definim els camps que es poden omplir de manera massiva
    protected $fillable = [
        'titulo',
        'paginas',
        'sinopsis',
        'idioma_id',
        'leido',
        'puntuacion',
        'portada',
    ];

    /**
     * Funció per obtenir la URL completa de la portada del llibre
     * Si la portada és una URL completa, es retorna tal qual
     * Si la portada és un nom de fitxer, es construeix la URL completa
     * Si no hi ha portada, es retorna null
     */
    public function getPortadaUrlAttribute(): ?string
    {
        $portada = $this->getRawOriginal('portada');

        if (!$portada) {
            return null;
        }

        if (filter_var($portada, FILTER_VALIDATE_URL)) {
            return $portada;
        }

        $path = str_starts_with($portada, 'portades/')
            ? $portada
            : 'portades/' . ltrim($portada, '/');

        return Storage::disk('public')->url($path);
    }

    //Un libro té un idioma
    public function idioma()
    {
        return $this->belongsTo(Idioma::class, 'idioma_id');
    }

    //Un libro pot tenir varies categorias
    public function categorias()
    {
        return $this->belongsToMany(Categoria::class, 'categoria_llibre', 'llibre_id', 'categoria_id');
    }

    //Un libro pot tenir varis autores
    public function autores()
    {
        return $this->belongsToMany(Autor::class, 'autor_llibre', 'llibre_id', 'autor_id');
    }
}
