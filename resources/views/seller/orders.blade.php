@extends('layouts.app')

@section('title', 'My Orders')

@section('content')
<div class="max-w-7xl mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold mb-8">Incoming Orders</h1>

    @if($orders->count() > 0)
        @foreach($orders as $orderId => $orderItems)
            @php
                $firstItem = $orderItems->first();
                $order = $firstItem->order;
                $buyer = $order->user;
                $itemsTotal = $orderItems->sum('subtotal');
            @endphp
            <div class="bg-white rounded-lg shadow-md p-6 mb-6">
                <div class="flex justify-between items-start mb-4">
                    <div>
                        <h2 class="text-xl font-bold">Order #{{ $order->order_number }}</h2>
                        <p class="text-sm text-gray-600">{{ $order->created_at->format('F d, Y h:i A') }}</p>
                    </div>
                    <span class="px-3 py-1 bg-green-100 text-green-800 rounded-full text-sm">
                        {{ ucfirst($order->status) }}
                    </span>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-4">
                    <div class="bg-blue-50 rounded-lg p-4">
                        <h3 class="font-semibold mb-2 text-blue-900">📞 Buyer Contact Information</h3>
                        <p class="text-sm"><strong>Name:</strong> {{ $buyer->name }}</p>
                        <p class="text-sm"><strong>Email:</strong> <a href="mailto:{{ $buyer->email }}" class="text-primary-600 hover:underline">{{ $buyer->email }}</a></p>
                        <p class="text-sm"><strong>Phone:</strong> <a href="tel:{{ $buyer->phone }}" class="text-primary-600 hover:underline">{{ $buyer->phone }}</a></p>
                        <p class="text-xs text-blue-700 mt-2">⚠️ Contact the buyer to arrange payment and delivery</p>
                    </div>

                    <div>
                        <h3 class="font-semibold mb-2">Order Items</h3>
                        @foreach($orderItems as $item)
                            <div class="flex justify-between py-2 border-b last:border-b-0">
                                <div>
                                    <p class="font-medium">{{ $item->book->title }}</p>
                                    <p class="text-sm text-gray-600">Qty: {{ $item->quantity }} × Ksh {{ number_format($item->price, 2) }}</p>
                                </div>
                                <p class="font-bold">Ksh {{ number_format($item->subtotal, 2) }}</p>
                            </div>
                        @endforeach
                        <div class="flex justify-between pt-3 mt-3 border-t font-bold">
                            <span>Your Total:</span>
                            <span class="text-primary-600">Ksh {{ number_format($itemsTotal, 2) }}</span>
                        </div>
                    </div>
                </div>

                @if($order->notes)
                    <div class="bg-gray-50 rounded p-3">
                        <p class="text-sm text-gray-700"><strong>Buyer Notes:</strong> {{ $order->notes }}</p>
                    </div>
                @endif
            </div>
        @endforeach
    @else
        <div class="bg-white rounded-lg shadow-md p-12 text-center">
            <p class="text-gray-600 text-lg">No orders yet.</p>
        </div>
    @endif
</div>
@endsection
