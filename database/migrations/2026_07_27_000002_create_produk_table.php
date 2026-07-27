<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('produk', function (Blueprint $table) {
            $table->integer('id', true);
            $table->string('nama_produk', 150)->unique();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('produk');
    }
};
