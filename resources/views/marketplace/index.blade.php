@extends('layouts.app')

@section('title', 'Browse Books')

@section('content')
<div class="max-w-7xl mx-auto px-4 py-8">
    <div class="flex flex-col md:flex-row gap-8">
        <!-- Filters Sidebar -->
        <div class="w-full md:w-64 bg-white p-6 rounded-lg shadow-md h-fit">
            <h3 class="font-bold text-lg mb-4">Filters</h3>
            
            <form method="GET" action="{{ route('marketplace.index') }}">
                <!-- Search -->
                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Search</label>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Title, author, seller..."
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-primary-500">
                </div>

                <!-- Category -->
                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Category</label>
                    <select name="category" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-primary-500">
                        <option value="">All Categories</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>
                                {{ $cat->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Sort -->
                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Sort By</label>
                    <select name="sort" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-primary-500">
                        <option value="latest" {{ request('sort') == 'latest' ? 'selected' : '' }}>Latest</option>
                        <option value="price_low" {{ request('sort') == 'price_low' ? 'selected' : '' }}>Price: Low to High</option>
                        <option value="price_high" {{ request('sort') == 'price_high' ? 'selected' : '' }}>Price: High to Low</option>
                        <option value="title" {{ request('sort') == 'title' ? 'selected' : '' }}>Title (A-Z)</option>
                    </select>
                </div>

                <button type="submit" class="w-full bg-primary-600 text-white py-2 rounded-md hover:bg-primary-700 transition">
                    Apply Filters
                </button>
            </form>
        </div>

        <!-- Books Grid -->
        <div class="flex-1">
            <div class="mb-4 flex justify-between items-center">
                <h2 class="text-2xl font-bold text-gray-800">{{ $books->total() }} Books Found</h2>
            </div>

            @if($books->count() > 0)
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($books as $book)
                        <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition transform hover:-translate-y-1">
                            <div class="h-64 bg-gray-200 flex items-center justify-center">
                                @if($book->cover_image)
                                    <img src="{{ $book->cover_url }}" alt="{{ $book->title }}" class="h-full w-full object-cover">
                                @else
                                    <div class="text-6xl">📖</div>
                                @endif
                            </div>
                            <div class="p-4">
                                <h3 class="font-bold text-lg mb-1 truncate">{{ $book->title }}</h3>
                                <p class="text-sm text-gray-600">by {{ $book->author }}</p>
                                <p class="text-xs text-gray-500 mt-1">{{ $book->category->name }}</p>
                                <p class="text-xs text-gray-500">Sold by <a href="{{ route('stores.show', $book->seller) }}" class="text-primary-600 hover:underline">{{ $book->seller->user->name }}</a></p>
                                <div class="mt-3 flex items-center justify-between">
                                    <span class="text-xl font-bold text-primary-600">Ksh {{ number_format($book->price, 2) }}</span>
                                    <a href="{{ route('marketplace.show', $book) }}" class="bg-primary-600 text-white px-4 py-2 rounded text-sm hover:bg-primary-700 transition">
                                        View Details
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Pagination -->
                <div class="mt-8">
                    {{ $books->links() }}
                </div>
            @else
                <div class="bg-white rounded-lg shadow-md p-12 text-center">
                    <p class="text-gray-600 text-lg">No books found matching your criteria.</p>
                    <a href="{{ route('marketplace.index') }}" class="mt-4 inline-block text-primary-600 hover:text-primary-700">Clear filters</a>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
