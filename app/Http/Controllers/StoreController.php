<?php

namespace App\Http\Controllers;

use App\Models\Seller;
use App\Models\Book;
use Illuminate\Http\Request;

class StoreController extends Controller
{
    /**
     * Display a listing of sellers (Bookstores).
     */
    public function index(Request $request)
    {
        $query = Seller::with('user')->where('status', 'active');

        // Search by store name or owner name
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('business_name', 'like', '%' . $search . '%')
                  ->orWhereHas('user', function ($uq) use ($search) {
                      $uq->where('name', 'like', '%' . $search . '%');
                  });
            });
        }

        $sellers = $query->paginate(12);

        return view('marketplace.stores.index', compact('sellers'));
    }

    /**
     * Display the specified seller's bookstore.
     */
    public function show(Seller $seller)
    {
        // Ensure seller is active
        if ($seller->status !== 'active') {
            abort(404);
        }

        $seller->load('user');

        // Get seller's active books
        $books = $seller->books()
            ->with('category')
            ->active() // Assuming 'active' scope exists on Book model from previous context
            ->latest()
            ->paginate(12);

        return view('marketplace.stores.show', compact('seller', 'books'));
    }
}
