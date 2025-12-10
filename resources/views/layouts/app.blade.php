<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Sistema de Libros')</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-gray-50 to-blue-50">
    <!-- Navbar -->
    <nav class="bg-gradient-to-r from-blue-600 to-indigo-600 shadow-lg">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <a href="{{ route('libros.index') }}" class="text-white text-2xl font-bold">
                        📚 BiblioWeb
                    </a>
                </div>
                
                <div class="flex items-center space-x-4">
                    @auth
                        <div class="text-white">
                            <span class="font-semibold">{{ Auth::user()->name }}</span>
                            <span class="ml-2 text-xs bg-white text-blue-600 px-2 py-1 rounded-full font-semibold">
                                {{ ucfirst(Auth::user()->role) }}
                            </span>
                        </div>
                        
                        @if(Auth::user()->role === 'admin')
                            <a href="{{ route('users.index') }}" class="text-white hover:text-blue-100 transition font-semibold">
                                👥 Usuarios
                            </a>
                        @endif
                        
                        <a href="{{ route('users.profile') }}" class="text-white hover:text-blue-100 transition font-semibold">
                            👤 Perfil
                        </a>
                        
                        <form method="POST" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <button type="submit" class="text-white hover:text-blue-100 transition font-semibold">
                                🚪 Logout
                            </button>
                        </form>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Alerts -->
        @if($errors->any())
            <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded-lg">
                <p class="font-semibold">¡Error!</p>
                <ul class="mt-2">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if(session('success'))
            <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded-lg flex justify-between items-center">
                <span>{{ session('success') }}</span>
                <button onclick="this.parentElement.style.display='none'" class="text-green-700 font-bold">✕</button>
            </div>
        @endif

        @if(session('error'))
            <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded-lg flex justify-between items-center">
                <span>{{ session('error') }}</span>
                <button onclick="this.parentElement.style.display='none'" class="text-red-700 font-bold">✕</button>
            </div>
        @endif

        <!-- Content -->
        @yield('content')
    </div>
</body>
</html>