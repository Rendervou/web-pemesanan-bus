@extends('layouts.app')

@section('title', 'Home - tiket.co Bogor-Bandung')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <!-- Hero Section -->
    <div class="bg-gradient-to-r from-red-600 to-red-800 rounded-lg shadow-xl p-12 text-white mb-8">
        <h1 class="text-5xl font-bold mb-4">Selamat Datang di tiket.co</h1>
        <p class="text-xl mb-2">Bogor - Bandung</p>
        <p class="text-lg mb-6">Perjalanan nyaman, aman, dan terpercaya untuk menghubungkan Anda dengan keluarga</p>
        <div class="flex space-x-4">
            <a href="{{ route('bus.pesan') }}" 
                class="inline-block bg-white text-red-600 px-8 py-3 rounded-lg font-semibold hover:bg-gray-100 transition">
                🎫 Pesan Tiket Sekarang
            </a>
            <a href="{{ route('bus.kelas') }}" 
                class="inline-block bg-red-500 text-white px-8 py-3 rounded-lg font-semibold hover:bg-red-400 transition">
                🚌 Lihat Kelas Bus
            </a>
        </div>
    </div>

    <!-- Info Rute -->
    <div class="bg-blue-50 border-l-4 border-blue-500 p-6 mb-8 rounded">
        <div class="flex items-center">
            <div class="text-5xl mr-4">🗺️</div>
            <div>
                <h3 class="text-xl font-bold text-blue-800 mb-2">Rute Perjalanan</h3>
                <p class="text-blue-900"><strong>Bogor</strong> → Puncak → Cianjur → <strong>Bandung</strong></p>
                <p class="text-sm text-blue-700 mt-1">Jarak: ±120 km | Waktu tempuh: ±3-4 jam</p>
            </div>
        </div>
    </div>

    <!-- Kelas Bus Features -->
    <div class="grid md:grid-cols-3 gap-6 mb-8">
        <div class="bg-white p-6 rounded-lg shadow-md hover:shadow-lg transition">
            <div class="text-5xl mb-4 text-center">💺</div>
            <h3 class="text-xl font-bold mb-2 text-center">Ekonomi</h3>
            <p class="text-gray-600 text-center mb-4">Rp 100.000/orang</p>
            <ul class="text-sm text-gray-700 space-y-1">
                <li>✓ AC & Musik</li>
                <li>✓ TV</li>
                <li>✓ Reclining Seat</li>
            </ul>
            <a href="{{ route('bus.kelas') }}" class="block text-center mt-4 text-red-600 hover:text-red-800 font-semibold">
                Lihat Detail →
            </a>
        </div>
        
        <div class="bg-white p-6 rounded-lg shadow-md hover:shadow-lg transition border-2 border-blue-500">
            <div class="text-5xl mb-4 text-center">🪑</div>
            <div class="bg-blue-500 text-white text-xs px-2 py-1 rounded-full inline-block mb-2">POPULER</div>
            <h3 class="text-xl font-bold mb-2 text-center">Bisnis</h3>
            <p class="text-gray-600 text-center mb-4">Rp 150.000/orang</p>
            <ul class="text-sm text-gray-700 space-y-1">
                <li>✓ AC & Musik</li>
                <li>✓ TV & USB Port</li>
                <li>✓ Reclining Seat</li>
                <li>✓ Snack</li>
            </ul>
            <a href="{{ route('bus.kelas') }}" class="block text-center mt-4 text-red-600 hover:text-red-800 font-semibold">
                Lihat Detail →
            </a>
        </div>
        
        <div class="bg-white p-6 rounded-lg shadow-md hover:shadow-lg transition">
            <div class="text-5xl mb-4 text-center">👑</div>
            <h3 class="text-xl font-bold mb-2 text-center">Eksekutif</h3>
            <p class="text-gray-600 text-center mb-4">Rp 200.000/orang</p>
            <ul class="text-sm text-gray-700 space-y-1">
                <li>✓ Full Reclining Seat</li>
                <li>✓ TV & USB Port</li>
                <li>✓ Meal & Snack</li>
                <li>✓ Selimut & Bantal</li>
            </ul>
            <a href="{{ route('bus.kelas') }}" class="block text-center mt-4 text-red-600 hover:text-red-800 font-semibold">
                Lihat Detail →
            </a>
        </div>
    </div>

    <!-- Diskon Lansia -->
    <div class="bg-yellow-50 border border-yellow-400 rounded-lg p-6 mb-8">
        <div class="flex items-center">
            <div class="text-5xl mr-4">👴</div>
            <div>
                <h3 class="text-xl font-bold text-yellow-800 mb-2">Diskon Khusus Lansia 10%</h3>
                <p class="text-yellow-900">Penumpang berusia 60 tahun ke atas mendapatkan potongan harga 10% dari harga tiket normal.</p>
                <p class="text-sm text-yellow-700 mt-2">*Tunjukkan KTP/identitas saat pemesanan</p>
            </div>
        </div>
    </div>

    <!-- Keunggulan -->
    <div class="bg-white rounded-lg shadow-lg p-8 mb-8">
        <h2 class="text-3xl font-bold mb-6 text-center">Mengapa Memilih Kami?</h2>
        <div class="grid md:grid-cols-4 gap-6">
            <div class="text-center">
                <div class="text-5xl mb-3">⏰</div>
                <h4 class="font-bold mb-2">Tepat Waktu</h4>
                <p class="text-sm text-gray-600">Keberangkatan selalu on time</p>
            </div>
            <div class="text-center">
                <div class="text-5xl mb-3">🛡️</div>
                <h4 class="font-bold mb-2">Aman & Nyaman</h4>
                <p class="text-sm text-gray-600">Armada terawat & sopir berpengalaman</p>
            </div>
            <div class="text-center">
                <div class="text-5xl mb-3">💳</div>
                <h4 class="font-bold mb-2">Harga Terjangkau</h4>
                <p class="text-sm text-gray-600">Berbagai pilihan harga sesuai budget</p>
            </div>
            <div class="text-center">
                <div class="text-5xl mb-3">📱</div>
                <h4 class="font-bold mb-2">Mudah Dipesan</h4>
                <p class="text-sm text-gray-600">Pesan tiket online kapan saja</p>
            </div>
        </div>
    </div>

    <!-- Video Profil -->
    <div class="bg-white rounded-lg shadow-lg p-8">
        <h2 class="text-3xl font-bold mb-6 text-center">Video Profil Bus Kami</h2>
        <div class="grid md:grid-cols-2 gap-6">
            <div>
                <h3 class="text-xl font-semibold mb-4">Interior Bus Eksekutif</h3>
                <div class="aspect-video bg-gray-200 rounded-lg flex items-center justify-center">
                    <div class="text-center">
                        <div class="text-6xl mb-2">🎥</div>
                        <p class="text-gray-600">Video Interior Bus</p>
                        <p class="text-sm text-gray-500 mt-2">Embed video YouTube di sini</p>
                    </div>
                </div>
            </div>
            <div>
                <h3 class="text-xl font-semibold mb-4">Perjalanan Bogor-Bandung</h3>
                <div class="aspect-video bg-gray-200 rounded-lg flex items-center justify-center">
                    <div class="text-center">
                        <div class="text-6xl mb-2">🎥</div>
                        <p class="text-gray-600">Video Perjalanan</p>
                        <p class="text-sm text-gray-500 mt-2">Embed video YouTube di sini</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection