<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lokasi_atase_itpc', function (Blueprint $table) {
            $table->integer('id');
            $table->string('nama', 255);
            $table->string('jenis', 20);
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->string('pejabat', 255)->nullable();
            $table->text('alamat')->nullable();
            $table->string('telepon', 50)->nullable();
            $table->string('fax', 50)->nullable();
            $table->string('email', 100)->nullable();
            $table->string('website', 255)->nullable();
            $table->text('map_popup_html')->nullable();
            $table->dateTime('scraped_at')->useCurrent();

            $table->primary('id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lokasi_atase_itpc');
    }
};
