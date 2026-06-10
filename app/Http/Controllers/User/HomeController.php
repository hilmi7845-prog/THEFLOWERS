<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\CategoriBunga;
use App\Models\JenisBunga;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $query = JenisBunga::with('kategori')->where('stok', '>', 0);

        if ($request->filled('kategori')) {
            $query->where('categori_id', $request->kategori);
        }

        if ($request->filled('search')) {
            $query->where('nama_bunga', 'like', '%' . $request->search . '%');
        }

        $bungas    = $query->latest()->paginate(12)->withQueryString();
        $kategoris = CategoriBunga::withCount('jenisBunga')->get();

        return view('user.home', compact('bungas', 'kategoris'));
    }

    public function detail(JenisBunga $bunga)
    {
        $bunga->load('kategori');
        $related = JenisBunga::where('categori_id', $bunga->categori_id)
            ->where('id', '!=', $bunga->id)
            ->where('stok', '>', 0)
            ->take(4)->get();

        return view('user.detail', compact('bunga', 'related'));
    }
}