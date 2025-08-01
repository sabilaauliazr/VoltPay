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
        Schema::create('penggunaan', function (Blueprint $table) {
            $table->bigIncrements('id_penggunaan'); // Primary Key
            $table->unsignedBigInteger('id_pelanggan'); // KOREKSI: PASTIKAN INI unsignedBigInteger()
            $table->string('bulan');
            $table->integer('tahun');
            $table->integer('meter_awal');
            $table->integer('meter_akhir');
            $table->integer('jumlah_meter'); // Tambahkan kolom ini jika belum ada
            $table->timestamps();

            // Definisi foreign key
            $table->foreign('id_pelanggan')->references('id_pelanggan')->on('pelanggan')->onDelete('cascade')->onUpdate('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('penggunaan');
    }
};
