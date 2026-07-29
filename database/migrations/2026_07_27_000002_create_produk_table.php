<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('produk', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('negara_id')->nullable();
            $table->string('nama_produk')->unique();
            $table->string('gambar')->nullable();
            $table->timestamps();

            $table->foreign('negara_id')->references('id')->on('negara')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('produk');
    }
};
