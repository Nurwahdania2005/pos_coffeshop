<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $today = today();

        $omzetHariIni = Order::whereDate('created_at', $today)->where('status', 'selesai')->sum('total');
        $transaksiHariIni = Order::whereDate('created_at', $today)->where('status', 'selesai')->count();

        $menuTerlaris = OrderItem::select('nama_menu', DB::raw('SUM(qty) as total_qty'))
            ->whereHas('order', fn ($q) => $q->where('status', 'selesai'))
            ->groupBy('nama_menu')
            ->orderByDesc('total_qty')
            ->limit(5)
            ->get();

        $orderTerbaru = Order::with('customer', 'kasir')->latest()->limit(10)->get();

        return view('admin.dashboard', compact('omzetHariIni', 'transaksiHariIni', 'menuTerlaris', 'orderTerbaru'));
    }
}
