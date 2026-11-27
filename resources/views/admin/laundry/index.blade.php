<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Data Layanan Laundry
            </h2>
            <a href="{{ route('layanan.create') }}"
               class="px-4 py-2 bg-teal-600 hover:bg-teal-700 text-white text-sm font-semibold rounded-lg shadow-xs transition">
                + Tambah Layanan
            </a>
        </div>
    </x-slot>

    <div class="py-10 bg-[#F8FAFC] min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if(session('success'))
                <div class="mb-6 p-4 bg-teal-50 border-l-4 border-teal-500 text-teal-900 rounded-xl shadow-sm text-sm font-medium">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-2xl border border-slate-200">
                <div class="p-6 text-gray-900 overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead class="bg-slate-50 text-slate-600 uppercase text-xs">
                            <tr>
                                <th class="p-4 border-b">No</th>
                                <th class="p-4 border-b">Gambar</th>
                                <th class="p-4 border-b">Nama Layanan</th>
                                <th class="p-4 border-b">Jenis Paket</th>
                                <th class="p-4 border-b">Harga</th>
                                <th class="p-4 border-b text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y text-sm">
                            @forelse($layanans as $index =>$layanan)
                                <tr class="hover:bg-slate-50">
                                    <td class="p-4 font-medium text-slate-700">{{ $index + 1 }}</td>
                                    <td class="p-4">
                                        @if($layanan->image)
                                            <img src="{{ asset($layanan->image) }}"
                                                 alt="{{ $layanan->nama_layanan }}"
                                                 style="width: 48px; height: 48px; object-fit: cover;"
                                                 class="rounded-lg border border-slate-200 shrink-0">
                                        @else
                                            <div style="width: 48px; height: 48px;"
                                                 class="rounded-lg bg-slate-100 flex items-center justify-center text-slate-400 text-[10px]">
                                                No Img
                                            </div>
                                        @endif
                                    </td>
                                    <td class="p-4 font-semibold text-slate-900">{{ $layanan->nama_layanan }}</td>
                                    <td class="p-4">
                                        @if($layanan->jenis_layanan === 'Superkilat')
                                            <span class="bg-rose-100 text-rose-800 text-xs font-bold px-3 py-1 rounded-full">Superkilat</span>
                                        @elseif($layanan->jenis_layanan === 'Ekspress')
                                            <span class="bg-amber-100 text-amber-800 text-xs font-bold px-3 py-1 rounded-full">Ekspress</span>
                                        @else
                                            <span class="bg-teal-100 text-teal-800 text-xs font-bold px-3 py-1 rounded-full">Reguler</span>
                                        @endif
                                    </td>
                                    <td class="p-4 font-bold text-teal-600">
                                        Rp {{ is_numeric($layanan->price) ? number_format((float)$layanan->price, 0, ',', '.') :$layanan->price }}
                                    </td>
                                    <td class="p-4 text-center">
                                        <div class="flex items-center justify-center gap-2">
                                            <a href="{{ route('layanan.edit', $layanan->id) }}"
                                               class="px-3 py-1.5 bg-amber-500 hover:bg-amber-600 text-white text-xs font-semibold rounded-lg transition">
                                                Edit
                                            </a>

                                            <form action="{{ route('layanan.destroy', $layanan->id) }}" method="POST"
                                                  onsubmit="return confirm('Yakin ingin menghapus layanan ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                        class="px-3 py-1.5 bg-rose-600 hover:bg-rose-700 text-white text-xs font-semibold rounded-lg transition">
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="p-8 text-center text-slate-500">
                                        Belum ada data layanan.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>