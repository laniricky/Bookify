@extends('layouts.app')

@section('title', 'Shopping Cart')

@section('content')
<div class="max-w-7xl mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold mb-8">Shopping Cart</h1>

    @if($cart->items->count() > 0)
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Cart Items -->
            <div class="lg:col-span-2">
                @foreach($cart->items as $item)
                    <div class="bg-white rounded-lg shadow-md p-6 mb-4 flex gap-4">
                        <div class="w-24 h-24 bg-gray-200 flex-shrink-0 rounded flex items-center justify-center">
                            @if($item->book->cover_image)
                                <img src="{{ $item->book->cover_url }}" alt="{{ $item->book->title }}" class="w-full h-full object-cover rounded">
                            @else
                                <div class="text-4xl">📖</div>
                            @endif
                        </div>
                        <div class="flex-1">
                            <h3 class="font-bold text-lg">{{ $item->book->title }}</h3>
                            <p class="text-sm text-gray-600">by {{ $item->book->author }}</p>
                            <p class="text-sm text-gray-500">Sold by <a href="{{ route('stores.show', $item->book->seller) }}" class="text-primary-600 hover:underline">{{ $item->book->seller->user->name }}</a></p>
                            <p class="text-lg font-bold text-primary-600 mt-2">Ksh {{ number_format($item->book->price, 2) }}</p>
                        </div>
                        <div class="flex flex-col justify-between items-end">
                            <form method="POST" action="{{ route('cart.remove', $item) }}">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-800">Remove</button>
                            </form>
                            <form method="POST" action="{{ route('cart.update', $item) }}" class="flex items-center gap-2">
                                @csrf
                                @method('PATCH')
                                <input type="number" name="quantity" value="{{ $item->quantity }}" min="1" max="{{ $item->book->stock }}"
                                    class="w-20 px-2 py-1 border border-gray-300 rounded">
                                <button type="submit" class="text-primary-600 hover:text-primary-800 text-sm">Update</button>
                            </form>
                            <p class="font-bold text-gray-800">Ksh {{ number_format($item->subtotal, 2) }}</p>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Order Summary -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-lg shadow-md p-6 sticky top-20">
                    <h2 class="text-xl font-bold mb-4">Order Summary</h2>
                    <div class="space-y-2 mb-4">
                        <div class="flex justify-between">
                            <span>Items ({{ $cart->item_count }})</span>
                            <span>Ksh {{ number_format($cart->total, 2) }}</span>
                        </div>
                        <div class="border-t pt-2 flex justify-between font-bold text-lg">
                            <span>Total</span>
                            <span class="text-primary-600">Ksh {{ number_format($cart->total, 2) }}</span>
                        </div>
                    </div>
                    <a href="{{ route('checkout.index') }}" class="block w-full bg-primary-600 text-white text-center px-6 py-3 rounded-lg font-semibold hover:bg-primary-700 transition">
                        Proceed to Checkout
                    </a>
                </div>
            </div>
        </div>
    @else
        <div class="bg-white rounded-lg shadow-md p-12 text-center">
            <div class="text-6xl mb-4">🛒</div>
            <h2 class="text-2xl font-bold mb-4">Your cart is empty</h2>
            <p class="text-gray-600 mb-6">Start shopping and add books to your cart!</p>
            <a href="{{ route('marketplace.index') }}" class="inline-block bg-primary-600 text-white px-8 py-3 rounded-lg font-semibold hover:bg-primary-700 transition">
                Browse Books
            </a>
        </div>
    @endif
</div>
@endsection
