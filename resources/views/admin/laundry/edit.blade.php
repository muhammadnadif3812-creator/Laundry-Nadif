<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Edit Layanan: {{ $layanan->nama_layanan }}
            </h2>
            <a href="{{ route('layanan.index') }}"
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

                <form action="{{ route('layanan.update', $layanan->id) }}" method="POST" enctype="multipart/form-data" class="space-y-5">
                    @csrf
                    @method('PUT')

                    <div>
                        <label for="nama_layanan" class="block text-sm font-medium text-slate-700">Nama Layanan</label>
                        <input type="text" name="nama_layanan" id="nama_layanan" value="{{ old('nama_layanan', $layanan->nama_layanan) }}" required
                               class="mt-1 block w-full rounded-xl border-slate-300 shadow-xs focus:border-teal-500 focus:ring-teal-500 text-sm">
                    </div>

                    <div>
                        <label for="jenis_layanan" class="block text-sm font-medium text-slate-700">Jenis Paket</label>
                        <select name="jenis_layanan" id="jenis_layanan" required
                                class="mt-1 block w-full rounded-xl border-slate-300 shadow-xs focus:border-teal-500 focus:ring-teal-500 text-sm">
                            <option value="Reguler" {{ old('jenis_layanan', $layanan->jenis_layanan) == 'Reguler' ? 'selected' : '' }}>Reguler</option>
                            <option value="Ekspress" {{ old('jenis_layanan', $layanan->jenis_layanan) == 'Ekspress' ? 'selected' : '' }}>Ekspress</option>
                            <option value="Superkilat" {{ old('jenis_layanan', $layanan->jenis_layanan) == 'Superkilat' ? 'selected' : '' }}>Superkilat</option>
                        </select>
                    </div>

                    <div>
                        <label for="price" class="block text-sm font-medium text-slate-700">Harga (Rp)</label>
                        <input type="number" name="price" id="price" value="{{ old('price', $layanan->price) }}" min="0" required
                               class="mt-1 block w-full rounded-xl border-slate-300 shadow-xs focus:border-teal-500 focus:ring-teal-500 text-sm">
                    </div>

                    <div>
                        <label for="image" class="block text-sm font-medium text-slate-700">Ganti Gambar Layanan (Opsional)</label>
                        @if($layanan->image)
                            <div class="mt-2 mb-3">
                                <img src="{{ asset($layanan->image) }}"
                                     alt="{{ $layanan->nama_layanan }}"
                                     style="width: 80px; height: 80px; object-fit: cover;"
                                     class="rounded-xl border border-slate-200">
                            </div>
                        @endif
                        <input type="file" name="image" id="image" accept="image/*"
                               class="mt-1 block w-full text-sm text-slate-600 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-teal-50 file:text-teal-700 hover:file:bg-teal-100">
                    </div>

                    <div class="pt-3 flex justify-end gap-3">
                        <a href="{{ route('layanan.index') }}"
                           class="px-5 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-semibold rounded-xl transition">
                            Batal
                        </a>
                        <button type="submit"
                                class="px-5 py-2.5 bg-teal-600 hover:bg-teal-700 text-white text-sm font-semibold rounded-xl shadow-xs transition">
                            Update Layanan
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>