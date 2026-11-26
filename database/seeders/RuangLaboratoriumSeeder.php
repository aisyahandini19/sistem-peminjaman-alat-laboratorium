<?php

namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\RuangLaboratorium;
class RuangLaboratoriumSeeder extends Seeder
{
    public function run(): void
    {
        RuangLaboratorium::firstOrCreate(
            ['kode_ruang' => 'LAB-KOM-01'],
            [
                'nama_ruang' => 'Laboratorium Komputer',
                'lokasi' => 'Gedung TIK',
                'keterangan' => 'Ruang praktikum komputer',
            ]
        );

        RuangLaboratorium::firstOrCreate(
            ['kode_ruang' => 'LAB-JAR-01'],
            [
                'nama_ruang' => 'Laboratorium Jaringan',
                'lokasi' => 'Gedung TIK',
                'keterangan' => 'Ruang praktikum jaringan komputer',
            ]
        );
    }
}
