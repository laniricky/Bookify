@extends('layouts.app')

@section('title', 'Browse Bookstores')

@section('content')
<div class="max-w-7xl mx-auto px-4 py-8">
    <div class="text-center mb-12">
        <h1 class="text-4xl font-bold font-serif text-primary-900 mb-4">Browse Bookstores</h1>
        <p class="text-xl text-gray-600">Discover unique collections from our trusted sellers</p>
    </div>

    <!-- Search -->
    <div class="max-w-2xl mx-auto mb-12">
        <form method="GET" action="{{ route('stores.index') }}" class="relative">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by store name or seller..."
                class="w-full px-6 py-4 rounded-full border border-gray-300 focus:outline-none focus:ring-2 focus:ring-primary-500 shadow-sm text-lg">
            <button type="submit" class="absolute right-2 top-2 bottom-2 bg-primary-600 text-white px-6 rounded-full hover:bg-primary-700 transition">
                Search
            </button>
        </form>
    </div>

    @if($sellers->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($sellers as $seller)
                <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition transform hover:-translate-y-1">
                    <div class="h-32 bg-primary-100 flex items-center justify-center">
                        <div class="text-6xl">🏪</div>
                    </div>
                    <div class="p-6 text-center">
                        <h3 class="text-2xl font-bold font-serif text-gray-900 mb-2">{{ $seller->business_name }}</h3>
                        <p class="text-sm text-gray-600 mb-4">Owner: {{ $seller->user->name }}</p>
                        
                        <p class="text-gray-700 mb-6 line-clamp-2 min-h-[3rem]">
                            {{ $seller->description ?: 'No description available.' }}
                        </p>

                        <a href="{{ route('stores.show', $seller) }}" class="inline-block bg-primary-600 text-white px-6 py-2 rounded-lg font-semibold hover:bg-primary-700 transition">
                            Visit Bookstore
                        </a>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-8">
            {{ $sellers->links() }}
        </div>
    @else
        <div class="text-center py-12">
            <div class="text-6xl mb-4">🏪</div>
            <h2 class="text-2xl font-bold text-gray-600 mb-4">No bookstores found</h2>
            <a href="{{ route('stores.index') }}" class="text-primary-600 hover:text-primary-700 font-semibold">Clear Search</a>
        </div>
    @endif
</div>
@endsection
