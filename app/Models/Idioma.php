<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * classe Idioma on es defineixen les propietats de la taula idiomas
 * i la relació corresponent amb la taula llibres
 */
class Idioma extends Model
{
    use HasFactory;
    
    //Definim el nom de la taula
    protected $table = 'idiomas';

    //Definim els camps que es poden omplir de manera massiva
    protected $fillable = [
        'idioma',
    ];

    //Definim la relació entre la taula idiomas i la taula llibres
    //Un idioma pot tenir molts llibres
    public function llibres()
    {
        return $this->hasMany(Llibre::class, 'idioma_id');
    }
}
