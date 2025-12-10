@extends('layouts.app')

@section('title', 'Editar Libro')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-lg shadow-lg p-8">
        <h1 class="text-3xl font-bold text-gray-800 mb-6">✏️ Editar Libro</h1>

        @if ($errors->any())
            <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded">
                <ul class="list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('libros.update', $libro->id) }}" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')
            
            <div>
                <label for="titulo" class="block text-gray-700 font-semibold mb-2">Título <span class="text-red-500">*</span></label>
                <input type="text" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" 
                       id="titulo" name="titulo" value="{{ old('titulo', $libro->titulo) }}" required>
            </div>

            <div>
                <label for="autor" class="block text-gray-700 font-semibold mb-2">Autor <span class="text-red-500">*</span></label>
                <input type="text" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" 
                       id="autor" name="autor" value="{{ old('autor', $libro->autor) }}" required>
            </div>

            <div>
                <label for="editora" class="block text-gray-700 font-semibold mb-2">Editorial <span class="text-red-500">*</span></label>
                <input type="text" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" 
                       id="editora" name="editora" value="{{ old('editora', $libro->editora) }}" required>
            </div>

            <div>
                <label for="anio_publicacion" class="block text-gray-700 font-semibold mb-2">Año de Publicación <span class="text-red-500">*</span></label>
                <input type="number" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" 
                       id="anio_publicacion" name="anio_publicacion" 
                       value="{{ old('anio_publicacion', $libro->anio_publicacion) }}" 
                       min="1000" max="{{ date('Y') }}" required>
            </div>

            <div>
                <label for="categoria" class="block text-gray-700 font-semibold mb-2">Categoría <span class="text-red-500">*</span></label>
                <input type="text" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" 
                       id="categoria" name="categoria" value="{{ old('categoria', $libro->categoria) }}" required>
            </div>

            <div>
                <label for="pdf" class="block text-gray-700 font-semibold mb-2">📄 Archivo PDF (Opcional)</label>
                @if($libro->pdf_path)
                    <div class="bg-green-50 border border-green-200 rounded p-3 mb-3">
                        <p class="text-green-700 text-sm"><strong>✓ PDF Actual:</strong> {{ basename($libro->pdf_path) }}</p>
                    </div>
                @endif
                <input type="file" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" 
                       id="pdf" name="pdf" accept=".pdf" onchange="checkFileSize(this)">
                <small class="text-gray-600 mt-1 block">Máximo 10MB. Formatos: PDF. (Dejar vacío para mantener el actual)</small>
            </div>

            <div class="flex gap-4 pt-4">
                <button type="submit" class="flex-1 bg-gradient-to-r from-yellow-500 to-yellow-600 text-white font-bold py-3 px-4 rounded-lg hover:from-yellow-600 hover:to-yellow-700 transition">
                    ✅ Actualizar
                </button>
                <a href="{{ route('libros.index') }}" class="flex-1 bg-gradient-to-r from-gray-400 to-gray-500 text-white font-bold py-3 px-4 rounded-lg hover:from-gray-500 hover:to-gray-600 transition text-center">
                    ❌ Cancelar
                </a>
            </div>
        </form>
    </div>
</div>

<script>
function checkFileSize(input) {
    const maxSize = 10 * 1024 * 1024; // 10MB
    if (input.files[0] && input.files[0].size > maxSize) {
        alert('El archivo es demasiado grande. Máximo 10MB.');
        input.value = '';
    }
}
</script>
@endsection