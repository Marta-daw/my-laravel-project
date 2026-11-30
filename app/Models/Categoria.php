<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * classe Categoria on es defineixen les propietats de la taula categorias
 * i la relació corresponent amb la taula llibres a través de la taula pivot categoria_llibre
 */
class Categoria extends Model
{
    use HasFactory;
    
    //Definim el nom de la taula
    protected $table = 'categorias';

    //Definim els camps que es poden omplir de manera massiva
    protected $fillable = [
        'nombre',
    ];


    /**
     * Definim la relació entre la taula categorias i la taula llibres
     * Una categoria pot tenir molts llibres
     */
    public function llibres()
    {
        return $this->belongsToMany(Llibre::class, 'categoria_llibre', 'categoria_id', 'llibre_id');
    }
}
