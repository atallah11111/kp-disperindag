<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bps_indikator', function (Blueprint $table) {
            $table->integer('id', true);
            $table->string('indikator', 20);
            $table->string('kategori', 20);
            $table->smallInteger('tahun');
            $table->tinyInteger('bulan');
            $table->decimal('nilai', 18, 2);
            $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();

            $table->unique(['indikator', 'kategori', 'tahun', 'bulan']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bps_indikator');
    }
};
