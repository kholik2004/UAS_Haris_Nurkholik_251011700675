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

        JadwalKereta::updateOrCreate(
            ['nama_kereta' => 'Whoosh'],
            [
                'gambar' => 'gambar-kereta/argo-bromo.svg',
                'stasiun_awal' => 'Halim, Jakarta',
                'stasiun_tujuan' => 'Tegalluar, Bandung',
                'waktu_keberangkatan' => '07:00',
                'waktu_kedatangan' => '07:30',
            ]
        );
    }
}
