@extends('layouts.app')

@section('title', 'Crear Usuario')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-lg shadow-lg p-8">
        <h1 class="text-3xl font-bold text-gray-800 mb-6">➕ Crear Nuevo Usuario</h1>

        @if ($errors->any())
            <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded">
                <ul class="list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('users.store') }}" class="space-y-6">
            @csrf
            
            <div>
                <label for="name" class="block text-gray-700 font-semibold mb-2">Nombre <span class="text-red-500">*</span></label>
                <input type="text" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" 
                       id="name" name="name" value="{{ old('name') }}" required autofocus>
            </div>

            <div>
                <label for="email" class="block text-gray-700 font-semibold mb-2">Email <span class="text-red-500">*</span></label>
                <input type="email" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" 
                       id="email" name="email" value="{{ old('email') }}" required>
            </div>

            <div>
                <label for="password" class="block text-gray-700 font-semibold mb-2">Contraseña <span class="text-red-500">*</span></label>
                <input type="password" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" 
                       id="password" name="password" required>
                <small class="text-gray-600 mt-1 block">Mínimo 8 caracteres</small>
            </div>

            <div>
                <label for="password_confirmation" class="block text-gray-700 font-semibold mb-2">Confirmar Contraseña <span class="text-red-500">*</span></label>
                <input type="password" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" 
                       id="password_confirmation" name="password_confirmation" required>
            </div>

            <div>
                <label for="role" class="block text-gray-700 font-semibold mb-2">Rol <span class="text-red-500">*</span></label>
                <select class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" 
                        id="role" name="role" required>
                    <option value="lector" {{ old('role') == 'lector' ? 'selected' : '' }}>Lector</option>
                    <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>Administrador</option>
                </select>
            </div>

            <div class="flex gap-4 pt-4">
                <button type="submit" class="flex-1 bg-gradient-to-r from-green-500 to-green-600 text-white font-bold py-3 px-4 rounded-lg hover:from-green-600 hover:to-green-700 transition">
                    ✅ Crear Usuario
                </button>
                <a href="{{ route('users.index') }}" class="flex-1 bg-gradient-to-r from-gray-400 to-gray-500 text-white font-bold py-3 px-4 rounded-lg hover:from-gray-500 hover:to-gray-600 transition text-center">
                    ❌ Cancelar
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
