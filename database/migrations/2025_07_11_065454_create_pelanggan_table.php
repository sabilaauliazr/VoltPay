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
        Schema::create('pelanggan', function (Blueprint $table) {
            $table->bigIncrements('id_pelanggan'); // PASTIKAN INI bigIncrements()
            $table->string('nomor_kwh')->unique();
            $table->string('username')->unique(); // Ini akan menjadi email login
            $table->string('password');
            $table->string('nama_pelanggan');
            $table->string('alamat');
            $table->unsignedBigInteger('id_tarif'); // Foreign key ke tabel tarif
            $table->string('status')->default('Aktif'); // Status pelanggan
            $table->rememberToken();
            $table->timestamps();

            // Definisi foreign key
            $table->foreign('id_tarif')->references('id_tarif')->on('tarif')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pelanggan');
    }
};
