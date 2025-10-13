<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'tiket.co Bogor-Bandung')</title>
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <style>
        .navbar-link {
            transition: all 0.3s ease;
        }
        .navbar-link:hover {
            color: #DC2626;
            transform: translateY(-2px);
        }
        .active {
            background-color: #DC2626;
            color: white;
        }
    </style>
</head>
<body class="bg-gray-50">
    <!-- Navigation -->
    <nav class="bg-white shadow-lg sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <a href="{{ route('bus.home') }}" class="flex items-center space-x-2">
                        <span class="text-3xl">🚌</span>
                        <div>
                            <span class="text-xl font-bold text-red-600 block">tiket.co</span>
                            <span class="text-xs text-gray-600">Bogor - Bandung</span>
                        </div>
                    </a>
                </div>
                <div class="flex items-center space-x-2">
                    <a href="{{ route('bus.home') }}" 
                        class="navbar-link px-4 py-2 rounded-md {{ request()->routeIs('bus.home') ? 'active' : 'text-gray-700 hover:text-red-600' }} font-medium">
                        🏠 Home
                    </a>
                    <a href="{{ route('bus.kelas') }}" 
                        class="navbar-link px-4 py-2 rounded-md {{ request()->routeIs('bus.kelas') ? 'active' : 'text-gray-700 hover:text-red-600' }} font-medium">
                        🚌 Kelas Bus
                    </a>
                    <a href="{{ route('bus.harga') }}" 
                        class="navbar-link px-4 py-2 rounded-md {{ request()->routeIs('bus.harga') ? 'active' : 'text-gray-700 hover:text-red-600' }} font-medium">
                        💰 Harga
                    </a>
                    <a href="{{ route('bus.pesan') }}" 
                        class="navbar-link px-4 py-2 rounded-md {{ request()->routeIs('bus.pesan') ? 'active' : 'bg-red-600 text-white hover:bg-red-700' }} font-medium">
                        🎫 Pesan Tiket
                    </a>
                    <a href="{{ route('bus.daftar') }}" 
                        class="navbar-link px-4 py-2 rounded-md {{ request()->routeIs('bus.daftar') ? 'active' : 'text-gray-700 hover:text-red-600' }} font-medium">
                        📋 Daftar
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Alert Messages -->
    @if(session('success'))
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4">
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
                <strong class="font-bold">Berhasil!</strong>
                <span class="block sm:inline">{{ session('success') }}</span>
            </div>
        </div>
    @endif

    @if(session('error'))
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4">
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert">
                <strong class="font-bold">Error!</strong>
                <span class="block sm:inline">{{ session('error') }}</span>
            </div>
        </div>
    @endif

    <!-- Content -->
    <main class="py-8">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white mt-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <div class="grid md:grid-cols-3 gap-8">
                <div>
                    <h3 class="text-lg font-bold mb-4">tiket.co Bogor-Bandung</h3>
                    <p class="text-gray-300">Layanan bus antar kota dengan berbagai pilihan kelas untuk kenyamanan perjalanan Anda.</p>
                </div>
                <div>
                    <h3 class="text-lg font-bold mb-4">Kontak</h3>
                    <p class="text-gray-300">📞 Telp: (0251) 123-4567</p>
                    <p class="text-gray-300">📧 Email: info@busakap.com</p>
                    <p class="text-gray-300">📍 Terminal Baranangsiang, Bogor</p>
                </div>
                <div>
                    <h3 class="text-lg font-bold mb-4">Jam Operasional</h3>
                    <p class="text-gray-300">Keberangkatan: 05:00 - 21:00 WIB</p>
                    <p class="text-gray-300">Setiap hari (termasuk hari libur)</p>
                </div>
            </div>
            <div class="text-center mt-8 pt-8 border-t border-gray-700">
                <p>&copy; 2025 tiket.co Bogor-Bandung. All rights reserved.</p>
            </div>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>