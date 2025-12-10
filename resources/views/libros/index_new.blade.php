@extends('layouts.app')

@section('title', 'Gestión de Libros')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex justify-between items-center">
        <h1 class="text-4xl font-bold text-gray-800">📚 Biblioteca Digital</h1>
        @if(Auth::user()->role === 'admin')
            <a href="{{ route('libros.create') }}" class="bg-gradient-to-r from-green-500 to-green-600 text-white font-bold py-3 px-6 rounded-lg hover:from-green-600 hover:to-green-700 transition">
                ➕ Agregar Nuevo Libro
            </a>
        @endif
    </div>

    <!-- Libros Grid -->
    @if($libros->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($libros as $libro)
                <div class="bg-white rounded-lg shadow-lg hover:shadow-2xl transition overflow-hidden">
                    <!-- Book Cover Placeholder -->
                    <div class="bg-gradient-to-br from-blue-400 to-purple-500 h-48 flex items-center justify-center">
                        <span class="text-6xl">📖</span>
                    </div>

                    <!-- Book Info -->
                    <div class="p-6">
                        <h3 class="text-xl font-bold text-gray-800 mb-2 truncate">{{ $libro->titulo }}</h3>
                        <p class="text-gray-600 mb-1"><strong>Autor:</strong> {{ $libro->autor }}</p>
                        <p class="text-gray-600 mb-1"><strong>Editorial:</strong> {{ $libro->editora }}</p>
                        <p class="text-gray-600 mb-1"><strong>Año:</strong> {{ $libro->anio_publicacion }}</p>
                        <p class="text-gray-600 mb-4"><strong>Categoría:</strong> <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded text-sm">{{ $libro->categoria }}</span></p>

                        @if($libro->pdf_path)
                            <div class="bg-green-50 border border-green-200 rounded p-2 mb-4 text-center">
                                <span class="text-green-700 text-sm font-semibold">✓ PDF Disponible</span>
                            </div>
                        @endif

                        <!-- Actions -->
                        <div class="flex gap-2">
                            @if($libro->pdf_path && Auth::user()->role === 'lector')
                                <a href="{{ route('libros.download', $libro->id) }}" class="flex-1 bg-blue-600 text-white text-center py-2 rounded-lg hover:bg-blue-700 transition font-semibold">
                                    📥 Descargar PDF
                                </a>
                            @elseif($libro->pdf_path && Auth::user()->role === 'admin')
                                <a href="{{ route('libros.show', $libro->id) }}" class="flex-1 bg-blue-600 text-white text-center py-2 rounded-lg hover:bg-blue-700 transition font-semibold">
                                    👁️ Ver
                                </a>
                            @endif

                            @if(Auth::user()->role === 'admin')
                                <a href="{{ route('libros.edit', $libro->id) }}" class="flex-1 bg-yellow-500 text-white text-center py-2 rounded-lg hover:bg-yellow-600 transition font-semibold">
                                    ✏️ Editar
                                </a>
                                <form method="POST" action="{{ route('libros.destroy', $libro->id) }}" class="flex-1">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" onclick="return confirm('¿Eliminar este libro?')" class="w-full bg-red-600 text-white py-2 rounded-lg hover:bg-red-700 transition font-semibold">
                                        🗑️ Eliminar
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="bg-blue-50 border-l-4 border-blue-500 text-blue-700 p-6 rounded-lg text-center">
            <p class="text-lg">No hay libros disponibles en este momento.</p>
            @if(Auth::user()->role === 'admin')
                <a href="{{ route('libros.create') }}" class="text-blue-600 font-semibold mt-2 hover:text-blue-700">¡Agrega el primer libro aquí!</a>
            @endif
        </div>
    @endif
</div>
@endsection
