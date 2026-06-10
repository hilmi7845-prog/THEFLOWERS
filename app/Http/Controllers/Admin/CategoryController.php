<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CategoriBunga;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = CategoriBunga::withCount('jenisBunga')->latest()->paginate(10);
        return view('admin.categories.index', compact('categories'));
    }

    public function create()
    {
        return view('admin.categories.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_kategori' => 'required|string|max:100|unique:categori_bunga,nama_kategori',
            'deskripsi'     => 'nullable|string|max:255',
        ], [
            'nama_kategori.required' => 'Nama kategori wajib diisi.',
            'nama_kategori.unique'   => 'Nama kategori sudah ada.',
        ]);

        CategoriBunga::create($request->only('nama_kategori', 'deskripsi'));

        return redirect()->route('admin.categories.index')->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function edit(CategoriBunga $category)
    {
        return view('admin.categories.edit', compact('category'));
    }

    public function update(Request $request, CategoriBunga $category)
    {
        $request->validate([
            'nama_kategori' => 'required|string|max:100|unique:categori_bunga,nama_kategori,' . $category->id,
            'deskripsi'     => 'nullable|string|max:255',
        ], [
            'nama_kategori.required' => 'Nama kategori wajib diisi.',
            'nama_kategori.unique'   => 'Nama kategori sudah ada.',
        ]);

        $category->update($request->only('nama_kategori', 'deskripsi'));

        return redirect()->route('admin.categories.index')->with('success', 'Kategori berhasil diperbarui.');
    }

    public function destroy(CategoriBunga $category)
    {
        if ($category->jenisBunga()->count() > 0) {
            return back()->with('error', 'Kategori tidak bisa dihapus karena masih memiliki bunga.');
        }

        $category->delete();
        return redirect()->route('admin.categories.index')->with('success', 'Kategori berhasil dihapus.');
    }
}