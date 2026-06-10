<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\JenisBunga;
use App\Models\CategoriBunga;
use Illuminate\Http\Request;

class FlowerController extends Controller
{
    public function index(Request $request)
    {
        $query = JenisBunga::with('kategori')->where('stok', '>', 0);

        if ($request->kategori) {
            $query->where('categori_id', $request->kategori);
        }

        if ($request->search) {
            $query->where('nama_bunga', 'like', '%' . $request->search . '%');
        }

        $flowers    = $query->latest()->paginate(12)->withQueryString();
        $categories = CategoriBunga::all();

        return view('user.flowers.index', compact('flowers', 'categories'));
    }

    public function show(JenisBunga $flower)
    {
        $related = JenisBunga::where('categori_id', $flower->categori_id)
                             ->where('id', '!=', $flower->id)
                             ->where('stok', '>', 0)
                             ->take(4)
                             ->get();

        return view('user.flowers.show', compact('flower', 'related'));
    }
}