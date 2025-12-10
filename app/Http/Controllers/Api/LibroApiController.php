<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Libro;
use Illuminate\Http\Request;

class LibroApiController extends Controller
{
    /**
     * Listar todos los libros
     * GET /api/libros
     */
    public function index()
    {
        try {
            $libros = Libro::all();
            
            return response()->json([
                'success' => true,
                'message' => 'Libros obtenidos exitosamente',
                'data' => $libros,
                'total' => $libros->count(),
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener los libros',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Obtener un libro específico
     * GET /api/libros/{id}
     */
    public function show($id)
    {
        try {
            $libro = Libro::findOrFail($id);
            
            return response()->json([
                'success' => true,
                'message' => 'Libro obtenido exitosamente',
                'data' => $libro,
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Libro no encontrado',
                'error' => $e->getMessage(),
            ], 404);
        }
    }

    /**
     * Buscar libros por categoría
     * GET /api/libros/categoria/{categoria}
     */
    public function porCategoria($categoria)
    {
        try {
            $libros = Libro::where('categoria', 'LIKE', "%{$categoria}%")->get();
            
            return response()->json([
                'success' => true,
                'message' => 'Libros por categoría obtenidos',
                'data' => $libros,
                'total' => $libros->count(),
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al buscar libros',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Buscar libros por autor
     * GET /api/libros/autor/{autor}
     */
    public function porAutor($autor)
    {
        try {
            $libros = Libro::where('autor', 'LIKE', "%{$autor}%")->get();
            
            return response()->json([
                'success' => true,
                'message' => 'Libros por autor obtenidos',
                'data' => $libros,
                'total' => $libros->count(),
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al buscar libros',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}
