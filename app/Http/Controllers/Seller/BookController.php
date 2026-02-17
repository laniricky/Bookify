<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BookController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'role:seller']);
    }

    public function index()
    {
        $seller = auth()->user()->seller;
        $books = $seller->books()->with('category')->latest()->paginate(15);

        return view('seller.books.index', compact('books'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('seller.books.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'description' => 'nullable|string',
            'isbn' => 'nullable|string|max:20',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'cover_image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $data = $request->except('cover_image');
        $data['seller_id'] = auth()->user()->seller->id;

        if ($request->hasFile('cover_image')) {
            $data['cover_image'] = $request->file('cover_image')->store('books', 'public');
        }

        Book::create($data);

        return redirect()->route('seller.books.index')->with('success', 'Book added successfully!');
    }

    public function edit(Book $book)
    {
        // Ensure seller owns this book
        if ($book->seller_id !== auth()->user()->seller->id) {
            abort(403);
        }

        $categories = Category::all();
        return view('seller.books.edit', compact('book', 'categories'));
    }

    public function update(Request $request, Book $book)
    {
        // Ensure seller owns this book
        if ($book->seller_id !== auth()->user()->seller->id) {
            abort(403);
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'description' => 'nullable|string',
            'isbn' => 'nullable|string|max:20',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'status' => 'required|in:active,inactive',
            'cover_image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $data = $request->except('cover_image');

        if ($request->hasFile('cover_image')) {
            // Delete old image
            if ($book->cover_image) {
                Storage::disk('public')->delete($book->cover_image);
            }
            $data['cover_image'] = $request->file('cover_image')->store('books', 'public');
        }

        $book->update($data);

        return redirect()->route('seller.books.index')->with('success', 'Book updated successfully!');
    }

    public function destroy(Book $book)
    {
        // Ensure seller owns this book
        if ($book->seller_id !== auth()->user()->seller->id) {
            abort(403);
        }

        if ($book->cover_image) {
            Storage::disk('public')->delete($book->cover_image);
        }

        $book->delete();

        return redirect()->route('seller.books.index')->with('success', 'Book deleted successfully!');
    }
}
