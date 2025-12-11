<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Order;
use App\Models\User;

class AdminController extends Controller
{
    public function dashboard()
    {
        // Mengambil data ringkasan untuk dashboard
        $totalProducts = Product::count();
        $totalOrders = Order::count();
        $totalRevenue = Order::where('status', 'paid')->sum('total_price'); // Asumsi status 'paid'
        $totalUsers = User::where('role', 'customer')->count();

        return view('admin.dashboard', compact('totalProducts', 'totalOrders', 'totalRevenue', 'totalUsers'));
    }
}
