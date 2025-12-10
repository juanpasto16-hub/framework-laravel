<?php

namespace App\Http\Controllers;

use App\Models\Libro;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class LibroController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $user = Auth::user();
        
        if ($user->role === 'admin') {
            $libros = Libro::orderBy('id', 'desc')->get();
        } else {
            // Los lectores ven todos los libros
            $libros = Libro::orderBy('id', 'desc')->get();
        }
        
        return view('libros.index', compact('libros'));
    }

    public function create()
    {
        // Solo admin puede crear libros
        if (Auth::user()->role !== 'admin') {
            return redirect('/')->with('error', 'No tienes permisos para crear libros');
        }
        
        return view('libros.create');
    }

    public function store(Request $request)
    {
        if (Auth::user()->role !== 'admin') {
            return redirect('/')->with('error', 'No tienes permisos para crear libros');
        }

        $request->validate([
            'titulo' => 'required|string|max:255',
            'autor' => 'required|string|max:255',
            'editora' => 'required|string|max:255',
            'anio_publicacion' => 'required|integer|min:1000|max:' . date('Y'),
            'categoria' => 'required|string|max:255',
            'pdf' => 'nullable|file|mimes:pdf|max:10240',
        ]);

        $data = $request->except('pdf');

        if ($request->hasFile('pdf')) {
            $path = $request->file('pdf')->store('pdfs', 'public');
            $data['pdf_path'] = $path;
        }

        Libro::create($data);

        return redirect()->route('libros.index')->with('success', 'Libro creado exitosamente');
    }

    public function show($id)
    {
        $libro = Libro::findOrFail($id);
        
        if (Auth::user()->role === 'lector' && !$libro->pdf_path) {
            return redirect()->route('libros.index')->with('error', 'Este libro no tiene PDF disponible');
        }
        
        return view('libros.show', compact('libro'));
    }

    public function edit($id)
    {
        if (Auth::user()->role !== 'admin') {
            return redirect('/')->with('error', 'No tienes permisos para editar libros');
        }

        $libro = Libro::findOrFail($id);
        return view('libros.edit', compact('libro'));
    }

    public function update(Request $request, $id)
    {
        if (Auth::user()->role !== 'admin') {
            return redirect('/')->with('error', 'No tienes permisos para editar libros');
        }

        $libro = Libro::findOrFail($id);

        $request->validate([
            'titulo' => 'required|string|max:255',
            'autor' => 'required|string|max:255',
            'editora' => 'required|string|max:255',
            'anio_publicacion' => 'required|integer|min:1000|max:' . date('Y'),
            'categoria' => 'required|string|max:255',
            'pdf' => 'nullable|file|mimes:pdf|max:10240',
        ]);

        $data = $request->except('pdf');

        if ($request->hasFile('pdf')) {
            // Eliminar PDF anterior si existe
            if ($libro->pdf_path) {
                Storage::disk('public')->delete($libro->pdf_path);
            }
            
            $path = $request->file('pdf')->store('pdfs', 'public');
            $data['pdf_path'] = $path;
        }

        $libro->update($data);

        return redirect()->route('libros.index')->with('success', 'Libro actualizado exitosamente');
    }

    public function destroy($id)
    {
        if (Auth::user()->role !== 'admin') {
            return redirect('/')->with('error', 'No tienes permisos para eliminar libros');
        }

        $libro = Libro::findOrFail($id);
        
        if ($libro->pdf_path) {
            Storage::disk('public')->delete($libro->pdf_path);
        }
        
        $libro->delete();

        return redirect()->route('libros.index')->with('success', 'Libro eliminado exitosamente');
    }

    public function downloadPdf($id)
    {
        $libro = Libro::findOrFail($id);
        
        if (!$libro->pdf_path) {
            return redirect()->back()->with('error', 'Este libro no tiene PDF disponible');
        }

        return Storage::disk('public')->download($libro->pdf_path, $libro->titulo . '.pdf');
    }
}