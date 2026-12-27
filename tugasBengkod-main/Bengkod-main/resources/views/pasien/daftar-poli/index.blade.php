<x-layouts.app title="Daftar Poli">
    <h1 class="text-2xl font-bold text-slate-800 mb-6">Daftar Poli</h1>

    @if(session('success'))
        <div class="alert alert-success mb-5">{{ session('success') }}</div>
    @endif

    <div class="card bg-base-100 border border-slate-200 shadow-sm">
        <div class="card-body">
            <form method="GET" action="{{ route('pasien.daftar-poli') }}" class="grid gap-4 md:grid-cols-[1fr_auto] items-end mb-6">
                <div>
                    <label class="label"><span class="label-text font-semibold">Pilih Poli</span></label>
                    <select name="id_poli" class="select select-bordered w-full" required>
                        <option value="">-- Pilih Poli --</option>
                        @foreach($polis as $poli)
                            <option value="{{ $poli->id }}" @selected((string)$selectedPoli === (string)$poli->id)>
                                {{ $poli->nama_poli }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <button class="btn btn-primary" type="submit">Tampilkan Jadwal</button>
            </form>

            @if($selectedPoli)
                <form method="POST" action="{{ route('pasien.daftar-poli.store') }}" class="space-y-4">
                    @csrf
                    <input type="hidden" name="id_poli" value="{{ $selectedPoli }}">
                    <div>
                        <label class="label"><span class="label-text font-semibold">Jadwal Dokter</span></label>
                        <select name="id_jadwal" class="select select-bordered w-full" required>
                            <option value="">-- Pilih Jadwal --</option>
                            @foreach($jadwals as $jadwal)
                                <option value="{{ $jadwal->id }}" @selected(old('id_jadwal') == $jadwal->id)>
                                    {{ $jadwal->dokter->nama ?? 'Dokter' }} - {{ $jadwal->hari }} ({{ substr($jadwal->jam_mulai, 0, 5) }}-{{ substr($jadwal->jam_selesai, 0, 5) }})
                                </option>
                            @endforeach
                        </select>
                        @error('id_jadwal')<p class="text-sm text-red-500 mt-1">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label class="label"><span class="label-text font-semibold">Keluhan</span></label>
                        <textarea name="keluhan" rows="4" class="textarea textarea-bordered w-full" required>{{ old('keluhan') }}</textarea>
                        @error('keluhan')<p class="text-sm text-red-500 mt-1">{{ $message }}</p>@enderror
                    </div>

                    <button type="submit" class="btn btn-primary">Daftar</button>
                </form>
            @endif
        </div>
    </div>
</x-layouts.app>
