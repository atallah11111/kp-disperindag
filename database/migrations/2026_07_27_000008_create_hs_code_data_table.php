<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('hs_code_data', function (Blueprint $table) {
            $table->integer('id', true);
            $table->integer('chapter_number');
            $table->integer('page_number')->nullable();
            $table->string('hs_code', 20)->nullable();
            $table->integer('hierarchy_level')->default(0);
            $table->boolean('is_heading')->default(false);
            $table->text('uraian_barang')->nullable();
            $table->text('uraian_barang_raw')->nullable();
            $table->text('description_of_goods')->nullable();
            $table->text('description_of_goods_raw')->nullable();
            $table->string('extraction_method', 20)->default('text_extract');
            $table->timestamp('created_at')->useCurrent();

            $table->index('chapter_number');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hs_code_data');
    }
};
