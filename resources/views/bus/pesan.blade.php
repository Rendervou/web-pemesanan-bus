@extends('layouts.app')

@section('title', 'Pesan Tiket')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
    <h1 class="text-4xl font-bold mb-2 text-center">Form Pemesanan Tiket</h1>
    <p class="text-center text-gray-600 mb-8">Isi data dengan lengkap dan benar</p>
    
    <div class="bg-white rounded-lg shadow-lg p-8">
        @if ($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
                <strong class="font-bold">Terdapat kesalahan:</strong>
                <ul class="list-disc list-inside mt-2">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('bus.store') }}" method="POST" id="formPemesanan">
            @csrf
            
            <!-- Nama Lengkap -->
            <div class="mb-6">
                <label class="block text-gray-700 font-bold mb-2">
                    Nama Lengkap <span class="text-red-500">*</span>
                </label>
                <input type="text" name="nama_lengkap" value="{{ old('nama_lengkap') }}" 
                    class="w-full px-4 py-3 border rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500" 
                    placeholder="Masukkan nama lengkap sesuai KTP"
                    required>
            </div>

            <!-- Nomor Identitas -->
            <div class="mb-6">
                <label class="block text-gray-700 font-bold mb-2">
                    Nomor Identitas (KTP) <span class="text-red-500">*</span>
                </label>
                <input type="text" name="nomor_identitas" value="{{ old('nomor_identitas') }}" 
                    maxlength="16" pattern="[0-9]{16}"
                    class="w-full px-4 py-3 border rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500" 
                    placeholder="16 digit nomor KTP"
                    required>
                <p class="text-sm text-gray-500 mt-1">Contoh: 3113031410200001 (16 digit angka)</p>
            </div>

            <!-- No. HP -->
            <div class="mb-6">
                <label class="block text-gray-700 font-bold mb-2">
                    Nomor HP <span class="text-red-500">*</span>
                </label>
                <input type="number" name="no_hp" value="{{ old('no_hp') }}" 
                    class="w-full px-4 py-3 border rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500" 
                    placeholder="08123456789"
                    required>
                <p class="text-sm text-gray-500 mt-1">Nomor HP aktif untuk konfirmasi</p>
            </div>

            <!-- Kelas Penumpang -->
            <div class="mb-6">
                <label class="block text-gray-700 font-bold mb-2">
                    Kelas Penumpang <span class="text-red-500">*</span>
                </label>
                <select name="kelas_penumpang" id="kelasPenumpang"
                    class="w-full px-4 py-3 border rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500" 
                    required>
                    <option value="">-- Pilih Kelas Bus --</option>
                    <option value="Ekonomi" data-harga="100000" {{ old('kelas_penumpang') == 'Ekonomi' ? 'selected' : '' }}>
                        Ekonomi - Rp 100.000
                    </option>
                    <option value="Bisnis" data-harga="150000" {{ old('kelas_penumpang') == 'Bisnis' ? 'selected' : '' }}>
                        Bisnis - Rp 150.000
                    </option>
                    <option value="Eksekutif" data-harga="200000" {{ old('kelas_penumpang') == 'Eksekutif' ? 'selected' : '' }}>
                        Eksekutif - Rp 200.000
                    </option>
                </select>
            </div>

            <!-- Tanggal Keberangkatan -->
            <div class="mb-6">
                <label class="block text-gray-700 font-bold mb-2">
                    Tanggal Keberangkatan <span class="text-red-500">*</span>
                </label>
                <input type="date" name="tanggal_keberangkatan" value="{{ old('tanggal_keberangkatan') }}" 
                    min="{{ date('Y-m-d') }}"
                    class="w-full px-4 py-3 border rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500" 
                    required>
                <p class="text-sm text-gray-500 mt-1">Format: dd/mm/yyyy (minimal H+1)</p>
            </div>

            <!-- Jumlah Penumpang -->
            <div class="mb-6">
                <label class="block text-gray-700 font-bold mb-2">
                    Jumlah Penumpang Total <span class="text-red-500">*</span>
                </label>
                <select name="jumlah_penumpang" id="jumlahPenumpang"
                    class="w-full px-4 py-3 border rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500" 
                    required>
                    <option value="">-- Pilih Jumlah --</option>
                    @for($i = 1; $i <= 5; $i++)
                        <option value="{{ $i }}" {{ old('jumlah_penumpang') == $i ? 'selected' : '' }}>
                            {{ $i }} Orang
                        </option>
                    @endfor
                </select>
                <p class="text-sm text-gray-500 mt-1">Maksimal 5 penumpang per pemesanan</p>
            </div>

            <!-- Jumlah Lansia -->
            <div class="mb-6">
                <label class="block text-gray-700 font-bold mb-2">
                    Jumlah Penumpang Lansia (≥60 tahun) <span class="text-red-500">*</span>
                </label>
                <select name="jumlah_lansia" id="jumlahLansia"
                    class="w-full px-4 py-3 border rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500" 
                    required>
                    <option value="0" {{ old('jumlah_lansia') == 0 ? 'selected' : '' }}>0 Orang</option>
                    @for($i = 1; $i <= 5; $i++)
                        <option value="{{ $i }}" {{ old('jumlah_lansia') == $i ? 'selected' : '' }}>
                            {{ $i }} Orang
                        </option>
                    @endfor
                </select>
                <p class="text-sm text-gray-500 mt-1">Lansia mendapat diskon 10% (usia ≥60 tahun)</p>
            </div>

            <!-- Harga Tiket -->
            <div class="mb-6">
                <label class="block text-gray-700 font-bold mb-2">
                    Harga Tiket per Orang
                </label>
                <input type="text" id="hargaTiket" 
                    class="w-full px-4 py-3 border rounded-lg bg-gray-100 font-bold text-lg" 
                    readonly>
            </div>

            <!-- Total Bayar (Display Only) -->
            <div class="mb-6">
                <label class="block text-gray-700 font-bold mb-2">
                    Total Bayar
                </label>
                <div id="detailHarga" class="bg-gray-50 border rounded-lg p-4 hidden">
                    <div class="space-y-2 text-sm">
                        <div class="flex justify-between">
                            <span>Penumpang Normal:</span>
                            <span id="normalCount" class="font-semibold">0 orang</span>
                        </div>
                        <div class="flex justify-between">
                            <span>Harga Normal:</span>
                            <span id="normalPrice" class="font-semibold">Rp 0</span>
                        </div>
                        <div class="flex justify-between">
                            <span>Penumpang Lansia:</span>
                            <span id="lansiaCount" class="font-semibold">0 orang</span>
                        </div>
                        <div class="flex justify-between">
                            <span>Harga Lansia:</span>
                            <span id="lansiaPrice" class="font-semibold">Rp 0</span>
                        </div>
                        <div class="flex justify-between text-yellow-700 bg-yellow-50 p-2 rounded">
                            <span>Potongan Harga:</span>
                            <span id="potongan" class="font-semibold">(Rp 0)</span>
                        </div>
                        <div class="flex justify-between text-lg font-bold border-t-2 pt-2 text-red-600">
                            <span>Total Bayar:</span>
                            <span id="totalBayar">Rp 0</span>
                        </div>
                    </div>
                </div>
                <input type="text" id="totalBayarDisplay" 
                    class="w-full px-4 py-3 border rounded-lg bg-gray-100 text-xl font-bold text-red-600 mt-2" 
                    readonly>
            </div>

            <!-- Info -->
            <div class="bg-blue-50 border-l-4 border-blue-500 p-4 mb-6">
                <h4 class="font-bold text-blue-800 mb-2">📌 Informasi Penting:</h4>
                <ul class="text-sm text-blue-900 space-y-1">
                    <li>• Harga sudah termasuk bagasi 20kg per penumpang</li>
                    <li>• Penumpang lansia (≥60 tahun) mendapat diskon 10%</li>
                    <li>• Harap tiba di terminal minimal 30 menit sebelum keberangkatan</li>
                    <li>• Bawa KTP/identitas asli saat keberangkatan</li>
                </ul>
            </div>

            <!-- Buttons -->
            <div class="flex space-x-4">
                <button type="button" onclick="hitungTotal()" 
                    class="flex-1 bg-green-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-green-700 transition">
                    💰 Hitung Total Bayar
                </button>
                <button type="submit" 
                    class="flex-1 bg-red-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-red-700 transition">
                    🎫 Pesan Tiket
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Update harga tiket saat kelas dipilih
    document.getElementById('kelasPenumpang').addEventListener('change', function() {
        const selectedOption = this.options[this.selectedIndex];
        const harga = selectedOption.getAttribute('data-harga');
        
        if (harga) {
            document.getElementById('hargaTiket').value = 'Rp ' + parseInt(harga).toLocaleString('id-ID');
        } else {
            document.getElementById('hargaTiket').value = '';
        }
        document.getElementById('totalBayarDisplay').value = '';
        document.getElementById('detailHarga').classList.add('hidden');
    });

    // Fungsi hitung total bayar
    function hitungTotal() {
        const kelas = document.getElementById('kelasPenumpang');
        const selectedOption = kelas.options[kelas.selectedIndex];
        const hargaTiket = parseInt(selectedOption.getAttribute('data-harga'));
        const jumlahPenumpang = parseInt(document.getElementById('jumlahPenumpang').value);
        const jumlahLansia = parseInt(document.getElementById('jumlahLansia').value);

        if (!hargaTiket || !jumlahPenumpang) {
            alert('Mohon pilih kelas penumpang dan jumlah penumpang');
            return;
        }

        if (jumlahLansia > jumlahPenumpang) {
            alert('Jumlah lansia tidak boleh lebih dari jumlah penumpang total');
            return;
        }

        // Hitung penumpang normal
        const penumpangNormal = jumlahPenumpang - jumlahLansia;
        
        // Hitung harga normal
        const totalNormal = penumpangNormal * hargaTiket;
        
        // Hitung harga lansia (dengan diskon 10%)
        const hargaLansia = hargaTiket * 0.9; // diskon 10%
        const totalLansia = jumlahLansia * hargaLansia;
        
        // Potongan harga
        const potongan = jumlahLansia * hargaTiket * 0.1;
        
        // Total bayar
        const totalBayar = totalNormal + totalLansia;

        // Update display
        document.getElementById('normalCount').textContent = penumpangNormal + ' orang';
        document.getElementById('normalPrice').textContent = 'Rp ' + totalNormal.toLocaleString('id-ID');
        document.getElementById('lansiaCount').textContent = jumlahLansia + ' orang';
        document.getElementById('lansiaPrice').textContent = 'Rp ' + Math.round(totalLansia).toLocaleString('id-ID');
        document.getElementById('potongan').textContent = '(Rp ' + Math.round(potongan).toLocaleString('id-ID') + ')';
        document.getElementById('totalBayar').textContent = 'Rp ' + Math.round(totalBayar).toLocaleString('id-ID');
        document.getElementById('totalBayarDisplay').value = 'Rp ' + Math.round(totalBayar).toLocaleString('id-ID');
        
        // Show detail
        document.getElementById('detailHarga').classList.remove('hidden');
    }

    // Auto hitung saat input berubah
    ['kelasPenumpang', 'jumlahPenumpang', 'jumlahLansia'].forEach(id => {
        document.getElementById(id).addEventListener('change', function() {
            if (document.getElementById('hargaTiket').value) {
                hitungTotal();
            }
        });
    });

    // Konfirmasi sebelum submit
    document.getElementById('formPemesanan').addEventListener('submit', function(e) {
        if (!document.getElementById('totalBayarDisplay').value) {
            e.preventDefault();
            alert('Silakan hitung total bayar terlebih dahulu');
            return false;
        }
        
        if (!confirm('Apakah data yang diisi sudah benar?')) {
            e.preventDefault();
            return false;
        }
    });
</script>
@endpush