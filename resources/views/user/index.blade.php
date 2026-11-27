<x-app-layout>
    <div class="py-12 bg-[#F8FAFC] min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- Notifikasi Sukses / Error --}}
            @if(session('success'))
                <div class="mb-6 p-4 bg-teal-50 border-l-4 border-teal-500 text-teal-900 rounded-xl shadow-sm text-sm font-medium">
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="mb-6 p-4 bg-red-50 border-l-4 border-red-500 text-red-900 rounded-xl shadow-sm text-sm">
                    <ul class="list-disc pl-5 space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Judul Halaman --}}
            <div class="text-center max-w-xl mx-auto mb-10">
                <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight">
                    Daftar Layanan Laundry
                </h1>
                <p class="mt-2 text-sm text-slate-500">
                    Pilih jenis layanan laundry sesuai kebutuhan Anda
                </p>
            </div>

            {{-- Grid Kotak Informasi Jenis Layanan --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-5">
                @forelse ($layanans ?? [] as $layanan)
                    @php
                        $badgeColor = match($layanan->jenis_layanan) {
                            'Superkilat' => 'bg-rose-50 text-rose-700 ring-1 ring-inset ring-rose-600/20',
                            'Ekspress'   => 'bg-amber-50 text-amber-700 ring-1 ring-inset ring-amber-600/20',
                            default      => 'bg-teal-50 text-teal-700 ring-1 ring-inset ring-teal-600/20',
                        };
                    @endphp

                    <div class="bg-white rounded-2xl border border-slate-200 p-5 flex flex-col justify-between shadow-xs hover:shadow-md hover:border-teal-300 transition duration-200">
                        <div>
                            <div class="flex items-center gap-3.5">
                                @if($layanan->image)
                                    <img src="{{ asset($layanan->image) }}"
                                         alt="{{ $layanan->nama_layanan }}"
                                         style="width: 64px; height: 64px; object-fit: cover;"
                                         class="rounded-xl shrink-0 border border-slate-100">
                                @else
                                    <div style="width: 64px; height: 64px;"
                                         class="rounded-xl bg-slate-100 flex items-center justify-center text-slate-400 text-xs font-medium shrink-0">
                                        No Image
                                    </div>
                                @endif

                                <div class="min-w-0 flex-1">
                                    <span class="inline-flex items-center px-2 py-0.5 text-[11px] font-semibold rounded-md mb-1 {{ $badgeColor }}">
                                        {{ $layanan->jenis_layanan }}
                                    </span>

                                    <h2 class="text-base font-bold text-slate-900 truncate" title="{{ $layanan->nama_layanan }}">
                                        {{ $layanan->nama_layanan }}
                                    </h2>

                                    <p class="text-teal-600 font-bold text-sm mt-0.5">
                                        Rp {{ is_numeric($layanan->price) ? number_format((float)$layanan->price, 0, ',', '.') : $layanan->price }}
                                    </p>
                                </div>
                            </div>

                            <p class="text-xs text-slate-500 mt-3.5 leading-relaxed">
                                @if($layanan->jenis_layanan === 'Superkilat')
                                    Cuci & setrika ekspres selesai dalam hitungan jam, bersih, rapi, dan wangi.
                                @elseif($layanan->jenis_layanan === 'Ekspress')
                                    Pengerjaan cepat selesai dalam 1 hari dengan hasil bersih dan harum.
                                @else
                                    Layanan cuci reguler hemat (2–3 hari), bersih maksimal dan aman untuk pakaian.
                                @endif
                            </p>
                        </div>

                        {{-- Input Jumlah, No. WhatsApp & Tombol Pesan --}}
                        <div class="mt-5 pt-4 border-t border-slate-100">
                            <form action="{{ route('user.pesan') }}" method="POST"
                                  onsubmit="if(this.jumlah.value <= 0){ alert('Masukkan jumlah minimal 1 terlebih dahulu!'); return false; }"
                                  class="flex flex-col gap-3">
                                @csrf
                                <input type="hidden" name="layanan_id" value="{{ $layanan->id }}">

                                <div class="flex items-center justify-between gap-2">
                                    <label for="jumlah-{{ $layanan->id }}" class="text-xs font-medium text-slate-600">Jumlah:</label>
                                    <input type="number" name="jumlah" id="jumlah-{{ $layanan->id }}" value="0" min="0" required
                                        class="w-24 text-center rounded-lg border-slate-300 bg-slate-50 text-sm font-semibold text-slate-900 focus:border-teal-500 focus:bg-white focus:ring-teal-500 py-1.5">
                                </div>

                                <div>
                                    <label for="no-hp-{{ $layanan->id }}" class="block text-xs font-medium text-slate-600 mb-1">No. WhatsApp:</label>
                                    <input type="tel" name="no_hp" id="no-hp-{{ $layanan->id }}" value="{{ old('no_hp') }}" placeholder="Contoh: 081234567890" required
                                        class="w-full rounded-lg border-slate-300 bg-slate-50 text-xs text-slate-900 focus:border-teal-500 focus:bg-white focus:ring-teal-500 py-2 px-3">
                                </div>

                                <button type="submit"
                                    class="w-full py-2 px-4 bg-teal-600 hover:bg-teal-700 text-white font-semibold rounded-xl transition text-xs tracking-wide shadow-xs">
                                    Pesan
                                </button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full text-center py-12 bg-white rounded-2xl border border-slate-200 text-sm text-slate-500">
                        Belum ada layanan yang tersedia saat ini.
                    </div>
                @endforelse
            </div>

        </div>
    </div>
</x-app-layout>