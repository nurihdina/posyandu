<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\JenisImunisasi;

class JenisImunisasiSeeder extends Seeder
{
    public function run(): void
    {
        $data = [

            [
                'nama_imunisasi' => 'HB0',
                'umur_min' => 0,
                'umur_max' => 1,
                'deskripsi' => 'Imunisasi hepatitis B saat lahir',
                'aktif' => true
            ],

            [
                'nama_imunisasi' => 'BCG',
                'umur_min' => 1,
                'umur_max' => 2,
                'deskripsi' => 'Mencegah tuberkulosis',
                'aktif' => true
            ],

            [
                'nama_imunisasi' => 'Polio Tetes 1 (OPV 1)',
                'umur_min' => 1,
                'umur_max' => 2,
                'deskripsi' => 'Mencegah polio',
                'aktif' => true
            ],

            [
                'nama_imunisasi' => 'DPT-HB-Hib 1',
                'umur_min' => 2,
                'umur_max' => 3,
                'deskripsi' => 'Dosis pertama',
                'aktif' => true
            ],

            [
                'nama_imunisasi' => 'Polio Tetes 2 (OPV 2)',
                'umur_min' => 2,
                'umur_max' => 3,
                'deskripsi' => 'Polio dosis kedua',
                'aktif' => true
            ],

            [
                'nama_imunisasi' => 'PCV 1',
                'umur_min' => 2,
                'umur_max' => 3,
                'deskripsi' => 'Mencegah pneumonia',
                'aktif' => true
            ],

            [
                'nama_imunisasi' => 'Rotavirus 1',
                'umur_min' => 2,
                'umur_max' => 3,
                'deskripsi' => 'Mencegah diare rotavirus',
                'aktif' => true
            ],

            [
                'nama_imunisasi' => 'DPT-HB-Hib 2',
                'umur_min' => 3,
                'umur_max' => 4,
                'deskripsi' => 'Dosis kedua',
                'aktif' => true
            ],

            [
                'nama_imunisasi' => 'Polio Tetes 3 (OPV 3)',
                'umur_min' => 3,
                'umur_max' => 4,
                'deskripsi' => 'Polio dosis ketiga',
                'aktif' => true
            ],

            [
                'nama_imunisasi' => 'PCV 2',
                'umur_min' => 3,
                'umur_max' => 4,
                'deskripsi' => 'PCV dosis kedua',
                'aktif' => true
            ],

            [
                'nama_imunisasi' => 'Rotavirus 2',
                'umur_min' => 3,
                'umur_max' => 4,
                'deskripsi' => 'Rotavirus dosis kedua',
                'aktif' => true
            ],

            [
                'nama_imunisasi' => 'DPT-HB-Hib 3',
                'umur_min' => 4,
                'umur_max' => 5,
                'deskripsi' => 'Dosis ketiga',
                'aktif' => true
            ],

            [
                'nama_imunisasi' => 'Polio Tetes 4 (OPV 4)',
                'umur_min' => 4,
                'umur_max' => 5,
                'deskripsi' => 'Polio dosis keempat',
                'aktif' => true
            ],

            [
                'nama_imunisasi' => 'IPV 1',
                'umur_min' => 4,
                'umur_max' => 5,
                'deskripsi' => 'Polio suntik pertama',
                'aktif' => true
            ],

            [
                'nama_imunisasi' => 'Rotavirus 3',
                'umur_min' => 4,
                'umur_max' => 5,
                'deskripsi' => 'Rotavirus dosis ketiga',
                'aktif' => true
            ],

            [
                'nama_imunisasi' => 'Polio Tetet 4 (OPV 4)',
                'umur_min' => 4,
                'umur_max' => 24,
                'aktif' => true
            ],

            [
                'nama_imunisasi' => 'Campak Rubela 1',
                'umur_min' => 9,
                'umur_max' => 11,
                'deskripsi' => 'MR dosis pertama',
                'aktif' => true
            ],

            [
                'nama_imunisasi' => 'IPV 2',
                'umur_min' => 9,
                'umur_max' => 11,
                'deskripsi' => 'Polio suntik kedua',
                'aktif' => true
            ],

            [
                'nama_imunisasi' => 'Japanese Encephalitis (JE)',
                'umur_min' => 10,
                'umur_max' => 12,
                'deskripsi' => 'Untuk daerah endemis',
                'aktif' => true
            ],

            [
                'nama_imunisasi' => 'PCV 3',
                'umur_min' => 12,
                'umur_max' => 15,
                'deskripsi' => 'Booster PCV',
                'aktif' => true
            ],

            [
                'nama_imunisasi' => 'DPT-HB-Hib Lanjutan',
                'umur_min' => 18,
                'umur_max' => 24,
                'deskripsi' => 'Booster DPT-HB-Hib',
                'aktif' => true
            ],

            [
                'nama_imunisasi' => 'Campak Rubela 2',
                'umur_min' => 18,
                'umur_max' => 24,
                'deskripsi' => 'MR dosis kedua',
                'aktif' => true
            ],

        ];

        foreach ($data as $item) {
            JenisImunisasi::create($item);
        }
    }
}