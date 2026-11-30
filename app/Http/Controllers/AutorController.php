<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\StoreAutorRequest;

use App\Models\Autor;

class AutorController extends Controller
{
    /**
     * Funció per a recuperar tots els autors de la base de dades i retornar-los en format JSON.
     */
    public function index()
    {
        return Autor::all();
    }

    /**
     * Funció per a crear i afegir un nou autor a la base de dades.
     */
    public function store(StoreAutorRequest $request)
    {
        $autor = Autor::create($request->validated());

        //return redirect()->back()->with('success', 'Autor creat correctament');
        return response()->json($autor, 201);
    }

    /**
     * Funció per a mostrar un autor específic que tinguem guardat a la base de dades en format JSON.
     */
    public function show(string $id)
    {
        $autor = Autor::findOrFail($id);

        return response()->json($autor);

    }

    /**
     * Funció per a actualitzar un autor específic que tinguem guardat a la base de dades.
     */
    public function update(StoreAutorRequest $request, Autor $autor)
    {   
        //$autor = Autor::findOrFail($autor->id);
        $autor->update($request->validated());

        //return redirect()->back()->with('success', 'Autor actualitzat correctament');
        return response()->json($autor->fresh(), 200);
    }

    /**
     * Funció per a eliminar un autor específic que tinguem guardat a la base de dades.
     */
    public function destroy(Autor $autor)
    {
        $autor->delete();

        //return redirect()->back()->with('success', 'Autor eliminat correctament');
        //return response()->json(null, 204);
        return response()->noContent();
    }
}
