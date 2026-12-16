<?php

namespace Database\Seeders;

use App\Models\JadwalKereta;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['username' => 'admin'],
            [
                'name' => 'Administrator',
                'email' => 'admin@example.test',
                'password' => 'password',
            ]
        );

        $jadwals = [
            [
                'nama_kereta' => 'Argo Bromo Anggrek',
                'gambar' => 'gambar-kereta/fajar-utama.jpg',
                'stasiun_awal' => 'Gambir',
                'stasiun_tujuan' => 'Surabaya Pasar Turi',
                'waktu_keberangkatan' => '08:00',
                'waktu_kedatangan' => '16:30',
            ],
            [
                'nama_kereta' => 'Taksaka',
                'gambar' => 'gambar-kereta/taksaka.jpg',
                'stasiun_awal' => 'Gambir',
                'stasiun_tujuan' => 'Yogyakarta Tugu',
                'waktu_keberangkatan' => '09:00',
                'waktu_kedatangan' => '16:15',
            ],
            [
                'nama_kereta' => 'Lodaya',
                'gambar' => 'gambar-kereta/lodaya.jpg',
                'stasiun_awal' => 'Bandung',
                'stasiun_tujuan' => 'Solo Balapan',
                'waktu_keberangkatan' => '07:20',
                'waktu_kedatangan' => '15:15',
            ],
            [
                'nama_kereta' => 'Gajayana',
                'gambar' => 'gambar-kereta/gajayana.jpg',
                'stasiun_awal' => 'Malang',
                'stasiun_tujuan' => 'Gambir',
                'waktu_keberangkatan' => '14:30',
                'waktu_kedatangan' => '04:15',
            ],
            [
                'nama_kereta' => 'Turangga',
                'gambar' => 'gambar-kereta/fajar-utama.jpg',
                'stasiun_awal' => 'Bandung',
                'stasiun_tujuan' => 'Surabaya Gubeng',
                'waktu_keberangkatan' => '18:10',
                'waktu_kedatangan' => '06:20',
            ],
            [
                'nama_kereta' => 'Mutiara Selatan',
                'gambar' => 'gambar-kereta/taksaka.jpg',
                'stasiun_awal' => 'Surabaya Gubeng',
                'stasiun_tujuan' => 'Bandung',
                'waktu_keberangkatan' => '19:20',
                'waktu_kedatangan' => '07:40',
            ],
            [
                'nama_kereta' => 'Sancaka',
                'gambar' => 'gambar-kereta/lodaya.jpg',
                'stasiun_awal' => 'Yogyakarta Tugu',
                'stasiun_tujuan' => 'Surabaya Gubeng',
                'waktu_keberangkatan' => '06:45',
                'waktu_kedatangan' => '11:30',
            ],
            [
                'nama_kereta' => 'Kertajaya',
                'gambar' => 'gambar-kereta/gajayana.jpg',
                'stasiun_awal' => 'Pasar Senen',
                'stasiun_tujuan' => 'Surabaya Pasar Turi',
                'waktu_keberangkatan' => '14:00',
                'waktu_kedatangan' => '01:30',
            ],
            [
                'nama_kereta' => 'Jayabaya',
                'gambar' => 'gambar-kereta/fajar-utama.jpg',
                'stasiun_awal' => 'Malang',
                'stasiun_tujuan' => 'Pasar Senen',
                'waktu_keberangkatan' => '11:50',
                'waktu_kedatangan' => '01:15',
            ],
            [
                'nama_kereta' => 'Fajar Utama Yogyakarta',
                'gambar' => 'gambar-kereta/taksaka.jpg',
                'stasiun_awal' => 'Yogyakarta Tugu',
                'stasiun_tujuan' => 'Pasar Senen',
                'waktu_keberangkatan' => '07:00',
                'waktu_kedatangan' => '15:20',
            ],
        ];

        $whoosh = JadwalKereta::where('nama_kereta', 'Whoosh')->first();
        if ($whoosh && ! JadwalKereta::where('nama_kereta', $jadwals[0]['nama_kereta'])->exists()) {
            $whoosh->update($jadwals[0]);
        } elseif ($whoosh) {
            $whoosh->delete();
        }

        foreach ($jadwals as $jadwal) {
            JadwalKereta::updateOrCreate(
                ['nama_kereta' => $jadwal['nama_kereta']],
                $jadwal
            );
        }
    }
}
