<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreAutorRequest extends FormRequest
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
            'nombre' => 'required|string|max:255',
            'apellido_1' => 'required|string|max:255',
            'apellido_2' => 'nullable|string|max:255',
        ];
    }
}