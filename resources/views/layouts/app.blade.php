{{-- resources/views/layouts/app.blade.php --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Sistem Limbah') - Transparansi Limbah</title>
    
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <style>
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="bg-gray-100 min-h-screen">
    <!-- Navigation -->
    <nav class="bg-white shadow-lg">
        <div class="container mx-auto px-4">
            <div class="flex justify-between items-center py-4">
                <!-- Logo & Brand -->
                <div class="flex items-center space-x-4">
                    <a href="{{ route('public.index') }}" class="flex items-center space-x-2">
                        <span class="text-2xl">🗑️</span>
                        <span class="text-xl font-bold text-gray-800">Sistem Limbah</span>
                    </a>
                </div>

                <!-- Public Menu -->
                <div class="hidden md:flex space-x-6">
                    <a href="{{ route('public.index') }}" 
                       class="text-gray-700 hover:text-blue-600 font-medium transition">
                        Dashboard
                    </a>
                    <a href="{{ route('public.limbah-masuk') }}" 
                       class="text-gray-700 hover:text-blue-600 font-medium transition">
                        Limbah Masuk
                    </a>
                    <a href="{{ route('public.limbah-keluar') }}" 
                       class="text-gray-700 hover:text-blue-600 font-medium transition">
                        Limbah Keluar
                    </a>
                </div>

                <!-- Auth Menu -->
                <div class="flex items-center space-x-4">
                    @guest
                        <a href="{{ route('login') }}" 
                           class="text-gray-700 hover:text-blue-600 font-medium">
                            Login
                        </a>
                        @if (Route::has('register'))
                        <a href="{{ route('register') }}" 
                           class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg transition">
                            Register
                        </a>
                        @endif
                    @else
                        <div class="relative" x-data="{ open: false }">
                            <button @click="open = !open" 
                                    class="flex items-center space-x-2 text-gray-700 hover:text-blue-600">
                                <span class="font-medium">{{ Auth::user()->name }}</span>
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                </svg>
                            </button>
                            
                            <div x-show="open" 
                                 @click.away="open = false"
                                 x-cloak
                                 class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg py-2 z-50">
                                <div class="px-4 py-2 border-b border-gray-200">
                                    <p class="text-xs text-gray-600">Role</p>
                                    <p class="font-semibold text-sm">
                                        {{ Auth::user()->roles->pluck('name')->join(', ') }}
                                    </p>
                                </div>
                                
                                @can('create-berita-acara')
                                <a href="{{ route('berita-acara.index') }}" 
                                   class="block px-4 py-2 text-gray-700 hover:bg-gray-100">
                                    Berita Acara
                                </a>
                                @endcan
                                
                                <a href="{{ route('dashboard') }}" 
                                   class="block px-4 py-2 text-gray-700 hover:bg-gray-100">
                                    Dashboard
                                </a>
                                
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" 
                                            class="block w-full text-left px-4 py-2 text-red-600 hover:bg-gray-100">
                                        Logout
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endguest
                </div>
            </div>
        </div>
    </nav>

    <!-- Flash Messages -->
    @if(session('success'))
    <div class="container mx-auto px-4 mt-4">
        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded" role="alert">
            <p class="font-medium">Sukses!</p>
            <p>{{ session('success') }}</p>
        </div>
    </div>
    @endif

    @if(session('error'))
    <div class="container mx-auto px-4 mt-4">
        <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded" role="alert">
            <p class="font-medium">Error!</p>
            <p>{{ session('error') }}</p>
        </div>
    </div>
    @endif

    @if ($errors->any())
    <div class="container mx-auto px-4 mt-4">
        <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded" role="alert">
            <p class="font-medium">Ada beberapa error:</p>
            <ul class="mt-2 list-disc list-inside">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    </div>
    @endif

    <!-- Main Content -->
    <main class="py-4">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-white mt-12 border-t border-gray-200">
        <div class="container mx-auto px-4 py-6">
            <div class="flex flex-col md:flex-row justify-between items-center">
                <div class="text-gray-600 text-sm mb-4 md:mb-0">
                    &copy; {{ date('Y') }} Sistem Transparansi Limbah. All rights reserved.
                </div>
                <div class="flex space-x-6">
                    <a href="#" class="text-gray-600 hover:text-blue-600 text-sm">Tentang</a>
                    <a href="#" class="text-gray-600 hover:text-blue-600 text-sm">Kontak</a>
                    <a href="#" class="text-gray-600 hover:text-blue-600 text-sm">Bantuan</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Alpine.js for dropdowns -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    
    @stack('scripts')
</body>
</html>