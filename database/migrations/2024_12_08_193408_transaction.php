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
        Schema::table('costumers', function (Blueprint $table) {
            $table->enum('status_perbaikan', ['belum selesai', 'selesai'])->default('belum selesai');

            $table->decimal('harga_final', 15, 2)->nullable(); // tambahkan kolom harga_final
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('costumers', function (Blueprint $table) {
            // $table->dropColumn('status_perbaikan'); // menghapus kolom 'status_perbaikan' jika migration dibatalkan

            // $table->dropColumn('harga_final'); // hapus kolom jika rollback

            $table->dropColumn(['status_perbaikan', 'harga_final']);

        });
    }
};
