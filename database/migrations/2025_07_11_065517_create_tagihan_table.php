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
        Schema::create('tagihan', function (Blueprint $table) {
            $table->bigIncrements('id_tagihan'); // Primary Key
            $table->unsignedBigInteger('id_penggunaan'); // KOREKSI: PASTIKAN INI unsignedBigInteger()
            $table->unsignedBigInteger('id_pelanggan'); // Foreign key ke tabel pelanggan
            $table->string('bulan'); // Bulan tagihan
            $table->integer('tahun'); // Tahun tagihan
            $table->integer('jumlah_meter'); // Jumlah meter yang digunakan untuk tagihan ini (dari penggunaan)
            $table->decimal('total_bayar', 10, 2); // Total yang harus dibayar
            $table->string('status')->default('Belum Lunas'); // Status tagihan (Belum Lunas, Lunas)
            $table->timestamps();

            // Definisi foreign key
            $table->foreign('id_penggunaan')->references('id_penggunaan')->on('penggunaan')->onDelete('cascade')->onUpdate('cascade');
            $table->foreign('id_pelanggan')->references('id_pelanggan')->on('pelanggan')->onDelete('cascade')->onUpdate('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tagihan');
    }
};
