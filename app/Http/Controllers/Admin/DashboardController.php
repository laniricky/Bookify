<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Book;
use App\Models\Order;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'role:admin']);
    }

    public function index()
    {
        $totalUsers = User::where('role', 'buyer')->count();
        $totalSellers = User::where('role', 'seller')->count();
        $totalBooks = Book::count();
        $totalOrders = Order::count();

        $recentOrders = Order::with('user')->latest()->take(10)->get();
        $recentBooks = Book::with('seller.user')->latest()->take(10)->get();

        return view('admin.dashboard', compact(
            'totalUsers',
            'totalSellers',
            'totalBooks',
            'totalOrders',
            'recentOrders',
            'recentBooks'
        ));
    }
}
