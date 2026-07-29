<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('regulasi_syarat_mutu', function (Blueprint $table) {
            $table->integer('id', true);
            $table->unsignedBigInteger('produk_id');
            $table->unsignedBigInteger('negara_id');
            $table->string('slug', 255)->unique();
            $table->string('link_detail', 500)->nullable();
            $table->string('source_url', 500)->nullable();
            $table->text('ringkasan')->nullable();
            $table->longText('executive_summary')->nullable();
            $table->longText('isi_regulasi_text')->nullable();
            $table->longText('isi_regulasi_html')->nullable();
            $table->integer('jumlah_negara_tujuan')->nullable();
            $table->string('tanggal_terbit', 100)->nullable();
            $table->dateTime('scraped_at')->useCurrent();

            $table->foreign('produk_id')->references('id')->on('produk');
            $table->foreign('negara_id')->references('id')->on('negara');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('regulasi_syarat_mutu');
    }
};
