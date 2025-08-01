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
        Schema::table('penggunaan', function (Blueprint $table) {
            // KOREKSI: Tambahkan pemeriksaan jika kolom 'id_pelanggan' sudah ada
            if (!Schema::hasColumn('penggunaan', 'id_pelanggan')) {
                $table->unsignedBigInteger('id_pelanggan')->after('id_penggunaan');
                $table->foreign('id_pelanggan')->references('id_pelanggan')->on('pelanggan')->onDelete('cascade');
            }
        });

        Schema::table('tagihan', function (Blueprint $table) {
            // Tambahkan kolom id_pelanggan ke tabel 'tagihan' (jika belum ada)
            // Pastikan ini tidak duplikat jika sudah ada di migrasi lain
            if (!Schema::hasColumn('tagihan', 'id_pelanggan')) {
                $table->unsignedBigInteger('id_pelanggan')->after('id_tagihan');
                $table->foreign('id_pelanggan')->references('id_pelanggan')->on('pelanggan')->onDelete('cascade');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('penggunaan', function (Blueprint $table) {
            // Hapus foreign key dan kolom saat rollback
            if (Schema::hasColumn('penggunaan', 'id_pelanggan')) { // KOREKSI: Tambahkan pemeriksaan saat drop
                $table->dropForeign(['id_pelanggan']);
                $table->dropColumn('id_pelanggan');
            }
        });

        Schema::table('tagihan', function (Blueprint $table) {
            // Hapus foreign key dan kolom saat rollback (jika ada)
            if (Schema::hasColumn('tagihan', 'id_pelanggan')) {
                $table->dropForeign(['id_pelanggan']);
                $table->dropColumn('id_pelanggan');
            }
        });
    }
};
