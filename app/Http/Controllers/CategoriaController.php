<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\StoreCategoriaRequest;

use App\Models\Categoria;

class CategoriaController extends Controller
{
    /**
     * Funció per a recuperar totes les categories de la base de dades i retornar-les en format JSON.
     */
    public function index()
    {
        return Categoria::all();
    }

    /**
     * Funció per a crear i afegir una nova categoria a la base de dades.
     */
    public function store(StoreCategoriaRequest $request)
    {
        $categoria = Categoria::create($request->validated());

        return response()->json($categoria, 201);
    }

    /**
     * Funció per a mostrar una categoria específica que tinguem guardada a la base de dades en format JSON.
     */
    public function show(string $id)
    {
        $categoria = Categoria::findOrFail($id);

        return response()->json($categoria);
    }

    /**
     * Funció per a actualitzar una categoria específica que tinguem guardada a la base de dades.
     */
    public function update(StoreCategoriaRequest $request, Categoria $categoria)
    {
        $validate = $request->validated();

        $categoria->update($validate);

        return response()->json($categoria->fresh(), 200);
    }

    /**
     * Funció per a eliminar una categoria específica que tinguem guardada a la base de dades.
     */
    public function destroy(Categoria $categoria)
    {
        $categoria->delete();

        return response()->noContent();
    }
}
