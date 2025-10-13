@extends('layouts.app')

@section('title', 'Kelas Bus')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <h1 class="text-4xl font-bold mb-2 text-center">Pilihan Kelas Bus</h1>
    <p class="text-center text-gray-600 mb-8">Pilih kelas yang sesuai dengan kebutuhan dan kenyamanan Anda</p>
    
    <!-- Grid Kelas Bus -->
    <div class="grid md:grid-cols-3 gap-8 mb-8">
        @foreach($kelasBus as $kelas)
        <!-- Card Kelas -->
        <div class="bg-white rounded-lg shadow-lg overflow-hidden hover:shadow-xl transition">
            <!-- Header dengan Gambar Bus -->
            <div class="h-64 bg-gradient-to-br 
                {{ $kelas['nama'] == 'Ekonomi' ? 'from-green-400 to-green-600' : '' }}
                {{ $kelas['nama'] == 'Bisnis' ? 'from-blue-400 to-blue-600' : '' }}
                {{ $kelas['nama'] == 'Eksekutif' ? 'from-purple-400 to-purple-600' : '' }}
                flex items-center justify-center relative">
                <div class="text-center text-white">
                    <div class="text-8xl mb-2">🚌</div>
                    <p class="text-2xl font-bold">{{ $kelas['nama'] }}</p>
                </div>
                <!-- Badge Kapasitas -->
                <div class="absolute top-4 right-4 bg-white text-gray-800 px-3 py-1 rounded-full text-sm font-semibold">
                    {{ $kelas['kapasitas'] }}
                </div>
            </div>

            <!-- Detail Kelas -->
            <div class="p-6">
                <div class="mb-4">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-2xl font-bold">{{ $kelas['nama'] }}</h3>
                        <span class="text-2xl font-bold 
                            {{ $kelas['nama'] == 'Ekonomi' ? 'text-green-600' : '' }}
                            {{ $kelas['nama'] == 'Bisnis' ? 'text-blue-600' : '' }}
                            {{ $kelas['nama'] == 'Eksekutif' ? 'text-purple-600' : '' }}">
                            Rp {{ number_format($kelas['harga'], 0, ',', '.') }}
                        </span>
                    </div>
                    <p class="text-gray-600 mb-4">{{ $kelas['deskripsi'] }}</p>
                </div>

                <!-- Fasilitas -->
                <div class="mb-6">
                    <h4 class="font-bold text-lg mb-3 
                        {{ $kelas['nama'] == 'Ekonomi' ? 'text-green-600' : '' }}
                        {{ $kelas['nama'] == 'Bisnis' ? 'text-blue-600' : '' }}
                        {{ $kelas['nama'] == 'Eksekutif' ? 'text-purple-600' : '' }}">
                        Fasilitas:
                    </h4>
                    <ul class="space-y-2">
                        @foreach($kelas['fasilitas'] as $fasilitas)
                        <li class="flex items-center text-gray-700">
                            <span class="text-green-500 mr-2">✓</span>
                            <span>{{ $fasilitas }}</span>
                        </li>
                        @endforeach
                    </ul>
                </div>

                <!-- Foto Interior -->
                <div class="mb-4">
                    <h4 class="font-bold mb-2">Foto Interior:</h4>
                    <div class="grid grid-cols-2 gap-2">
                        <div class="aspect-square bg-gray-200 rounded flex items-center justify-center">
                            <span class="text-3xl">📷</span>
                        </div>
                        <div class="aspect-square bg-gray-200 rounded flex items-center justify-center">
                            <span class="text-3xl">📷</span>
                        </div>
                    </div>
                    <p class="text-xs text-gray-500 mt-1">*Gambar ilustrasi interior {{ $kelas['nama'] }}</p>
                </div>

                <!-- Button Pesan -->
                <a href="{{ route('bus.pesan') }}" 
                    class="block text-center px-6 py-3 rounded-lg font-semibold transition
                    {{ $kelas['nama'] == 'Ekonomi' ? 'bg-green-600 hover:bg-green-700' : '' }}
                    {{ $kelas['nama'] == 'Bisnis' ? 'bg-blue-600 hover:bg-blue-700' : '' }}
                    {{ $kelas['nama'] == 'Eksekutif' ? 'bg-purple-600 hover:bg-purple-700' : '' }}
                    text-white">
                    Pesan Kelas {{ $kelas['nama'] }}
                </a>
            </div>
        </div>
        @endforeach
    </div>

    <!-- Video Bus -->
    <div class="bg-white rounded-lg shadow-lg p-8 mb-8">
        <h2 class="text-3xl font-bold mb-6 text-center">Video Armada Bus Kami</h2>
        <div class="grid md:grid-cols-3 gap-6">
            <div>
                <h3 class="text-lg font-semibold mb-3 text-green-600">Bus Ekonomi</h3>
                <div class="aspect-video bg-gray-200 rounded-lg flex items-center justify-center">
                    <div class="text-center">
                        <div class="text-5xl mb-2">🎥</div>
                        <p class="text-sm text-gray-600">Video Bus Ekonomi</p>
                    </div>
                </div>
            </div>
            <div>
                <h3 class="text-lg font-semibold mb-3 text-blue-600">Bus Bisnis</h3>
                <div class="aspect-video bg-gray-200 rounded-lg flex items-center justify-center">
                    <div class="text-center">
                        <div class="text-5xl mb-2">🎥</div>
                        <p class="text-sm text-gray-600">Video Bus Bisnis</p>
                    </div>
                </div>
            </div>
            <div>
                <h3 class="text-lg font-semibold mb-3 text-purple-600">Bus Eksekutif</h3>
                <div class="aspect-video bg-gray-200 rounded-lg flex items-center justify-center">
                    <div class="text-center">
                        <div class="text-5xl mb-2">🎥</div>
                        <p class="text-sm text-gray-600">Video Bus Eksekutif</p>
                    </div>
                </div>
            </div>
        </div>
        <p class="text-sm text-gray-500 text-center mt-4">
            *Embed video dari YouTube: Interior dan eksterior setiap kelas bus
        </p>
    </div>

    <!-- Perbandingan -->
    <div class="bg-white rounded-lg shadow-lg overflow-hidden">
        <div class="bg-red-600 text-white p-4">
            <h2 class="text-2xl font-bold text-center">Perbandingan Kelas Bus</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase">Fasilitas</th>
                        <th class="px-6 py-3 text-center text-xs font-medium text-green-700 uppercase">Ekonomi</th>
                        <th class="px-6 py-3 text-center text-xs font-medium text-blue-700 uppercase">Bisnis</th>
                        <th class="px-6 py-3 text-center text-xs font-medium text-purple-700 uppercase">Eksekutif</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    <tr>
                        <td class="px-6 py-4 text-sm font-medium text-gray-900">Harga per Orang</td>
                        <td class="px-6 py-4 text-sm text-center font-bold text-green-600">Rp 100.000</td>
                        <td class="px-6 py-4 text-sm text-center font-bold text-blue-600">Rp 150.000</td>
                        <td class="px-6 py-4 text-sm text-center font-bold text-purple-600">Rp 200.000</td>
                    </tr>
                    <tr>
                        <td class="px-6 py-4 text-sm font-medium text-gray-900">AC</td>
                        <td class="px-6 py-4 text-center text-green-600">✓</td>
                        <td class="px-6 py-4 text-center text-blue-600">✓</td>
                        <td class="px-6 py-4 text-center text-purple-600">✓</td>
                    </tr>
                    <tr>
                        <td class="px-6 py-4 text-sm font-medium text-gray-900">Reclining Seat</td>
                        <td class="px-6 py-4 text-center text-green-600">✓</td>
                        <td class="px-6 py-4 text-center text-blue-600">✓</td>
                        <td class="px-6 py-4 text-center text-purple-600">✓ (Full)</td>
                    </tr>
                    <tr>
                        <td class="px-6 py-4 text-sm font-medium text-gray-900">TV & Music</td>
                        <td class="px-6 py-4 text-center text-green-600">✓</td>
                        <td class="px-6 py-4 text-center text-blue-600">✓</td>
                        <td class="px-6 py-4 text-center text-purple-600">✓</td>
                    </tr>
                    <tr>
                        <td class="px-6 py-4 text-sm font-medium text-gray-900">USB Port</td>
                        <td class="px-6 py-4 text-center text-gray-400">✗</td>
                        <td class="px-6 py-4 text-center text-blue-600">✓</td>
                        <td class="px-6 py-4 text-center text-purple-600">✓</td>
                    </tr>
                    <tr>
                        <td class="px-6 py-4 text-sm font-medium text-gray-900">Snack</td>
                        <td class="px-6 py-4 text-center text-gray-400">✗</td>
                        <td class="px-6 py-4 text-center text-blue-600">✓</td>
                        <td class="px-6 py-4 text-center text-purple-600">✓</td>
                    </tr>
                    <tr>
                        <td class="px-6 py-4 text-sm font-medium text-gray-900">Meal</td>
                        <td class="px-6 py-4 text-center text-gray-400">✗</td>
                        <td class="px-6 py-4 text-center text-gray-400">✗</td>
                        <td class="px-6 py-4 text-center text-purple-600">✓</td>
                    </tr>
                    <tr>
                        <td class="px-6 py-4 text-sm font-medium text-gray-900">Selimut & Bantal</td>
                        <td class="px-6 py-4 text-center text-gray-400">✗</td>
                        <td class="px-6 py-4 text-center text-gray-400">✗</td>
                        <td class="px-6 py-4 text-center text-purple-600">✓</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection