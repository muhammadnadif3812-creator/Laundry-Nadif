<?php

namespace App\Http\Controllers;

use App\Models\Layanan;
use Illuminate\Http\Request;

class LayananController extends Controller
{
    public function index()
    {
        $layanans = Layanan::latest()->get();

        return view('admin.laundry.index', compact('layanans'));
    }

    public function create()
    {
        return view('admin.laundry.create');
    }

    public function store(Request $request)
    {
        $validated =$request->validate([
            'nama_layanan'  => 'required|string|max:255',
            'jenis_layanan' => 'required|in:Reguler,Ekspress,Superkilat',
            'price'         => 'required|numeric|min:0',
            'image'         => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $file =$request->file('image');
            $filename = time() . '_' . preg_replace('/\s+/', '_', $file->getClientOriginalName());
            $file->move(public_path('uploads/layanan'),$filename);
            $validated['image'] = 'uploads/layanan/' .$filename;
        }

        Layanan::create($validated);

        return redirect()->route('layanan.index')->with('success', 'Layanan baru berhasil ditambahkan.');
    }

    public function edit(Layanan $layanan)
    {
        return view('admin.laundry.edit', compact('layanan'));
    }

    public function update(Request $request, Layanan$layanan)
    {
        $validated =$request->validate([
            'nama_layanan'  => 'required|string|max:255',
            'jenis_layanan' => 'required|in:Reguler,Ekspress,Superkilat',
            'price'         => 'required|numeric|min:0',
            'image'         => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        if ($request->hasFile('image')) {
            if ($layanan->image && file_exists(public_path($layanan->image))) {
                unlink(public_path($layanan->image));
            }
            $file =$request->file('image');
            $filename = time() . '_' . preg_replace('/\s+/', '_', $file->getClientOriginalName());
            $file->move(public_path('uploads/layanan'),$filename);
            $validated['image'] = 'uploads/layanan/' .$filename;
        }

        $layanan->update($validated);

        return redirect()->route('layanan.index')->with('success', 'Data layanan berhasil diperbarui.');
    }

    public function destroy(Layanan $layanan)
    {
        if ($layanan->image && file_exists(public_path($layanan->image))) {
            unlink(public_path($layanan->image));
        }

        $layanan->delete();

        return back()->with('success', 'Layanan berhasil dihapus.');
    }
}