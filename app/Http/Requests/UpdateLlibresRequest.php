<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateLlibresRequest extends FormRequest
{
    /*
    * Funció que determina si l'usuari està autoritzat per fer aquesta sol·licitud.
    */
    public function authorize(): bool
    {
        return true;
    }

    /*
    * Funció que obté les regles de validació que s'apliquen a la sol·licitud.
    */
    public function rules(): array
    {
        return (new StoreLlibreRequest())->rules();
    }
}