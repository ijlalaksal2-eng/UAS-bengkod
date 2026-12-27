<?php

namespace Database\Seeders;

use App\Models\DaftarPoli;
use App\Models\DetailPeriksa;
use App\Models\JadwalPeriksa;
use App\Models\Obat;
use App\Models\Periksa;
use App\Models\Poli;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::updateOrCreate(
            ['email' => 'admin@gmail.com'],
            [
                'nama' => 'Administrator',
                'password' => Hash::make('admin'),
                'role' => 'admin',
                'alamat' => 'Jl. Administrasi No. 1',
            ]
        );

        $poliUmum = Poli::updateOrCreate(
            ['nama_poli' => 'Poli Umum'],
            ['keterangan' => 'Pelayanan pemeriksaan kesehatan umum']
        );

        $poliGigi = Poli::updateOrCreate(
            ['nama_poli' => 'Poli Gigi'],
            ['keterangan' => 'Pelayanan pemeriksaan dan perawatan gigi']
        );

        $dokterUmum = User::updateOrCreate(
            ['email' => 'dokter.umum@gmail.com'],
            [
                'nama' => 'dr. Andi Wijaya',
                'password' => Hash::make('dokter'),
                'role' => 'dokter',
                'id_poli' => $poliUmum->id,
                'alamat' => 'Jl. Kesehatan No. 10',
                'no_hp' => '081234567890',
            ]
        );

        $dokterGigi = User::updateOrCreate(
            ['email' => 'dokter.gigi@gmail.com'],
            [
                'nama' => 'drg. Siti Rahma',
                'password' => Hash::make('dokter'),
                'role' => 'dokter',
                'id_poli' => $poliGigi->id,
                'alamat' => 'Jl. Sehat Sentosa No. 12',
                'no_hp' => '081234567891',
            ]
        );

        $pasienSatu = User::updateOrCreate(
            ['email' => 'pasien1@gmail.com'],
            [
                'nama' => 'Budi Santoso',
                'password' => Hash::make('pasien'),
                'role' => 'pasien',
                'no_rm' => '202612-001',
                'no_ktp' => '3201010101010001',
                'alamat' => 'Jl. Mawar No. 5',
                'no_hp' => '081234567892',
            ]
        );

        $pasienDua = User::updateOrCreate(
            ['email' => 'pasien2@gmail.com'],
            [
                'nama' => 'Dewi Lestari',
                'password' => Hash::make('pasien'),
                'role' => 'pasien',
                'no_rm' => '202612-002',
                'no_ktp' => '3201010101010002',
                'alamat' => 'Jl. Melati No. 8',
                'no_hp' => '081234567893',
            ]
        );

        $jadwalUmum = JadwalPeriksa::updateOrCreate(
            ['id_dokter' => $dokterUmum->id, 'hari' => 'Senin'],
            ['jam_mulai' => '08:00:00', 'jam_selesai' => '12:00:00']
        );

        $jadwalGigi = JadwalPeriksa::updateOrCreate(
            ['id_dokter' => $dokterGigi->id, 'hari' => 'Selasa'],
            ['jam_mulai' => '09:00:00', 'jam_selesai' => '13:00:00']
        );

        $obatParacetamol = Obat::updateOrCreate(
            ['nama_obat' => 'Paracetamol'],
            ['kemasan' => 'Tablet 500 mg', 'stok' => 100, 'harga' => 5000]
        );

        $obatAmoxicillin = Obat::updateOrCreate(
            ['nama_obat' => 'Amoxicillin'],
            ['kemasan' => 'Kapsul 500 mg', 'stok' => 80, 'harga' => 12000]
        );

        $obatVitamin = Obat::updateOrCreate(
            ['nama_obat' => 'Vitamin C'],
            ['kemasan' => 'Tablet 50 mg', 'stok' => 120, 'harga' => 3000]
        );

        $belumDiperiksa = DaftarPoli::updateOrCreate(
            ['id_pasien' => $pasienSatu->id, 'id_jadwal' => $jadwalUmum->id],
            ['keluhan' => 'Demam dan sakit kepala sejak dua hari.', 'no_antrian' => 1]
        );

        $sudahDiperiksa = DaftarPoli::updateOrCreate(
            ['id_pasien' => $pasienDua->id, 'id_jadwal' => $jadwalGigi->id],
            ['keluhan' => 'Nyeri pada gigi belakang bagian kanan.', 'no_antrian' => 1]
        );

        $periksa = Periksa::updateOrCreate(
            ['id_daftar_poli' => $sudahDiperiksa->id],
            [
                'tgl_periksa' => '2026-12-27 10:30:00',
                'catatan' => 'Terdapat karies pada gigi molar kanan. Pasien disarankan melakukan penambalan dan kontrol kembali.',
                'biaya_periksa' => 167000,
            ]
        );

        DetailPeriksa::where('id_periksa', $periksa->id)->delete();
        DetailPeriksa::create(['id_periksa' => $periksa->id, 'id_obat' => $obatAmoxicillin->id]);
        DetailPeriksa::create(['id_periksa' => $periksa->id, 'id_obat' => $obatParacetamol->id]);
    }
}
