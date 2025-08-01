<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('pembayaran', function (Blueprint $table) {
            $table->bigIncrements('id_pembayaran');
            $table->unsignedBigInteger('id_tagihan');
            $table->unsignedBigInteger('id_pelanggan'); // Pastikan ini ada dan tipe datanya benar
            $table->date('tanggal_bayar'); // KOREKSI: Tambahkan kolom ini
            $table->string('bulan_bayar'); // KOREKSI: Tambahkan kolom ini
            $table->integer('tahun_bayar'); // KOREKSI: Tambahkan kolom ini
            $table->decimal('jumlah_bayar', 15, 2); // KOREKSI: Tambahkan kolom ini
            $table->decimal('biaya_admin', 15, 2)->default(0); // KOREKSI: Tambahkan kolom ini
            $table->decimal('total_bayar', 15, 2); // KOREKSI: Tambahkan kolom ini
            $table->string('status')->default('Menunggu Konfirmasi'); // KOREKSI: Tambahkan kolom ini
            $table->string('bukti_pembayaran')->nullable(); // KOREKSI: Tambahkan kolom ini
            $table->string('metode_pembayaran')->nullable();
            $table->timestamps();

            // Definisi foreign key
            $table->foreign('id_tagihan')->references('id_tagihan')->on('tagihan')->onDelete('cascade');
            $table->foreign('id_pelanggan')->references('id_pelanggan')->on('pelanggan')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pembayaran');
    }
};
