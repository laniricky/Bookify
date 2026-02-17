@extends('layouts.app')

@section('title', 'Home')

@section('content')
<!-- Hero Section -->
<div class="bg-gradient-to-r from-primary-600 to-primary-800 text-white">
    <div class="max-w-7xl mx-auto px-4 py-20">
        <div class="text-center">
            <h1 class="text-5xl font-bold font-serif mb-6 text-white">Welcome to Bookify</h1>
            <p class="text-xl mb-8 text-primary-100 font-light">Discover amazing books from trusted sellers worldwide</p>
            <div class="flex justify-center gap-4">
                <a href="{{ route('marketplace.index') }}" class="bg-white text-primary-600 px-8 py-3 rounded-lg font-semibold hover:bg-gray-100 transition transform hover:scale-105">
                    Browse Books
                </a>
                @guest
                    <a href="{{ route('seller.register') }}" class="border-2 border-white text-white px-8 py-3 rounded-lg font-semibold hover:bg-white hover:text-primary-600 transition transform hover:scale-105">
                        Start Selling
                    </a>
                @endguest
            </div>
        </div>
    </div>
</div>

<!-- Featured Books -->
<div class="max-w-7xl mx-auto px-4 py-16">
    <h2 class="text-3xl font-bold font-serif mb-8 text-primary-900">Featured Books</h2>
    
    @if($featuredBooks->count() > 0)
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($featuredBooks as $book)
                <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition transform hover:-translate-y-1">
                    <div class="h-64 bg-gray-200 flex items-center justify-center">
                        @if($book->cover_image)
                            <img src="{{ $book->cover_url }}" alt="{{ $book->title }}" class="h-full w-full object-cover">
                        @else
                            <div class="text-6xl">📖</div>
                        @endif
                    </div>
                    <div class="p-4">
                        <h3 class="font-bold text-lg mb-1 text-gray-800 truncate">{{ $book->title }}</h3>
                        <p class="text-sm text-gray-600 mb-2">by {{ $book->author }}</p>
                        <p class="text-xs text-gray-500 mb-2">{{ $book->category->name }}</p>
                        <div class="flex items-center justify-between">
                            <span class="text-xl font-bold text-primary-600">${{ number_format($book->price, 2) }}</span>
                            <a href="{{ route('marketplace.show', $book) }}" class="bg-primary-600 text-white px-4 py-2 rounded text-sm hover:bg-primary-700 transition">
                                View
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <p class="text-gray-600">No books available yet.</p>
    @endif

    <div class="text-center mt-8">
        <a href="{{ route('marketplace.index') }}" class="inline-block bg-gold-500 text-white px-6 py-3 rounded-lg font-semibold hover:bg-gold-600 transition shadow-md">
            View All Books  →
        </a>
    </div>
</div>

<!-- Categories -->
<div class="bg-gold-50 py-16">
    <div class="max-w-7xl mx-auto px-4">
        <h2 class="text-3xl font-bold font-serif mb-8 text-primary-900">Browse by Category</h2>
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4">
            @foreach($categories as $category)
                <a href="{{ route('marketplace.index', ['category' => $category->id]) }}" class="bg-white p-6 rounded-lg shadow hover:shadow-md transition text-center">
                    <h3 class="font-semibold text-gray-800">{{ $category->name }}</h3>
                    <p class="text-sm text-gray-600 mt-2">{{ $category->books_count }} {{ Str::plural('book', $category->books_count) }}</p>
                </a>
            @endforeach
        </div>
    </div>
</div>

<!-- How It Works -->
<div class="max-w-7xl mx-auto px-4 py-16">
    <h2 class="text-3xl font-bold mb-12 text-center font-serif text-primary-900">How It Works</h2>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        <div class="text-center">
            <div class="text-5xl mb-4">🔍</div>
            <h3 class="text-xl font-bold mb-2">Browse Books</h3>
            <p class="text-gray-600">Search through thousands of books from verified sellers</p>
        </div>
        <div class="text-center">
            <div class="text-5xl mb-4">🛒</div>
            <h3 class="text-xl font-bold mb-2">Place Order</h3>
            <p class="text-gray-600">Add books to cart and checkout with your details</p>
        </div>
        <div class="text-center">
            <div class="text-5xl mb-4">📞</div>
            <h3 class="text-xl font-bold mb-2">Direct Contact</h3>
            <p class="text-gray-600">Seller contacts you to arrange payment and delivery</p>
        </div>
    </div>
</div>
@endsection
