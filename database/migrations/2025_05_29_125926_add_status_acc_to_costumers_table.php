<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::table('costumers', function (Blueprint $table) {
            $table->string('status_acc')->default('menunggu');
        });
    }

    public function down()
    {
        Schema::table('costumers', function (Blueprint $table) {
            $table->dropColumn('status_acc');
        });
    }
};
