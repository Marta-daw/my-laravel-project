<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\StoreIdiomaRequest;

use App\Models\Idioma;

class IdiomaController extends Controller
{
    /**
     * Funció per a recuperar tots els idiomes de la base de dades i retornar-los en format JSON.
     */
    public function index()
    {
        return Idioma::all();
    }

    /**
     * Funció per a crear i afegir un nou idioma a la base de dades.
     */
    public function store(StoreIdiomaRequest $request)
    {
        $idioma = Idioma::create($request->validated());

        return response()->json($idioma, 201);
    }

    /**
     * Funció per a mostrar un idioma específic que tinguem guardat a la base de dades en format JSON.
     */
    public function show(string $id)
    {
        $idioma = Idioma::findOrFail($id);

        return response()->json($idioma);
    }

    /**
     * Funció per a actualitzar un idioma específic que tinguem guardat a la base de dades.
     */
    public function update(StoreIdiomaRequest $request, Idioma $idioma)
    {
        $validate = $request->validated();

        $idioma->update($validate);

        //return redirect()->back()->with('success', 'Idioma actualitzat correctament');
        return response()->json($idioma->fresh(), 200);
    }

    /**
     * Funció per a eliminar un idioma específic que tinguem guardat a la base de dades.
     */
    public function destroy(Idioma $idioma)
    {
        $idioma->delete();

        return response()->noContent();
    }
}
