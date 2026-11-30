<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreIdiomaRequest extends FormRequest
{
    /**
     * Determina si l'usuari està autoritzat per fer aquesta sol·licitud.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Obté les regles de validació que s'apliquen a la sol·licitud.
     *
     * @return array<string, \Illuminate\Contracts\Validation\Rule|array|string>
     */
    public function rules(): array
    {
        return [
            'idioma' => 'required|string|max:255',
        ];
    }
}