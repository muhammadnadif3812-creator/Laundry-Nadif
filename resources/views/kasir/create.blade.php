<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Tambah Transaksi Baru
            </h2>
            <a href="{{ route('transaksi.index') }}"
               class="px-4 py-2 bg-slate-200 hover:bg-slate-300 text-slate-800 text-sm font-semibold rounded-lg transition">
                Kembali
            </a>
        </div>
    </x-slot>

    <div class="py-10 bg-[#F8FAFC] min-h-screen">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 sm:p-8 rounded-2xl shadow-sm border border-slate-200">

                @if($errors->any())
                    <div class="mb-6 p-4 bg-red-50 border-l-4 border-red-500 text-red-900 rounded-xl text-sm">
                        <ul class="list-disc pl-5 space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('transaksi.store') }}" method="POST" class="space-y-5">
                    @csrf

                    <div>
                        <label for="nama_pelanggan" class="block text-sm font-medium text-slate-700">Nama Pelanggan</label>
                        <input type="text" name="nama_pelanggan" id="nama_pelanggan" value="{{ old('nama_pelanggan') }}" required
                               class="mt-1 block w-full rounded-xl border-slate-300 shadow-xs focus:border-teal-500 focus:ring-teal-500 text-sm">
                    </div>

                    <div>
                        <label for="no_hp" class="block text-sm font-medium text-slate-700">No. HP</label>
                        <input type="text" name="no_hp" id="no_hp" value="{{ old('no_hp') }}" required
                               class="mt-1 block w-full rounded-xl border-slate-300 shadow-xs focus:border-teal-500 focus:ring-teal-500 text-sm">
                    </div>

                    <div>
                        <label for="layanan_id" class="block text-sm font-medium text-slate-700">Pilih Layanan</label>
                        <select name="layanan_id" id="layanan_id" required
                                class="mt-1 block w-full rounded-xl border-slate-300 shadow-xs focus:border-teal-500 focus:ring-teal-500 text-sm">
                            <option value="" disabled selected>-- Pilih Layanan --</option>
                            @foreach($layanans as $layanan)
                                <option value="{{ $layanan->id }}" {{ old('layanan_id') == $layanan->id ? 'selected' : '' }}>
                                    {{ $layanan->nama_layanan }} ({{ $layanan->jenis_layanan }}) - Rp {{ number_format((float)$layanan->price, 0, ',', '.') }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="jumlah" class="block text-sm font-medium text-slate-700">Jumlah (Kg / Pcs)</label>
                        <input type="number" name="jumlah" id="jumlah" value="{{ old('jumlah', 1) }}" min="1" required
                               class="mt-1 block w-full rounded-xl border-slate-300 shadow-xs focus:border-teal-500 focus:ring-teal-500 text-sm">
                    </div>

                    <div>
                        <label for="status" class="block text-sm font-medium text-slate-700">Status</label>
                        <select name="status" id="status" required
                                class="mt-1 block w-full rounded-xl border-slate-300 shadow-xs focus:border-teal-500 focus:ring-teal-500 text-sm">
                            <option value="Pending" {{ old('status') == 'Pending' ? 'selected' : '' }}>Pending</option>
                            <option value="Diproses" {{ old('status', 'Diproses') == 'Diproses' ? 'selected' : '' }}>Diproses</option>
                            <option value="Selesai" {{ old('status') == 'Selesai' ? 'selected' : '' }}>Selesai</option>
                        </select>
                    </div>

                    <div class="pt-3 flex justify-end gap-3">
                        <a href="{{ route('transaksi.index') }}"
                           class="px-5 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-semibold rounded-xl transition">
                            Batal
                        </a>
                        <button type="submit"
                                class="px-5 py-2.5 bg-teal-600 hover:bg-teal-700 text-white text-sm font-semibold rounded-xl shadow-xs transition">
                            Simpan Transaksi
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>