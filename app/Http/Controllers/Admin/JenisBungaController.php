<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CategoriBunga;
use App\Models\JenisBunga;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class JenisBungaController extends Controller
{
    public function index()
    {
        $bungas = JenisBunga::with('kategori')->latest()->paginate(10);
        return view('admin.bunga.index', compact('bungas'));
    }

    public function create()
    {
        $kategoris = CategoriBunga::all();
        return view('admin.bunga.create', compact('kategoris'));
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
        ]);
        $data = $request->only('categori_id', 'nama_bunga', 'deskripsi', 'harga', 'stok');
        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('bunga', 'public');
        }
        JenisBunga::create($data);
        return redirect()->route('admin.bunga.index')->with('success', 'Bunga berhasil ditambahkan!');
    }

    public function edit(JenisBunga $bunga)
    {
        $kategoris = CategoriBunga::all();
        return view('admin.bunga.edit', compact('bunga', 'kategoris'));
    }

    public function update(Request $request, JenisBunga $bunga)
    {
        $request->validate([
            'categori_id' => 'required|exists:categori_bunga,id',
            'nama_bunga'  => 'required|string|max:100',
            'harga'       => 'required|numeric|min:0',
            'stok'        => 'required|integer|min:0',
            'gambar'      => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);
        $data = $request->only('categori_id', 'nama_bunga', 'deskripsi', 'harga', 'stok');
        if ($request->hasFile('gambar')) {
            if ($bunga->gambar) Storage::disk('public')->delete($bunga->gambar);
            $data['gambar'] = $request->file('gambar')->store('bunga', 'public');
        }
        $bunga->update($data);
        return redirect()->route('admin.bunga.index')->with('success', 'Bunga berhasil diperbarui!');
    }

    public function destroy(JenisBunga $bunga)
    {
        if ($bunga->gambar) Storage::disk('public')->delete($bunga->gambar);
        $bunga->delete();
        return redirect()->route('admin.bunga.index')->with('success', 'Bunga berhasil dihapus!');
    }
}