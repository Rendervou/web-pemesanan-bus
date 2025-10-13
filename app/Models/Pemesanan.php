<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Model Pemesanan Tiket Bus
 * 
 * Model untuk mengelola data pemesanan tiket bus AKAP
 * 
 * @author Your Name
 * @version 1.0
 * @date 2025-10-07
 * 
 * Initial State: Data pemesanan dari form
 * Final State: Data tersimpan dengan total bayar dan potongan
 */
class Pemesanan extends Model
{
    use HasFactory;

    /**
     * Nama tabel di database
     */
    protected $table = 'pemesanan';

    /**
     * Kolom yang bisa diisi secara mass assignment
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'nama_lengkap',
        'nomor_identitas',
        'no_hp',
        'kelas_penumpang',
        'tanggal_keberangkatan',
        'jumlah_penumpang',
        'jumlah_lansia',
        'harga_tiket',
        'total_harga',
        'potongan_harga',
        'total_bayar',
    ];

    /**
     * Tipe data casting untuk atribut tertentu
     *
     * @var array<string, string>
     */
    protected $casts = [
        'tanggal_keberangkatan' => 'date',
        'harga_tiket' => 'decimal:2',
        'total_harga' => 'decimal:2',
        'potongan_harga' => 'decimal:2',
        'total_bayar' => 'decimal:2',
    ];

    /**
     * Konstanta harga tiket per kelas
     */
    const HARGA_EKONOMI = 100000;
    const HARGA_BISNIS = 150000;
    const HARGA_EKSEKUTIF = 200000;

    /**
     * Konstanta diskon lansia (10%)
     */
    const DISKON_LANSIA = 0.10;

    /**
     * Get harga berdasarkan kelas
     */
    public static function getHargaByKelas($kelas): int
    {
        return match($kelas) {
            'Ekonomi' => self::HARGA_EKONOMI,
            'Bisnis' => self::HARGA_BISNIS,
            'Eksekutif' => self::HARGA_EKSEKUTIF,
            default => 0,
        };
    }

    /**
     * Hitung total bayar dengan diskon lansia
     * 
     * @param int $jumlahPenumpang Total penumpang
     * @param int $jumlahLansia Jumlah penumpang lansia
     * @param int $hargaTiket Harga per tiket
     * @return array [total_harga, potongan_harga, total_bayar]
     */
    public static function hitungTotalBayar($jumlahPenumpang, $jumlahLansia, $hargaTiket): array
    {
        // Hitung penumpang normal (bukan lansia)
        $penumpangNormal = $jumlahPenumpang - $jumlahLansia;
        
        // Total harga normal
        $totalHargaNormal = $penumpangNormal * $hargaTiket;
        
        // Total harga untuk lansia (sebelum diskon)
        $totalHargaLansia = $jumlahLansia * $hargaTiket;
        
        // Potongan untuk lansia (10%)
        $potonganLansia = $totalHargaLansia * self::DISKON_LANSIA;
        
        // Total harga setelah diskon
        $totalHargaLansiaSetelahDiskon = $totalHargaLansia - $potonganLansia;
        
        // Total bayar keseluruhan
        $totalHarga = $jumlahPenumpang * $hargaTiket;
        $totalBayar = $totalHargaNormal + $totalHargaLansiaSetelahDiskon;
        
        return [
            'total_harga' => $totalHarga,
            'potongan_harga' => $potonganLansia,
            'total_bayar' => $totalBayar,
        ];
    }

    /**
     * Accessor untuk format harga
     */
    public function getFormattedHargaTiketAttribute(): string
    {
        return 'Rp ' . number_format($this->harga_tiket, 0, ',', '.');
    }

    /**
     * Accessor untuk format total bayar
     */
    public function getFormattedTotalBayarAttribute(): string
    {
        return 'Rp ' . number_format($this->total_bayar, 0, ',', '.');
    }

    /**
     * Scope untuk filter berdasarkan kelas
     */
    public function scopeByKelas($query, $kelas)
    {
        return $query->where('kelas_penumpang', $kelas);
    }

    /**
     * Scope untuk filter berdasarkan tanggal
     */
    public function scopeByTanggal($query, $tanggal)
    {
        return $query->whereDate('tanggal_keberangkatan', $tanggal);
    }
}