<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'role:seller']);
    }

    public function index()
    {
        $seller = auth()->user()->seller;
        
        $totalBooks = $seller->books()->count();
        $totalOrders = $seller->orderItems()->distinct('order_id')->count('order_id');
        $recentOrders = $seller->orderItems()
            ->with(['order.user', 'book'])
            ->latest()
            ->take(10)
            ->get()
            ->groupBy('order_id');

        return view('seller.dashboard', compact('seller', 'totalBooks', 'totalOrders', 'recentOrders'));
    }
}
