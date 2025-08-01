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
        Schema::create('users', function (Blueprint $table) { // PASTIKAN INI 'users' (jamak)
            $table->increments('id_user'); // PRIMARY KEY Anda
            $table->string('username')->unique();
            $table->string('password');
            $table->string('nama_admin');
            // Pastikan tipe data id_level di sini sesuai dengan di tabel levels
            $table->integer('id_level')->unsigned(); // Tambahkan ->unsigned() jika id_level di levels adalah UNSIGNED INT
            $table->rememberToken();
            // Foreign key definition
            $table->foreign('id_level')->references('id_level')->on('levels'); // PASTIKAN ON 'levels' (jamak)

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users'); // PASTIKAN INI 'users' (jamak)
    }
};