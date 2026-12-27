<x-layouts.app title="Riwayat Poli">
    <h1 class="text-2xl font-bold text-slate-800 mb-6">Riwayat Pendaftaran Poli</h1>

    <div class="card bg-base-100 border border-slate-200 shadow-sm">
        <div class="overflow-x-auto">
            <table class="table">
                <thead>
                    <tr>
                        <th>Nama Poli</th>
                        <th>Nama Dokter</th>
                        <th>Tanggal Jadwal &amp; Praktik</th>
                        <th>No. Antrian</th>
                        <th>Status Pemeriksaan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($riwayat as $daftar)
                        @php
                            $jadwal = $daftar->jadwalPeriksa;
                            $dokter = $jadwal?->dokter;
                            $poli = $dokter?->poli;
                            $sudahDiperiksa = $daftar->periksa !== null;
                        @endphp
                        <tr>
                            <td>{{ $poli->nama_poli ?? '-' }}</td>
                            <td>{{ $dokter->nama ?? '-' }}</td>
                            <td>
                                <div class="font-semibold">{{ $jadwal->hari ?? '-' }}, {{ substr($jadwal->jam_mulai ?? '', 0, 5) }} - {{ substr($jadwal->jam_selesai ?? '', 0, 5) }}</div>
                                <div class="text-xs text-slate-500">Terdaftar: {{ $daftar->created_at?->format('d/m/Y H:i') }}</div>
                            </td>
                            <td><span class="badge badge-lg">{{ $daftar->no_antrian }}</span></td>
                            <td>
                                @if($sudahDiperiksa)
                                    <span class="badge badge-success text-white">Sudah Diperiksa</span>
                                @else
                                    <span class="badge badge-warning">Belum Diperiksa</span>
                                @endif
                            </td>
                            <td>
                                @if($sudahDiperiksa)
                                    <a href="{{ route('pasien.riwayat.show', $daftar->id) }}" class="btn btn-sm btn-primary">Detail</a>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-10 text-slate-400">Belum ada riwayat pendaftaran poli.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-layouts.app>
