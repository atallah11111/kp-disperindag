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
        Schema::table('negara', function (Blueprint $table) {
            $table->string('nama_negara_id')->nullable()->after('nama_negara');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('negara', function (Blueprint $table) {
            $table->dropColumn('nama_negara_id');
        });
    }
};
