<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

use App\Http\Requests\StoreLlibreRequest;
use App\Http\Requests\UpdateLlibresRequest;

use App\Models\Llibre;
use App\Models\Idioma;
use App\Models\Autor;
use App\Models\Categoria;

class LlibreController extends Controller
{
    /**
     * Funció per a recuperar tots els llibres de la base de dades i retornar-los en format JSON.
     * @param Request $request La sol·licitud HTTP que pot contenir paràmetres de cerca, ordenació i paginació.
     * Es té una variable per a establir els camps per a ordenar ($allowedSorts)
     * Es té una variable per a comprovar que el valor de 'sort' és un dels permesos per defecte ($sort)
     * Es té una variable per a limitar el número de resultats per pàgina a un màxim de 50 ($perPage)
     * @return \Illuminate\Http\JsonResponse La resposta JSON amb els llibres recuperats.
     */
    public function index(Request $request)
    {
        // Definir los campos a usar para ordenar.
        $allowedSorts = [
            'titulo',
            'titulo_desc',
            'autor',
            'autor_desc',
            'categoria',
            'categoria_desc',
            'created_at',
        ];

        // Comprobar que el valor de 'sort' es uno de los permitidos por defecto.
        $sort = $request->input('sort', 'titulo');

        if (!is_string($sort) || !in_array($sort, $allowedSorts, true)) {
            $sort = 'titulo';
        }

        $direction = str_ends_with($sort, '_desc') ? 'desc' : 'asc';

        // Limitar el número de resultados por página a un máximo de 50
        $perPage = min(
            max($request->integer('per_page', 10), 1),
            50
        );
        
        // Construir consulta de los libros, donde el with() carga las relaciones indicadas,
        // when() aplica el filtro solo si se cumplen unas condiciones, en este caso si se ha 
        // enviado el parámetro 'search', con orderBy() ordenamos los resultados por el campo 
        // indicado en la variable '$sort' y con paginate() limitamos el número de resultados 
        // por página establecido en la variable '$perPage'.
       $query = Llibre::with('autores', 'categorias', 'idioma')
            ->when($request->filled('search'), function ($query) use ($request) {
                $query->where(
                    'titulo',
                    'like',
                    '%' . $request->string('search')->toString() . '%'
                );
            })
            ->when($request->filled('autor_id'), function ($query) use ($request) {
                $query->whereHas('autores', function ($autors) use ($request) {
                    $autors->whereKey($request->input('autor_id'));
                });
            })
            ->when($request->filled('categoria_id'), function ($query) use ($request) {
                $query->whereHas('categorias', function ($categorias) use ($request) {
                    $categorias->whereKey($request->input('categoria_id'));
                });
            })
            ->when(
                $request->filled('idioma_id'),
                fn ($query) => $query->where('idioma_id', $request->input('idioma_id'))
            );

        switch ($sort) {
            case 'titulo':
            case 'titulo_desc':
                $query->orderBy('llibres.titulo', $direction);
                break;

            case 'created_at':
                $query->orderBy('llibres.created_at', $direction);
                break;

            case 'autor':
            case 'autor_desc':
                $autorPerOrdenar = Autor::query()
                    ->select('autors.nombre')
                    ->join('autor_llibre', 'autors.id', '=', 'autor_llibre.autor_id')
                    ->whereColumn('autor_llibre.llibre_id', 'llibres.id')
                    ->orderBy('autors.nombre')
                    ->orderBy('autors.apellido_1')
                    ->orderBy('autors.apellido_2')
                    ->limit(1);

                $query->orderBy($autorPerOrdenar, $direction);
                break;

            case 'categoria':
            case 'categoria_desc':
                $categoriaPerOrdenar = Categoria::query()
                    ->select('categorias.nombre')
                    ->join('categoria_llibre', 'categorias.id', '=', 'categoria_llibre.categoria_id')
                    ->whereColumn('categoria_llibre.llibre_id', 'llibres.id')
                    ->orderBy('categorias.nombre')
                    ->limit(1);

                $query->orderBy($categoriaPerOrdenar, $direction);
                break;
        }

        $llibres = $query
            ->orderBy('llibres.id')
            ->paginate($perPage);

        return response()->json($llibres);
    }

    /**
     * Función para obtener los autores de un libro específico
     * @param int $id El ID del libro
     * @return \Illuminate\Http\JsonResponse La respuesta JSON con los autores del libro
     */

    public function autores($id)
    {
        $llibre = Llibre::findOrFail($id);

        return response()->json($llibre->autores);
    }

    /**
     * Función para obtener las categorías de un libro específico
     * @param int $id El ID del libro
     * @return \Illuminate\Http\JsonResponse La respuesta JSON con las categorías del libro
     */
    public function categorias($id)
    {
        $llibre = Llibre::findOrFail($id);

        return response()->json($llibre->categorias);
    }

