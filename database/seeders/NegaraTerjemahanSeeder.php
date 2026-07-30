<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use RuntimeException;
use SplFileObject;

class NegaraTerjemahanSeeder extends Seeder
{
    public function run(): void
    {
        $path = database_path('seeders/data/negara-terjemahan-draft.csv');

        if (! is_readable($path)) {
            throw new RuntimeException("CSV terjemahan negara tidak dapat dibaca: {$path}");
        }

        $csv = new SplFileObject($path);
        $csv->setFlags(SplFileObject::READ_CSV | SplFileObject::SKIP_EMPTY | SplFileObject::DROP_NEW_LINE);

        $header = $csv->fgetcsv();
        $expectedHeader = ['nama_negara', 'nama_negara_id', 'catatan'];

        if ($header !== $expectedHeader) {
            throw new RuntimeException('Format header CSV terjemahan negara tidak sesuai.');
        }

        foreach ($csv as $row) {
            if ($row === false || $row === [null]) {
                continue;
            }

            if (count($row) !== count($header)) {
                throw new RuntimeException("Format baris CSV terjemahan negara tidak sesuai pada baris {$csv->key()}.");
            }

            $country = array_combine($header, $row);

            if ($country === false || $country['nama_negara'] === '' || $country['nama_negara_id'] === '') {
                throw new RuntimeException("Data wajib CSV terjemahan negara kosong pada baris {$csv->key()}.");
            }

            DB::table('negara')
                ->where('nama_negara', $country['nama_negara'])
                ->update(['nama_negara_id' => $country['nama_negara_id']]);
        }
    }
}
