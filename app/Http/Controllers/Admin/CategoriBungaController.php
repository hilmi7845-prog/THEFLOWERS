<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CategoriBunga;
use Illuminate\Http\Request;

class CategoriBungaController extends Controller
{
    public function index()
    {
        $kategoris = CategoriBunga::withCount('jenisBunga')->latest()->paginate(10);
        return view('admin.kategori.index', compact('kategoris'));
    }

    public function create()
    {
        return view('admin.kategori.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_kategori' => 'required|string|max:100|unique:categori_bunga,nama_kategori',
            'deskripsi'     => 'nullable|string|max:500',
        ]);
        CategoriBunga::create($request->only('nama_kategori', 'deskripsi'));
        return redirect()->route('admin.kategori.index')->with('success', 'Kategori berhasil ditambahkan!');
    }

    public function edit(CategoriBunga $kategori)
    {
        return view('admin.kategori.edit', compact('kategori'));
    }

    public function update(Request $request, CategoriBunga $kategori)
    {
        $request->validate([
            'nama_kategori' => 'required|string|max:100|unique:categori_bunga,nama_kategori,' . $kategori->id,
            'deskripsi'     => 'nullable|string|max:500',
        ]);
        $kategori->update($request->only('nama_kategori', 'deskripsi'));
        return redirect()->route('admin.kategori.index')->with('success', 'Kategori berhasil diperbarui!');
    }

    public function destroy(CategoriBunga $kategori)
    {
        if ($kategori->jenisBunga()->count() > 0) {
            return back()->with('error', 'Kategori tidak bisa dihapus karena masih ada bunga terkait.');
        }
        $kategori->delete();
        return redirect()->route('admin.kategori.index')->with('success', 'Kategori berhasil dihapus!');
    }
}