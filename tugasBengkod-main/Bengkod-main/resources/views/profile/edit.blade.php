<x-layouts.app title="Profil & Ganti Password">
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-slate-800">Profil &amp; Ganti Password</h1>
        <p class="text-sm text-slate-500 mt-1">Edit informasi akun dan pengaturan keamanan.</p>
    </div>

    @if(session('success') || session('message'))
        <div class="alert alert-success mb-5">
            <i class="fas fa-circle-check"></i>
            <span>{{ session('success') ?? session('message') }}</span>
        </div>
    @endif

    <div class="grid gap-5 lg:grid-cols-2">
        <div class="card bg-base-100 border border-slate-200 shadow-sm lg:col-span-2">
            <div class="card-body">
                <h2 class="card-title text-lg">Edit Informasi Profil</h2>
                <form method="POST" action="{{ route('profile.update') }}" class="grid gap-4 md:grid-cols-2 mt-2">
                    @csrf
                    @method('PUT')

                    <div>
                        <label for="nama" class="label"><span class="label-text font-semibold">Nama</span></label>
                        <input id="nama" type="text" name="nama" value="{{ old('nama', $user->nama) }}" class="input input-bordered w-full @error('nama') input-error @enderror" required>
                        @error('nama') <p class="text-sm text-red-500 mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="email" class="label"><span class="label-text font-semibold">Email</span></label>
                        <input id="email" type="email" name="email" value="{{ old('email', $user->email) }}" class="input input-bordered w-full @error('email') input-error @enderror" required>
                        @error('email') <p class="text-sm text-red-500 mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="no_hp" class="label"><span class="label-text font-semibold">No. HP</span></label>
                        <input id="no_hp" type="text" name="no_hp" value="{{ old('no_hp', $user->no_hp) }}" class="input input-bordered w-full">
                    </div>

                    <div>
                        <label for="no_ktp" class="label"><span class="label-text font-semibold">No. KTP</span></label>
                        <input id="no_ktp" type="text" name="no_ktp" value="{{ old('no_ktp', $user->no_ktp) }}" class="input input-bordered w-full">
                    </div>

                    <div class="md:col-span-2">
                        <label for="alamat" class="label"><span class="label-text font-semibold">Alamat</span></label>
                        <textarea id="alamat" name="alamat" class="textarea textarea-bordered w-full">{{ old('alamat', $user->alamat) }}</textarea>
                    </div>

                    <div class="md:col-span-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Simpan Profil
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <div class="card bg-base-100 border border-slate-200 shadow-sm">
            <div class="card-body">
                <h2 class="card-title text-lg">Ganti Password</h2>
                <form method="POST" action="{{ route('profile.password.update') }}" class="space-y-4 mt-2">
                    @csrf
                    @method('PUT')

                    <div>
                        <label for="current_password" class="label"><span class="label-text font-semibold">Password Lama</span></label>
                        <input id="current_password" type="password" name="current_password" class="input input-bordered w-full @error('current_password') input-error @enderror" required>
                        @error('current_password')
                            <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="password" class="label"><span class="label-text font-semibold">Password Baru</span></label>
                        <input id="password" type="password" name="password" class="input input-bordered w-full @error('password') input-error @enderror" required>
                        @error('password')
                            <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="password_confirmation" class="label"><span class="label-text font-semibold">Konfirmasi Password Baru</span></label>
                        <input id="password_confirmation" type="password" name="password_confirmation" class="input input-bordered w-full @error('password_confirmation') input-error @enderror" required>
                        @error('password_confirmation')
                            <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-key"></i> Simpan Password
                    </button>
                </form>
            </div>
        </div>
    </div>
</x-layouts.app>
