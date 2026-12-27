<?php

namespace App\Http\Controllers\Dokter;

use App\Http\Controllers\Controller;
use App\Models\DaftarPoli;
use App\Models\DetailPeriksa;
use App\Models\Obat;
use App\Models\Periksa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PeriksaController extends Controller
{
    public function index()
    {
        $pendaftaran = DaftarPoli::with(['pasien', 'jadwalPeriksa.dokter', 'periksas'])
            ->whereHas('jadwalPeriksa', fn ($query) => $query->where('id_dokter', Auth::id()))
            ->orderBy('no_antrian')
            ->get();

        return view('dokter.periksa.index', compact('pendaftaran'));
    }

    public function create(DaftarPoli $pendaftaran)
    {
        abort_unless($pendaftaran->jadwalPeriksa?->id_dokter === Auth::id(), 403);
        abort_if($pendaftaran->periksas()->exists(), 409, 'Pasien sudah diperiksa.');

        $obats = Obat::where('stok', '>', 0)->orderBy('nama_obat')->get();
        return view('dokter.periksa.create', compact('pendaftaran', 'obats'));
    }

    public function store(Request $request, DaftarPoli $pendaftaran)
    {
        abort_unless($pendaftaran->jadwalPeriksa?->id_dokter === Auth::id(), 403);
        abort_if($pendaftaran->periksas()->exists(), 409, 'Pasien sudah diperiksa.');

        $data = $request->validate([
            'tgl_periksa' => ['required', 'date'],
            'catatan' => ['nullable', 'string'],
            'obat' => ['nullable', 'array'],
            'obat.*' => ['integer', 'exists:obat,id'],
        ]);

        DB::transaction(function () use ($data, $pendaftaran) {
            $obatIds = collect($data['obat'] ?? []);
            $obats = Obat::whereIn('id', $obatIds)->lockForUpdate()->get();

            if ($obats->count() !== $obatIds->unique()->count()) {
                abort(422, 'Obat yang dipilih tidak valid.');
            }

            foreach ($obats as $obat) {
                if ($obat->stok < 1) {
                    abort(422, 'Stok obat ' . $obat->nama_obat . ' tidak tersedia.');
                }
            }

            $periksa = Periksa::create([
                'id_daftar_poli' => $pendaftaran->id,
                'tgl_periksa' => $data['tgl_periksa'],
                'catatan' => $data['catatan'] ?? null,
                'biaya_periksa' => 150000 + $obats->sum('harga'),
            ]);

            foreach ($obats as $obat) {
                DetailPeriksa::create([
                    'id_periksa' => $periksa->id,
                    'id_obat' => $obat->id,
                ]);
                $obat->decrement('stok');
            }
        });

        return redirect()->route('dokter.periksa.index')->with('success', 'Pemeriksaan berhasil disimpan.');
    }
}
