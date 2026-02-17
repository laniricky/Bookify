@extends('layouts.app')

@section('title', 'Checkout')

@section('content')
<div class="max-w-4xl mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold mb-8">Checkout</h1>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Order Details -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-lg shadow-md p-6 mb-6">
                <h2 class="text-xl font-bold mb-4">Your Information</h2>
                <div class="space-y-2 text-gray-700">
                    <p><strong>Name:</strong> {{ auth()->user()->name }}</p>
                    <p><strong>Email:</strong> {{ auth()->user()->email }}</p>
                    <p><strong>Phone:</strong> {{ auth()->user()->phone }}</p>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow-md p-6">
                <h2 class="text-xl font-bold mb-4">Order Items</h2>
                @foreach($cart->items as $item)
                    <div class="flex justify-between items-center py-3 border-b last:border-b-0">
                        <div>
                            <p class="font-semibold">{{ $item->book->title }}</p>
                            <p class="text-sm text-gray-600">Qty: {{ $item->quantity }} × Ksh {{ number_format($item->book->price, 2) }}</p>
                            <p class="text-xs text-gray-500">Seller: <a href="{{ route('stores.show', $item->book->seller) }}" class="text-primary-600 hover:underline">{{ $item->book->seller->user->name }}</a></p>
                        </div>
                        <p class="font-bold">Ksh {{ number_format($item->subtotal, 2) }}</p>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Summary & Place Order -->
        <div class="lg:col-span-1">
            <div class="bg-white rounded-lg shadow-md p-6 sticky top-20">
                <h2 class="text-xl font-bold mb-4">Order Total</h2>
                <div class="text-3xl font-bold text-primary-600 mb-6">
                    Ksh {{ number_format($cart->total, 2) }}
                </div>

                <div class="bg-yellow-50 border border-yellow-300 rounded-lg p-4 mb-6">
                    <p class="text-sm text-yellow-800 font-semibold">⚠️ Important</p>
                    <p class="text-xs text-yellow-700 mt-2">No payment is processed online. The seller will contact you directly to arrange payment and delivery.</p>
                </div>

                <form method="POST" action="{{ route('checkout.place') }}">
                    @csrf
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Additional Notes (Optional)</label>
                        <textarea name="notes" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-primary-500" placeholder="Any special requests..."></textarea>
                    </div>

                    <button type="submit" class="w-full bg-primary-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-primary-700 transition transform hover:scale-105">
                        Place Order
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
