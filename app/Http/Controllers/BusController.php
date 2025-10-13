<?php

namespace App\Http\Controllers;

use App\Models\Pemesanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

/**
 * Controller Bus
 * 
 * Mengelola pemesanan tiket bus AKAP Bogor-Bandung
 * 
 * @author Your Name
 * @version 1.0
 * @date 2025-10-07
 */
class BusController extends Controller
{
    /**
     * Menampilkan halaman utama/home
     */
    public function index()
    {
        return view('bus.home');
    }

    /**
     * Menampilkan halaman kelas bus
     */
    public function kelasBus()
    {
        $kelasBus = [
            [
                'nama' => 'Ekonomi',
                'harga' => Pemesanan::HARGA_EKONOMI,
                'fasilitas' => ['AC', 'Reclining Seat', 'TV', 'Music'],
                'kapasitas' => '50 Kursi',
                'deskripsi' => 'Kelas ekonomi dengan fasilitas standar yang nyaman'
            ],
            [
                'nama' => 'Bisnis',
                'harga' => Pemesanan::HARGA_BISNIS,
                'fasilitas' => ['AC', 'Reclining Seat', 'TV', 'Music', 'USB Port', 'Snack'],
                'kapasitas' => '35 Kursi',
                'deskripsi' => 'Kelas bisnis dengan fasilitas lebih lengkap'
            ],
            [
                'nama' => 'Eksekutif',
                'harga' => Pemesanan::HARGA_EKSEKUTIF,
                'fasilitas' => ['AC', 'Full Reclining Seat', 'TV', 'Music', 'USB Port', 'Meal', 'Selimut', 'Bantal'],
                'kapasitas' => '25 Kursi',
                'deskripsi' => 'Kelas eksekutif dengan fasilitas premium dan kursi sangat nyaman'
            ]
        ];

        return view('bus.kelas', compact('kelasBus'));
    }

    /**
     * Menampilkan daftar harga
     */
    public function harga()
    {
        $hargaTiket = [
            ['kelas' => 'Ekonomi', 'harga' => Pemesanan::HARGA_EKONOMI],
            ['kelas' => 'Bisnis', 'harga' => Pemesanan::HARGA_BISNIS],
            ['kelas' => 'Eksekutif', 'harga' => Pemesanan::HARGA_EKSEKUTIF],
        ];

        return view('bus.harga', compact('hargaTiket'));
    }

    /**
     * Menampilkan form pemesanan tiket
     */
    public function pesanTiket()
    {
        return view('bus.pesan');
    }

    /**
     * Menyimpan data pemesanan
     */
    public function store(Request $request)
    {
        // Validasi input
        $validator = Validator::make($request->all(), [
            'nama_lengkap' => 'required|string|max:100',
            'nomor_identitas' => 'required|digits:16',
            'no_hp' => 'required|numeric|digits_between:10,15',
            'kelas_penumpang' => 'required|in:Ekonomi,Bisnis,Eksekutif',
            'tanggal_keberangkatan' => 'required|date|after_or_equal:today',
            'jumlah_penumpang' => 'required|integer|min:1|max:5',
            'jumlah_lansia' => 'required|integer|min:0|max:5',
        ], [
            'nama_lengkap.required' => 'Nama lengkap wajib diisi',
            'nomor_identitas.required' => 'Nomor identitas wajib diisi',
            'nomor_identitas.digits' => 'Nomor identitas harus 16 digit',
            'no_hp.required' => 'Nomor HP wajib diisi',
            'no_hp.numeric' => 'Nomor HP harus berupa angka',
            'kelas_penumpang.required' => 'Kelas penumpang wajib dipilih',
            'tanggal_keberangkatan.required' => 'Tanggal keberangkatan wajib diisi',
            'tanggal_keberangkatan.after_or_equal' => 'Tanggal keberangkatan tidak boleh kurang dari hari ini',
            'jumlah_penumpang.required' => 'Jumlah penumpang wajib diisi',
            'jumlah_penumpang.max' => 'Jumlah penumpang maksimal 5 orang',
            'jumlah_lansia.required' => 'Jumlah lansia wajib diisi',
            'jumlah_lansia.max' => 'Jumlah lansia maksimal 5 orang',
        ]);

        // Custom validation: jumlah lansia tidak boleh lebih dari jumlah penumpang
        $validator->after(function ($validator) use ($request) {
            if ($request->jumlah_lansia > $request->jumlah_penumpang) {
                $validator->errors()->add('jumlah_lansia', 'Jumlah lansia tidak boleh lebih dari jumlah penumpang');
            }
        });

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        // Get harga tiket berdasarkan kelas
        $hargaTiket = Pemesanan::getHargaByKelas($request->kelas_penumpang);

        // Hitung total bayar
        $hasil = Pemesanan::hitungTotalBayar(
            $request->jumlah_penumpang,
            $request->jumlah_lansia,
            $hargaTiket
        );

        // Simpan data ke database
        $pemesanan = Pemesanan::create([
            'nama_lengkap' => $request->nama_lengkap,
            'nomor_identitas' => $request->nomor_identitas,
            'no_hp' => $request->no_hp,
            'kelas_penumpang' => $request->kelas_penumpang,
            'tanggal_keberangkatan' => $request->tanggal_keberangkatan,
            'jumlah_penumpang' => $request->jumlah_penumpang,
            'jumlah_lansia' => $request->jumlah_lansia,
            'harga_tiket' => $hargaTiket,
            'total_harga' => $hasil['total_harga'],
            'potongan_harga' => $hasil['potongan_harga'],
            'total_bayar' => $hasil['total_bayar'],
        ]);

        return redirect()->route('bus.konfirmasi', $pemesanan->id)
            ->with('success', 'Pemesanan tiket berhasil!');
    }

    /**
     * Menampilkan halaman konfirmasi pemesanan
     */
    public function konfirmasi($id)
    {
        $pemesanan = Pemesanan::findOrFail($id);
        return view('bus.konfirmasi', compact('pemesanan'));
    }

    /**
     * Menampilkan daftar semua pemesanan
     */
    public function daftarPemesanan()
    {
        $daftarPemesanan = Pemesanan::orderBy('created_at', 'desc')->get();
        return view('bus.daftar', compact('daftarPemesanan'));
    }
}