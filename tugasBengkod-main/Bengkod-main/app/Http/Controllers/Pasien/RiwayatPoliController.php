<?php

namespace App\Http\Controllers\Pasien;

use App\Http\Controllers\Controller;
use App\Models\DaftarPoli;
use Illuminate\Support\Facades\Auth;

class RiwayatPoliController extends Controller
{
    public function index()
    {
        $riwayat = DaftarPoli::where('id_pasien', Auth::id())
            ->with(['jadwalPeriksa.dokter.poli', 'periksa'])
            ->latest()
            ->get();

        return view('pasien.riwayat.index', compact('riwayat'));
    }

    public function show(DaftarPoli $daftarPoli)
    {
        abort_if($daftarPoli->id_pasien !== Auth::id(), 403);

        $daftarPoli->load([
            'jadwalPeriksa.dokter.poli',
            'periksa.detailPeriksas.obat',
        ]);

        abort_if($daftarPoli->periksa === null, 404);

        return view('pasien.riwayat.show', compact('daftarPoli'));
    }
}
