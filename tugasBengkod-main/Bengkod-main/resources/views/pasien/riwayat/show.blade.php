<x-layouts.app title="Detail Pemeriksaan">
    @php
        $jadwal = $daftarPoli->jadwalPeriksa;
        $dokter = $jadwal?->dokter;
        $poli = $dokter?->poli;
        $periksa = $daftarPoli->periksa;
        $totalObat = $periksa->detailPeriksas->sum(fn ($detail) => $detail->obat->harga ?? 0);
    @endphp

    <div class="flex items-center justify-between gap-3 mb-6">
        <h1 class="text-2xl font-bold text-slate-800">Detail Pemeriksaan</h1>
        <a href="{{ route('pasien.riwayat.index') }}" class="btn btn-ghost">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>

    <div class="grid gap-5 lg:grid-cols-2">
        <div class="card bg-base-100 border border-slate-200 shadow-sm">
            <div class="card-body">
                <h2 class="card-title text-lg">Ringkasan Pendaftaran</h2>
                <dl class="grid grid-cols-[140px_1fr] gap-y-3 text-sm">
                    <dt class="text-slate-500">Nama Poli</dt><dd class="font-semibold">{{ $poli->nama_poli ?? '-' }}</dd>
                    <dt class="text-slate-500">Nama Dokter</dt><dd class="font-semibold">{{ $dokter->nama ?? '-' }}</dd>
                    <dt class="text-slate-500">Jadwal</dt>
                    <dd class="font-semibold">{{ $jadwal->hari ?? '-' }}, {{ substr($jadwal->jam_mulai ?? '', 0, 5) }} - {{ substr($jadwal->jam_selesai ?? '', 0, 5) }}</dd>
                    <dt class="text-slate-500">Nomor Antrian</dt><dd class="font-semibold">{{ $daftarPoli->no_antrian }}</dd>
                    <dt class="text-slate-500">Tanggal Periksa</dt><dd class="font-semibold">{{ $periksa->tgl_periksa?->format('d/m/Y H:i') ?? '-' }}</dd>
                </dl>
            </div>
        </div>

        <div class="card bg-base-100 border border-slate-200 shadow-sm">
            <div class="card-body">
                <h2 class="card-title text-lg">Catatan Dokter</h2>
                <p class="text-sm text-slate-700 whitespace-pre-line">{{ $periksa->catatan ?: '-' }}</p>
            </div>
        </div>
    </div>

    <div class="card bg-base-100 border border-slate-200 shadow-sm mt-5">
        <div class="card-body">
            <h2 class="card-title text-lg">Obat yang Diresepkan</h2>
            <div class="overflow-x-auto">
                <table class="table">
                    <thead><tr><th>Nama Obat</th><th>Kemasan</th><th>Harga Satuan</th></tr></thead>
                    <tbody>
                        @forelse($periksa->detailPeriksas as $detail)
                            <tr>
                                <td>{{ $detail->obat->nama_obat ?? '-' }}</td>
                                <td>{{ $detail->obat->kemasan ?? '-' }}</td>
                                <td>Rp {{ number_format($detail->obat->harga ?? 0, 0, ',', '.') }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="text-center text-slate-400 py-6">Tidak ada obat yang diresepkan.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="border-t border-slate-200 pt-4 mt-2 ml-auto max-w-sm space-y-2 text-sm">
                <div class="flex justify-between"><span>Biaya jasa dokter</span><strong>Rp 150.000</strong></div>
                <div class="flex justify-between"><span>Total harga obat</span><strong>Rp {{ number_format($totalObat, 0, ',', '.') }}</strong></div>
                <div class="flex justify-between border-t border-slate-200 pt-2 text-base">
                    <span class="font-semibold">Total Biaya Pemeriksaan</span>
                    <strong class="text-[#1e2d6b]">Rp {{ number_format($periksa->biaya_periksa, 0, ',', '.') }}</strong>
                </div>
            </div>
        </div>
    </div>
</x-layouts.app>
