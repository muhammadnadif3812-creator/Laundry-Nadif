<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use App\Models\Layanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TransaksiController extends Controller
{
    public function index()
    {
        $transaksis = Transaksi::with('layanan')->latest()->get();

        return view('kasir.index', compact('transaksis'));
    }

    public function create()
    {
        $layanans = Layanan::all();

        return view('kasir.create', compact('layanans'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'layanan_id'     => 'required|exists:layanans,id',
            'jumlah'         => 'nullable|integer|min:1',
            'nama_pelanggan' => 'nullable|string|max:255',
            'no_hp'          => 'required|string|max:20',
            'status'         => 'nullable|in:Pending,Diproses,Selesai',
        ], [
            'jumlah.min'     => 'Jumlah pesanan minimal 1.',
            'no_hp.required' => 'Nomor WhatsApp wajib diisi.',
        ]);

        $user    = Auth::user();
        $layanan = Layanan::findOrFail($validated['layanan_id']);
        $jumlah  = $validated['jumlah'] ?? 1;

        $hargaSatuan = (int) preg_replace('/[^0-9]/', '', $layanan->price);
        $totalHarga  = $hargaSatuan * $jumlah;

        Transaksi::create([
            'user_id'        => $user->id,
            'layanan_id'     => $layanan->id,
            'nama_pelanggan' => $validated['nama_pelanggan'] ?? $user->name,
            'no_hp'          => $validated['no_hp'],
            'total_harga'    => (string) $totalHarga,
            'status'         => $validated['status'] ?? ($user->role === 'kasir' ? 'Diproses' : 'Pending'),
        ]);

        if ($user->role === 'user') {
            return back()->with('success', 'Pesanan berhasil dikirim! (' . $layanan->nama_layanan . ' x' . $jumlah . ')');
        }

        return redirect()->route('transaksi.index')->with('success', 'Transaksi baru berhasil ditambahkan.');
    }

    public function edit(Transaksi $transaksi)
    {
        $layanans = Layanan::all();

        return view('kasir.edit', compact('transaksi', 'layanans'));
    }

    public function update(Request $request, Transaksi $transaksi)
    {
        $validated = $request->validate([
            'layanan_id'     => 'required|exists:layanans,id',
            'nama_pelanggan' => 'required|string|max:255',
            'no_hp'          => 'required|string|max:20',
            'total_harga'    => 'required|numeric|min:0',
            'status'         => 'required|in:Pending,Diproses,Selesai',
        ]);

        $transaksi->update($validated);

        return redirect()->route('transaksi.index')->with('success', 'Data transaksi berhasil diperbarui.');
    }

    public function destroy(Transaksi $transaksi)
    {
        $transaksi->delete();

        return back()->with('success', 'Transaksi berhasil dihapus.');
    }
}