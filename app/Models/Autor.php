<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * classe Autor on es defineixen les propietats de la taula autors
 * i la relació corresponent amb la taula llibres a través de la taula pivot autor_llibre
 */
class Autor extends Model
{
    use HasFactory;
    
    //Definim el nom de la taula
    protected $table = 'autors';

    //Definim els camps que es poden omplir de manera massiva
    protected $fillable = [
        'nombre',
        'apellido_1',
        'apellido_2',
    ];
    /**
     * Definim la relació entre la taula autors i la taula llibres
     * Un autor pot tenir molts llibres
     */
    public function llibres()
    {
        return $this->belongsToMany(Llibre::class, 'autor_llibre', 'autor_id', 'llibre_id');
    }
}
