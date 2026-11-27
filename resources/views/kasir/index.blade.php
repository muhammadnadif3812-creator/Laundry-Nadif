<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Data Transaksi Laundry
            </h2>
            <a href="{{ route('transaksi.create') }}"
               class="px-4 py-2 bg-teal-600 hover:bg-teal-700 text-white text-sm font-semibold rounded-lg shadow-xs transition">
                + Tambah Transaksi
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
                                <th class="p-4 border-b">Pelanggan</th>
                                <th class="p-4 border-b">No. HP</th>
                                <th class="p-4 border-b">Layanan</th>
                                <th class="p-4 border-b">Total Harga</th>
                                <th class="p-4 border-b text-center">Status</th>
                                <th class="p-4 border-b text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y text-sm">
                            @forelse($transaksis as $index => $transaksi)
                                <tr class="hover:bg-slate-50">
                                    <td class="p-4 font-medium text-slate-700">{{ $index + 1 }}</td>
                                    <td class="p-4 font-semibold text-slate-900">{{ $transaksi->nama_pelanggan }}</td>
                                    <td class="p-4 text-slate-600">{{ $transaksi->no_hp }}</td>
                                    <td class="p-4">
                                        <div class="font-semibold text-slate-800">{{ $transaksi->layanan->nama_layanan ?? '-' }}</div>
                                        <span class="text-xs text-slate-500">{{ $transaksi->layanan->jenis_layanan ?? '-' }}</span>
                                    </td>
                                    <td class="p-4 font-bold text-teal-600">
                                        Rp {{ is_numeric($transaksi->total_harga) ? number_format((float)$transaksi->total_harga, 0, ',', '.') : $transaksi->total_harga }}
                                    </td>
                                    <td class="p-4 text-center">
                                        @if($transaksi->status === 'Pending')
                                            <span class="bg-yellow-100 text-yellow-800 text-xs font-bold px-3 py-1 rounded-full">Pending</span>
                                        @elseif($transaksi->status === 'Diproses')
                                            <span class="bg-blue-100 text-blue-800 text-xs font-bold px-3 py-1 rounded-full">Diproses</span>
                                        @else
                                            <span class="bg-green-100 text-green-800 text-xs font-bold px-3 py-1 rounded-full">Selesai</span>
                                        @endif
                                    </td>
                                    <td class="p-4 text-center">
                                        <div class="flex items-center justify-center gap-2">
                                            <a href="{{ route('transaksi.edit', $transaksi->id) }}"
                                               class="px-3 py-1.5 bg-amber-500 hover:bg-amber-600 text-white text-xs font-semibold rounded-lg transition">
                                                Edit
                                            </a>

                                            <form action="{{ route('transaksi.destroy', $transaksi->id) }}" method="POST"
                                                  onsubmit="return confirm('Yakin ingin menghapus transaksi ini?')">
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
                                    <td colspan="7" class="p-8 text-center text-slate-500">
                                        Belum ada data transaksi.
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