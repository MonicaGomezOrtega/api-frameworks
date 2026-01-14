<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $categories = Category::all();
        return response()->json($categories);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        $validated = $request->validate([
           'name' => 'required|string|max:255',
    ]);
    try {
        $category = Category::create($validated);
        return response()->json($category, 201);
      } catch (\Exception $e) {
        return response()->json(['error' => $e->getMessage()], 500);
     }


    }
    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
        $category = Category::find($id);

       if ($category) {
          return response()->json($category);
    }  else {
          return response()->json([
            'error' => 'Categoría no encontrada'
        ], 404);
    }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
        // Validar que el campo 'name' sea obligatorio, cadena de texto y máximo 255 caracteres
    $validated = $request->validate([
        'name' => 'required|string|max:255',
    ]);

    try {
        // Busca la categoría o lanza un error si no existe
        $category = Category::findOrFail($id);

        // Actualiza los datos con la información validada
        $category->update($validated);

        // Devuelve la categoría actualizada
        return response()->json($category);

    } catch (\Exception $e) {
        // En caso de error de base de datos o sistema, devuelve error 500
        return response()->json(['error' => $e->getMessage()], 500);
    }


    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
        try{
            $category =Category::findOrFail($id);
        $category->delete();
        return response()->json(null, 204);
    } catch (\Exception $e) {
        return response()->json(['error' => $e->getMessage()], 500);
    }
}
        }