    /**
     * Funció per a crear i afegir un nou llibre a la base de dades.
     * Actualiza les relacions amb els autors i categories associats al llibre que es crea.
     * @param StoreLlibreRequest $request La solicitud de validación para crear un nuevo llibre
     * @return \Illuminate\Http\JsonResponse La respuesta JSON amb el llibre creat i les seves relacions carregades
     */
    public function store(StoreLlibreRequest $request)
    {
        return DB::transaction(function () use ($request) {
            $validate = $request->validated();

            $autorIds = $validate['autor_id'] ?? [];
            $categoriaIds = $validate['categoria_id'] ?? [];

            unset($validate['autor_id'], $validate['categoria_id']);

            $portada = $request->file('portada');

            if ($portada) {
                $validate['portada'] = $portada->store('portades', 'public');
            }

            $llibre = Llibre::create($validate);

            $llibre->autores()->sync($autorIds);
            $llibre->categorias()->sync($categoriaIds);

            return response()->json(
                $llibre->load(['autores', 'categorias', 'idioma']),
                201
            );
        });
    }

    /**
     * Funció per a mostrar un llibre específic que tinguem guardat a la base de dades en format JSON.
     * @param Llibre $llibre El llibre específic que es vol mostrar
     * @return \Illuminate\Http\JsonResponse La resposta JSON amb el llibre i les seves relacions carregades
     */
    public function show(Llibre $llibre)
    {
        //Buscar llibre o llancem un error 404 si no existeix
        //$llibre = Llibre::findOrFail($id);

        // Retornar el llibre amb les seves relacions
        return response()->json($llibre->load(['autores', 'categorias', 'idioma']));
    }

    /**
     * Funció per a actualitzar un llibre específic que tinguem guardat a la base de dades.
     * Actualitza les relacions amb els autors i categories associats al llibre que es vol actualitzar.
     * @param UpdateLlibresRequest $request La solicitud de validación para actualizar un llibre
     * @param Llibre $llibre El llibre específic que es vol actualitzar
     * @return \Illuminate\Http\JsonResponse La resposta JSON amb el llibre actualitzat i les seves relacions carregades
     */
    public function update(UpdateLlibresRequest $request, Llibre $llibre)
    {
        return DB::transaction(function () use ($request, $llibre) {
            $validate = $request->validated();

            $autorIds = $validate['autor_id'] ?? [];
            $categoriaIds = $validate['categoria_id'] ?? [];

            unset($validate['autor_id'], $validate['categoria_id']);

            if ($request->hasFile('portada')) {
                if ($llibre->portada) {
                    Storage::disk('public')->delete($llibre->portada);
                }

                $validate['portada'] = $request->file('portada')->store('portades', 'public');
            }

            $llibre ->update($validate);
            $llibre->autores()->sync($autorIds);
            $llibre->categorias()->sync($categoriaIds);

            return response()->json(
                $llibre->fresh()->load(['autores', 'categorias', 'idioma']),
                200
            );
        });
    }

    /**
     * Funció per a eliminar un llibre específic que tinguem guardat a la base de dades.
     * També elimina les relacions amb els autors i categories associats al llibre que es vol eliminar.
     * @param Llibre $llibre El llibre específic que es vol eliminar
     * @return \Illuminate\Http\JsonResponse La resposta JSON amb codi 204 (No Content) indicant que l'eliminació s'ha realitzat correctament
     */
    public function destroy(Llibre $llibre)
    {
        return DB::transaction(function () use ($llibre) {
            $llibre->autores()->detach();
            $llibre->categorias()->detach();

            $llibre->delete();

            return response()->noContent();
        });
    }

    /**
     * Funció per a obtenir les estadístiques de lectura, principalment si s'ha llegit un llibre, si no i si 
     * està en procés, a més de contar-me el nombre de llibres per categoria i el total de llibres existents a la BBDD.
     * @return \Illuminate\Http\JsonResponse La resposta JSON amb les estadístiques de lectura
     */
    public function estadisticaLecturaAcabadaONo()
    {
        $llibresLlegits = Llibre::where('leido', 'si')->count();

        $llibresNoLlegits = Llibre::where('leido', 'no')->count();

        $llibresEnProceso = Llibre::where('leido', 'en_proceso')->count();

        $categorias = Categoria::withCount('llibres')->get()
            ->map(fn ($categoria) => [
                'nombre' => $categoria->nombre,
                'total_llibres' => $categoria->llibres_count
            ]);

        return response()->json([
            'total'=> Llibre::count(),
            'leidos' => $llibresLlegits,
            'noLeidos' => $llibresNoLlegits,
            'enProceso' => $llibresEnProceso,
            'categorias' => $categorias
        ]);
    }

    /**
     * Funció per a obtenir els últims 6 llibres afegits a la base de dades, ordenats per data de creació en ordre descendent.
     * @return \Illuminate\Http\JsonResponse La resposta JSON amb els últims 6 llibres afegits
     */
    
    public function ultimosLibros()
    {
        $ultimos = Llibre::with('autores', 'categorias', 'idioma')
            ->orderBy('created_at', 'desc')
            ->take(6)
            ->get();

        return response()->json($ultimos);
    }
}
