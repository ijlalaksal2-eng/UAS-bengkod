<?php

namespace App\Http\Controllers\Pasien;

use App\Http\Controllers\Controller;
use App\Models\DaftarPoli;
use App\Models\JadwalPeriksa;
use App\Models\Poli;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DaftarPoliController extends Controller
{
    public function index(Request $request)
    {
        $polis = Poli::orderBy('nama_poli')->get();
        $jadwals = collect();

        if ($request->filled('id_poli')) {
            $jadwals = JadwalPeriksa::with('dokter')
                ->whereHas('dokter', fn ($query) => $query->where('id_poli', $request->id_poli))
                ->orderBy('hari')
                ->get();
        }

        return view('pasien.daftar-poli.index', [
            'polis' => $polis,
            'jadwals' => $jadwals,
            'selectedPoli' => $request->id_poli,
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'id_poli' => ['required', 'exists:poli,id'],
            'id_jadwal' => ['required', 'exists:jadwal_periksa,id'],
            'keluhan' => ['required', 'string'],
        ]);

        $jadwalBelongsToPoli = JadwalPeriksa::whereKey($data['id_jadwal'])
            ->whereHas('dokter', fn ($query) => $query->where('id_poli', $data['id_poli']))
            ->exists();

        if (!$jadwalBelongsToPoli) {
            return back()->withErrors(['id_jadwal' => 'Jadwal tidak tersedia pada poli yang dipilih.']);
        }

        DB::transaction(function () use ($data) {
            $nextQueue = (DaftarPoli::where('id_jadwal', $data['id_jadwal'])->lockForUpdate()->max('no_antrian') ?? 0) + 1;

            DaftarPoli::create([
                'id_pasien' => Auth::id(),
                'id_jadwal' => $data['id_jadwal'],
                'keluhan' => $data['keluhan'],
                'no_antrian' => $nextQueue,
            ]);
        });

        return redirect()->route('pasien.daftar-poli')->with('success', 'Pendaftaran poli berhasil.');
    }
}
