<?php

namespace Database\Seeders;

use App\Models\Peralatan;
use App\Models\TransaksiPeminjaman;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserPeralatanSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::updateOrCreate(
            ['email' => 'admin@lab.test'],
            [
                'name' => 'Admin Laboratorium',
                'password' => Hash::make('password123'),
                'peran' => 'admin',
                'email_verified_at' => now(),
            ]
        );

        $budi = User::updateOrCreate(
            ['email' => 'budi@lab.test'],
            [
                'name' => 'Budi Santoso',
                'password' => Hash::make('password123'),
                'peran' => 'anggota',
                'email_verified_at' => now(),
            ]
        );

        $sari = User::updateOrCreate(
            ['email' => 'sari@lab.test'],
            [
                'name' => 'Sari Dewi',
                'password' => Hash::make('password123'),
                'peran' => 'anggota',
                'email_verified_at' => now(),
            ]
        );

        $mikroskop = Peralatan::updateOrCreate(
            ['kode_alat' => 'LAB-001'],
            [
                'nama_alat' => 'Mikroskop Binokuler',
                'kategori' => 'Optik',
                'stok' => 8,
                'kondisi' => 'baik',
            ]
        );

        $osiloskop = Peralatan::updateOrCreate(
            ['kode_alat' => 'LAB-002'],
            [
                'nama_alat' => 'Osiloskop Digital 100MHz',
                'kategori' => 'Elektronika',
                'stok' => 5,
                'kondisi' => 'baik',
            ]
        );

        $multimeter = Peralatan::updateOrCreate(
            ['kode_alat' => 'LAB-003'],
            [
                'nama_alat' => 'Multimeter Digital Fluke',
                'kategori' => 'Alat Ukur',
                'stok' => 12,
                'kondisi' => 'baik',
            ]
        );

        $arduino = Peralatan::updateOrCreate(
            ['kode_alat' => 'LAB-004'],
            [
                'nama_alat' => 'Kit Mikrokontroler Arduino Uno',
                'kategori' => 'Mikrokontroler',
                'stok' => 15,
                'kondisi' => 'baik',
            ]
        );

        $solder = Peralatan::updateOrCreate(
            ['kode_alat' => 'LAB-005'],
            [
                'nama_alat' => 'Solder Station Digital',
                'kategori' => 'Elektronika',
                'stok' => 4,
                'kondisi' => 'rusak_ringan',
            ]
        );

        // 4 data transaksi peminjaman awal (2 milik Budi, 2 milik Sari)
        $transaksiAwal = [
            [
                'user_id' => $budi->id,
                'peralatan_id' => $osiloskop->id,
                'jumlah' => 1,
                'tanggal_pinjam' => '2026-12-12',
                'tanggal_kembali' => null,
                'status' => 'dipinjam',
            ],
            [
                'user_id' => $budi->id,
                'peralatan_id' => $multimeter->id,
                'jumlah' => 2,
                'tanggal_pinjam' => '2026-12-10',
                'tanggal_kembali' => '2026-12-13',
                'status' => 'dikembalikan',
            ],
            [
                'user_id' => $sari->id,
                'peralatan_id' => $mikroskop->id,
                'jumlah' => 2,
                'tanggal_pinjam' => '2026-12-13',
                'tanggal_kembali' => null,
                'status' => 'dipinjam',
            ],
            [
                'user_id' => $sari->id,
                'peralatan_id' => $arduino->id,
                'jumlah' => 3,
                'tanggal_pinjam' => '2026-12-09',
                'tanggal_kembali' => '2026-12-11',
                'status' => 'dikembalikan',
            ],
        ];

        foreach ($transaksiAwal as $item) {
            TransaksiPeminjaman::firstOrCreate(
                [
                    'user_id' => $item['user_id'],
                    'peralatan_id' => $item['peralatan_id'],
                    'tanggal_pinjam' => $item['tanggal_pinjam'],
                ],
                $item
            );
        }
    }
}
