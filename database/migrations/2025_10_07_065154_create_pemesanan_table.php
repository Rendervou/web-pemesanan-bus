<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Migration untuk tabel pemesanan tiket bus
 * Menyimpan data pemesanan tiket bus AKAP Bogor-Bandung
 * 
 * @author Your Name
 * @version 1.0
 * @date 2025-10-07
 */
return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('pemesanan', function (Blueprint $table) {
            $table->id();
            $table->string('nama_lengkap', 100);
            $table->string('nomor_identitas', 16);
            $table->string('no_hp', 15);
            $table->enum('kelas_penumpang', ['Ekonomi', 'Bisnis', 'Eksekutif']);
            $table->date('tanggal_keberangkatan');
            $table->integer('jumlah_penumpang');
            $table->integer('jumlah_lansia')->default(0);
            $table->decimal('harga_tiket', 10, 2);
            $table->decimal('total_harga', 10, 2);
            $table->decimal('potongan_harga', 10, 2)->default(0);
            $table->decimal('total_bayar', 10, 2);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pemesanan');
    }
};