<?php

namespace Database\Seeders;

use App\Models\DataMahasiswa;
use App\Models\Dosen;
use App\Models\Prodi;
use App\Models\Ruang;
use App\Models\TopikBidangIlmu;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Login Semua Role
        $roles = ['admin', 'petugas', 'kaprodi', 'operator', 'guest'];
        foreach ($roles as $role) {
            User::updateOrCreate(
                ['username' => $role],
                [
                    'password' => Hash::make('password123'),
                    'role'     => $role,
                ]
            );
        }

        // 2. Data Master Prodi
        $prodi = Prodi::firstOrCreate(
            ['kode_prodi' => 'SI-S1'],
            ['nama_prodi' => 'S1 Sistem Informasi', 'jenjang' => 'S1']
        );

        // 3. Data Master Dosen
        $dosen = Dosen::firstOrCreate(
            ['nidn' => '0412088901'],
            [
                'nama_dosen'      => 'Dr. Budi Santoso, S.Kom., M.T.',
                'email'           => 'budisantoso@telkomuniversity.ac.id',
                'bidang_keahlian' => 'Enterprise Architecture & Sistem Informasi',
            ]
        );

        // 4. Data Master Ruang Sidang
        $ruang = Ruang::firstOrCreate(
            ['kode_ruang' => 'KU3.02.01'],
            [
                'nama_ruang' => 'Ruang Sidang Utama 1',
                'no_gedung'  => 'Gedung Kuliah Umum (TULT)',
                'kapasitas'  => 25,
                'fasilitas'  => 'Proyektor, AC, Papan Tulis, Sound System',
            ]
        );

        // 5. Data Master Topik Bidang Ilmu
        $topik = TopikBidangIlmu::firstOrCreate(
            ['Pengelolaan_Taksonomi_Topik_Riset' => 'Tata Kelola TI & Sistem Informasi'],
            [
                'Rumpun_Ilmu'           => 'Sistem Informasi',
                'Deskripsi_Fokus'       => 'Analisis proses bisnis, audit sistem informasi, dan integrasi aplikasi enterprise.',
                'Kata_Kunci_Penelitian' => 'COBIT, ERP, BPMN, Sistem Informasi',
            ]
        );

        // 6. Data Mahasiswa Terintegrasi (Terhubung ke Prodi, Dosen, Topik, dan Ruang)
        DataMahasiswa::firstOrCreate(
            ['nim' => '102022500146'],
            [
                'angkatan'         => '2025',
                'sks_lulus'        => 110,
                'status_keaktifan' => 'Aktif',
                'prodi_id'         => $prodi->id,
                'dosen_nidn'       => $dosen->nidn,
                'topik_id'         => $topik->id,
                'kode_ruang'       => $ruang->kode_ruang,
            ]
        );
    }
}