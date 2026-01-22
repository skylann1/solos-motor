<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
  public function up(): void {
    Schema::create('transaksis', function (Blueprint $table) {
      $table->id();
      $table->unsignedBigInteger('costumer_id');
      $table->text('kerusakan')->nullable();
      $table->text('sparepart')->nullable();
      $table->integer('biaya_perbaikan')->nullable();
      $table->integer('biaya_sparepart')->nullable();
      $table->enum('status_perbaikan', ['belum selesai', 'selesai'])->default('belum selesai');
      $table->decimal('harga_final', 10, 2)->nullable();
      $table->timestamps();

      $table->foreign('costumer_id')->references('id')->on('costumers')->onDelete('cascade');
    });
  }

  public function down(): void {
    Schema::dropIfExists('transaksis');
  }
};
