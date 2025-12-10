@extends('layouts.app')

@section('title', $libro->titulo)

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-lg shadow-lg p-8">
        <!-- Header -->
        <a href="{{ route('libros.index') }}" class="text-blue-600 hover:text-blue-700 mb-6 inline-block font-semibold">← Volver a la biblioteca</a>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-8">
            <!-- Book Cover -->
            <div class="flex items-center justify-center bg-gradient-to-br from-blue-400 to-purple-500 rounded-lg h-96">
                <span class="text-9xl">📖</span>
            </div>

            <!-- Book Info -->
            <div class="space-y-4">
                <h1 class="text-4xl font-bold text-gray-800">{{ $libro->titulo }}</h1>
                
                <div class="space-y-2">
                    <p class="text-lg"><strong class="text-gray-700">Autor:</strong> <span class="text-gray-600">{{ $libro->autor }}</span></p>
                    <p class="text-lg"><strong class="text-gray-700">Editorial:</strong> <span class="text-gray-600">{{ $libro->editora }}</span></p>
                    <p class="text-lg"><strong class="text-gray-700">Año de Publicación:</strong> <span class="text-gray-600">{{ $libro->anio_publicacion }}</span></p>
                    <p class="text-lg"><strong class="text-gray-700">Categoría:</strong> <span class="inline-block bg-blue-100 text-blue-800 px-3 py-1 rounded-full">{{ $libro->categoria }}</span></p>
                </div>

                @if($libro->pdf_path)
                    <div class="bg-green-50 border border-green-200 rounded-lg p-4">
                        <p class="text-green-700 font-semibold mb-3">✓ PDF Disponible para Descargar</p>
                        <a href="{{ route('libros.download', $libro->id) }}" class="inline-block w-full bg-gradient-to-r from-green-500 to-green-600 text-white font-bold py-3 px-4 rounded-lg hover:from-green-600 hover:to-green-700 transition text-center">
                            📥 Descargar PDF
                        </a>
                    </div>
                @else
                    <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                        <p class="text-yellow-700">⚠️ Este libro no tiene PDF disponible en este momento.</p>
                    </div>
                @endif

                @if(Auth::user()->role === 'admin')
                    <div class="flex gap-2 pt-4">
                        <a href="{{ route('libros.edit', $libro->id) }}" class="flex-1 bg-yellow-500 text-white font-bold py-3 px-4 rounded-lg hover:bg-yellow-600 transition text-center">
                            ✏️ Editar
                        </a>
                        <form method="POST" action="{{ route('libros.destroy', $libro->id) }}" class="flex-1">
                            @csrf
                            @method('DELETE')
                            <button type="submit" onclick="return confirm('¿Eliminar este libro?')" class="w-full bg-red-600 text-white font-bold py-3 px-4 rounded-lg hover:bg-red-700 transition">
                                🗑️ Eliminar
                            </button>
                        </form>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
