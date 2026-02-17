@extends('layouts.app')

@section('title', $book->title)

@section('content')
<div class="max-w-7xl mx-auto px-4 py-8">
    <!-- Book Details -->
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <div class="md:flex">
            <!-- Book Image -->
            <div class="md:w-1/3 bg-gray-200 flex items-center justify-center p-8">
                @if($book->cover_image)
                    <img src="{{ $book->cover_url }}" alt="{{ $book->title }}" class="max-h-96 object-cover">
                @else
                    <div class="text-9xl">📖</div>
                @endif
            </div>

            <!-- Book Info -->
            <div class="md:w-2/3 p-8">
                <h1 class="text-3xl font-bold text-gray-900 mb-2">{{ $book->title }}</h1>
                <p class="text-xl text-gray-600 mb-4">by {{ $book->author }}</p>
                
                <div class="flex items-center gap-2 mb-4">
                    <span class="bg-primary-100 text-primary-800 px-3 py-1 rounded-full text-sm">{{ $book->category->name }}</span>
                    @if($book->stock > 0)
                        <span class="bg-green-100 text-green-800 px-3 py-1 rounded-full text-sm">In Stock ({{ $book->stock }})</span>
                    @else
                        <span class="bg-red-100 text-red-800 px-3 py-1 rounded-full text-sm">Out of Stock</span>
                    @endif
                </div>

                <div class="mb-6">
                    <span class="text-4xl font-bold text-primary-600">Ksh {{ number_format($book-> price, 2) }}</span>
                </div>

                @if($book->description)
                    <div class="mb-6">
                        <h3 class="font-bold text-lg mb-2">Description</h3>
                        <p class="text-gray-700 leading-relaxed">{{ $book->description }}</p>
                    </div>
                @endif

                @if($book->isbn)
                    <div class="mb-6">
                        <h3 class="font-bold text-lg mb-2">ISBN</h3>
                        <p class="text-gray-700">{{ $book->isbn }}</p>
                    </div>
                @endif

                <div class="mb-6 border-t pt-4">
                    <h3 class="font-bold text-lg mb-2">Seller Information</h3>
                    <p class="text-gray-700">Sold by <a href="{{ route('stores.show', $book->seller) }}" class="text-primary-600 hover:underline">{{ $book->seller->user->name }}</a></p>
                    @if($book->seller->business_name)
                        <p class="text-sm text-gray-600">{{ $book->seller->business_name }}</p>
                    @endif
                </div>

                <!-- Add to Cart Form -->
                @auth
                    @if($book->stock > 0)
                        <form method="POST" action="{{ route('cart.add', $book) }}" class="flex gap-4">
                            @csrf
                            <input type="number" name="quantity" value="1" min="1" max="{{ $book->stock }}"
                                class="w-24 px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-primary-500">
                            <button type="submit" class="flex-1 bg-primary-600 text-white px-8 py-3 rounded-lg font-semibold hover:bg-primary-700 transition transform hover:scale-105">
                                Add to Cart 🛒
                            </button>
                        </form>
                    @else
                        <button disabled class="w-full bg-gray-400 text-white px-8 py-3 rounded-lg font-semibold cursor-not-allowed">
                            Out of Stock
                        </button>
                    @endif
                @else
                    <div class="bg-yellow-50 border border-yellow-300 rounded-lg p-4">
                        <p class="text-yellow-800">Please <a href="{{ route('login') }}" class="font-semibold underline">login</a> to add items to cart.</p>
                    </div>
                @endauth
            </div>
        </div>
    </div>

    <!-- Related Books -->
    @if($relatedBooks->count() > 0)
        <div class="mt-12">
            <h2 class="text-2xl font-bold mb-6">Related Books</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($relatedBooks as $relatedBook)
                    <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition">
                        <div class="h-48 bg-gray-200 flex items-center justify-center">
                            @if($relatedBook->cover_image)
                                <img src="{{ $relatedBook->cover_url }}" alt="{{ $relatedBook->title }}" class="h-full w-full object-cover">
                            @else
                                <div class="text-5xl">📖</div>
                            @endif
                        </div>
                        <div class="p-4">
                            <h3 class="font-bold truncate">{{ $relatedBook->title }}</h3>
                            <p class="text-sm text-gray-600">{{ $relatedBook->author }}</p>
                            <div class="mt-2 flex justify-between items-center">
                                <span class="font-bold text-primary-600">Ksh {{ number_format($relatedBook->price, 2) }}</span>
                                <a href="{{ route('marketplace.show', $relatedBook) }}" class="text-sm text-primary-600 hover:text-primary-700">View →</a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
</div>
@endsection
