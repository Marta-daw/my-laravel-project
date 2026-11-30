<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreLlibreRequest extends FormRequest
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
            'titulo' => ['required', 'string', 'max:255'],
            'paginas' => ['required', 'integer', 'min:1'],
            'sinopsis' => ['nullable', 'string'],
            'idioma_id' => ['required', 'integer', 'exists:idiomas,id'],
            'leido' => ['required', 'in:si,no,en_proceso'],
            'puntuacion' => ['nullable', 'integer', 'between:0,5'],
            'portada' => ['nullable', 'file', 'image', 'mimes:jpg,jpeg,png,avif,webp', 'max:5120',],

            'autor_id' => ['required', 'array', 'min:1'],
            'autor_id.*' => ['integer', 'distinct', 'exists:autors,id'],

            'categoria_id' => ['nullable', 'array'],
            'categoria_id.*' => ['integer', 'distinct', 'exists:categorias,id'],
        ];
    }
}