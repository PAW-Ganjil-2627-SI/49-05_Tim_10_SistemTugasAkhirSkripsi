<?php

namespace Database\Seeders;

use App\Models\DataMahasiswa;
use App\Models\Dosen;
use App\Models\Prodi;
use App\Models\Ruang;
use App\Models\TopikBidangIlmu;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Akun semua role
        $roles = [
            'admin',
            'operator',
            'petugas',
            'kaprodi',
            'guest',
        ];

        foreach ($roles as $role) {
            $password = match ($role) {
                'admin' => 'admin12345',
                'operator' => 'operator12345',
                'petugas' => 'petugas123',
                default => 'password123',
            };

            User::updateOrCreate(
                ['username' => $role],
                [
                    'password' => Hash::make($password),
                    'role' => $role,
                ]
            );
        }

        // Data master Prodi
        $prodi = Prodi::firstOrCreate(
            ['kode_prodi' => 'SI-S1'],
            [
                'nama_prodi' => 'S1 Sistem Informasi',
                'jenjang' => 'S1',
            ]
        );

        // Data master Dosen
        $dosen = Dosen::firstOrCreate(
            ['nidn' => '0412088901'],
            [
                'nama_dosen' => 'Dr. Budi Santoso, S.Kom., M.T.',
                'email' => 'budisantoso@telkomuniversity.ac.id',
                'bidang_keahlian' => 'Enterprise Architecture & Sistem Informasi',
            ]
        );

        // Data master Ruang
        $ruang = Ruang::firstOrCreate(
            ['kode_ruang' => 'KU3.02.01'],
            [
                'nama_ruang' => 'Ruang Sidang Utama 1',
                'no_gedung' => 'Gedung Kuliah Umum (TULT)',
                'kapasitas' => 25,
                'fasilitas' => 'Proyektor, AC, Papan Tulis, Sound System',
            ]
        );

        // Data master Topik
        $topik = TopikBidangIlmu::firstOrCreate(
            [
                'Pengelolaan_Taksonomi_Topik_Riset'
                    => 'Tata Kelola TI & Sistem Informasi',
            ],
            [
                'Rumpun_Ilmu' => 'Sistem Informasi',
                'Deskripsi_Fokus' => 'Analisis proses bisnis, audit sistem informasi, dan integrasi aplikasi enterprise.',
                'Kata_Kunci_Penelitian' => 'COBIT, ERP, BPMN, Sistem Informasi',
            ]
        );

        // Data mahasiswa
        DataMahasiswa::firstOrCreate(
            ['nim' => '102022500146'],
            [
                'angkatan' => '2025',
                'sks_lulus' => 110,
                'status_keaktifan' => 'Aktif',
                'prodi_id' => $prodi->id,
                'dosen_nidn' => $dosen->nidn,
                'topik_id' => $topik->id,
                'kode_ruang' => $ruang->kode_ruang,
            ]
        );
    }
}
