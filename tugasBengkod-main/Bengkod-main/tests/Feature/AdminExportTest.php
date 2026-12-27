<?php

namespace Tests\Feature;

use App\Models\Obat;
use App\Models\Poli;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminExportTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_download_excel_and_pdf_for_all_managed_data(): void
    {
        $admin = User::create([
            'nama' => 'Admin',
            'email' => 'admin@example.com',
            'password' => 'password',
            'role' => 'admin',
        ]);
        $poli = Poli::create(['nama_poli' => 'Umum']);
        User::create([
            'nama' => 'Dokter',
            'email' => 'dokter@example.com',
            'password' => 'password',
            'role' => 'dokter',
            'id_poli' => $poli->id,
        ]);
        User::create([
            'nama' => 'Pasien',
            'email' => 'pasien@example.com',
            'password' => 'password',
            'role' => 'pasien',
            'no_rm' => '202612-001',
        ]);
        Obat::create([
            'nama_obat' => 'Obat',
            'kemasan' => 'Tablet',
            'stok' => 12,
            'harga' => 15000,
        ]);

        $this->actingAs($admin);

        foreach (['dokter', 'pasien', 'obat'] as $data) {
            $this->get(route($data.'.export.excel'))
                ->assertDownload('data-'.$data.'.xlsx');
            $this->get(route($data.'.export.pdf'))
                ->assertDownload('data-'.$data.'.pdf');
        }
    }
}
