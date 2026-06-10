<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JenisBunga;
use App\Models\CategoriBunga;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class FlowerController extends Controller
{
    public function index()
    {
        $flowers = JenisBunga::with('kategori')->latest()->paginate(10);
        return view('admin.flowers.index', compact('flowers'));
    }

    public function create()
    {
        $categories = CategoriBunga::all();
        return view('admin.flowers.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'categori_id' => 'required|exists:categori_bunga,id',
            'nama_bunga'  => 'required|string|max:100',
            'deskripsi'   => 'nullable|string|max:500',
            'harga'       => 'required|numeric|min:0',
            'stok'        => 'required|integer|min:0',
            'gambar'      => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ], [
            'categori_id.required' => 'Kategori wajib dipilih.',
            'nama_bunga.required'  => 'Nama bunga wajib diisi.',
            'harga.required'       => 'Harga wajib diisi.',
            'harga.numeric'        => 'Harga harus berupa angka.',
            'stok.required'        => 'Stok wajib diisi.',
            'gambar.image'         => 'File harus berupa gambar.',
            'gambar.max'           => 'Ukuran gambar maksimal 2MB.',
        ]);

        $data = $request->only('categori_id', 'nama_bunga', 'deskripsi', 'harga', 'stok');

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('bunga', 'public');
        }

        JenisBunga::create($data);

        return redirect()->route('admin.flowers.index')->with('success', 'Bunga berhasil ditambahkan.');
    }

    public function edit(JenisBunga $flower)
    {
        $categories = CategoriBunga::all();
        return view('admin.flowers.edit', compact('flower', 'categories'));
    }

    public function update(Request $request, JenisBunga $flower)
    {
        $request->validate([
            'categori_id' => 'required|exists:categori_bunga,id',
            'nama_bunga'  => 'required|string|max:100',
            'deskripsi'   => 'nullable|string|max:500',
            'harga'       => 'required|numeric|min:0',
            'stok'        => 'required|integer|min:0',
            'gambar'      => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $data = $request->only('categori_id', 'nama_bunga', 'deskripsi', 'harga', 'stok');

        if ($request->hasFile('gambar')) {
            if ($flower->gambar) {
                Storage::disk('public')->delete($flower->gambar);
            }
            $data['gambar'] = $request->file('gambar')->store('bunga', 'public');
        }

        $flower->update($data);

        return redirect()->route('admin.flowers.index')->with('success', 'Bunga berhasil diperbarui.');
    }

    public function destroy(JenisBunga $flower)
    {
        if ($flower->gambar) {
            Storage::disk('public')->delete($flower->gambar);
        }
        $flower->delete();
        return redirect()->route('admin.flowers.index')->with('success', 'Bunga berhasil dihapus.');
    }
}