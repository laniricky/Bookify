<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'role:seller']);
    }

    public function index()
    {
        $seller = auth()->user()->seller;
        
        $orders = $seller->orderItems()
            ->with(['order.user', 'book'])
            ->latest()
            ->get()
            ->groupBy('order_id');

        return view('seller.orders', compact('orders'));
    }
}
