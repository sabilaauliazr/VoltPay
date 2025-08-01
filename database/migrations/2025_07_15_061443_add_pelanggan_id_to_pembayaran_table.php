<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pembayaran', function (Blueprint $table) {
         if (!Schema::hasColumn('pembayaran', 'id_pelanggan')) {
        $table->unsignedBigInteger('id_pelanggan')->after('id_tagihan'); // Sesuaikan posisi
        $table->foreign('id_pelanggan')->references('id_pelanggan')->on('pelanggan')->onDelete('cascade');
    }});
    }
    public function down(): void
    {
        Schema::table('pembayaran', function (Blueprint $table) {
            if (Schema::hasColumn('pembayaran', 'id_pelanggan')) {
                $table->dropForeign(['id_pelanggan']);
                $table->dropColumn('id_pelanggan');
            }
        });
    }
};