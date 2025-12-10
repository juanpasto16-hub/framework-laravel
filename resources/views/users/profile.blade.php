@extends('layouts.app')

@section('title', 'Mi Perfil')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-lg shadow-lg p-8">
        <h1 class="text-3xl font-bold text-gray-800 mb-6">👤 Mi Perfil</h1>

        @if ($errors->any())
            <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded">
                <ul class="list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('users.updateProfile') }}" class="space-y-6">
            @csrf
            
            <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-6">
                <p class="text-blue-700"><strong>Tipo de Usuario:</strong> <span class="inline-block px-3 py-1 bg-blue-200 rounded-full text-sm font-semibold">{{ ucfirst(Auth::user()->role) }}</span></p>
            </div>

            <div>
                <label for="name" class="block text-gray-700 font-semibold mb-2">Nombre <span class="text-red-500">*</span></label>
                <input type="text" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" 
                       id="name" name="name" value="{{ old('name', $user->name) }}" required>
            </div>

            <div>
                <label for="email" class="block text-gray-700 font-semibold mb-2">Email <span class="text-red-500">*</span></label>
                <input type="email" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" 
                       id="email" name="email" value="{{ old('email', $user->email) }}" required>
            </div>

            <hr class="my-8">

            <h2 class="text-2xl font-bold text-gray-800 mb-6">Cambiar Contraseña</h2>

            <div>
                <label for="password" class="block text-gray-700 font-semibold mb-2">Nueva Contraseña (dejar vacía para no cambiar)</label>
                <input type="password" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" 
                       id="password" name="password">
                <small class="text-gray-600 mt-1 block">Mínimo 8 caracteres</small>
            </div>

            <div>
                <label for="password_confirmation" class="block text-gray-700 font-semibold mb-2">Confirmar Contraseña</label>
                <input type="password" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" 
                       id="password_confirmation" name="password_confirmation">
            </div>

            <div class="flex gap-4 pt-4">
                <button type="submit" class="flex-1 bg-gradient-to-r from-blue-600 to-indigo-600 text-white font-bold py-3 px-4 rounded-lg hover:from-blue-700 hover:to-indigo-700 transition">
                    ✅ Guardar Cambios
                </button>
                <a href="{{ route('libros.index') }}" class="flex-1 bg-gradient-to-r from-gray-400 to-gray-500 text-white font-bold py-3 px-4 rounded-lg hover:from-gray-500 hover:to-gray-600 transition text-center">
                    ← Volver
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
