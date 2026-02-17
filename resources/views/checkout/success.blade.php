@extends('layouts.app')

@section('title', 'Order Placed Successfully')

@section('content')
<div class="max-w-2xl mx-auto px-4 py-12">
    <div class="bg-white rounded-lg shadow-lg p-8 text-center">
        <div class="text-6xl mb-4">✅</div>
        <h1 class="text-3xl font-bold text-green-600 mb-4">Order Placed Successfully!</h1>
        <p class="text-lg text-gray-700 mb-2">Order Number: <strong>{{ $order->order_number }}</strong></p>
        <p class="text-gray-600 mb-8">Total Amount: <strong class="text-2xl text-primary-600">Ksh {{ number_format($order->total_amount, 2) }}</strong></p>

        <div class="bg-blue-50 border border-blue-300 rounded-lg p-6 mb-8">
            <h2 class="font-bold text-lg mb-3 text-blue-900">📞 What Happens Next?</h2>
            <p class="text-blue-800 text-left leading-relaxed">
                The seller(s) will contact you directly via phone or email to discuss:<br>
                • Payment method<br>
                • Delivery or pickup arrangements<br>
                • Any questions about your order
            </p>
        </div>

        <div class="bg-gray-50 rounded-lg p-6 mb-8 text-left">
            <h3 class="font-bold text-lg mb-4">Order Details</h3>
            @php
                $sellers = $order->items->groupBy('seller_id');
            @endphp
            @foreach($sellers as $sellerId => $items)
                @php
                    $seller = $items->first()->seller;
                @endphp
                <div class="mb-4 pb-4 border-b last:border-b-0">
                    <p class="font-semibold text-gray-800">{{ $seller->user->name }}</p>
                    <p class="text-sm text-gray-600">{{ $seller->user->email }} | {{ $seller->user->phone }}</p>
                    <ul class="mt-2 text-sm text-gray-700">
                        @foreach($items as $item)
                            <li>• {{ $item->book->title }} ({{ $item->quantity }}x) - Ksh {{ number_format($item->subtotal, 2) }}</li>
                        @endforeach
                    </ul>
                </div>
            @endforeach
        </div>

        <div class="flex gap-4 justify-center">
            <a href="{{ route('buyer.profile') }}" class="bg-primary-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-primary-700 transition">
                View Order History
            </a>
            <a href="{{ route('marketplace.index') }}" class="border border-primary-600 text-primary-600 px-6 py-3 rounded-lg font-semibold hover:bg-primary-50 transition">
                Continue Shopping
            </a>
        </div>
    </div>
</div>
@endsection
