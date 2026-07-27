<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('scrape_logs', function (Blueprint $table) {
            $table->integer('id', true);
            $table->string('target', 50);
            $table->string('status', 20)->default('running');
            $table->integer('pid')->nullable();
            $table->string('log_file', 255)->nullable();
            $table->text('log_tail')->nullable();
            $table->dateTime('started_at');
            $table->dateTime('finished_at')->nullable();
            $table->timestamp('created_at')->useCurrent();

            $table->index('target');
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('scrape_logs');
    }
};
