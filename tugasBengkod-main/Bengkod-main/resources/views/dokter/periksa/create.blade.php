<x-layouts.app title="Periksa Pasien">
    <h1 class="text-2xl font-bold text-slate-800 mb-2">Pemeriksaan Pasien</h1>
    <p class="text-sm text-slate-500 mb-6">{{ $pendaftaran->pasien->nama ?? '-' }} — Keluhan: {{ $pendaftaran->keluhan }}</p>

    <div class="card bg-base-100 border border-slate-200 shadow-sm">
        <div class="card-body">
            <form method="POST" action="{{ route('dokter.periksa.store', $pendaftaran->id) }}" class="space-y-5">
                @csrf
                <div>
                    <label class="label"><span class="label-text font-semibold">Tanggal Pemeriksaan</span></label>
                    <input type="datetime-local" name="tgl_periksa" value="{{ old('tgl_periksa', now()->format('Y-m-d\TH:i')) }}" class="input input-bordered w-full" required>
                    @error('tgl_periksa')<p class="text-sm text-red-500 mt-1">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="label"><span class="label-text font-semibold">Catatan</span></label>
                    <textarea name="catatan" rows="4" class="textarea textarea-bordered w-full">{{ old('catatan') }}</textarea>
                </div>

                <div>
                    <label class="label"><span class="label-text font-semibold">Obat (stok tersedia)</span></label>
                    <div class="grid gap-2 md:grid-cols-2">
                        @forelse($obats as $obat)
                            <label class="flex items-center gap-3 border border-slate-200 rounded-xl p-3">
                                <input type="checkbox" name="obat[]" value="{{ $obat->id }}" class="checkbox checkbox-primary">
                                <span>
                                    <span class="font-semibold">{{ $obat->nama_obat }}</span>
                                    <span class="block text-xs text-slate-500">Rp {{ number_format($obat->harga,0,",",".") }} · Stok {{ $obat->stok }}</span>
                                </span>
                            </label>
                        @empty
                            <p class="text-sm text-slate-400">Tidak ada obat dengan stok tersedia.</p>
                        @endforelse
                    </div>
                </div>

                <div class="flex gap-3">
                    <button type="submit" class="btn btn-primary">Simpan Pemeriksaan</button>
                    <a href="{{ route('dokter.periksa.index') }}" class="btn btn-ghost">Batal</a>
                </div>
            </form>
        </div>
    </div>
</x-layouts.app>
