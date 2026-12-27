<x-layouts.app title="Dashboard Pasien">
    <div class="flex flex-col gap-2">
        <p class="text-sm font-semibold uppercase tracking-wide text-slate-500">Pasien</p>
        <h1 class="text-2xl font-bold text-slate-800">
            Selamat Datang, {{ Auth::user()->nama ?? 'Pasien' }}
        </h1>
        <p class="text-sm text-slate-500">Dashboard akun pasien Poliklinik.</p>
    </div>

    <div class="grid gap-4 mt-6 md:grid-cols-3">
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm text-slate-500">Nama Pasien</p>
            <p class="mt-2 text-lg font-bold text-[#1e2d6b]">{{ Auth::user()->nama ?? '-' }}</p>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm text-slate-500">Nomor Rekam Medis</p>
            <p class="mt-2 text-lg font-bold text-[#1e2d6b]">{{ Auth::user()->no_rm ?? '-' }}</p>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm text-slate-500">Email</p>
            <p class="mt-2 break-all text-base font-semibold text-slate-800">{{ Auth::user()->email ?? '-' }}</p>
        </div>
    </div>
</x-layouts.app>
