<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $aliases = [
            'Czech Republic' => 'Ceko',
            'Chile' => 'Chili',
            'Kyrgyzstan' => 'Kyrgyzstan',
            'Lithuania' => 'Lithuania',
            'France' => 'Perancis',
            'Portugal' => 'Portugis',
            'Saudi Arabia' => 'Saudi Arabia',
        ];

        foreach ($aliases as $namaNegara => $namaNegaraId) {
            DB::table('negara')
                ->where('nama_negara', $namaNegara)
                ->update(['nama_negara_id' => $namaNegaraId]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $aliases = [
            'Czech Republic' => 'Republik Ceko',
            'Chile' => 'Cile',
            'Kyrgyzstan' => 'Kirgizstan',
            'Lithuania' => 'Lituania',
            'France' => 'Prancis',
            'Portugal' => 'Portugal',
            'Saudi Arabia' => 'Arab Saudi',
        ];

        foreach ($aliases as $namaNegara => $namaNegaraId) {
            DB::table('negara')
                ->where('nama_negara', $namaNegara)
                ->update(['nama_negara_id' => $namaNegaraId]);
        }
    }
};
