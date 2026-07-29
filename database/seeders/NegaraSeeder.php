<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use RuntimeException;
use SplFileObject;

class NegaraSeeder extends Seeder
{
    public function run(): void
    {
        $path = database_path('seeders/data/country-coord.csv');

        if (! is_readable($path)) {
            throw new RuntimeException("CSV negara tidak dapat dibaca: {$path}");
        }

        $csv = new SplFileObject($path);
        $csv->setFlags(SplFileObject::READ_CSV | SplFileObject::SKIP_EMPTY | SplFileObject::DROP_NEW_LINE);

        $header = $csv->fgetcsv();
        $expectedHeader = [
            'Country',
            'Alpha-2 code',
            'Alpha-3 code',
            'Numeric code',
            'Latitude (average)',
            'Longitude (average)',
        ];

        if ($header !== $expectedHeader) {
            throw new RuntimeException('Format header CSV negara tidak sesuai.');
        }

        $now = now();
        $countries = [];
        $isFirstRow = true;

        foreach ($csv as $row) {
            if ($row === false || $row === [null]) {
                continue;
            }

            if ($isFirstRow) {
                $isFirstRow = false;

                continue;
            }

            if (count($row) !== count($header)) {
                throw new RuntimeException("Format baris CSV negara tidak sesuai pada baris {$csv->key()}. ");
            }

            $country = array_combine($header, $row);

            if ($country === false || $country['Country'] === '' || $country['Alpha-2 code'] === '' || $country['Alpha-3 code'] === '') {
                throw new RuntimeException("Data wajib CSV negara kosong pada baris {$csv->key()}. ");
            }

            $countries[] = [
                'nama_negara' => $country['Country'],
                'kode_alpha2' => $country['Alpha-2 code'],
                'kode_alpha3' => $country['Alpha-3 code'],
                'lat' => $country['Latitude (average)'] !== '' ? $country['Latitude (average)'] : null,
                'lng' => $country['Longitude (average)'] !== '' ? $country['Longitude (average)'] : null,
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }

        DB::table('negara')->upsert(
            $countries,
            ['nama_negara'],
            ['kode_alpha2', 'kode_alpha3', 'lat', 'lng', 'updated_at'],
        );
    }
}
