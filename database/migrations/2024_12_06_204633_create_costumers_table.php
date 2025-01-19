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
        Schema::create('costumers', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('nip');
            $table->text('alamat');
            $table->string('telepon');
            $table->string('email');
            $table->timestamps();
            $table->enum('status_perbaikan', ['belum selesai', 'selesai'])->default('belum selesai');
            $table->decimal('harga_final', 10, 2)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Schema::dropIfExists('costumers');

        Schema::table('costumers', function (Blueprint $table) {
            $table->dropColumn(['status_perbaikan', 'harga_final']);
        });

    }
};
