<?php

namespace Database\Seeders;

use App\Models\KolomPendaki;
use App\Models\MasterBarangBawaan;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create Admin user
        User::create([
            'name' => 'Administrator',
            'email' => 'admin@basecamp.test',
            'password' => bcrypt('password'),
            'role' => 'admin',
            'email_verified_at' => now(),
        ]);

        // Create Penjaga user
        User::create([
            'name' => 'Penjaga Basecamp',
            'email' => 'penjaga@basecamp.test',
            'password' => bcrypt('password'),
            'role' => 'penjaga',
            'email_verified_at' => now(),
        ]);

        // Seed Kolom Pendaki (Dynamic Form Fields)
        $kolomPendaki = [
            ['target' => 'pendaki', 'label' => 'NIK (KTP)', 'nama_kolom' => 'nik', 'tipe' => 'text', 'is_required' => true, 'urutan' => 1],
            ['target' => 'pendaki', 'label' => 'Alamat', 'nama_kolom' => 'alamat', 'tipe' => 'textarea', 'is_required' => true, 'urutan' => 2],
            ['target' => 'pendaki', 'label' => 'Jenis Kelamin', 'nama_kolom' => 'jenis_kelamin', 'tipe' => 'select', 'is_required' => true, 'opsi_json' => ['Laki-laki', 'Perempuan'], 'urutan' => 3],
            ['target' => 'pendaki', 'label' => 'Usia', 'nama_kolom' => 'usia', 'tipe' => 'number', 'is_required' => true, 'urutan' => 4],
            ['target' => 'pendaki', 'label' => 'Kontak Darurat', 'nama_kolom' => 'kontak_darurat', 'tipe' => 'text', 'is_required' => false, 'urutan' => 5],
            ['target' => 'pendaki', 'label' => 'Riwayat Penyakit', 'nama_kolom' => 'riwayat_penyakit', 'tipe' => 'textarea', 'is_required' => false, 'urutan' => 6],
            ['target' => 'pendakian', 'label' => 'Tujuan Pendakian', 'nama_kolom' => 'tujuan_pendakian', 'tipe' => 'text', 'is_required' => true, 'urutan' => 1],
            ['target' => 'pendakian', 'label' => 'Estimasi Turun', 'nama_kolom' => 'estimasi_turun', 'tipe' => 'date', 'is_required' => true, 'urutan' => 2],
        ];

        foreach ($kolomPendaki as $kolom) {
            KolomPendaki::create($kolom);
        }

        // Seed Master Barang Bawaan
        $barangBawaan = [
            ['nama_barang' => 'Tenda', 'satuan' => 'unit', 'urutan' => 1],
            ['nama_barang' => 'Carrier/Tas Gunung', 'satuan' => 'unit', 'urutan' => 2],
            ['nama_barang' => 'Kompor Portable', 'satuan' => 'unit', 'urutan' => 3],
            ['nama_barang' => 'Tabung Gas', 'satuan' => 'buah', 'urutan' => 4],
            ['nama_barang' => 'Matras', 'satuan' => 'unit', 'urutan' => 5],
            ['nama_barang' => 'Sleeping Bag', 'satuan' => 'unit', 'urutan' => 6],
            ['nama_barang' => 'Trash Bag', 'satuan' => 'lembar', 'urutan' => 7],
            ['nama_barang' => 'Botol Air', 'satuan' => 'buah', 'urutan' => 8],
            ['nama_barang' => 'Makanan Kemasan', 'satuan' => 'pcs', 'urutan' => 9],
            ['nama_barang' => 'Headlamp/Senter', 'satuan' => 'unit', 'urutan' => 10],
        ];

        foreach ($barangBawaan as $barang) {
            MasterBarangBawaan::create($barang);
        }

        // Seed Settings
        $this->call(SettingSeeder::class);
    }
}
