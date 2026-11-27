<x-guest-layout>
    <div class="mb-6 text-center">
        <h2 class="text-2xl font-bold text-slate-900">Daftar Akun Baru</h2>
        <p class="text-xs text-slate-500 mt-1">Buat akun untuk mengakses layanan Laundry</p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-4">
        @csrf

        {{-- Name --}}
        <div>
            <x-input-label for="name" value="Username / Nama" />
            <x-text-input id="name" class="block mt-1 w-full rounded-xl" type="text" name="name" :value="old('name')" required autofocus autocomplete="username" placeholder="Masukkan nama pengguna" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        {{-- Role --}}
        <div>
            <x-input-label for="role" value="Daftar Sebagai (Role)" />
            <select id="role" name="role" required
                    class="block mt-1 w-full rounded-xl border-gray-300 shadow-xs focus:border-teal-500 focus:ring-teal-500 text-sm">
                <option value="user" {{ old('role') == 'user' ? 'selected' : '' }}>User (Pelanggan)</option>
                <option value="kasir" {{ old('role') == 'kasir' ? 'selected' : '' }}>Kasir</option>
                <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>Admin</option>
            </select>
            <x-input-error :messages="$errors->get('role')" class="mt-2" />
        </div>

        {{-- Password --}}
        <div>
            <x-input-label for="password" value="Password" />
            <x-text-input id="password" class="block mt-1 w-full rounded-xl"
                          type="password"
                          name="password"
                          required autocomplete="new-password"
                          placeholder="Minimal 8 karakter" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="pt-2 flex flex-col gap-3">
            <button type="submit"
                    class="w-full py-2.5 px-4 bg-teal-600 hover:bg-teal-700 text-white font-semibold rounded-xl transition text-sm shadow-xs">
                Daftar Sekarang
            </button>

            <div class="text-center">
                <a class="underline text-xs text-slate-600 hover:text-slate-900" href="{{ route('login') }}">
                    Sudah punya akun? Masuk di sini
                </a>
            </div>
        </div>
    </form>
</x-guest-layout>