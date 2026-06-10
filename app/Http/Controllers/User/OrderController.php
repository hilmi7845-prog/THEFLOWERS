<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\DetailOrder;
use App\Models\JenisBunga;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::with('detailOrders.jenisBunga')
            ->where('user_id', auth()->id())
            ->latest()->paginate(10);
        return view('user.orders.index', compact('orders'));
    }

    public function create(Request $request)
    {
        $request->validate([
            'bunga_id' => 'required|exists:jenis_bunga,id',
            'jumlah'   => 'required|integer|min:1',
        ]);
        $bunga = JenisBunga::findOrFail($request->bunga_id);
        if ($request->jumlah > $bunga->stok) {
            return back()->with('error', 'Stok tidak mencukupi. Stok tersedia: ' . $bunga->stok);
        }
        return view('user.orders.create', compact('bunga'))->with('jumlah', $request->jumlah);
    }

    public function store(Request $request)
    {
        $request->validate([
            'bunga_id'          => 'required|exists:jenis_bunga,id',
            'jumlah'            => 'required|integer|min:1',
            'alamat_pengiriman' => 'required|string|max:500',
            'metode_pembayaran' => 'required|in:transfer,cod',
        ], [
            'alamat_pengiriman.required' => 'Alamat pengiriman wajib diisi.',
            'metode_pembayaran.required' => 'Metode pembayaran wajib dipilih.',
        ]);

        $bunga = JenisBunga::findOrFail($request->bunga_id);
        if ($request->jumlah > $bunga->stok) {
            return back()->with('error', 'Stok tidak mencukupi.')->withInput();
        }

        DB::transaction(function () use ($request, $bunga) {
            $total = $bunga->harga * $request->jumlah;
            $order = Order::create([
                'user_id'           => auth()->id(),
                'kode_order'        => Order::generateKodeOrder(),
                'alamat_pengiriman' => $request->alamat_pengiriman,
                'metode_pembayaran' => $request->metode_pembayaran,
                'status'            => 'pending',
                'status_pembayaran' => 'belum_bayar',
            ]);
            DetailOrder::create([
                'order_id'       => $order->id,
                'jenis_bunga_id' => $bunga->id,
                'jumlah'         => $request->jumlah,
                'harga_satuan'   => $bunga->harga,
                'total_belanja'  => $total,
                'total_bayar'    => $total,
            ]);
            $bunga->decrement('stok', $request->jumlah);
        });

        return redirect()->route('user.orders.index')->with('success', 'Pesanan berhasil dibuat!');
    }

    public function show(Order $order)
    {
        if ($order->user_id !== auth()->id()) abort(403);
        $order->load('detailOrders.jenisBunga');
        return view('user.orders.show', compact('order'));
    }

    public function cancel(Order $order)
    {
        if ($order->user_id !== auth()->id()) abort(403);
        if (!in_array($order->status, ['pending', 'diproses'])) {
            return back()->with('error', 'Pesanan tidak dapat dibatalkan.');
        }
        DB::transaction(function () use ($order) {
            foreach ($order->detailOrders as $detail) {
                $detail->jenisBunga->increment('stok', $detail->jumlah);
            }
            $order->update(['status' => 'dibatalkan']);
        });
        return back()->with('success', 'Pesanan berhasil dibatalkan.');
    }
}