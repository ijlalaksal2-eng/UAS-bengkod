<x-layouts.app title="Periksa Pasien">
    <h1 class="text-2xl font-bold text-slate-800 mb-6">Daftar Pasien</h1>

    @if(session('success'))
        <div class="alert alert-success mb-5">{{ session('success') }}</div>
    @endif

    <div class="card bg-base-100 border border-slate-200 shadow-sm">
        <div class="overflow-x-auto">
            <table class="table">
                <thead>
                    <tr><th>No. Antrian</th><th>Pasien</th><th>Keluhan</th><th>Jadwal</th><th>Status</th><th>Aksi</th></tr>
                </thead>
                <tbody>
                    @forelse($pendaftaran as $daftar)
                        @php($sudah = $daftar->periksas->isNotEmpty())
                        <tr>
                            <td>{{ $daftar->no_antrian }}</td>
                            <td>{{ $daftar->pasien->nama ?? '-' }}</td>
                            <td>{{ $daftar->keluhan }}</td>
                            <td>{{ $daftar->jadwalPeriksa->hari ?? '-' }}</td>
                            <td>
                                <span class="badge {{ $sudah ? 'badge-success' : 'badge-warning' }}">{{ $sudah ? 'Sudah diperiksa' : 'Belum diperiksa' }}</span>
                            </td>
                            <td>
                                @if(!$sudah)
                                    <a href="{{ route('dokter.periksa.create', $daftar->id) }}" class="btn btn-sm btn-primary">Periksa</a>
                                @else
                                    <span class="text-slate-400">Selesai</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center py-8 text-slate-400">Belum ada pasien yang mendaftar.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-layouts.app>
