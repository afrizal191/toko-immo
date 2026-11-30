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
    Schema::create('pesanans', function (Blueprint $table) {
    $table->id();
    $table->foreignId('pelanggan_id')->constrained()->cascadeOnDelete();
    $table->foreignId('user_id')->constrained();
    $table->date('tanggal');
    $table->enum('status', ['pending', 'dibayar', 'selesai', 'batal'])->default('pending');
    $table->unsignedBigInteger('total')->default(0);
    $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pesanans');
    }
};
