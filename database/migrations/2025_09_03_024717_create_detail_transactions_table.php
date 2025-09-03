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
    Schema::create('detail_transactions', function (Blueprint $table) {
        $table->increments('id');
        $table->unsignedInteger('id_transaksi');
        $table->foreign('id_transaksi')->references('id')->on('transactions');
        $table->unsignedInteger('id_sparepart');
        $table->foreign('id_sparepart')->references('id')->on('spareparts');
        $table->integer('jumlah');
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('detail_transactions');
    }
};
