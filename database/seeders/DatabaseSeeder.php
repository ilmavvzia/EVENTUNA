<?php

namespace Database\Seeders;

use App\Models\MasterFakultas;
use App\Models\MasterJenisOrmawa;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $fakultasList = [
            ['kode_fakultas' => 'FK',     'nama_fakultas' => 'Fakultas Kedokteran'],
            ['kode_fakultas' => 'FKG',    'nama_fakultas' => 'Fakultas Kedokteran Gigi'],
            ['kode_fakultas' => 'FH',     'nama_fakultas' => 'Fakultas Hukum'],
            ['kode_fakultas' => 'FEB',    'nama_fakultas' => 'Fakultas Ekonomi dan Bisnis'],
            ['kode_fakultas' => 'FF',     'nama_fakultas' => 'Fakultas Farmasi'],
            ['kode_fakultas' => 'FKH',    'nama_fakultas' => 'Fakultas Kedokteran Hewan'],
            ['kode_fakultas' => 'FISIP',  'nama_fakultas' => 'Fakultas Ilmu Sosial dan Ilmu Politik'],
            ['kode_fakultas' => 'FST',    'nama_fakultas' => 'Fakultas Sains dan Teknologi'],
            ['kode_fakultas' => 'FKM',    'nama_fakultas' => 'Fakultas Kesehatan Masyarakat'],
            ['kode_fakultas' => 'FIB',    'nama_fakultas' => 'Fakultas Ilmu Budaya'],
            ['kode_fakultas' => 'FPsi',   'nama_fakultas' => 'Fakultas Psikologi'],
            ['kode_fakultas' => 'FKP',    'nama_fakultas' => 'Fakultas Keperawatan'],
            ['kode_fakultas' => 'FPK',    'nama_fakultas' => 'Fakultas Perikanan dan Kelautan'],
            ['kode_fakultas' => 'FV',     'nama_fakultas' => 'Fakultas Vokasi'],
            ['kode_fakultas' => 'FTMM',   'nama_fakultas' => 'Fakultas Teknologi Maju dan Multidisiplin'],
            ['kode_fakultas' => 'FIKKIA', 'nama_fakultas' => 'Fakultas Ilmu Kesehatan, Kedokteran, dan Ilmu Alam'],
        ];

        foreach ($fakultasList as $fakultas) {
            MasterFakultas::firstOrCreate(
                ['kode_fakultas' => $fakultas['kode_fakultas']],
                ['nama_fakultas' => $fakultas['nama_fakultas']]
            );
        }

        $jenisOrmawaList = [
            ['nama_jenis' => 'BEM',    'deskripsi' => 'Badan Eksekutif Mahasiswa'],
            ['nama_jenis' => 'HIMA',   'deskripsi' => 'Himpunan Mahasiswa'],
            ['nama_jenis' => 'UKM',    'deskripsi' => 'Unit Kegiatan Mahasiswa'],
            ['nama_jenis' => 'BLM',    'deskripsi' => 'Badan Legislatif Mahasiswa'],
            ['nama_jenis' => 'Ormada', 'deskripsi' => 'Organisasi Mahasiswa Daerah'],
        ];

        foreach ($jenisOrmawaList as $jenis) {
            MasterJenisOrmawa::firstOrCreate(
                ['nama_jenis' => $jenis['nama_jenis']],
                ['deskripsi' => $jenis['deskripsi']]
            );
        }

        $this->call([
            UserSeeder::class,
            EventSeeder::class,
        ]);
    }
}