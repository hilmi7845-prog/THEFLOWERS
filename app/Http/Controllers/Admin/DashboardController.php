<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CategoriBunga;
use App\Models\JenisBunga;
use App\Models\Order;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'total_users'    => User::where('role', 'user')->count(),
            'total_bunga'    => JenisBunga::count(),
            'total_kategori' => CategoriBunga::count(),
            'total_orders'   => Order::count(),
            'orders_pending' => Order::where('status', 'pending')->count(),
            'orders_selesai' => Order::where('status', 'selesai')->count(),
            'recent_orders'  => Order::with('user', 'detailOrders')->latest()->take(5)->get(),
        ]);
    }
}