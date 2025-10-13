@extends('layouts.app')

@section('title', 'Daftar Harga')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <h1 class="text-4xl font-bold mb-2 text-center">Daftar Harga Tiket Bus</h1>
    <p class="text-center text-gray-600 mb-8">Rute Bogor - Bandung</p>
    
    <!-- Tabel Harga -->
    <div class="bg-white rounded-lg shadow-lg overflow-hidden mb-8">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-red-600">
                <tr>
                    <th class="px-6 py-4 text-left text-xs font-medium text-white uppercase">No</th>
                    <th class="px-6 py-4 text-left text-xs font-medium text-white uppercase">Kelas Bus</th>
                    <th class="px-6 py-4 text-left text-xs font-medium text-white uppercase">Harga per Orang</th>
                    <th class="px-6 py-4 text-left text-xs font-medium text-white uppercase">Fasilitas Utama</th>
                    <th class="px-6 py-4 text-left text-xs font-medium text-white uppercase">Aksi</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @foreach($hargaTiket as $index => $tiket)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                        {{ $index + 1 }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm">
                        <span class="px-3 py-1 rounded-full text-xs font-semibold
                            {{ $tiket['kelas'] == 'Ekonomi' ? 'bg-green-100 text-green-800' : '' }}
                            {{ $tiket['kelas'] == 'Bisnis' ? 'bg-blue-100 text-blue-800' : '' }}
                            {{ $tiket['kelas'] == 'Eksekutif' ? 'bg-purple-100 text-purple-800' : '' }}">
                            {{ $tiket['kelas'] }}
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-bold
                        {{ $tiket['kelas'] == 'Ekonomi' ? 'text-green-600' : '' }}
                        {{ $tiket['kelas'] == 'Bisnis' ? 'text-blue-600' : '' }}
                        {{ $tiket['kelas'] == 'Eksekutif' ? 'text-purple-600' : '' }}">
                        Rp {{ number_format($tiket['harga'], 0, ',', '.') }}
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-900">
                        @if($tiket['kelas'] == 'Ekonomi')
                            AC, TV, Reclining Seat
                        @elseif($tiket['kelas'] == 'Bisnis')
                            AC, TV, USB Port, Snack
                        @else
                            Full Reclining, Meal, Selimut
                        @endif
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm">
                        <a href="{{ route('bus.pesan') }}" class="text-red-600 hover:text-red-900 font-semibold">
                            Pesan →
                        </a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Info Harga -->
    <div class="grid md:grid-cols-2 gap-6 mb-8">
        <!-- Diskon Lansia -->
        <div class="bg-yellow-50 border-l-4 border-yellow-500 p-6 rounded">
            <div class="flex items-start">
                <div class="text-4xl mr-4">👴</div>
                <div>
                    <h3 class="text-xl font-bold text-yellow-800 mb-2">Diskon Lansia 10%</h3>
                    <p class="text-yellow-900 mb-2">Penumpang berusia <strong>60 tahun ke atas</strong> mendapatkan potongan harga <strong>10%</strong> dari harga tiket.</p>
                    <div class="bg-yellow-100 p-3 rounded mt-3">
                        <p class="text-sm font-semibold text-yellow-800">Contoh Perhitungan:</p>
                        <ul class="text-sm text-yellow-900 mt-2 space-y-1">
                            <li>• Kelas Ekonomi: Rp 100.000 → <strong>Rp 90.000</strong></li>
                            <li>• Kelas Bisnis: Rp 150.000 → <strong>Rp 135.000</strong></li>
                            <li>• Kelas Eksekutif: Rp 200.000 → <strong>Rp 180.000</strong></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <!-- Ketentuan Pemesanan -->
        <div class="bg-blue-50 border-l-4 border-blue-500 p-6 rounded">
            <div class="flex items-start">
                <div class="text-4xl mr-4">📋</div>
                <div>
                    <h3 class="text-xl font-bold text-blue-800 mb-2">Ketentuan Pemesanan</h3>
                    <ul class="text-blue-900 space-y-2">
                        <li class="flex items-start">
                            <span class="mr-2">✓</span>
                            <span>Maksimal pemesanan <strong>5 penumpang</strong> per transaksi</span>
                        </li>
                        <li class="flex items-start">
                            <span class="mr-2">✓</span>
                            <span>Nomor identitas (KTP) <strong>16 digit</strong></span>
                        </li>
                        <li class="flex items-start">
                            <span class="mr-2">✓</span>
                            <span>Harga sudah termasuk <strong>bagasi 20kg</strong></span>
                        </li>
                        <li class="flex items-start">
                            <span class="mr-2">✓</span>
                            <span>Pemesanan minimal <strong>H-1</strong> keberangkatan</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <!-- Simulasi Harga -->
    <div class="bg-white rounded-lg shadow-lg p-8 mb-8">
        <h2 class="text-2xl font-bold mb-6 text-center">Simulasi Harga</h2>
        <div class="grid md:grid-cols-3 gap-6">
            <!-- Ekonomi -->
            <div class="border-2 border-green-200 rounded-lg p-6">
                <h3 class="text-xl font-bold text-green-600 mb-4 text-center">Ekonomi</h3>
                <div class="space-y-3">
                    <div class="bg-green-50 p-3 rounded">
                        <p class="text-sm font-semibold text-green-800">3 Penumpang Normal</p>
                        <p class="text-green-900">3 × Rp 100.000 = <strong>Rp 300.000</strong></p>
                    </div>
                    <div class="bg-yellow-50 p-3 rounded">
                        <p class="text-sm font-semibold text-yellow-800">1 Penumpang Lansia</p>
                        <p class="text-yellow-900">1 × Rp 90.000 = <strong>Rp 90.000</strong></p>
                    </div>
                    <div class="bg-green-100 p-3 rounded border-2 border-green-500">
                        <p class="text-sm font-semibold text-green-800">Total Bayar</p>
                        <p class="text-2xl font-bold text-green-600">Rp 390.000</p>
                    </div>
                </div>
            </div>

            <!-- Bisnis -->
            <div class="border-2 border-blue-200 rounded-lg p-6">
                <h3 class="text-xl font-bold text-blue-600 mb-4 text-center">Bisnis</h3>
                <div class="space-y-3">
                    <div class="bg-blue-50 p-3 rounded">
                        <p class="text-sm font-semibold text-blue-800">4 Penumpang Normal</p>
                        <p class="text-blue-900">4 × Rp 150.000 = <strong>Rp 600.000</strong></p>
                    </div>
                    <div class="bg-yellow-50 p-3 rounded">
                        <p class="text-sm font-semibold text-yellow-800">1 Penumpang Lansia</p>
                        <p class="text-yellow-900">1 × Rp 135.000 = <strong>Rp 135.000</strong></p>
                    </div>
                    <div class="bg-blue-100 p-3 rounded border-2 border-blue-500">
                        <p class="text-sm font-semibold text-blue-800">Total Bayar</p>
                        <p class="text-2xl font-bold text-blue-600">Rp 735.000</p>
                    </div>
                </div>
            </div>

            <!-- Eksekutif -->
            <div class="border-2 border-purple-200 rounded-lg p-6">
                <h3 class="text-xl font-bold text-purple-600 mb-4 text-center">Eksekutif</h3>
                <div class="space-y-3">
                    <div class="bg-purple-50 p-3 rounded">
                        <p class="text-sm font-semibold text-purple-800">3 Penumpang Normal</p>
                        <p class="text-purple-900">3 × Rp 200.000 = <strong>Rp 600.000</strong></p>
                    </div>
                    <div class="bg-yellow-50 p-3 rounded">
                        <p class="text-sm font-semibold text-yellow-800">2 Penumpang Lansia</p>
                        <p class="text-yellow-900">2 × Rp 180.000 = <strong>Rp 360.000</strong></p>
                    </div>
                    <div class="bg-purple-100 p-3 rounded border-2 border-purple-500">
                        <p class="text-sm font-semibold text-purple-800">Total Bayar</p>
                        <p class="text-2xl font-bold text-purple-600">Rp 960.000</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- CTA -->
    <div class="bg-gradient-to-r from-red-600 to-red-800 rounded-lg p-8 text-white text-center">
        <h2 class="text-3xl font-bold mb-4">Siap Memesan Tiket?</h2>
        <p class="text-xl mb-6">Dapatkan harga terbaik dengan pemesanan online sekarang!</p>
        <a href="{{ route('bus.pesan') }}" 
            class="inline-block bg-white text-red-600 px-8 py-3 rounded-lg font-semibold hover:bg-gray-100 transition">
            🎫 Pesan Tiket Sekarang
        </a>
    </div>
</div>
@endsection