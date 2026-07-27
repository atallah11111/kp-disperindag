<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('hs_code_sources', function (Blueprint $table) {
            $table->integer('id', true);
            $table->string('section', 500);
            $table->integer('chapter_number');
            $table->string('chapter_title', 500);
            $table->string('pdf_url', 500);
            $table->string('local_path', 500)->nullable();
            $table->string('status', 20)->default('pending');
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hs_code_sources');
    }
};
