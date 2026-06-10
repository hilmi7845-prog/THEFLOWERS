<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::with('user', 'detailOrders.jenisBunga')->latest()->paginate(10);
        return view('admin.orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        $order->load('user', 'detailOrders.jenisBunga');
        return view('admin.orders.show', compact('order'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $request->validate(['status' => 'required|in:pending,diproses,dikirim,selesai,dibatalkan']);
        $order->update(['status' => $request->status]);
        return back()->with('success', 'Status order berhasil diperbarui!');
    }

    public function updatePembayaran(Request $request, Order $order)
    {
        $request->validate(['status_pembayaran' => 'required|in:belum_bayar,sudah_bayar']);
        $order->update(['status_pembayaran' => $request->status_pembayaran]);
        return back()->with('success', 'Status pembayaran berhasil diperbarui!');
    }
}